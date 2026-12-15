<?php
/**
 * Plugin Name: RESLVD Easy Backup
 * Plugin URI: https://reslvd.com/reslvd-easy-backup/
 * Description: FREE VERSION — Now in 13 languages. Back up your WordPress files and database to one downloadable ZIP on your server. No cloud account needed.
 * Version: 2.0.1
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: RESLVD.com
 * Author URI: https://reslvd.com
 * License: GPL-2.0-or-later
 * Text Domain: reslvd-easy-backup
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'RESLVD_EASY_BACKUP_VERSION', '2.0.1' );
define( 'RESLVD_EASY_BACKUP_DIR', plugin_dir_path( __FILE__ ) );

// WordPress 6.7+ registers the bundled path from the plugin header.
if ( version_compare( $GLOBALS['wp_version'], '6.7', '<' ) ) {
    add_action( 'init', static function () {
        load_plugin_textdomain( 'reslvd-easy-backup', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    } );
}

require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup-zip.php';
require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup.php';
RESLVD_Easy_Backup::init();
require_once RESLVD_EASY_BACKUP_DIR . 'includes/class-reslvd-easy-backup-support.php';
RESLVD_Easy_Backup_Support::init();
