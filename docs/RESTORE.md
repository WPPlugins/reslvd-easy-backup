# RESLVD Easy Backup: Backup and Restore Guide

[Deutsch (Deutschland)](RESTORE.de_DE.md) · [Deutsch (Schweiz)](RESTORE.de_CH.md) · [Español (España)](RESTORE.es_ES.md) · [Español (México)](RESTORE.es_MX.md) · [Français](RESTORE.fr_FR.md) · [Bahasa Indonesia](RESTORE.id_ID.md) · [Italiano](RESTORE.it_IT.md) · [日本語](RESTORE.ja.md) · [Nederlands](RESTORE.nl_NL.md) · [Polski](RESTORE.pl_PL.md) · [Português (Brasil)](RESTORE.pt_BR.md) · [Русский](RESTORE.ru_RU.md) · [Türkçe](RESTORE.tr_TR.md) · [Tiếng Việt](RESTORE.vi.md)

Manual backups for **single WordPress installations**. No Bash, no `mysqldump`, no server cron job, no external sign-up and no cloud dependency.

## Installation

[See the backup workflow and screenshots](https://reslvd.com/reslvd-easy-backup/#tour-title)

1. In WordPress, open **Plugins → Add New → Upload Plugin** and choose `reslvd-easy-backup.2.0.1.zip`.
2. Activate the plugin and select **Easy Backup** near the top of the WordPress admin sidebar.
3. Review the suggested backup folder. It must be **outside the public web root** and writable by PHP. If WordPress cannot create the folder automatically, enter a suitable absolute server path and click **Save settings**.
4. Optionally choose whether only the WordPress table prefix or all tables in the database should be exported, and adjust the notification email address. By default, RESLVD Easy Backup uses your WordPress administrator email. Notifications can be turned off in Settings.
5. Click **Create backup**, keep the browser tab open and download the ZIP file when the backup is complete. If the connection drops, reopen the page and click **Resume**. If the server detects an interrupted write operation, the partial backup is discarded and a fresh start is required.

## What is included in the backup?

- `site/`: All regular files and empty folders **inside `ABSPATH`** (the WordPress installation directory).
- `database.sql.gz`: A SQL export of the tables with the WordPress table prefix by default, or optionally all base tables in the same database.
- `external-config/wp-config.php`: Included additionally when the WordPress configuration file lives one directory above `ABSPATH`.
- `manifest.json`: Basic metadata about the backup, such as site URL, creation time, WordPress version, table scope and file counts.

**Important:** Regular website files are stored without additional compression so the archive can be written in short resumable steps. The SQL dump is gzip-compressed and technically consists of multiple standard gzip members. To unpack the database export you can use a command such as `gzip -dc database.sql.gz > database.sql` on a system with gzip. External website files outside `ABSPATH` (except for a detected external `wp-config.php`) are not included.

## Manual restore

**Test on a staging or development environment first.** Version 2.0.1 does **not** include a restore button and has not been verified on production systems.

1. Extract the ZIP file locally and read `manifest.json`. Confirm that the archive belongs to the correct site and table scope.
2. Before making changes, create an additional backup of the target site and database.
3. Copy the contents of the `site/` folder back into the correct WordPress installation directory. If `wp-config.php` originally lived above that directory, copy `external-config/wp-config.php` back to its original location; **do not automatically move it into the web root**.
4. Fully decompress `database.sql.gz` with a gzip-compatible program. Import the SQL dump into the correct MySQL or MariaDB database using a suitable client. The SQL dump contains `DROP TABLE IF EXISTS` statements and **replaces the included tables**. Importing into a live site may irreversibly overwrite data.
5. Verify database credentials, table prefix and URLs. When restoring onto a different domain, perform a serialization-aware search and replace.

A WordPress database may change while the multi-step backup is running. The export is **not a transactional database snapshot**. For transaction-critical sites, prefer maintenance mode or a write stop plus an external consistent server backup.

## Requirements and limitations

- WordPress 6.4+ and PHP 7.4+.
- **64-bit PHP** is required because ZIP64 support is needed for larger backups.
- The PHP extension **zlib** must be available for gzip database exports.
- A writable local directory **outside the public web root** with enough free storage space is required. Actual file permissions and possible access through additional web server aliases depend on the hosting environment.
- **No symbolic links:** if a symlink is found inside the installation directory, the process stops instead of claiming success with an incomplete backup.
- Database views are not exported yet; existing views in the selected scope trigger a clear error.
- Very large database fields, huge tables, proxy limits, low PHP memory or very large directory listings may still prevent the backup despite the chunked design.
- ZIP CRC checksums are calculated while writing. The plugin does **not** perform an automated restore verification.
- No automatic backups, cloud storage, incremental backups, multisite backups or one-click restore in version 2.0.1.
- Administrative permissions (`manage_options`) are required to run, download and delete backups. WordPress nonces are used as well.
- The backup folder remains on the server after deactivation or uninstallation. **Do not delete backups unless you have your own external copy.**

## Technical notes

- The plugin stores temporary files and the job state only in the private backup folder. A completed backup is published only after the full archive has been written successfully. The one-backup retention rule is applied afterwards.
- Archive data is written in chunks. If the network connection is lost, resumable jobs can be continued. If the plugin detects an incomplete write operation, the partial backup is discarded.
- Disk usage is approximately the size of the uncompressed WordPress files **plus** the SQL backup and temporary archive data. Because file payloads are not compressed inside the ZIP archive, enough free space should be available.
- Success and error notifications use `wp_mail()`. Use the **Send test email** button to check whether WordPress accepts a message. A successful result does not guarantee inbox delivery; configure a reliable SMTP transport and check spam filtering if mail is missing.

## Private support

RESLVD provides support in English and German only.

Backups run locally without a support connection. To contact RESLVD over HTTPS, open **Easy Backup → Support**. Submitting a support form sends the site URL, a pseudonymous administrator ID and the request details to RESLVD. The plugin does not attach backups or logs. Never paste passwords or other secrets into a ticket.

Including system details is optional. Open **My tickets** to read replies and follow up, or email [hello@reslvd.com](mailto:hello@reslvd.com). See [Support and privacy](https://reslvd.com/support/).

## Support Easy Backup

**[Buy me a coffee, or two!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Thank you very much ♥

## License

GPL-2.0-or-later. See [LICENSE.txt](../LICENSE.txt).

## Plugin Check and plugin directory name

If Plugin Check expects `reslvd-manual-backup` while the text domain is `reslvd-easy-backup`, verify that you selected the new plugin under **Tools → Plugin Check**, not a legacy copy. The plugin must be located at `wp-content/plugins/reslvd-easy-backup/reslvd-easy-backup.php`. Deactivate the old plugin and install the current ZIP from **Plugins → Add New → Upload Plugin**. After confirming the new installation works, remove the inactive old plugin folder; never delete the private backup storage directory.

For WordPress.org submissions, the review team must assign the requested permalink `reslvd-easy-backup`. A ZIP cannot change the reserved permalink on WordPress.org. The plugin name and text domain remain **RESLVD Easy Backup** / `reslvd-easy-backup`.
