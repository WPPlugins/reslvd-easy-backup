<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<aside id="rb-pro" class="rb-pro" aria-labelledby="rb-pro-title" data-user="<?php echo esc_attr( (string) get_current_user_id() ); ?>" hidden>
    <div class="rb-pro-banner">
        <svg class="rb-pro-lines" focusable="false" aria-hidden="true" viewBox="0 0 500 150" preserveAspectRatio="xMidYMid slice">
            <g fill="none" stroke="#eee1ff" stroke-width="1.2" transform="rotate(-27 340 90)">
                <rect x="173" y="-76" width="332" height="332" rx="81"/>
                <rect x="185" y="-65" width="310" height="310" rx="75"/>
                <rect x="197" y="-54" width="288" height="288" rx="69"/>
                <rect x="209" y="-43" width="266" height="266" rx="63"/>
                <rect x="221" y="-32" width="244" height="244" rx="57"/>
                <rect x="233" y="-21" width="222" height="222" rx="51"/>
                <rect x="245" y="-10" width="200" height="200" rx="45"/>
                <rect x="257" y="1" width="178" height="178" rx="39"/>
                <rect x="269" y="12" width="156" height="156" rx="33"/>
                <rect x="281" y="23" width="134" height="134" rx="27"/>
            </g>
        </svg>
        <svg class="rb-pro-calendar" focusable="false" viewBox="0 0 96 96" aria-hidden="true" fill="none">
            <defs><linearGradient id="rb-pro-plate" x1=".1" y1=".2" x2="1" y2="1"><stop stop-color="#f7f5ff"/><stop offset="1" stop-color="#b5a1ff"/></linearGradient><linearGradient id="rb-pro-shine" x1="0" y1=".8" x2="1" y2=".2"><stop stop-color="#5921de"/><stop offset="1" stop-color="#c73bec"/></linearGradient></defs>
            <g transform="rotate(-9 45 50)"><rect x="8" y="20" width="68" height="61" rx="14" fill="#8845f0"/><rect x="8" y="15" width="68" height="62" rx="14" fill="url(#rb-pro-plate)"/><path d="M8 30q0-15 15-15h38q15 0 15 15v6H8Z" fill="url(#rb-pro-shine)"/><path d="M25 9v14M59 9v14" stroke="#f1eaff" stroke-width="6" stroke-linecap="round"/><path d="M24 48h.1m13 0h.1m13 0h.1M24 61h.1m13 0h.1" stroke="#623cc5" stroke-linecap="round" stroke-width="7"/></g>
            <circle cx="68" cy="66" r="22" fill="url(#rb-pro-shine)" stroke="#eae2ff" stroke-width="3"/><path d="M68 54v13l9 5" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <div class="rb-pro-copy">
            <div class="rb-pro-name"><?php esc_html_e( 'Easy Backup Pro', 'reslvd-easy-backup' ); ?></div>
            <h2 id="rb-pro-title"><?php esc_html_e( 'Schedule your next backup.', 'reslvd-easy-backup' ); ?></h2>
            <p><?php esc_html_e( 'Keep up to 90 local restore points and save encrypted copies to your own storage.', 'reslvd-easy-backup' ); ?></p>
        </div>
        <button type="button" class="rb-pro-toggle" id="rb-pro-toggle" aria-expanded="false" aria-controls="rb-pro-details">
            <span id="rb-pro-show-label"><?php esc_html_e( 'Compare Free & Pro', 'reslvd-easy-backup' ); ?></span>
            <span id="rb-pro-hide-label" hidden><?php esc_html_e( 'Hide comparison', 'reslvd-easy-backup' ); ?></span>
            <svg class="rb-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="m5 8 5 5 5-5"/></svg>
        </button>
        <button type="button" class="rb-pro-dismiss" id="rb-pro-dismiss" aria-label="<?php esc_attr_e( 'Hide Pro suggestion', 'reslvd-easy-backup' ); ?>">
            <svg class="rb-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="m5 5 10 10M15 5 5 15"/></svg>
        </button>
    </div>
    <div id="rb-pro-details" class="rb-pro-details" hidden>
        <table aria-label="<?php esc_attr_e( 'Compare Free and Pro', 'reslvd-easy-backup' ); ?>">
            <thead>
                <tr>
                    <th scope="col"><?php esc_html_e( 'Features', 'reslvd-easy-backup' ); ?></th>
                    <th scope="col"><?php esc_html_e( 'Free', 'reslvd-easy-backup' ); ?></th>
                    <th scope="col"><?php esc_html_e( 'Pro', 'reslvd-easy-backup' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Backups', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Manual', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Manual, hourly, every 12 hours, daily or weekly', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Local history', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Latest backup only', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Up to 90 restore points', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Files', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Full ZIP each time', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Incremental backups of changed files', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Storage', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Local ZIP', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Local backups and encrypted copies on your own NAS, SFTP, WebDAV or S3-compatible storage', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Recovery', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Manual restore guide', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Test restores and offline recovery tools', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Price', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'CHF 0', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'CHF 49 once (planned)', 'reslvd-easy-backup' ); ?></td>
                </tr>
            </tbody>
        </table>
        <div class="rb-pro-offer">
            <div>
                <strong><?php esc_html_e( 'One-time purchase, no subscription', 'reslvd-easy-backup' ); ?></strong>
                <p><?php esc_html_e( 'Includes the purchased Pro release and support for one site. Future feature releases are sold separately.', 'reslvd-easy-backup' ); ?></p>
                <p><?php esc_html_e( 'Separate plugin for a single WordPress site. Requires 64-bit PHP 8.2 or later.', 'reslvd-easy-backup' ); ?></p>
            </div>
            <a class="rb-pro-contact" href="<?php echo esc_url( 'mailto:hello@reslvd.com?subject=Easy%20Backup%20Pro' ); ?>">
                <?php esc_html_e( 'Ask about Pro', 'reslvd-easy-backup' ); ?>
                <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-mail"></use></svg>
            </a>
        </div>
    </div>
</aside>
