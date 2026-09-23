<?php
/**
 * Plugin Name: RESLVD Easy Backup
 * Description: Simple manual backups for WordPress files and the database. No cloud account and no external server tools required.
 * Version: 1.1.5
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

define( 'RESLVD_EASY_BACKUP_VERSION', '1.1.5' );
define( 'RESLVD_EASY_BACKUP_DIR', plugin_dir_path( __FILE__ ) );
require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup-zip.php';
require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup.php';
RESLVD_Easy_Backup::init();
