<?php
/**
 * Plugin Name: RESLVD Easy Backup
 * Plugin URI: https://reslvd.com/reslvd-easy-backup/
 * Description: FREE VERSION — Back up your WordPress files and database to a downloadable ZIP on your own server. No cloud account or external service required.
 * Version: 1.1.20
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: RESLVD.com
 * Author URI: https://reslvd.com
 * License: GPL-2.0-or-later
 * Text Domain: reslvd-easy-backup
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'RESLVD_EASY_BACKUP_VERSION', '1.1.20' );
define( 'RESLVD_EASY_BACKUP_DIR', plugin_dir_path( __FILE__ ) );
require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup-zip.php';
require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup.php';
RESLVD_Easy_Backup::init();
require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup-support.php';
RESLVD_Easy_Backup_Support::init();
