# RESLVD Easy Backup – Back up and restore your site

[Deutsch (Deutschland)](RESTORE.de_DE.md) · [Deutsch (Schweiz)](RESTORE.de_CH.md) · [Español (España)](RESTORE.es_ES.md) · [Español (México)](RESTORE.es_MX.md) · [Français](RESTORE.fr_FR.md) · [Bahasa Indonesia](RESTORE.id_ID.md) · [Italiano](RESTORE.it_IT.md) · [日本語](RESTORE.ja.md) · [Nederlands](RESTORE.nl_NL.md) · [Polski](RESTORE.pl_PL.md) · [Português (Brasil)](RESTORE.pt_BR.md) · [Русский](RESTORE.ru_RU.md) · [Türkçe](RESTORE.tr_TR.md) · [Tiếng Việt](RESTORE.vi.md)

Before an update, save your WordPress files and database in one ZIP on your computer or server.

[Watch the 20-second tour](https://reslvd.com/reslvd-easy-backup/#tour-title)

## First-time setup

1. Install **RESLVD Easy Backup** from the WordPress directory or upload `reslvd-easy-backup.2.1.2.zip` under **Plugins → Add New → Upload Plugin**. Activate the plugin.
2. Open **Easy Backup → Settings**. For a server backup, leave **Choose the backup folder automatically** enabled. To set your own path, turn it off and enter a private, writable folder outside WordPress and the public web root under **Backup folder**.
3. Under **Database tables**, **With WordPress prefix** is usually enough. **All tables** also backs up other apps’ tables in this database. Restoring replaces those tables too.
4. Want email updates? Check the address and enable notifications. **Send test email** checks delivery without saving changes.
5. Click **Save settings**.

## Save ZIP to computer

**Easy Backup → Backups → Save ZIP to computer**. Keep this tab open and wait until the backup finishes before editing your site. Store the unencrypted ZIP securely.

Use HTTPS and an up-to-date browser. Without direct file access, the browser can buffer up to 256 MiB. For larger backups, use a browser with direct file access or save the ZIP on the server.

## ZIP on your server

1. Open **Easy Backup → Backups**. Check what’s included under **Back up your site**.
2. Click **Create backup**. Keep the tab open and avoid editing your site until the backup finishes.
3. Click **Download backup**. Later, use **Latest backup → Download ZIP**.
4. Keep a copy somewhere safe off the server. The ZIP may contain credentials and personal data.

**Lost your connection?** Reopen Easy Backup and click **Resume**. If a write was interrupted, you may need to start a new backup.

**Cancel** discards unfinished work. **Delete** removes the completed ZIP from your server. Downloaded copies stay intact.

## Inside the ZIP

- `site/` contains all regular files and folders under `ABSPATH`, including empty folders.
- `database.sql.gz` contains the selected tables as a compressed SQL export.
- `manifest.json` lists the site, time, WordPress version, table scope and file count.
- `external-config/wp-config.php` is included if the configuration file is detected one level above `ABSPATH`. Other external files are excluded.

## Restore your site manually

**Test on a separate installation first.**

**Back up the destination files and database first.** The import uses `DROP TABLE IF EXISTS` to replace tables with matching names. Newer data may be lost permanently.

1. Unzip the archive. Check the site, date and scope in `manifest.json`.
2. Copy the contents of `site/` to the WordPress folder. If `wp-config.php` was one level above it, put `external-config/wp-config.php` back there.
3. Decompress **all** gzip streams in `database.sql.gz`. In an empty working folder, run `gzip -dc database.sql.gz > database.sql`.
4. Confirm the **destination database**. Import the SQL file with a MySQL or MariaDB client.
5. Check the database credentials and table prefix in `wp-config.php`. Verify your site URLs. When changing domains, use a search-and-replace tool that handles serialized data.
6. Sign in and check your pages, posts, images and key features.

## Requirements and limits

- Single-site WordPress 6.4 or later, 64-bit PHP 7.4 or later and zlib with `gzencode()`. Large archives use ZIP64.
- **ZIP on your server** — A private, writable folder. Unix servers must allow `0700`. Check that web server aliases don’t expose the folder.
- Administrator access (`manage_options`). WordPress nonces also protect requests. **Save ZIP to computer** (`install_plugins`).
- Free creates full backups manually. No schedules, incremental backups, cloud storage or Multisite.
- Symbolic links or selected database views stop the backup. Large tables, fields or folders may exceed memory or time limits.
- Uninstalling leaves the backup folder in place. Keep an off-site copy before deleting it.

## Technical notes

**ZIP on your server** · **Space.** Allow for uncompressed site files, the gzip SQL export, temporary files and your previous backup.

**ZIP on your server** · **Progress.** Backups run in short steps without Bash, `mysqldump` or cron. Working files stay in the private folder. The running job ID is excluded from the export.

**Consistency.** Tables are read in sequence. New orders may change the data mid-backup. If needed, pause writes and take a separate consistent server backup. ZIP CRC checks don’t verify a restore.

**Email.** Acceptance by `wp_mail()` doesn’t guarantee delivery. Check the address, spam folder and SMTP settings if your test email doesn’t arrive.

## Support

Support is available in English and German only.

Open **Easy Backup → Support** or email [hello@reslvd.com](mailto:hello@reslvd.com). Find replies under **My tickets**.

Submitting a support form sends RESLVD your site URL, a pseudonymous account ID and ticket details over HTTPS. RESLVD verifies the request with your site. Plugin, WordPress and PHP versions and zlib status are optional. Backups don’t require a support connection.

No backups or logs are attached. Don’t send passwords, logs or private files. [Support and privacy](https://reslvd.com/support/)

## Support Easy Backup

**[Buy me a coffee, or two!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Thank you very much ♥

## License

GPL-2.0-or-later · [License text](../LICENSE.txt)

## Plugin Check reports the old folder name

If Plugin Check expects `reslvd-manual-backup`, select the current installation under **Tools → Plugin Check**. The correct path is `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`.

Deactivate the old version and install the latest plugin ZIP. Check it before removing the old plugin folder. **Keep your private backup folder.**

The name is **RESLVD Easy Backup** and the text domain is `reslvd-easy-backup`. The WordPress.org review team assigns the directory slug. Renaming the ZIP won’t change it.
