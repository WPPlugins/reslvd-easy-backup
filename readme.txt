=== RESLVD Easy Backup ===
Contributors: reslvd
Donate link: https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF
Tags: backup, wordpress backup, database backup, manual backup, local backup
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.1.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

FREE VERSION — Save WordPress files and your database in one ZIP on your computer or server. Automatic folder selection. Available in 13 languages.

== Description ==

= Check before a backup =

Use **Check saved backup setup** to check PHP requirements and the database table selection saved in Settings, without creating a backup. Save any changed settings before checking. This check does not read all files or table contents, measure the required disk space, inspect an existing archive or test a restore.

Both server backups and direct downloads also check their actual database selection before copying files. The selection is checked again when the SQL export starts. A passing setup check does not guarantee that the later backup or restore will succeed.

Open **Manual restore with a guide** beside the backup actions for the bundled guide in your WordPress user language. It opens in a new tab, so an ongoing backup can continue.

= Back up WordPress directly to your computer =

Open **Easy Backup → Save ZIP to computer** before an update. Your browser receives the files and database directly, even on shared hosting with restricted server paths. Keep the tab open and store the unencrypted ZIP securely.

Prefer to keep a copy on the server? Easy Backup finds a protected folder outside the public web root. You can also choose your own path in Settings. Click **Create backup**, then **Download ZIP**. The latest completed backup stays available until the next one finishes successfully.

= Easy Backup in your language =

Follow progress, read email updates and restore your site with step-by-step guides in 13 languages.

English · Deutsch (Deutschland, Schweiz) · Español (España, México) · Français · Bahasa Indonesia · Italiano · 日本語 · Nederlands · Polski · Português (Brasil) · Русский · Türkçe · Tiếng Việt

