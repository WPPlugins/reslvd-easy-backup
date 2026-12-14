/* global RESLVD_EASY_BACKUP */
(function () {
    'use strict';

    const app = document.getElementById('reslvd-easy-backup-app');
    if (!app || typeof RESLVD_EASY_BACKUP === 'undefined') return;

    const $ = (id) => document.getElementById(id);
    const notice = $('rb-notice');
    const review = $('rb-review');
    const support = $('rb-support');
    const storedBackup = $('rb-history').closest('.rb-card');
    const start = $('rb-start');
    const resume = $('rb-resume');
    const cancel = $('rb-cancel');
    const save = $('rb-save');
    const testEmail = $('rb-test-email');
    const settings = $('rb-settings');
    const progress = $('rb-progress');
    const fill = $('rb-progress-fill');
    const message = $('rb-progress-message');
    const percent = $('rb-progress-percent');
    let running = false;
    let active = !!RESLVD_EASY_BACKUP.active;

    // Keep section changes on this page so they never interrupt an active backup.
    const menu = $('toplevel_page_reslvd-easy-backup');
    if (menu) {
        const links = menu.querySelectorAll('.wp-submenu a');
        const sections = ['#rb-backups', '#rb-settings-panel', '#rb-support'];
        links.forEach(function (link) {
            const hash = link.classList.contains('wp-first-item') ? '#rb-backups' : link.hash;
            if (!sections.includes(hash)) return;
            link.setAttribute('href', hash);
            link.addEventListener('click', function () {
                const toggle = document.querySelector('#wpwrap.wp-responsive-open #wp-admin-bar-menu-toggle a');
                if (toggle) toggle.click();
            });
        });
        function highlightSection() {
            const hash = sections.includes(window.location.hash) ? window.location.hash : '#rb-backups';
            links.forEach(function (link) {
                if (!sections.includes(link.hash)) return;
                const selected = link.hash === hash;
                link.parentElement.classList.toggle('current', selected);
                link.classList.toggle('current', selected);
                if (selected) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
        }
        window.addEventListener('hashchange', highlightSection);
        highlightSection();
    }

    function showNotice(text, type) {
        if (review && notice.nextElementSibling === review) $('rb-backups').after(review);
        if (support && notice.nextElementSibling === support) storedBackup.after(support);
        notice.textContent = text;
        notice.className = 'rb-notice ' + (type === 'error' ? 'rb-error' : 'rb-success');
        notice.hidden = !text;
    }

    // Use the same inline SVG paths as the server-rendered backup history.
    function glyph(name) {
        const ns = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(ns, 'svg');
        const use = document.createElementNS(ns, 'use');
        svg.setAttribute('class', 'rb-icon');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('focusable', 'false');
        use.setAttribute('href', '#rb-glyph-' + name);
        svg.appendChild(use);
        return svg;
    }

    function buildDownloadForm(id, prominent) {
        const form = document.createElement('form');
        form.className = prominent ? 'rb-download-form rb-download-form-featured' : 'rb-download-form';
        form.method = 'post';
        form.action = RESLVD_EASY_BACKUP.download;
        [['action', 'reslvd_easy_backup_download'], ['id', id], ['nonce', RESLVD_EASY_BACKUP.nonce]].forEach(function (field) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = field[0];
            hidden.value = field[1];
            form.appendChild(hidden);
        });
        const button = document.createElement('button');
        button.type = 'submit';
        button.className = prominent ? 'rb-cta-download' : 'button rb-download-link';
        button.append(glyph('download'), prominent ? 'Download backup ZIP' : 'Download ZIP');
        form.appendChild(button);
        return form;
    }

    function showBackupReady(items, emailStatus) {
        const archive = Array.isArray(items) && items.length ? items[0] : null;
        if (!archive || !archive.id) {
            showNotice('Your backup is ready. Use Download in the Stored backup section below.', 'success');
            return;
        }

        notice.replaceChildren();
        notice.className = 'rb-notice rb-success rb-ready';
        notice.hidden = false;

        const icon = document.createElement('span');
        icon.className = 'rb-ready-icon';
        icon.setAttribute('aria-hidden', 'true');
        icon.appendChild(glyph('check'));
        const text = document.createElement('div');
        text.className = 'rb-ready-content';
        const title = document.createElement('strong');
        title.textContent = 'Your backup is ready.';
        const description = document.createElement('p');
        description.textContent = 'Download your backup ZIP and keep a copy in a safe location.';
        text.append(title, description, buildDownloadForm(archive.id, true));

        if (emailStatus && emailStatus.message && emailStatus.state !== 'disabled') {
            const detail = document.createElement('p');
            detail.className = 'rb-mail-status' + (emailStatus.state === 'failed' ? ' rb-mail-failed' : '');
            detail.textContent = emailStatus.message;
            text.appendChild(detail);
        }
        notice.append(icon, text);
        // Feature just one invitation below the download, outside the live region.
        const invitation = $('rb-review') || support;
        if (invitation) notice.after(invitation);
    }

    function controls() {
        start.disabled = running || active || start.dataset.unavailable === 'true';
        resume.hidden = !active;
        resume.disabled = running;
        cancel.hidden = !active;
        cancel.disabled = running;
        save.disabled = running || active;
        testEmail.disabled = running || active;
        Array.from(settings.querySelectorAll('input, select')).forEach(function (input) {
            input.disabled = running || active;
        });
    }

    async function request(action, data) {
        const body = new URLSearchParams();
        body.set('action', 'reslvd_easy_backup_' + action);
        body.set('nonce', RESLVD_EASY_BACKUP.nonce);
        Object.keys(data || {}).forEach((key) => body.set(key, data[key]));
        const response = await fetch(RESLVD_EASY_BACKUP.ajax, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: body.toString()
        });
        let json;
        try {
            json = await response.json();
        } catch (e) {
            throw new Error(RESLVD_EASY_BACKUP.strings.network);
        }
        if (!json || !json.success) {
            if (json && json.data && json.data.reset) {
                active = false;
                progress.hidden = true;
            }
            throw new Error(json && json.data && json.data.message ? json.data.message : 'The request could not be completed.');
        }
        return json.data;
    }

    function updateProgress(status) {
        progress.hidden = false;
        const amount = Math.max(0, Math.min(100, Number(status.percent) || 0));
        fill.style.width = amount + '%';
        percent.textContent = amount + '%';
        message.textContent = status.message || '';
    }

    function history(items) {
        const node = $('rb-history');
        $('rb-count').textContent = String(items.length);
        node.replaceChildren();
        if (!items.length) {
            const empty = document.createElement('p');
            empty.className = 'rb-empty';
            empty.textContent = 'No backup is available yet.';
            node.appendChild(empty);
            return;
        }
        items.forEach(function (item) {
            const row = document.createElement('div');
            row.className = 'rb-history-item';
            const detail = document.createElement('div');
            const title = document.createElement('strong');
            title.textContent = item.date;
            const sub = document.createElement('span');
            sub.textContent = item.size + (item.files === null ? '' : ' · ' + item.files + ' files') + (item.tables === null ? '' : ' · ' + item.tables + ' tables');
            detail.append(title, sub);
            const actions = document.createElement('div');
            actions.className = 'rb-history-actions';
            const download = buildDownloadForm(item.id, false);
            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'button rb-delete';
            del.dataset.id = item.id;
            del.append(glyph('delete'), 'Delete');
            actions.append(download, del);
            row.append(detail, actions);
            node.appendChild(row);
        });
    }

    async function continueBackup() {
        if (running || !active) return;
        running = true;
        controls();
        showNotice('', '');
        try {
            while (active) {
                const data = await request('step');
                updateProgress(data.status);
                if (data.status.stage === 'done') {
                    active = false;
                    if (data.history) history(data.history);
                    showBackupReady(data.history, data.notification);
                    break;
                }
                await new Promise((resolve) => window.setTimeout(resolve, 25));
            }
        } catch (e) {
            showNotice(e.message || RESLVD_EASY_BACKUP.strings.network, 'error');
        } finally {
            running = false;
            controls();
        }
    }

    if (review) {
        const dismiss = $('rb-dismiss-review');
        const error = $('rb-review-error');
        dismiss.addEventListener('click', async function () {
            dismiss.disabled = true;
            error.hidden = true;
            try {
                await request('dismiss_review');
                if (document.activeElement === document.body || review.contains(document.activeElement)) {
                    (notice.querySelector('.rb-cta-download') || $('rb-backups')).focus({ preventScroll: true });
                }
                review.remove();
            } catch (e) {
                dismiss.disabled = false;
                error.textContent = e.message || RESLVD_EASY_BACKUP.strings.network;
                error.hidden = false;
            }
        });
    }

    start.addEventListener('click', async function () {
        if (running || active) return;
        running = true;
        controls();
        showNotice('', '');
        try {
            const data = await request('start');
            active = true;
            updateProgress(data.status);
        } catch (e) {
            showNotice(e.message || RESLVD_EASY_BACKUP.strings.network, 'error');
        } finally {
            running = false;
            controls();
        }
        if (active) continueBackup();
    });

    resume.addEventListener('click', continueBackup);

    cancel.addEventListener('click', async function () {
        if (running || !active || !window.confirm(RESLVD_EASY_BACKUP.strings.confirmCancel)) return;
        running = true;
        controls();
        try {
            const data = await request('cancel');
            active = false;
            progress.hidden = true;
            showNotice(data.message, 'success');
        } catch (e) {
            showNotice(e.message || RESLVD_EASY_BACKUP.strings.network, 'error');
        } finally {
            running = false;
            controls();
        }
    });

    settings.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (running || active) return;
        save.disabled = true;
        try {
            const values = Object.fromEntries(new FormData(settings).entries());
            const data = await request('save', values);
            $('rb-path').value = data.path;
            history(data.history);
            showNotice(data.message, 'success');
            start.dataset.unavailable = 'false';
        } catch (e) {
            showNotice(e.message || RESLVD_EASY_BACKUP.strings.network, 'error');
        } finally {
            controls();
        }
    });

    testEmail.addEventListener('click', async function () {
        if (running || active) return;
        testEmail.disabled = true;
        showNotice('', '');
        try {
            const data = await request('test_email', { email: $('rb-email').value.trim() });
            showNotice(data.message, 'success');
        } catch (e) {
            showNotice(e.message || RESLVD_EASY_BACKUP.strings.network, 'error');
        } finally {
            controls();
        }
    });

    $('rb-history').addEventListener('click', async function (event) {
        const button = event.target.closest('.rb-delete');
        if (!button || running || !window.confirm(RESLVD_EASY_BACKUP.strings.confirmDelete)) return;
        button.disabled = true;
        try {
            const data = await request('delete', { id: button.dataset.id });
            history(data.history);
            showNotice(data.message, 'success');
        } catch (e) {
            button.disabled = false;
            showNotice(e.message || RESLVD_EASY_BACKUP.strings.network, 'error');
        }
    });

    if (start.disabled && !active) start.dataset.unavailable = 'true';
    controls();
}());
