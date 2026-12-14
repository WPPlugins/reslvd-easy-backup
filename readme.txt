=== RESLVD Easy Backup ===
Contributors: reslvd
Donate link: https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF
Tags: backup, wordpress backup, database backup, manual backup, local backup
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.15
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

FREE VERSION — Back up your WordPress files and database to a downloadable ZIP on your own server. No cloud account or external service required.

== Description ==

**FREE VERSION** — Create manual backups of your WordPress files and database, stored locally and ready to download.

RESLVD Easy Backup creates an on-demand backup of your WordPress files and database directly from wp-admin. With a few clicks, it builds a downloadable ZIP archive containing your site files and a gzip-compressed SQL database backup.

Backups stay on your own server until you download or replace them. RESLVD Easy Backup does not require a cloud account, external backup service, cron job, shell access or command-line tools, and it does not transmit backup data or telemetry to third parties.

**[Buy me a coffee, or two!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Thank you very much ♥

= Manual WordPress backup in a few clicks =

* Create a manual backup of WordPress files and database from wp-admin.
* Store website files in a downloadable ZIP archive.
* Include a gzip-compressed SQL database dump (`database.sql.gz`).
* Configure the database table scope.
* Choose a secure writable local backup folder outside the public web root.
* Download the completed backup directly from WordPress.
* Receive optional backup status notifications by email.
* Run the backup in small admin requests without cron jobs or shell tools.
* Keep only the latest successfully completed backup to limit server storage use.

= Local backup without a cloud account =

RESLVD Easy Backup is designed for site owners and developers who want a straightforward local WordPress backup without connecting Dropbox, Google Drive, Amazon S3 or another third-party storage account. The completed backup can be downloaded to your computer or moved to your own off-site storage.

This makes it useful for creating a manual backup before WordPress core, plugin, theme or site changes, or whenever you want a downloadable copy of your files and database.

= Safe replacement of the previous backup =

Only the latest successfully completed backup is retained. The previous completed backup is removed only after a replacement has been created successfully, so a failed new backup does not intentionally delete the last completed one.

= Server-friendly processing =

The backup process is split across small admin requests instead of relying on a long-running shell command. RESLVD Easy Backup automatically detects the WordPress path, database and table prefix. Website files are stored in the ZIP archive without additional compression, while the SQL dump is gzip-compressed.

= Current limitations =

RESLVD Easy Backup currently focuses on manual backups. It does not include scheduled or automatic backups, one-click restore, cloud storage integration or WordPress multisite support. Symbolic links and database views inside the selected scope cause a clear error instead of silently creating an incomplete backup.

== Installation ==

1. Install and activate RESLVD Easy Backup.
2. Select **Easy Backup** near the top of the WordPress admin sidebar.
3. Review the local backup path outside the public web root and save the settings.
4. Click Create backup.
5. Download the completed ZIP and keep an additional copy away from the web server.

== FAQ ==

= What does RESLVD Easy Backup back up? =

It creates a file backup of your WordPress site and a database backup. The completed ZIP contains `site/`, `database.sql.gz` and `manifest.json`.

= Can I create a WordPress backup without cloud storage? =

Yes. RESLVD Easy Backup creates the backup locally on your server and does not require a cloud account or external backup service. You can download the completed ZIP and store it wherever you choose.

= Is this a manual backup plugin? =

Yes. Select **Easy Backup** in the WordPress admin sidebar and click **Create backup**. Scheduled or automatic backups are not included in the current version.

= Can I download the backup to my computer? =

Yes. After a backup completes successfully, the ZIP archive can be downloaded from the WordPress administration area. Keeping an additional copy off the web server is recommended.

= Where are local backups stored? =

You configure a secure writable backup folder outside the public web root. The plugin requires this location so completed backup archives are not intentionally stored in a publicly accessible web directory.

= Does it back up both files and the database? =

Yes. WordPress files are stored in the ZIP archive and the database is exported as a gzip-compressed SQL dump. The database table scope can be configured.

= Does it run on every server? =

It requires PHP 7.4 or newer, 64-bit PHP, zlib and a secure writable folder outside the public web root. Many shared hosting environments provide these requirements, but compatibility depends on the server configuration.

= Does it require SSH, cron or command-line tools? =

No. The backup runs through small WordPress admin requests and does not require shell access, a cron job or external server tools.

= How do I restore a backup? =

The ZIP file contains `site/`, `database.sql.gz` and `manifest.json`. A step-by-step manual restore guide is included in `docs/RESTORE.md` inside the plugin folder. Test restores in a staging environment first.

= Does it send data anywhere? =

Backups stay on your server and the plugin sends no telemetry. If you enable notifications, WordPress sends status emails through your site's email service. A successful test email does not guarantee inbox delivery. Submitting a private support form sends the request to RESLVD. See External services below for details.

== Privacy ==

RESLVD Easy Backup processes website files and database contents locally on your server. It does not send backups, usage data or telemetry to third-party services. If email notifications are enabled, WordPress sends an email containing your site address and backup status to the address you configure using your site's own mail transport. Backups can contain personal data and credentials; protect and store them accordingly.

The optional review link opens WordPress.org in a new tab. The plugin does not track clicks or send backup details to WordPress.org.

The optional donation link opens PayPal in your browser. The plugin does not load PayPal scripts or share backup details with PayPal.

== External services ==

Private support is optional and requires HTTPS. In Easy Backup → Support, submitting a form connects to [RESLVD support](https://reslvd.com/support/). RESLVD receives the site URL, a pseudonymous administrator identifier and the submitted ticket data, then verifies the request over HTTPS using admin-ajax.php. You can choose to include the plugin, WordPress and PHP versions and zlib availability. No backup or log is attached. Return to My tickets for replies. [Public support on WordPress.org](https://wordpress.org/support/plugin/reslvd-easy-backup/) is also available.

If you separately opt in to AI assistance for a ticket, RESLVD may send filtered messages, including future replies, and any selected system details to the OpenAI API to draft a response for human review. [OpenAI privacy](https://openai.com/policies/privacy-policy/) · [OpenAI terms](https://openai.com/policies/terms-of-use/) · [RESLVD support terms and privacy](https://reslvd.com/support/).

== Changelog ==

= 1.1.15 =
* Added optional private support tickets for administrators under Easy Backup → Support.
* Included the full GPLv2 text and clarified how to identify official releases. The license remains GPL-2.0-or-later.

= 1.1.14 =
* The WordPress.org review link now stays near the top of the Easy Backup page, even if you previously dismissed the invitation. Backup downloads and status messages appear above it.

= 1.1.13 =
* Added an optional invitation to review Easy Backup on WordPress.org. Each administrator can hide it permanently on the backup page.

= 1.1.12 =
* Added a prominent FREE VERSION label to the Easy Backup heading and plugin descriptions.

= 1.1.11 =
* Moved Easy Backup to the top of the WordPress admin sidebar with quick links to backups, settings and the optional donation section.
* Updated the plugin shortcut, email instructions and restore guide. Existing bookmarks to the Tools page still work.

= 1.1.10 =
* Updated the optional PayPal invitation and added a coffee icon.

= 1.1.9 =
* Added optional PayPal donation links to the backup page and the Installed Plugins list. All backup features remain free.

= 1.1.8 =
* Updated the plugin icon, banners and WordPress admin page with the new RESLVD design.
* Improved the layout on small screens and made action icons consistent before and after a backup.

= 1.1.7 =
* Fixed database exports omitting values from columns with expression defaults (DEFAULT_GENERATED), including original timestamps.
* Continue excluding virtual and stored generated columns from INSERT statements.
* Updated WordPress compatibility metadata to 7.2 and synchronized displayed plugin versions.

= 1.1.6 =
* Improved WordPress.org description, search metadata and FAQ wording.
* Clarified manual file backup, database backup, local storage and no-cloud workflow.

= 1.1.5 =
* Updated documentation and plugin information.

= 1.1.4 =
* Renamed to RESLVD Easy Backup with a matching slug and text domain.
* Added an administrator warning for installations using an outdated plugin folder.
* Documented the distinction between the installed directory, text domain and WordPress.org reserved slug.
* Existing settings and backups remain readable.
* Original RESLVD logo links to https://reslvd.com.

= 1.1 =
* Added an Open RESLVD Easy Backup shortcut to Plugins > Installed Plugins.
* Replaced download GET URLs with authenticated POST forms, avoiding HTML-encoded query strings and reusing the nonce validated for the backup action.
* Retained the one-completed-backup policy and the prominent ZIP download button.
* Improved WordPress.org submission metadata and documentation.

= 0.1.2 =
* Initial public test release: manual file and database backup, ZIP64, protected storage, single-backup retention, email notifications and test email.