**Help translate RESLVD Easy Backup.** [Choose a language you speak fluently](https://translate.wordpress.org/projects/wp-plugins/reslvd-easy-backup/stable-readme/) and start with the short description. Spotted an awkward phrase in the plugin? [Suggest a correction in the support forum](https://wordpress.org/support/plugin/reslvd-easy-backup/) and include your WordPress language setting.

[Watch the 20-second tour and view screenshots](https://reslvd.com/reslvd-easy-backup/#tour-title)

**[Buy me a coffee, or two!](https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF)** Thank you very much ♥

= What you can back up with Free =

* Start a file and database backup from your dashboard.
* Save your site files in a ZIP.
* Find the compressed SQL export in `database.sql.gz`.
* Back up tables with the WordPress prefix or all tables in the database.
* Choose automatic storage or a custom folder outside the web root.
* Download the ZIP directly or keep the latest completed backup on the server.
* Receive optional email updates about server backups.

= How direct downloads work =

Over HTTPS, a compatible browser writes the ZIP directly to a file you select. Other modern browsers can buffer up to 256 MiB in memory using AES-GCM with a temporary key. The final ZIP is unencrypted. Protect it as carefully as your site credentials.

= What goes into a backup? =

Easy Backup detects the WordPress installation, database and table prefix. It saves regular files, folders and a gzip-compressed SQL export of the selected base tables. Choose a quiet time and test recovery on a separate installation.

= Compare Easy Backup Pro =

[Easy Backup Pro](https://reslvd.com/reslvd-easy-backup-pro/) adds scheduled and incremental backups, up to 90 local restore points and encrypted copies on NAS, SFTP, WebDAV or S3-compatible storage. With Pro backups, test a restore, recover individual files or prepare a copy for another domain. Pro is a separate plugin and does not import Free backup ZIPs.

== Installation ==

1. Install and activate RESLVD Easy Backup.
2. Open **Easy Backup** in the WordPress sidebar.
3. Select **Save ZIP to computer** or **Create backup** for server storage.
4. Keep this tab open until the backup finishes.
5. Open the saved ZIP and check the site and date in the manifest.

== Screenshots ==

1. Start a backup and download the latest ZIP.
2. Easy Backup prepares the database export.
3. Choose a backup folder and database tables, then set up optional email notifications.
4. Check the date and size of your latest backup and download it on your phone.
5. The backup screen in Japanese, one of 13 languages.

== FAQ ==

= How do I switch languages? =

Select an installed language under Users → Profile → Language and save your profile. RESLVD Easy Backup follows your choice. Your site’s public language stays the same.

= What does RESLVD Easy Backup back up? =

Your ZIP contains the site files in `site/`, selected tables in `database.sql.gz` and backup details in `manifest.json`.

= When can I start a backup? =

Start one from your dashboard whenever you like. Save each downloaded ZIP separately to keep several copies.

= Where is my backup stored? =

Choose a direct download to your computer or a protected server folder. For server storage the plugin checks for a writable folder outside the web root. To specify a path yourself, turn off automatic selection in Settings.

= Does the ZIP include files and the database? =

Yes. The ZIP contains WordPress files and a gzip-compressed SQL export. Choose tables with the WordPress prefix or all tables in the database.

= What does my server need? =

Use single-site WordPress 6.4+, 64-bit PHP 7.4+ and zlib. For direct downloads use HTTPS and an administrator account that can install plugins. For server backups provide a writable, protected folder outside the web root.

= How do I restore my site? =

Check `manifest.json`. Copy the files from `site/` and import the decompressed SQL from `database.sql.gz`. This replaces tables with matching names. Test the steps in `docs/RESTORE.md` on a separate installation first.

= What data leaves my site? =

You control the server copy and direct downloads. The plugin sends no telemetry. Your site sends any optional emails. A successful test send doesn’t guarantee delivery. For private tickets, see the data shared with RESLVD under “External services”.

== Privacy ==

RESLVD Easy Backup processes files and database content locally. It sends no backups, usage data or telemetry to third parties. If enabled, notifications include your site URL and backup status and use your site’s email service. Protect your ZIP. It may contain personal data and credentials.

Tour and product links open the Easy Backup site in a new tab. “Copy product link” copies only the public product URL, without site or backup details.

“Leave a review” opens WordPress.org in a new tab. The plugin doesn’t track clicks or send backup details to WordPress.org.

The donation link opens PayPal. The plugin loads no PayPal scripts and sends no backup data to PayPal.

The Free and Pro comparison runs locally. Your browser remembers if you hide it for your account. “Explore Pro” links to the Pro product page.

== External services ==

Private tickets require HTTPS. Submitting a form in Easy Backup → Support sends your site URL, a pseudonymous account ID and ticket details to [RESLVD support](https://reslvd.com/support/). RESLVD verifies the request via admin-ajax.php on your site. Plugin, WordPress and PHP versions and zlib status are optional. No backups or logs are attached. See replies under “My tickets” or use the [public WordPress.org forum](https://wordpress.org/support/plugin/reslvd-easy-backup/).

Support is available in English and German only.

Email hello@reslvd.com. [RESLVD support and privacy](https://reslvd.com/support/)

== Upgrade Notice ==

= 2.1.0 =
Save your ZIP directly to your computer or let Easy Backup choose a protected server folder. Existing server paths stay in place.

= 2.0.1 =
Version 2.0.1 brings backup messages, emails and guides in 13 languages. Your settings stay the same.

== Changelog ==

= 2.1.4 =
* Corrected the Pro comparison and plugin directory description: Pro does not import Free backup ZIPs. Free backup and manual recovery behavior are unchanged.

= 2.1.3 =
* Added a read-only setup check for PHP requirements and the saved database table selection.
* Reject unsupported views, empty table selections and table-list errors before copying files, for both server backups and direct downloads; recheck when the database export starts.
* Added a direct link to the bundled manual restore guide in the administrator's language.
* Added English and German setup-check messages. Existing translations and guides remain available; new messages fall back to English in other languages.
* Handle missing HTTP request-method metadata without PHP warnings; unsupported export and support requests remain rejected.

= 2.1.2 =
* Clarified server storage, direct downloads and manual restores in all 13 languages.
* Both ZIP downloads and server backups now include the same restore warning in `manifest.json`.

= 2.1.1 =
* After a backup, the optional review link appears below the result. The download stays first.

= 2.1.0 =
* Save a ZIP directly to your computer, including on shared hosting.
* Choose automatic folder detection or a custom server path.
* Updated the dashboard, comparison and restore guides in all 13 languages.

= 2.0.1 =
* Translated backup messages, emails, support forms and restore guides for 14 WordPress locales.
* Database exports now omit the running job flag, so you can start a new backup right after a restore.

= 1.1.21 =
* The PayPal coffee invitation appears under “Latest backup”. Its animation respects reduced motion settings.
* Added a coffee icon to the Easy Backup menu and Installed Plugins.

= 1.1.20 =
* The Easy Backup review invitation appears below status and downloads. The star animation respects reduced motion settings.
* The Pro comparison shows the gold icon, schedules, restore points and encrypted copies.

= 1.1.19 =
* Aligned the arrow with the drive and reduced the FREE label to keep the animation visible.

= 1.1.18 =
* Access the 20-second tour and screenshots from Easy Backup and Installed Plugins.
* Copy the public plugin link from the dashboard.

= 1.1.17 =
* Compare Free and Pro under Easy Backup → Explore Pro. You can hide the suggestion.
* Review and donation links appear below backup history.

= 1.1.16 =
* Shorter ticket form, optional system details and a direct email link.

= 1.1.15 =
* Administrators can open private tickets under Easy Backup → Support.
* Added the full GPLv2 text and notes on identifying official releases. The license remains GPL-2.0-or-later.

= 1.1.14 =
* The Easy Backup review link stays below downloads and status, even if previously dismissed.

= 1.1.13 =
* Administrators can permanently hide the invitation to review Easy Backup on WordPress.org.

= 1.1.12 =
* The Easy Backup heading and plugin descriptions now show FREE VERSION.

= 1.1.11 =
* Easy Backup appears near the top of the sidebar with links to backups, settings and donations.
* Updated the plugin shortcut, email instructions and restore guide. Old Tools bookmarks still work.

= 1.1.10 =
* Updated the PayPal invitation and added a coffee icon.

= 1.1.9 =
* Optional PayPal donations on the backup and Installed Plugins screens. Backup features remain free.

= 1.1.8 =
* Updated the plugin icon, banners and dashboard with the RESLVD design.
* Improved the mobile layout and made action icons consistent.

= 1.1.7 =
* Exports now include DEFAULT_GENERATED columns, preserving original timestamps.
* INSERT statements skip virtual and stored generated columns.
* Updated WordPress 7.2 compatibility details and aligned version displays.

= 1.1.6 =
* Revised the WordPress.org description, search metadata and FAQs.
* Clarified manual file and database backups without cloud storage.

= 1.1.5 =
* Updated the guide and plugin information.

= 1.1.4 =
* Renamed the plugin to RESLVD Easy Backup with a matching slug and text domain.
* Added an admin notice for outdated plugin folder names.
* Explained how the plugin folder, text domain and WordPress.org slug differ.
* Existing settings and backups remain readable.
* The RESLVD logo links to https://reslvd.com.

= 1.1 =
* Added “Open RESLVD Easy Backup” to Plugins > Installed Plugins.
* Downloads use authenticated POST forms and the verified backup nonce. Removed HTML-encoded URL parameters.
* Kept one completed backup and a prominent ZIP download button.
* Improved the WordPress.org submission details and documentation.

= 0.1.2 =
* First public test release with manual file and database backups, ZIP64, private storage for one backup, email notifications and a test email.
