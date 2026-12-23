<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/trait-reslvd-easy-backup-portable.php';

final class RESLVD_Easy_Backup {
    use RESLVD_Easy_Backup_Portable;
    const SETTINGS = 'reslvd_easy_backup_settings';
    const ACTIVE   = 'reslvd_easy_backup_active';
    const NONCE    = 'reslvd_easy_backup_admin';
    const PAGE     = 'reslvd-easy-backup';
    const ADMIN_PAGE = 'admin.php?page=' . self::PAGE;
    const PRODUCT_URL = 'https://reslvd.com/reslvd-easy-backup/';
    const TOUR_URL = self::PRODUCT_URL . '#tour-title';
    const DONATE_URL = 'https://www.paypal.com/donate/?business=reslvd%40proton.me&item_name=RESLVD%20Easy%20Backup&currency_code=CHF';

    private static $page_hook;

    public static function init() {
        // Allow an interrupted backup from the previous branded release to be resumed.
        if ( false === get_option( self::ACTIVE, false ) ) {
            $previous_active = get_option( 'easybackup_reslvd_active', '' );
            if ( is_string( $previous_active ) && preg_match( '/^[0-9]{8}-[0-9]{6}-[a-f0-9]{12}$/D', $previous_active ) ) {
                update_option( self::ACTIVE, $previous_active, false );
                delete_option( 'easybackup_reslvd_active' );
            }
        }
        add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
        add_action( 'admin_notices', array( __CLASS__, 'installation_slug_notice' ) );
        add_filter( 'plugin_action_links_' . plugin_basename( RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ), array( __CLASS__, 'plugin_action_links' ) );
        add_filter( 'plugin_row_meta', array( __CLASS__, 'plugin_row_meta' ), 10, 2 );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
        add_filter( 'reb_local_import_zip', array( __CLASS__, 'latest_for_pro' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_portable', array( __CLASS__, 'portable_download' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_save', array( __CLASS__, 'ajax_save' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_preflight', array( __CLASS__, 'ajax_preflight' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_start', array( __CLASS__, 'ajax_start' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_step', array( __CLASS__, 'ajax_step' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_cancel', array( __CLASS__, 'ajax_cancel' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_delete', array( __CLASS__, 'ajax_delete' ) );
        add_action( 'wp_ajax_reslvd_easy_backup_test_email', array( __CLASS__, 'ajax_test_email' ) );
        add_action( 'admin_post_reslvd_easy_backup_download', array( __CLASS__, 'download' ) );
    }

    public static function menu() {
        // WordPress recolours the SVG fill for the active admin colour scheme.
        $icon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"><path fill="#a7aaad" d="M4.1 5.9A10 10 0 1 1 2.3 14.5l2.3-.6a7.6 7.6 0 1 0 1.4-6.5L9 10H1V3.2zM7 12.6l1.7-1.7 2.3 2.3 4.6-4.7 1.7 1.7-6.3 6.4z"/></svg>';
        self::$page_hook = add_menu_page(
            'RESLVD Easy Backup',
            'Easy Backup',
            'manage_options',
            self::PAGE,
            array( __CLASS__, 'page' ),
            'data:image/svg+xml;base64,' . base64_encode( $icon ),
            3
        );
        add_action( 'load-' . self::$page_hook, array( __CLASS__, 'redirect_legacy_page' ) );

        // Keep section shortcuts on the same page during a running backup.
        add_submenu_page( self::PAGE, 'RESLVD Easy Backup', esc_html__( 'Backups', 'reslvd-easy-backup' ), 'manage_options', self::PAGE );
        add_submenu_page( self::PAGE, 'RESLVD Easy Backup', esc_html__( 'Settings', 'reslvd-easy-backup' ), 'manage_options', self::ADMIN_PAGE . '#rb-settings-panel' );
        if ( self::show_pro_comparison() ) {
            add_submenu_page( self::PAGE, 'RESLVD Easy Backup', self::pro_badge() . esc_html__( 'Explore Pro', 'reslvd-easy-backup' ), 'manage_options', self::ADMIN_PAGE . '#rb-pro' );
        }
        add_submenu_page( self::PAGE, 'RESLVD Easy Backup', self::coffee_badge() . esc_html__( 'Buy me a coffee', 'reslvd-easy-backup' ), 'manage_options', self::ADMIN_PAGE . '#rb-support' );
    }

    private static function coffee_badge() {
        $icon_url = plugins_url( 'assets/coffee.svg', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' );
        return '<img src="' . esc_url( $icon_url ) . '" alt="" width="24" height="20" loading="lazy" style="vertical-align:middle;margin-inline-end:4px;" />';
    }

    private static function pro_badge() {
        $icon_url = plugins_url( 'assets/pro-icon.png', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' );
        return '<img src="' . esc_url( $icon_url ) . '" alt="" width="22" height="22" loading="lazy" style="vertical-align:middle;border-radius:3px;margin-inline-end:5px;" />';
    }

    private static function show_pro_comparison() {
        return ! defined( 'REB_PRO_VERSION' );
    }

    /** Link to the bundled guide in the administrator's language. */
    private static function restore_guide_url() {
        $locale_parts = explode( '_', determine_locale() );
        $locale = implode( '_', array_slice( $locale_parts, 0, 2 ) );
        $guides = array(
            'de' => 'de_DE',
            'es' => 'es_ES',
            'fr' => 'fr_FR',
            'id' => 'id_ID',
            'it' => 'it_IT',
            'ja' => 'ja',
            'nl' => 'nl_NL',
            'pl' => 'pl_PL',
            'pt' => 'pt_BR',
            'ru' => 'ru_RU',
            'tr' => 'tr_TR',
            'vi' => 'vi',
        );
        if ( ! in_array( $locale, array( 'de_CH', 'es_MX' ), true ) ) {
            $locale = isset( $guides[ $locale_parts[0] ] ) ? $guides[ $locale_parts[0] ] : '';
        }
        $guide = 'docs/RESTORE' . ( $locale ? '.' . $locale : '' ) . '.md';
        return plugins_url( $guide, RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' );
    }

    /** Keep bookmarks to the former Tools page working without a second menu entry. */
    public static function redirect_legacy_page() {
        global $pagenow;
        if ( 'tools.php' === $pagenow && current_user_can( 'manage_options' ) ) {
            wp_safe_redirect( admin_url( self::ADMIN_PAGE ) );
            exit;
        }
    }

    /**
     * The installed directory determines the slug used by Plugin Check.
     * Warn administrators if the package has been installed under an old name.
     */
    public static function installation_slug_notice() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $installed_slug = basename( rtrim( RESLVD_EASY_BACKUP_DIR, '/\\' ) );
        if ( 'reslvd-easy-backup' === $installed_slug ) {
            return;
        }
        ?>
        <div class="notice notice-error">
            <p>
                <?php esc_html_e( 'RESLVD Easy Backup is in an outdated folder. The folder name must be', 'reslvd-easy-backup' ); ?>
                <code>reslvd-easy-backup</code>.
                <?php esc_html_e( 'Deactivate the old version, install the latest plugin ZIP and run Plugin Check. Keep your private backup folder.', 'reslvd-easy-backup' ); ?>
            </p>
        </div>
        <?php
    }

    /** A shortcut under Plugins > Installed Plugins. */
    public static function plugin_action_links( $links ) {
        if ( current_user_can( 'manage_options' ) ) {
            if ( self::show_pro_comparison() ) {
                array_unshift( $links, '<a style="display:inline-flex;align-items:center;max-width:100%;vertical-align:middle;" href="' . esc_url( admin_url( self::ADMIN_PAGE . '#rb-pro' ) ) . '">' . self::pro_badge() . '<strong>' . esc_html__( 'Compare with Pro', 'reslvd-easy-backup' ) . '</strong></a>' );
            }
            array_unshift( $links, '<a href="' . esc_url( admin_url( self::ADMIN_PAGE ) ) . '">' . esc_html__( 'Open RESLVD Easy Backup', 'reslvd-easy-backup' ) . '</a>' );
        }
        return $links;
    }

    /** Keep the website and donation links on this plugin's row only. */
    public static function plugin_row_meta( $links, $plugin_file ) {
        if ( plugin_basename( RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ) !== $plugin_file ) {
            return $links;
        }
        $logo_url = plugins_url( 'assets/reslvd-logo.svg', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' );
        $links[] = '<a class="reslvd-easy-backup-brand-meta" href="' . esc_url( self::TOUR_URL ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr__( 'Easy Backup in 20 seconds (opens in a new tab)', 'reslvd-easy-backup' ) . '">' .
            '<img src="' . esc_url( $logo_url ) . '" alt="RESLVD" width="91" height="14" loading="lazy" style="width:91px;height:auto;vertical-align:middle;margin-right:6px;" />' .
            esc_html__( '20-second tour', 'reslvd-easy-backup' ) . '</a>';
        if ( current_user_can( 'manage_options' ) ) {
            $links[] = '<a href="' . esc_url( self::DONATE_URL ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr__( 'Donate via PayPal', 'reslvd-easy-backup' ) . '" ' .
                'style="display:inline-flex;align-items:center;max-width:100%;vertical-align:middle;padding:3px 9px 3px 5px;box-sizing:border-box;background:#fff2ec;border:1px solid #ffcfc4;border-radius:9px;color:#541aba;">' .
                self::coffee_badge() . '<span style="text-wrap:balance;"><strong>' .
                esc_html__( 'Buy me a coffee, or two!', 'reslvd-easy-backup' ) . '</strong> ' .
                esc_html__( 'Thank you very much', 'reslvd-easy-backup' ) . '&nbsp;<span aria-hidden="true" style="color:#cf375e;">&#9829;</span></span>' .
                '<span class="screen-reader-text">' . esc_html__( 'Donate via PayPal (opens in a new tab)', 'reslvd-easy-backup' ) . '</span></a>';
        }
        return $links;
    }

    public static function enqueue( $hook ) {
        if ( ! self::$page_hook || self::$page_hook !== $hook ) {
            return;
        }
        wp_enqueue_style( 'reslvd-easy-backup-admin', plugins_url( 'assets/admin.css', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ), array(), RESLVD_EASY_BACKUP_VERSION );
        wp_enqueue_script( 'reslvd-easy-backup-admin', plugins_url( 'assets/admin.js', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ), array(), RESLVD_EASY_BACKUP_VERSION, true );
        wp_localize_script( 'reslvd-easy-backup-admin', 'RESLVD_EASY_BACKUP', array(
            'ajax'   => admin_url( 'admin-ajax.php' ),
            'download' => admin_url( 'admin-post.php' ),
            'nonce'  => wp_create_nonce( self::NONCE ),
            'active' => (string) get_option( self::ACTIVE, '' ),
            'strings' => array(
                'secure' => __('Use HTTPS and a current browser for direct downloads.', 'reslvd-easy-backup'),
                'limit' => __('This browser can buffer up to 256 MiB. Use a browser with direct file access for larger backups.', 'reslvd-easy-backup'),
                'stopped' => __('Export stopped. Check access, available space and the selected files.', 'reslvd-easy-backup'),
                'finished' => __('ZIP ready. Check the saved file on your computer.', 'reslvd-easy-backup'),
                'backupZip' => __( 'Download backup', 'reslvd-easy-backup' ),
                'downloadZip' => __( 'Download ZIP', 'reslvd-easy-backup' ),
                'readyFallback' => __( 'Your backup is ready. Find the download under “Latest backup”.', 'reslvd-easy-backup' ),
                'ready' => __( 'Your backup is ready', 'reslvd-easy-backup' ),
                'keepCopy' => __( 'Keep the ZIP somewhere safe off this server.', 'reslvd-easy-backup' ),
                'failed' => __( 'Request failed. Reload the page and try again.', 'reslvd-easy-backup' ),
                'empty' => __( 'Your first backup will appear here when it’s ready.', 'reslvd-easy-backup' ),
                'deleteBackup' => __( 'Delete', 'reslvd-easy-backup' ),
                'network' => __( 'Couldn’t read the server’s response. Reload the page and select “Resume” if a backup is in progress.', 'reslvd-easy-backup' ),
                'confirmCancel' => __( 'Cancel this backup? You’ll lose your progress. Your last completed backup will stay on the server.', 'reslvd-easy-backup' ),
                'confirmDelete' => __( 'Permanently delete this backup from the server? Downloaded copies won’t be affected.', 'reslvd-easy-backup' ),
                'checkingSetup' => __( 'Checking PHP and the saved table selection…', 'reslvd-easy-backup' ),
            ),
        ) );
    }

    private static function authorize_ajax() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'You don’t have permission to do that.', 'reslvd-easy-backup' ) ), 403 );
        }
        if ( ! check_ajax_referer( self::NONCE, 'nonce', false ) ) {
            wp_send_json_error( array( 'message' => __( 'Security check failed. Reload the page.', 'reslvd-easy-backup' ) ), 403 );
        }
    }

    private static function ensure_compatible() {
        if ( is_multisite() ) {
            throw new RuntimeException( __( 'Use Easy Backup on a single WordPress site.', 'reslvd-easy-backup' ) );
        }
        if ( PHP_INT_SIZE < 8 ) {
            throw new RuntimeException( __( 'Backups require 64-bit PHP.', 'reslvd-easy-backup' ) );
        }
        if ( ! function_exists( 'gzencode' ) ) {
            throw new RuntimeException( __( 'Database exports require the PHP zlib extension with gzencode().', 'reslvd-easy-backup' ) );
        }
    }

    private static function root() {
        $path = realpath( ABSPATH );
        if ( false === $path || ! is_dir( $path ) ) {
            throw new RuntimeException( __( 'WordPress folder not found.', 'reslvd-easy-backup' ) );
        }
        return rtrim( $path, '/\\' );
    }

    private static function clean_path( $path ) {
        return rtrim( str_replace( '\\', '/', $path ), '/' );
    }

    private static function inside( $path, $parent ) {
        $path = self::clean_path( $path );
        $parent = self::clean_path( $parent );
        if ( DIRECTORY_SEPARATOR === '\\' ) {
            $path = strtolower( $path );
            $parent = strtolower( $parent );
        }
        return $path === $parent || 0 === strpos( $path, $parent . '/' );
    }

    private static function owner_token() {
        return hash( 'sha256', home_url( '/' ) . wp_salt( 'auth' ) );
    }

    // Prefer a durable folder belonging to this site. Never move a saved
    // catalogue or use the public uploads folder as an implicit fallback.
    private static function storage_candidates() {
        $root = self::root();
        $doc = ! empty( $_SERVER['DOCUMENT_ROOT'] ) ? @realpath( wp_unslash( $_SERVER['DOCUMENT_ROOT'] ) ) : false;
        if ( ! $doc ) {
            return array();
        }
        $base = $doc && self::inside( $root, $doc ) ? dirname( $doc ) : dirname( $root );
        $name = 'easybackup-backups-' . substr( self::owner_token(), 0, 12 );
        $parents = array( $base, $base . '/private', $base . '/backups' );
        if ( defined( 'RESLVD_BACKUP_PARENT' ) && is_string( RESLVD_BACKUP_PARENT ) ) {
            array_unshift( $parents, RESLVD_BACKUP_PARENT );
        }
        $home = getenv( 'HOME' );
        if ( $home && $home !== $base && self::inside( $root, $home ) ) {
            $parents[] = $home . '/private';
            $parents[] = $home . '/backups';
            $parents[] = $home;
        }
        $paths = array();
        foreach ( $parents as $parent ) {
            if ( ! $parent || $parent === dirname( $parent ) || @is_link( $parent ) ) {
                continue;
            }
            $real = @realpath( $parent );
            if ( ! $real || ! @is_dir( $real ) || self::inside( $real, $root ) || ( $doc && self::inside( $real, $doc ) ) ) {
                continue;
            }
            $path = $real . DIRECTORY_SEPARATOR . $name;
            if ( @is_link( $path ) || ! @is_writable( @is_dir( $path ) ? $path : $real ) ) {
                continue;
            }
            $paths[] = $path;
        }
        // Resolve the previously used automatic path first when possible.
        $owned = array();
        foreach ( $paths as $path ) {
            $marker = $path . '/.easybackup-owner';
            if ( ! @is_link( $marker ) && @is_file( $marker ) && trim( (string) @file_get_contents( $marker ) ) === self::owner_token() ) {
                $owned[] = $path;
            }
        }
        return array_unique( array_merge( $owned, $paths ) );
    }

    private static function default_path() {
        $paths = self::storage_candidates();
        return $paths ? reset( $paths ) : '';
    }

    private static function automatic_storage() {
        $last = null;
        foreach ( self::storage_candidates() as $path ) {
            try {
                $path = self::secure_storage( $path, true );
                $probe = $path . '/.probe-' . bin2hex( random_bytes( 12 ) );
                $fp = @fopen( $probe, 'xb' );
                if ( ! $fp ) {
                    continue;
                }
                $ready = @fwrite( $fp, '1' ) === 1 && @fflush( $fp );
                fclose( $fp );
                if ( ! @unlink( $probe ) || ! $ready ) {
                    continue;
                }
                self::check_free_space( $path, 0 );
                return $path;
            } catch ( Throwable $e ) {
                $last = $e;
            }
        }
        throw new RuntimeException( __('Save a ZIP to your computer or choose a server folder in settings.', 'reslvd-easy-backup'), 0, $last );
    }

    private static function settings( $persist_migration = true ) {
        // Import settings from the previous standalone plugin without deleting its backups.
        $settings = get_option( self::SETTINGS, null );
        if ( null === $settings ) {
            // Keep the previous plugin settings and private backup folder intact.
            $settings = get_option( 'easybackup_reslvd_settings', null );
            if ( ! is_array( $settings ) || empty( $settings ) ) {
                $settings = get_option( 'easybackup_settings', array() );
            }
            if ( $persist_migration && is_array( $settings ) && ! empty( $settings ) ) {
                update_option( self::SETTINGS, $settings, false );
            }
        }
        if ( ! is_array( $settings ) ) {
            $settings = array();
        }
        $settings = wp_parse_args( $settings, array(
            'path'   => isset( $settings['path'] ) ? $settings['path'] : self::default_path(),
            'keep'   => 1,
            'scope'  => 'prefix',
            'email'  => get_option( 'admin_email', '' ),
            'notify' => true,
        ) );
        $settings['keep'] = 1;
        if ( empty( $settings['email'] ) ) {
            $settings['email'] = get_option( 'admin_email', '' );
        }
        return $settings;
    }

    private static function secure_storage( $requested, $create = false ) {
        $requested = rtrim( trim( (string) $requested ), '/\\' );
        if ( '' === $requested || strpos( $requested, '://' ) !== false || strpos( $requested, "\0" ) !== false || ! preg_match( '~^(?:/|[A-Za-z]:[\\\\/])~', $requested ) ) {
            throw new RuntimeException( __( 'Enter the full server path to your backup folder.', 'reslvd-easy-backup' ) );
        }
        if ( preg_match( '~(?:^|/)[.]{1,2}(?:/|$)~', self::clean_path( $requested ) ) ) {
            throw new RuntimeException( __( 'Enter the full server path to your backup folder.', 'reslvd-easy-backup' ) );
        }
        if ( is_link( $requested ) ) {
            throw new RuntimeException( __( 'Choose a backup folder that isn’t a symbolic link.', 'reslvd-easy-backup' ) );
        }
        $exists = is_dir( $requested );
        if ( ! $exists && file_exists( $requested ) ) {
            throw new RuntimeException( __( 'This path points to a file. Enter a folder path.', 'reslvd-easy-backup' ) );
        }
        $parent = @realpath( $exists ? $requested : dirname( $requested ) );
        if ( false === $parent || ! is_dir( $parent ) ) {
            throw new RuntimeException( __( 'Parent folder not found. Check the path.', 'reslvd-easy-backup' ) );
        }
        $path = $exists ? $parent : $parent . DIRECTORY_SEPARATOR . basename( $requested );
        if ( in_array( basename( $path ), array( '.', '..', '' ), true ) || self::clean_path( $path ) === self::clean_path( dirname( $path ) ) ) {
            throw new RuntimeException( __( 'Use a dedicated subfolder for backups.', 'reslvd-easy-backup' ) );
        }
        $root = self::root();
        $docroot = ! empty( $_SERVER['DOCUMENT_ROOT'] ) ? @realpath( wp_unslash( $_SERVER['DOCUMENT_ROOT'] ) ) : false;
        if ( ! $docroot && PHP_SAPI !== 'cli' ) {
            throw new RuntimeException( __('Save a ZIP to your computer or choose a server folder in settings.', 'reslvd-easy-backup') );
        }
        if ( self::inside( $path, $root ) || ( $docroot && self::inside( $path, $docroot ) ) ) {
            throw new RuntimeException( __( 'Choose a folder outside WordPress and the public web root.', 'reslvd-easy-backup' ) );
        }
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_mkdir -- Private storage must be created with 0700 before any sensitive bytes are written.
        if ( $create && ! $exists && ! @mkdir( $path, 0700 ) ) {
            throw new RuntimeException( __( 'Couldn’t create the folder. Check write permissions on the parent folder.', 'reslvd-easy-backup' ) );
        }
        if ( ! $create ) {
            return $path;
        }
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_is_writable -- Check local direct I/O capability before initiating a streamed backup.
        if ( ! is_dir( $path ) || ! is_writable( $path ) ) {
            throw new RuntimeException( __( 'PHP can’t write here. Check the folder permissions.', 'reslvd-easy-backup' ) );
        }
        // Never chmod a parent of the site, a foreign store or a shared folder.
        $marker = $path . '/.easybackup-owner';
        if ( is_link( $marker ) || self::inside( $root, $path ) || ( $docroot && self::inside( $docroot, $path ) )
            || ( $exists && ( ! is_file( $marker ) || trim( (string) @file_get_contents( $marker ) ) !== self::owner_token() )
                && array_diff( @scandir( $path ) ?: array( 'unknown' ), array( '.', '..' ) ) ) ) {
            throw new RuntimeException( __( 'This folder is already in use. Choose an empty subfolder.', 'reslvd-easy-backup' ) );
        }
        if ( DIRECTORY_SEPARATOR !== '\\' ) {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Private backup files require strict POSIX permission checks (0600/0700).
            @chmod( $path, 0700 );
            clearstatcache( true, $path );
            $mode = @fileperms( $path );
            if ( false === $mode || ( $mode & 0077 ) !== 0 ) {
                throw new RuntimeException( __( 'This folder doesn’t support private permissions (0700). Choose another folder.', 'reslvd-easy-backup' ) );
            }
        }
        $marker = $path . DIRECTORY_SEPARATOR . '.easybackup-owner';
        if ( file_exists( $marker ) ) {
            if ( ! is_file( $marker ) || trim( (string) @file_get_contents( $marker ) ) !== self::owner_token() ) {
                throw new RuntimeException( __( 'This folder belongs to another installation or has an invalid owner marker. Choose another folder.', 'reslvd-easy-backup' ) );
            }
        } else {
            $existing = @scandir( $path );
            if ( false === $existing || count( array_diff( $existing, array( '.', '..' ) ) ) > 0 ) {
                throw new RuntimeException( __( 'This folder is already in use. Choose an empty subfolder.', 'reslvd-easy-backup' ) );
            }
            if ( false === @file_put_contents( $marker, self::owner_token() . "\n", LOCK_EX ) ) {
                throw new RuntimeException( __( 'Couldn’t set up the backup folder. Check its permissions.', 'reslvd-easy-backup' ) );
            }
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Private backup files require strict POSIX permission checks (0600/0700).
            @chmod( $marker, 0600 );
        }
        // Defense in depth; storage OUTSIDE docroot is mandatory regardless of webserver type.
        @file_put_contents( $path . '/index.php', "<?php\nhttp_response_code(403); exit;\n" );
        @file_put_contents( $path . '/.htaccess', "Options -Indexes\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n" );
        @file_put_contents( $path . '/web.config', '<?xml version="1.0"?><configuration><system.webServer><security><authorization><remove users="*" roles="" verbs="" /><add accessType="Deny" users="*" /></authorization></security></system.webServer></configuration>' );
        return $path;
    }

    private static function storage() {
        $settings = self::settings();
        if ( ! isset( get_option( self::SETTINGS, array() )['path'] ) && ! get_option( self::ACTIVE ) ) {
            $settings['path'] = self::automatic_storage();
            $settings['automatic'] = true;
            if ( ! update_option( self::SETTINGS, $settings, false ) && get_option( self::SETTINGS ) !== $settings ) {
                throw new RuntimeException( __('Save a ZIP to your computer or choose a server folder in settings.', 'reslvd-easy-backup') );
            }
            return $settings['path'];
        }
        return self::secure_storage( $settings['path'], true );
    }

    private static function job_path( $storage, $id, $kind ) {
        if ( ! preg_match( '/^[0-9]{8}-[0-9]{6}-[a-f0-9]{12}$/D', $id ) ) {
            throw new RuntimeException( __( 'Invalid backup ID.', 'reslvd-easy-backup' ) );
        }
        $allowed = array( 'job', 'queue', 'entries', 'db', 'partial', 'backup', 'meta' );
        if ( ! in_array( $kind, $allowed, true ) ) {
            throw new RuntimeException( __( 'Invalid file type.', 'reslvd-easy-backup' ) );
        }
        $names = array(
            'job'     => '.job-' . $id . '.json',
            'queue'   => '.queue-' . $id . '.jsonl',
            'entries' => '.entries-' . $id . '.jsonl',
            'db'      => '.database-' . $id . '.sql.gz',
            'partial' => '.partial-' . $id . '.zip',
            'backup'  => 'reslvd-easy-backup-' . $id . '.zip',
            'meta'    => 'reslvd-easy-backup-' . $id . '.json',
        );
        return $storage . DIRECTORY_SEPARATOR . $names[$kind];
    }

    /** Locate a completed archive without moving or renaming an existing user's backup. */
    private static function existing_backup_path( $storage, $id ) {
        $new_path = self::job_path( $storage, $id, 'backup' );
        if ( is_file( $new_path ) && ! is_link( $new_path ) ) {
            return $new_path;
        }
        $legacy_path = $storage . DIRECTORY_SEPARATOR . 'easybackup-' . $id . '.zip';
        return $legacy_path;
    }

    private static function save_job( $storage, $job ) {
        $path = self::job_path( $storage, $job['id'], 'job' );
        // Persist committed byte positions. If a PHP request dies mid-write, the next
        // request detects the discrepancy instead of silently corrupting a ZIP.
        $job['committed'] = array();
        foreach ( array( 'partial', 'db', 'queue', 'entries' ) as $kind ) {
            $file = self::job_path( $storage, $job['id'], $kind );
            clearstatcache( true, $file );
            $job['committed'][$kind] = is_file( $file ) ? filesize( $file ) : -1;
        }
        $json = wp_json_encode( $job, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE );
        if ( ! is_string( $json ) ) {
            throw new RuntimeException( __( 'Couldn’t encode the backup progress.', 'reslvd-easy-backup' ) );
        }
        $temp = $path . '.tmp';
        if ( false === @file_put_contents( $temp, $json, LOCK_EX ) ) {
            throw new RuntimeException( __( 'Couldn’t save progress. Check free space and write permissions.', 'reslvd-easy-backup' ) );
        }
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Private backup files require strict POSIX permission checks (0600/0700).
        @chmod( $temp, 0600 );
        // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename -- Atomic same-filesystem rename commits the verified backup or job state without a partially visible copy.
        if ( ! @rename( $temp, $path ) ) {
            throw new RuntimeException( __( 'Couldn’t update progress. Check write permissions.', 'reslvd-easy-backup' ) );
        }
    }

    private static function assert_committed( $storage, $job ) {
        if ( ! isset( $job['committed'] ) || ! is_array( $job['committed'] ) ) {
            throw new RuntimeException( __( 'Verification data is missing. Start a new backup.', 'reslvd-easy-backup' ) );
        }
        foreach ( $job['committed'] as $kind => $expected ) {
            $path = self::job_path( $storage, $job['id'], $kind );
            clearstatcache( true, $path );
            $actual = is_file( $path ) ? filesize( $path ) : -1;
            if ( $actual !== $expected ) {
                /* translators: %s: Type of backup file. */
                throw new RuntimeException( sprintf( __( 'Write interrupted (%s). Start a new backup.', 'reslvd-easy-backup' ), esc_html( $kind ) ) );
            }
        }
    }

    private static function read_job( $storage, $id ) {
        $raw = @file_get_contents( self::job_path( $storage, $id, 'job' ) );
        $job = false === $raw ? null : json_decode( $raw, true );
        if ( ! is_array( $job ) || ! isset( $job['id'], $job['stage'] ) || $job['id'] !== $id ) {
            throw new RuntimeException( __( 'Saved progress is missing or damaged. Start a new backup.', 'reslvd-easy-backup' ) );
        }
        return $job;
    }

    private static function lock( $storage ) {
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streamed backup requires a seekable file handle or an OS flock; WP_Filesystem loads whole files.
        $handle = @fopen( $storage . '/.easybackup.lock', 'c+' );
        if ( ! $handle || ! flock( $handle, LOCK_EX | LOCK_NB ) ) {
            if ( $handle ) {
                // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the streaming file handle and release its operating-system resources.
                fclose( $handle );
            }
            throw new RuntimeException( __( 'The server is still processing a backup request. Try again shortly.', 'reslvd-easy-backup' ) );
        }
        return $handle;
    }

    private static function unlock( $handle ) {
        if ( $handle ) {
            flock( $handle, LOCK_UN );
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the streaming file handle and release its operating-system resources.
            fclose( $handle );
        }
    }

    private static function append_jsonl( $path, $item ) {
        $json = wp_json_encode( $item, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE );
        if ( ! is_string( $json ) || false === @file_put_contents( $path, $json . "\n", FILE_APPEND | LOCK_EX ) ) {
            throw new RuntimeException( __( 'Couldn’t save the file list. Check free space.', 'reslvd-easy-backup' ) );
        }
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Private backup files require strict POSIX permission checks (0600/0700).
        @chmod( $path, 0600 );
    }

    private static function record_entry( $storage, &$job, $entry ) {
        self::append_jsonl( self::job_path( $storage, $job['id'], 'entries' ), $entry );
        ++$job['entries_count'];
    }

    private static function entries_iterator( $path ) {
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streamed backup requires a seekable file handle or an OS flock; WP_Filesystem loads whole files.
        $handle = @fopen( $path, 'rb' );
        if ( ! $handle ) {
            throw new RuntimeException( __( 'Can’t read the list of ZIP entries.', 'reslvd-easy-backup' ) );
        }
        try {
            while ( ( $line = fgets( $handle ) ) !== false ) {
                $entry = json_decode( $line, true );
                if ( ! is_array( $entry ) ) {
                    throw new RuntimeException( __( 'The ZIP entry list is damaged. Start a new backup.', 'reslvd-easy-backup' ) );
                }
                yield $entry;
            }
            if ( ! feof( $handle ) ) {
                throw new RuntimeException( __( 'Couldn’t read the entire ZIP entry list. Start a new backup.', 'reslvd-easy-backup' ) );
            }
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the streaming file handle and release its operating-system resources.
            fclose( $handle );
        }
    }

    private static function check_free_space( $storage, $needed ) {
        $free = @disk_free_space( $storage );
        if ( false !== $free && $free < $needed + 8 * 1024 * 1024 ) {
            throw new RuntimeException( __( 'Not enough space. Free up space or choose another backup folder.', 'reslvd-easy-backup' ) );
        }
    }

    private static function scan( $storage, &$job ) {
        $root = self::root();
        $queue = self::job_path( $storage, $job['id'], 'queue' );
        $limit = 0;
        $start = microtime( true );
        while ( ! empty( $job['dirs'] ) && $limit < 15 && microtime( true ) - $start < 2.2 ) {
            $relative = array_shift( $job['dirs'] );
            $dir = $root . ( '' === $relative ? '' : DIRECTORY_SEPARATOR . str_replace( '/', DIRECTORY_SEPARATOR, $relative ) );
            $items = @scandir( $dir );
            if ( is_link( $dir ) || self::clean_path( realpath( $dir ) ) !== self::clean_path( $dir ) || false === $items ) {
                /* translators: %s: File or directory name. */
                throw new RuntimeException( sprintf( __( 'Can’t read folder: %s', 'reslvd-easy-backup' ), esc_html( $dir ) ) );
            }
            foreach ( $items as $item ) {
                if ( '.' === $item || '..' === $item ) {
                    continue;
                }
                $relative_item = '' === $relative ? $item : $relative . '/' . $item;
                $absolute = $dir . DIRECTORY_SEPARATOR . $item;
                if ( is_link( $absolute ) ) {
                    /* translators: %s: File or directory name. */
                    throw new RuntimeException( sprintf( __( 'Backup stopped. Symbolic link found: %s', 'reslvd-easy-backup' ), esc_html( $relative_item ) ) );
                }
                if ( ! preg_match( '//u', $relative_item ) ) {
                    /* translators: %s: File or directory name. */
                    throw new RuntimeException( sprintf( __( 'Invalid UTF-8 filename: %s', 'reslvd-easy-backup' ), esc_html( bin2hex( $relative_item ) ) ) );
                }
                if ( is_dir( $absolute ) ) {
                    $job['dirs'][] = $relative_item;
                    self::append_jsonl( $queue, array( 'type' => 'dir', 'path' => $relative_item ) );
                } elseif ( is_file( $absolute ) ) {
                    if ( ! is_readable( $absolute ) ) {
                        /* translators: %s: File or directory name. */
                        throw new RuntimeException( sprintf( __( 'Can’t read file: %s', 'reslvd-easy-backup' ), esc_html( $relative_item ) ) );
                    }
                    $size = @filesize( $absolute );
                    if ( false === $size ) {
                        /* translators: %s: File or directory name. */
                        throw new RuntimeException( sprintf( __( 'Unknown file size: %s', 'reslvd-easy-backup' ), esc_html( $relative_item ) ) );
                    }
                    self::append_jsonl( $queue, array( 'type' => 'file', 'path' => $relative_item, 'size' => $size ) );
                    ++$job['total_files'];
                    $job['total_bytes'] += $size;
                } else {
                    /* translators: %s: File or directory name. */
                    throw new RuntimeException( sprintf( __( 'Unsupported file type: %s', 'reslvd-easy-backup' ), esc_html( $relative_item ) ) );
                }
            }
            ++$job['scanned_dirs'];
            ++$limit;
        }
        if ( empty( $job['dirs'] ) ) {
            // WordPress allows wp-config.php to sit one level above ABSPATH.
            $outer = dirname( $root ) . DIRECTORY_SEPARATOR . 'wp-config.php';
            if ( ! is_file( $root . DIRECTORY_SEPARATOR . 'wp-config.php' ) && @is_file( $outer ) && ! is_file( dirname( $root ) . DIRECTORY_SEPARATOR . 'wp-settings.php' ) ) {
                if ( is_link( $outer ) || ! is_readable( $outer ) ) {
                    throw new RuntimeException( __( 'The external wp-config.php is unreadable or is a symbolic link.', 'reslvd-easy-backup' ) );
                }
                self::append_jsonl( $queue, array( 'type' => 'external_config', 'size' => filesize( $outer ) ) );
                ++$job['total_files'];
                $job['total_bytes'] += filesize( $outer );
                $job['external_config'] = true;
            }
            self::check_free_space( $storage, min( $job['total_bytes'], 1024 * 1024 * 1024 ) );
            $job['stage'] = 'files';
        }
    }

    private static function next_queue_item( $storage, &$job ) {
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streamed backup requires a seekable file handle or an OS flock; WP_Filesystem loads whole files.
        $handle = @fopen( self::job_path( $storage, $job['id'], 'queue' ), 'rb' );
        if ( ! $handle ) {
            throw new RuntimeException( __( 'Can’t open the file list.', 'reslvd-easy-backup' ) );
        }
        try {
            if ( 0 !== fseek( $handle, $job['queue_position'] ) ) {
                throw new RuntimeException( __( 'Can’t seek to the saved position in the file list.', 'reslvd-easy-backup' ) );
            }
            $line = fgets( $handle );
            if ( false === $line ) {
                if ( ! feof( $handle ) ) {
                    throw new RuntimeException( __( 'Can’t read the file list.', 'reslvd-easy-backup' ) );
                }
                return null;
            }
            $job['queue_position'] = ftell( $handle );
            $item = json_decode( $line, true );
            if ( ! is_array( $item ) || ! isset( $item['type'] ) ) {
                throw new RuntimeException( __( 'The file list is damaged. Start a new backup.', 'reslvd-easy-backup' ) );
            }
            return $item;
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the streaming file handle and release its operating-system resources.
            fclose( $handle );
        }
    }

    private static function copy_file_chunk( $storage, &$job, $chunk_bytes ) {
        $current = $job['current'];
        $root = self::root();
        $source = 'external_config' === $current['kind']
            ? dirname( $root ) . DIRECTORY_SEPARATOR . 'wp-config.php'
            : $root . DIRECTORY_SEPARATOR . str_replace( '/', DIRECTORY_SEPARATOR, $current['relative'] );
        if ( is_link( $source ) || ! is_file( $source ) || ! is_readable( $source ) ) {
            /* translators: %s: File or directory name. */
            throw new RuntimeException( sprintf( __( 'File missing or unreadable: %s', 'reslvd-easy-backup' ), esc_html( $source ) ) );
        }
        $stat = @filesize( $source );
        if ( false === $stat || $stat !== $current['expected_size'] ) {
            /* translators: %s: File or directory name. */
            throw new RuntimeException( sprintf( __( 'The size of “%s” changed. Restart the backup when the file stops changing.', 'reslvd-easy-backup' ), esc_html( $source ) ) );
        }
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streamed backup requires a seekable file handle or an OS flock; WP_Filesystem loads whole files.
        $input = @fopen( $source, 'rb' );
        if ( ! $input ) {
            /* translators: %s: File or directory name. */
            throw new RuntimeException( sprintf( __( 'Can’t open file: %s', 'reslvd-easy-backup' ), esc_html( $source ) ) );
        }
        try {
            if ( 0 !== fseek( $input, $current['offset'] ) ) {
                throw new RuntimeException( __( 'Can’t seek to the saved position in the source file.', 'reslvd-easy-backup' ) );
            }
            $remaining = $current['expected_size'] - $current['offset'];
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread -- Read a bounded chunk: WP_Filesystem get_contents loads entire potentially multi-GB backup.
            $data = $remaining > 0 ? fread( $input, min( $chunk_bytes, $remaining ) ) : '';
            if ( false === $data || ( '' === $data && $current['offset'] < $current['expected_size'] ) ) {
                /* translators: %s: File or directory name. */
                throw new RuntimeException( sprintf( __( 'Couldn’t read the entire file: %s', 'reslvd-easy-backup' ), esc_html( $source ) ) );
            }
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the streaming file handle and release its operating-system resources.
            fclose( $input );
        }
        self::check_free_space( $storage, strlen( $data ) );
        RESLVD_Easy_Backup_Zip::append( self::job_path( $storage, $job['id'], 'partial' ), $current['entry'], $data );
        $current['offset'] += strlen( $data );
        $job['bytes_done'] += strlen( $data );
        if ( $current['offset'] >= $current['expected_size'] ) {
            RESLVD_Easy_Backup_Zip::end_entry( self::job_path( $storage, $job['id'], 'partial' ), $current['entry'] );
            self::record_entry( $storage, $job, $current['entry'] );
            ++$job['files_done'];
            $job['current'] = null;
        } else {
            $job['current'] = $current;
        }
        return strlen( $data );
    }

    private static function files( $storage, &$job ) {
        $start = microtime( true );
        $budget = 12 * 1024 * 1024;
        $handled = 0;
        $archive = self::job_path( $storage, $job['id'], 'partial' );
        while ( $budget > 0 && $handled < 50 && microtime( true ) - $start < 2.3 ) {
            if ( ! empty( $job['current'] ) ) {
                $bytes = self::copy_file_chunk( $storage, $job, min( $budget, 4 * 1024 * 1024 ) );
                $budget -= max( 1, $bytes );
                ++$handled;
                continue;
            }
            $item = self::next_queue_item( $storage, $job );
            if ( null === $item ) {
                $job['stage'] = 'db_init';
                break;
            }
            if ( 'dir' === $item['type'] ) {
                $entry = RESLVD_Easy_Backup_Zip::add_text( $archive, 'site/' . $item['path'] . '/', '' );
                self::record_entry( $storage, $job, $entry );
                ++$handled;
                continue;
            }
            if ( ! in_array( $item['type'], array( 'file', 'external_config' ), true ) ) {
                throw new RuntimeException( __( 'Unknown file list entry. Start a new backup.', 'reslvd-easy-backup' ) );
            }
            $name = 'external_config' === $item['type'] ? 'external-config/wp-config.php' : 'site/' . $item['path'];
            $job['current'] = array(
                'kind'          => $item['type'],
                'relative'      => isset( $item['path'] ) ? $item['path'] : '',
                'expected_size' => $item['size'],
                'offset'        => 0,
                'entry'         => RESLVD_Easy_Backup_Zip::start_entry( $archive, $name ),
            );
            ++$handled;
        }
    }

    private static function table_identifier( $name ) {
        return '`' . str_replace( '`', '``', $name ) . '`';
    }

    private static function db_append( $storage, $job, $text ) {
        $path = null === $storage ? null : self::job_path( $storage, $job['id'], 'db' );
        $gzip = gzencode( $text, 6, FORCE_GZIP );
        if ( false === $gzip ) {
            throw new RuntimeException( __( 'Couldn’t compress the SQL export with gzip.', 'reslvd-easy-backup' ) );
        }
        if ( null === $storage ) {
            self::$portable_sql .= $gzip;
            return;
        }
        self::check_free_space( $storage, strlen( $gzip ) );
        if ( strlen( $gzip ) !== @file_put_contents( $path, $gzip, FILE_APPEND | LOCK_EX ) ) {
            throw new RuntimeException( __( 'Couldn’t save the SQL export. Check free space and write permissions.', 'reslvd-easy-backup' ) );
        }
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Private backup files require strict POSIX permission checks (0600/0700).
        @chmod( $path, 0600 );
    }

    /** List supported tables without starting an export or writing temporary files. */
    private static function database_tables( $scope, $include_details = true ) {
        global $wpdb;
        if ( ! in_array( $scope, array( 'prefix', 'all' ), true ) ) {
            throw new RuntimeException( __( 'Invalid selection. Check Database tables in Settings.', 'reslvd-easy-backup' ) );
        }
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- A backup must export live schema/rows; SHOW is read-only and caching could produce an inconsistent dump.
        $tables = $wpdb->get_results( 'SHOW FULL TABLES', ARRAY_N );
        if ( ! is_array( $tables ) || $wpdb->last_error ) {
            if ( ! $include_details ) {
                throw new RuntimeException( __( 'The database table list could not be read. Check database permissions or contact your host.', 'reslvd-easy-backup' ) );
            }
            /* translators: %s: Database error. */
            throw new RuntimeException( sprintf( __( 'Can’t list database tables: %s', 'reslvd-easy-backup' ), esc_html( $wpdb->last_error ) ) );
        }
        $result = array();
        $views = array();
        foreach ( $tables as $table ) {
            $name = (string) $table[0];
            if ( 'prefix' === $scope && 0 !== strpos( $name, $wpdb->prefix ) ) {
                continue;
            }
            if ( isset( $table[1] ) && strtoupper( $table[1] ) === 'VIEW' ) {
                $views[] = $name;
                continue;
            }
            $result[] = $name;
        }
        if ( $views ) {
            if ( ! $include_details ) {
                throw new RuntimeException( __( 'The selected database includes views that Easy Backup cannot export.', 'reslvd-easy-backup' ) );
            }
            /* translators: %s: Database view names. */
            throw new RuntimeException( sprintf( __( 'These database views can’t be exported: %s', 'reslvd-easy-backup' ), esc_html( implode( ", ", array_slice( $views, 0, 4 ) ) ) ) );
        }
        if ( ! $result ) {
            throw new RuntimeException( __( 'No tables match this prefix. Check your table selection.', 'reslvd-easy-backup' ) );
        }
        sort( $result, SORT_STRING );
        return $result;
    }

    private static function database_init( $storage, &$job, $scope = null ) {
        global $wpdb;
        // Recheck at export time: schema may have changed since the early check.
        $job['tables'] = self::database_tables( $scope ?? self::settings()['scope'] );
        $job['table_index'] = 0;
        $job['row_offset'] = 0;
        $job['row_count'] = 0;
        $job['columns'] = array();
        $job['connection_charset'] = isset( $wpdb->charset ) && preg_match( '/^[a-zA-Z0-9_]+$/D', $wpdb->charset ) ? $wpdb->charset : 'utf8mb4';
        self::db_append( $storage, $job, '-- RESLVD Easy Backup ' . RESLVD_EASY_BACKUP_VERSION . " - MySQL/MariaDB\n-- WordPress: " . home_url( '/' ) . "\n-- Export: " . gmdate( 'c' ) . "\n-- Note: Multi-member gzip stream (standard gzip-compatible).\nSET NAMES " . $job['connection_charset'] . ";\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n" );
        $job['stage'] = 'database';
    }

    private static function database( $storage, &$job ) {
        global $wpdb;
        $start = microtime( true );
        $loops = 0;
        while ( $job['table_index'] < count( $job['tables'] ) && $loops < 5 && microtime( true ) - $start < 2.2 && ( null !== $storage || strlen( self::$portable_sql ) < 1048576 ) ) {
            $table = $job['tables'][$job['table_index']];
            $quoted = self::table_identifier( $table );
            if ( 0 === $job['row_offset'] ) {
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- A backup must export live schema/rows; SHOW is read-only and caching could produce an inconsistent dump.
                $create = $wpdb->get_row( $wpdb->prepare( 'SHOW CREATE TABLE %i', $table ), ARRAY_A );
                if ( ! is_array( $create ) || $wpdb->last_error || ! isset( $create['Create Table'] ) ) {
                    /* translators: 1: Table name, 2: Database error. */
                    throw new RuntimeException( sprintf( __( 'Can’t read CREATE TABLE for “%1$s”: %2$s', 'reslvd-easy-backup' ), esc_html( $table ), esc_html( $wpdb->last_error ) ) );
                }
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- A backup must export live schema/rows; SHOW is read-only and caching could produce an inconsistent dump.
                $columns = $wpdb->get_results( $wpdb->prepare( 'SHOW FULL COLUMNS FROM %i', $table ), ARRAY_A );
                if ( ! is_array( $columns ) || ! $columns || $wpdb->last_error ) {
                    /* translators: 1: Table name, 2: Database error. */
                    throw new RuntimeException( sprintf( __( 'Can’t read column types for “%1$s”: %2$s', 'reslvd-easy-backup' ), esc_html( $table ), esc_html( $wpdb->last_error ) ) );
                }
                $job['columns'] = array();
                foreach ( $columns as $column ) {
                    if ( ! isset( $column['Field'], $column['Type'] ) ) {
                        /* translators: %s: Table name. */
                        throw new RuntimeException( sprintf( __( 'Invalid column details in table “%s”.', 'reslvd-easy-backup' ), esc_html( $table ) ) );
                    }
                    // DEFAULT_GENERATED marks a writable column with an expression default;
                    // its stored value must be exported rather than regenerated on restore.
                    if ( ! empty( $column['Extra'] ) && preg_match( '/\b(?:VIRTUAL|STORED)\s+GENERATED\b/i', $column['Extra'] ) ) {
                        continue; // Generated columns cannot be assigned by INSERT.
                    }
                    $job['columns'][$column['Field']] = preg_match( '/^(?:tinyblob|blob|mediumblob|longblob|binary|varbinary|bit|geometry|point|linestring|polygon|multipoint|multilinestring|multipolygon|geometrycollection)\b/i', $column['Type'] ) ? 'binary' : 'text';
                }
                if ( ! $job['columns'] ) {
                    /* translators: %s: Table name. */
                    throw new RuntimeException( sprintf( __( 'No exportable columns in table “%s”.', 'reslvd-easy-backup' ), esc_html( $table ) ) );
                }
                self::db_append( $storage, $job, "\n-- Table: " . $table . "\nDROP TABLE IF EXISTS " . $quoted . ";\n" . $create['Create Table'] . ";\n" );
                // Mark schema as exported, including for tables without rows.
                $job['row_offset'] = 0;
                $job['schema_done'] = true;
            }
            $limit = 35;
            // The running job lives outside the ZIP. Restoring its flag would block new backups.
            if ( $wpdb->options === $table ) {
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Export live rows without the temporary job flag.
                $rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i WHERE option_name <> %s LIMIT %d, %d', $table, self::ACTIVE, (int) $job['row_offset'], $limit ), ARRAY_A );
            } else {
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Export live rows without caching.
                $rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i LIMIT %d, %d', $table, (int) $job['row_offset'], $limit ), ARRAY_A );
            }
            if ( ! is_array( $rows ) || $wpdb->last_error ) {
                /* translators: 1: Table name, 2: Database error. */
                throw new RuntimeException( sprintf( __( 'Can’t read rows from table “%1$s”: %2$s', 'reslvd-easy-backup' ), esc_html( $table ), esc_html( $wpdb->last_error ) ) );
            }
            if ( $rows ) {
                $sql = '';
                foreach ( $rows as $row ) {
                    $columns = array();
                    $values = array();
                    foreach ( $job['columns'] as $column => $type ) {
                        $value = array_key_exists( $column, $row ) ? $row[$column] : null;
                        $columns[] = self::table_identifier( $column );
                        if ( null === $value ) {
                            $values[] = 'NULL';
                        } else {
                            $unhex = "UNHEX('" . bin2hex( (string) $value ) . "')";
                            // JSON and text columns reject binary-character-set expressions.
                            // Convert those bytes back into the WordPress connection charset.
                            $values[] = 'binary' === $type ? $unhex : 'CONVERT(' . $unhex . ' USING ' . $job['connection_charset'] . ')';
                        }
                    }
                    $sql .= 'INSERT INTO ' . $quoted . ' (' . implode( ', ', $columns ) . ') VALUES (' . implode( ', ', $values ) . ");\n";
                }
                self::db_append( $storage, $job, $sql );
                $job['row_offset'] += count( $rows );
                $job['row_count'] += count( $rows );
            }
            if ( count( $rows ) < $limit ) {
                ++$job['table_index'];
                $job['row_offset'] = 0;
                $job['schema_done'] = false;
            }
            ++$loops;
        }
        if ( $job['table_index'] >= count( $job['tables'] ) ) {
            self::db_append( $storage, $job, "\nSET FOREIGN_KEY_CHECKS=1;\n" );
            $job['stage'] = 'pack';
            unset( $job['tables'] );
        }
    }

    private static function pack( $storage, &$job ) {
        $archive = self::job_path( $storage, $job['id'], 'partial' );
        $db = self::job_path( $storage, $job['id'], 'db' );
        $size = @filesize( $db );
        if ( ! is_file( $db ) || false === $size || $size <= 0 ) {
            throw new RuntimeException( __( 'The compressed SQL export is missing or empty. Start a new backup.', 'reslvd-easy-backup' ) );
        }
        $job['current'] = array(
            'kind' => 'db', 'offset' => 0, 'expected_size' => $size,
            'entry' => RESLVD_Easy_Backup_Zip::start_entry( $archive, 'database.sql.gz' ),
        );
        $job['stage'] = 'pack_db';
    }

    private static function pack_database( $storage, &$job ) {
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streamed backup requires a seekable file handle or an OS flock; WP_Filesystem loads whole files.
        $input = @fopen( self::job_path( $storage, $job['id'], 'db' ), 'rb' );
        if ( ! $input ) {
            throw new RuntimeException( __( 'Can’t read the SQL export for the ZIP archive.', 'reslvd-easy-backup' ) );
        }
        try {
            if ( 0 !== fseek( $input, $job['current']['offset'] ) ) {
                throw new RuntimeException( __( 'Can’t seek to the saved position in the SQL export.', 'reslvd-easy-backup' ) );
            }
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread -- Read a bounded chunk: WP_Filesystem get_contents loads entire potentially multi-GB backup.
            $data = fread( $input, min( 12 * 1024 * 1024, $job['current']['expected_size'] - $job['current']['offset'] ) );
            if ( false === $data || ( '' === $data && $job['current']['offset'] < $job['current']['expected_size'] ) ) {
                throw new RuntimeException( __( 'Couldn’t read the entire SQL export. Start a new backup.', 'reslvd-easy-backup' ) );
            }
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the streaming file handle and release its operating-system resources.
            fclose( $input );
        }
        self::check_free_space( $storage, strlen( $data ) );
        RESLVD_Easy_Backup_Zip::append( self::job_path( $storage, $job['id'], 'partial' ), $job['current']['entry'], $data );
        $job['current']['offset'] += strlen( $data );
        if ( $job['current']['offset'] >= $job['current']['expected_size'] ) {
            RESLVD_Easy_Backup_Zip::end_entry( self::job_path( $storage, $job['id'], 'partial' ), $job['current']['entry'] );
            self::record_entry( $storage, $job, $job['current']['entry'] );
            $job['current'] = null;
            $job['stage'] = 'finish';
        }
    }

    /**
     * WordPress accepting a message is not proof of delivery to the inbox.
     * Capture wp_mail_failed details and never let a mail problem invalidate a completed backup.
     *
     * @return array{state:string,message:string}
     */
    private static function send_email( $recipient, $subject, $body ) {
        if ( ! is_email( $recipient ) ) {
            return array( 'state' => 'failed', 'message' => __( 'Enter a valid email address in Settings.', 'reslvd-easy-backup' ) );
        }

        $error_message = '';
        $on_failure = function ( $error ) use ( &$error_message ) {
            if ( is_wp_error( $error ) ) {
                $error_message = $error->get_error_message();
            }
        };
        add_action( 'wp_mail_failed', $on_failure );
        try {
            $accepted = (bool) wp_mail( $recipient, $subject, $body );
        } catch ( Throwable $e ) {
            $accepted = false;
            $error_message = $e->getMessage();
        } finally {
            remove_action( 'wp_mail_failed', $on_failure );
        }

        if ( ! $accepted ) {
            $reason = $error_message ? ' ' . $error_message : '';
            return array(
                'state'   => 'failed',
                /* translators: 1: Recipient email address, 2: Optional mail server error. */
                'message' => sprintf( __( 'Couldn’t send email to %1$s.%2$s Check your email or SMTP settings.', 'reslvd-easy-backup' ), $recipient, $reason ),
            );
        }
        return array(
            'state'   => 'accepted',
            /* translators: %s: Recipient email address. */
            'message' => sprintf( __( 'WordPress accepted the email for delivery to %s. Check your inbox and spam folder.', 'reslvd-easy-backup' ), $recipient ),
        );
    }

    private static function notify_backup( $event, $details ) {
        $settings = self::settings();
        if ( empty( $settings['notify'] ) ) {
            return array( 'state' => 'disabled', 'message' => __( 'Email notifications are off.', 'reslvd-easy-backup' ) );
        }
        $recipient = $settings['email'];
        $host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
        $subject = 'success' === $event
            /* translators: %s: Website host. */
            ? sprintf( __( '[RESLVD Easy Backup] Backup ready for %s', 'reslvd-easy-backup' ), $host )
            /* translators: %s: Website host. */
            : sprintf( __( '[RESLVD Easy Backup] Backup failed for %s', 'reslvd-easy-backup' ), $host );
        $body = 'success' === $event
            /* translators: %s: Site URL. */
            ? sprintf( __( "Your backup for %s is ready.\n\nOpen Easy Backup in WordPress. Under “Latest backup”, click “Download ZIP”.\n\nYour next completed backup will replace this file. Keep a copy off the server.", 'reslvd-easy-backup' ), home_url( '/' ) )
            /* translators: 1: Site URL, 2: Error details. */
            : sprintf( __( "The backup for %1\$s failed.\n\n%2\$s\n\nFix the issue, then try again in Easy Backup.", 'reslvd-easy-backup' ), home_url( '/' ), $details );
        return self::send_email( $recipient, $subject, $body );
    }

    public static function ajax_test_email() {
        self::authorize_ajax();
        // Duplicate the guard locally so static analysis can verify each POST consumer.
        check_ajax_referer( self::NONCE, 'nonce' );
        $recipient = isset( $_POST['email'] ) && is_string( $_POST['email'] )
            ? sanitize_email( wp_unslash( $_POST['email'] ) )
            : '';
        if ( ! $recipient ) {
            $recipient = self::settings()['email'];
        }
        $result = self::send_email(
            $recipient,
            /* translators: %s: Website host. */
            sprintf( __( '[RESLVD Easy Backup] Test email from %s', 'reslvd-easy-backup' ), wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ),
            /* translators: %s: Site URL. */
            sprintf( __( 'This test email from RESLVD Easy Backup confirms that %s can send email to this address.', 'reslvd-easy-backup' ), home_url( '/' ) )
        );
        if ( 'failed' === $result['state'] ) {
            wp_send_json_error( array( 'message' => $result['message'] ), 500 );
        }
        wp_send_json_success( array( 'message' => $result['message'] ) );
    }

    private static function finalize( $storage, &$job ) {
        global $wp_version, $wpdb;
        $archive = self::job_path( $storage, $job['id'], 'partial' );
        $manifest = array(
            'format' => 'RESLVD Easy Backup 1.1.4',
            'plugin_version' => RESLVD_EASY_BACKUP_VERSION,
            'created_utc' => gmdate( 'c' ),
            'site_url' => site_url( '/' ),
            'home_url' => home_url( '/' ),
            'wordpress_version' => $wp_version,
            'php_version' => PHP_VERSION,
            'table_prefix' => $wpdb->prefix,
            'database_scope' => self::settings()['scope'],
            'table_count' => $job['table_count'],
            'database_rows' => $job['row_count'],
            'file_count' => $job['files_done'],
            'external_wp_config' => $job['external_config'],
            'structure' => array(
                'site/'            => __( 'WordPress files', 'reslvd-easy-backup' ),
                'database.sql.gz'  => __( 'Gzip-compressed SQL export, possibly in multiple streams', 'reslvd-easy-backup' ),
                'external-config/' => __( 'External wp-config.php, if present', 'reslvd-easy-backup' ),
            ),
            'limits' => __( 'Data may change during backup. Test your restore separately. The plugin doesn’t verify restores automatically.', 'reslvd-easy-backup' ),
        );
        $json = wp_json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE );
        $entry = RESLVD_Easy_Backup_Zip::add_text( $archive, 'manifest.json', $json . "\n" );
        self::record_entry( $storage, $job, $entry );
        // A ZIP64 central directory is written only after all entry data is present.
        RESLVD_Easy_Backup_Zip::finish( $archive, self::entries_iterator( self::job_path( $storage, $job['id'], 'entries' ) ), $job['entries_count'] );
        clearstatcache( true, $archive );
        if ( ! is_file( $archive ) || filesize( $archive ) <= 0 ) {
            throw new RuntimeException( __( 'The ZIP is empty. Start a new backup.', 'reslvd-easy-backup' ) );
        }
        $meta = array(
            'id' => $job['id'], 'timestamp' => time(), 'size' => filesize( $archive ),
            'files' => $job['files_done'], 'tables' => $job['table_count'],
            'duration' => time() - $job['created'],
        );
        $meta_path = self::job_path( $storage, $job['id'], 'meta' );
        if ( false === @file_put_contents( $meta_path, wp_json_encode( $meta ), LOCK_EX ) ) {
            throw new RuntimeException( __( 'Couldn’t save backup details. Check write permissions.', 'reslvd-easy-backup' ) );
        }
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Private backup files require strict POSIX permission checks (0600/0700).
        @chmod( $meta_path, 0600 );
        // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename -- Atomic same-filesystem rename commits the verified backup or job state without a partially visible copy.
        if ( ! @rename( $archive, self::job_path( $storage, $job['id'], 'backup' ) ) ) {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- Remove only validated files in the private, owner-verified backup directory.
            @unlink( $meta_path );
            throw new RuntimeException( __( 'Can’t make the backup available for download. Check write permissions.', 'reslvd-easy-backup' ) );
        }
        $job['stage'] = 'done';
        self::cleanup_job( $storage, $job['id'], false );
        delete_option( self::ACTIVE );
        self::retention( $storage, self::settings()['keep'] );
        $job['notification'] = self::notify_backup( 'success', '' );
    }

    private static function cleanup_job( $storage, $id, $partial = true ) {
        foreach ( array( 'job', 'queue', 'entries', 'db' ) as $kind ) {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- Remove only validated files in the private, owner-verified backup directory.
            @unlink( self::job_path( $storage, $id, $kind ) );
        }
        if ( $partial ) {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- Remove only validated files in the private, owner-verified backup directory.
            @unlink( self::job_path( $storage, $id, 'partial' ) );
        }
    }

    /** Recognize both this release's archives and older EasyBackup archives. */
    private static function completed_files( $storage ) {
        $result = array();
        foreach ( array( 'reslvd-easy-backup-*.zip', 'easybackup-*.zip' ) as $pattern ) {
            $matches = glob( $storage . DIRECTORY_SEPARATOR . $pattern );
            if ( ! is_array( $matches ) ) {
                continue;
            }
            foreach ( $matches as $path ) {
                if ( is_file( $path ) && ! is_link( $path ) && preg_match( '/^(?:reslvd-easy-backup|easybackup)-([0-9]{8}-[0-9]{6}-[a-f0-9]{12})\.zip$/D', basename( $path ), $match ) ) {
                    if ( ! isset( $result[$match[1]] ) ) {
                        $result[$match[1]] = $path;
                    }
                }
            }
        }
        krsort( $result, SORT_STRING );
        return $result;
    }

    private static function retention( $storage, $keep ) {
        $files = self::completed_files( $storage );
        $remove = array_slice( $files, max( 1, (int) $keep ), null, true );
        foreach ( $remove as $path ) {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- Remove only validated files in the private, owner-verified backup directory.
            if ( @unlink( $path ) ) {
                // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- Remove only validated files in the private, owner-verified backup directory.
                @unlink( substr( $path, 0, -4 ) . '.json' );
            }
        }
    }

    public static function latest_for_pro( $source ) {
        if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'manage_options' ) || get_option( self::ACTIVE ) ) {
            return null;
        }
        try {
            $settings = self::settings();
            if ( ! @is_dir( $settings['path'] ) || ! @is_file( $settings['path'] . '/.easybackup-owner' ) ) {
                return null;
            }
            $files = self::completed_files( self::storage() );
            return $files ? reset( $files ) : null;
        } catch ( Throwable $e ) {
            return null;
        }
    }

    private static function history_counts( $meta ) {
        $counts = '';
        if ( isset( $meta['files'] ) ) {
            $files = (int) $meta['files'];
            /* translators: %d: Number of files. */
            $counts .= ' · ' . sprintf( _n( '%d file', '%d files', $files, 'reslvd-easy-backup' ), $files );
        }
        if ( isset( $meta['tables'] ) ) {
            $tables = (int) $meta['tables'];
            /* translators: %d: Number of database tables. */
            $counts .= ' · ' . sprintf( _n( '%d table', '%d tables', $tables, 'reslvd-easy-backup' ), $tables );
        }
        return $counts;
    }

    private static function history( $storage ) {
        $history = array();
        foreach ( self::completed_files( $storage ) as $id => $path ) {
            $raw = @file_get_contents( substr( $path, 0, -4 ) . '.json' );
            $meta = false === $raw ? array() : json_decode( $raw, true );
            if ( ! is_array( $meta ) ) {
                $meta = array();
            }
            $history[] = array(
                'id' => $id,
                /* translators: Date and time format for wp_date(). */
                'date' => wp_date( __( 'M j, Y \a\t H:i', 'reslvd-easy-backup' ), isset( $meta['timestamp'] ) ? $meta['timestamp'] : ( filemtime( $path ) ?: time() ) ),
                'size' => size_format( filesize( $path ), 1 ),
                'counts' => self::history_counts( $meta ),
                'files' => isset( $meta['files'] ) ? (int) $meta['files'] : null,
                'tables' => isset( $meta['tables'] ) ? (int) $meta['tables'] : null,
            );
        }
        return $history;
    }

    private static function status( $job ) {
        $stage = $job['stage'];
        if ( 'scan' === $stage ) {
            $percent = 2;
            /* translators: %d: Number of files found. */
            $message = sprintf( __( 'Scanning files. Found %d.', 'reslvd-easy-backup' ), $job['total_files'] );
        } elseif ( 'files' === $stage ) {
            $percent = 10 + (int) ( 65 * $job['bytes_done'] / max( 1, $job['total_bytes'] ) );
            /* translators: 1: Files backed up, 2: Total number of files. */
            $message = sprintf( __( 'Files backed up: %1$d of %2$d', 'reslvd-easy-backup' ), $job['files_done'], $job['total_files'] );
        } elseif ( 'db_init' === $stage ) {
            $percent = 76;
            $message = __( 'Preparing the database export.', 'reslvd-easy-backup' );
        } elseif ( 'database' === $stage ) {
            $percent = 77 + (int) ( 17 * $job['table_index'] / max( 1, count( $job['tables'] ) ) );
            /* translators: 1: Completed tables, 2: Total number of tables. */
            $message = sprintf( __( 'Tables exported: %1$d of %2$d', 'reslvd-easy-backup' ), $job['table_index'], count( $job['tables'] ) );
        } elseif ( 'pack' === $stage || 'pack_db' === $stage || 'finish' === $stage ) {
            $percent = 96;
            $message = 'pack' === $stage || ( 'pack_db' === $stage && empty( $job['current']['offset'] ) )
                ? __( 'Finishing the ZIP archive.', 'reslvd-easy-backup' )
                : __( 'Adding the SQL export to the ZIP.', 'reslvd-easy-backup' );
        } elseif ( 'done' === $stage ) {
            $percent = 100;
            $message = __( 'Backup complete.', 'reslvd-easy-backup' );
        } else {
            $percent = 0;
            $message = isset( $job['error'] ) ? $job['error'] : __( 'Backup status unknown.', 'reslvd-easy-backup' );
        }
        return array( 'stage' => $stage, 'percent' => min( 100, $percent ), 'message' => $message, 'id' => $job['id'] );
    }

    private static function respond_error( $exception, $reset = false ) {
        wp_send_json_error( array( 'message' => $exception->getMessage(), 'reset' => (bool) $reset ), 400 );
    }

    public static function ajax_save() {
        self::authorize_ajax();
        // Duplicate the guard locally so static analysis can verify each POST consumer.
        check_ajax_referer( self::NONCE, 'nonce' );
        try {
            if ( get_option( self::ACTIVE, '' ) ) {
                throw new RuntimeException( __( 'You can change settings once the backup ends.', 'reslvd-easy-backup' ) );
            }
            $path = isset( $_POST['path'] ) && is_string( $_POST['path'] ) ? sanitize_text_field( wp_unslash( $_POST['path'] ) ) : '';
            $keep = 1;
            $scope = isset( $_POST['scope'] ) ? sanitize_key( wp_unslash( $_POST['scope'] ) ) : 'prefix';
            $email = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
            $notify = isset( $_POST['notify'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['notify'] ) );
            if ( 1 !== $keep ) {
                throw new RuntimeException( __( 'This version keeps one completed backup.', 'reslvd-easy-backup' ) );
            }
            if ( ! in_array( $scope, array( 'prefix', 'all' ), true ) ) {
                throw new RuntimeException( __( 'Invalid selection. Check Database tables in Settings.', 'reslvd-easy-backup' ) );
            }
            if ( $notify && ! is_email( $email ) ) {
                throw new RuntimeException( __( 'Enter a valid email address.', 'reslvd-easy-backup' ) );
            }
            $auto = isset( $_POST['automatic'] ) && '1' === $_POST['automatic'];
            $saved = self::settings();
            if ( $auto && ! isset( get_option( self::SETTINGS, array() )['path'] ) ) {
                try {
                    $path = self::automatic_storage();
                } catch ( RuntimeException $e ) {
                    // Direct export needs only the table selection. Never lose a saved path.
                    update_option( self::SETTINGS, array( 'automatic' => true, 'keep' => 1, 'scope' => $scope, 'email' => $email, 'notify' => $notify ), false );
                    wp_send_json_success( array( 'message' => $e->getMessage(), 'path' => '', 'history' => array() ) );
                }
            } elseif ( $auto && empty( $saved['automatic'] ) ) {
                $path = self::automatic_storage();
            } else {
                $path = self::secure_storage( $auto ? $saved['path'] : $path, true );
            }
            update_option( self::SETTINGS, array( 'automatic' => $auto, 'path' => $path, 'keep' => 1, 'scope' => $scope, 'email' => $email, 'notify' => $notify ), false );
            wp_send_json_success( array( 'message' => __( 'Settings saved.', 'reslvd-easy-backup' ), 'path' => $path, 'history' => self::history( $path ) ) );
        } catch ( Throwable $e ) {
            self::respond_error( $e );
        }
    }

    /** A limited, read-only check of saved settings; never a restore guarantee. */
    public static function ajax_preflight() {
        self::authorize_ajax();
        global $wpdb;
        try {
            self::ensure_compatible();
            $settings = self::settings( false );
            // Keep raw SQL diagnostics out of the JSON response even with WP_DEBUG_DISPLAY.
            $previous_suppression = $wpdb->suppress_errors( true );
            try {
                $tables = self::database_tables( $settings['scope'], false );
            } finally {
                $wpdb->suppress_errors( $previous_suppression );
            }
            wp_send_json_success( array(
                /* translators: %d: Number of selected database tables. */
                'message' => sprintf( __( 'PHP requirements passed. Selected database tables: %d.', 'reslvd-easy-backup' ), count( $tables ) ),
                'limits' => __( 'Files, free space, table contents and restore have not been tested.', 'reslvd-easy-backup' ),
                'table_count' => count( $tables ),
                'scope' => $settings['scope'],
            ) );
        } catch ( Throwable $e ) {
            self::respond_error( $e );
        }
    }

    public static function ajax_start() {
        self::authorize_ajax();
        $lock = null;
        try {
            self::ensure_compatible();
            // Reject unsupported database selections before creating a job or copying files.
            self::database_tables( self::settings()['scope'] );
            $storage = self::storage();
            $lock = self::lock( $storage );
            if ( get_option( self::ACTIVE, '' ) ) {
                throw new RuntimeException( __( 'A backup is in progress. Resume or cancel it first.', 'reslvd-easy-backup' ) );
            }
            $id = gmdate( 'Ymd-His' ) . '-' . bin2hex( random_bytes( 6 ) );
            $job = array(
                'id' => $id, 'created' => time(), 'stage' => 'scan',
                'dirs' => array( '' ), 'scanned_dirs' => 0,
                'total_files' => 0, 'total_bytes' => 0, 'files_done' => 0, 'bytes_done' => 0,
                'queue_position' => 0, 'current' => null, 'entries_count' => 0,
                'table_count' => 0, 'row_count' => 0, 'external_config' => false,
            );
            foreach ( array( 'queue', 'entries', 'partial' ) as $kind ) {
                $path = self::job_path( $storage, $id, $kind );
                if ( false === @file_put_contents( $path, '' ) ) {
                    throw new RuntimeException( __( 'Couldn’t create temporary files. Check free space and write permissions.', 'reslvd-easy-backup' ) );
                }
                // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_chmod -- Private backup files require strict POSIX permission checks (0600/0700).
                @chmod( $path, 0600 );
            }
            $entry = RESLVD_Easy_Backup_Zip::add_text( self::job_path( $storage, $id, 'partial' ), 'site/', '' );
            self::record_entry( $storage, $job, $entry );
            self::save_job( $storage, $job );
            update_option( self::ACTIVE, $id, false );
            wp_send_json_success( array( 'status' => self::status( $job ) ) );
        } catch ( Throwable $e ) {
            self::respond_error( $e );
        } finally {
            self::unlock( $lock );
        }
    }

    public static function ajax_step() {
        self::authorize_ajax();
        $lock = null;
        try {
            $storage = self::storage();
            $lock = self::lock( $storage );
            $id = (string) get_option( self::ACTIVE, '' );
            if ( ! $id ) {
                throw new RuntimeException( __( 'No backup in progress.', 'reslvd-easy-backup' ) );
            }
            $job = self::read_job( $storage, $id );
            self::assert_committed( $storage, $job );
            if ( 'scan' === $job['stage'] ) {
                self::scan( $storage, $job );
            } elseif ( 'files' === $job['stage'] ) {
                self::files( $storage, $job );
            } elseif ( 'db_init' === $job['stage'] ) {
                self::database_init( $storage, $job );
            } elseif ( 'database' === $job['stage'] ) {
                self::database( $storage, $job );
                if ( 'pack' === $job['stage'] ) {
                    $job['table_count'] = $job['table_index'];
                }
            } elseif ( 'pack' === $job['stage'] ) {
                self::pack( $storage, $job );
            } elseif ( 'pack_db' === $job['stage'] ) {
                self::pack_database( $storage, $job );
            } elseif ( 'finish' === $job['stage'] ) {
                self::finalize( $storage, $job );
            } else {
                throw new RuntimeException( __( 'Can’t resume. Start a new backup.', 'reslvd-easy-backup' ) );
            }
            $response = array( 'status' => self::status( $job ) );
            if ( 'done' === $job['stage'] ) {
                $response['history'] = self::history( $storage );
                $response['notification'] = isset( $job['notification'] ) ? $job['notification'] : array( 'state' => 'unknown', 'message' => __( 'Email status unknown. Check your inbox.', 'reslvd-easy-backup' ) );
            } else {
                self::save_job( $storage, $job );
            }
            wp_send_json_success( $response );
        } catch ( Throwable $e ) {
            // A failed step may have partially written bytes. Never resume such a job.
            // A network error without a server-side failure retains its committed state.
            if ( $lock && ! empty( $id ) ) {
                try {
                    self::cleanup_job( $storage, $id );
                    delete_option( self::ACTIVE );
                    self::notify_backup( 'failure', $e->getMessage() );
                } catch ( Throwable $cleanup_error ) {
                    // Preserve original error for administrator.
                }
            }
            self::respond_error( $e, (bool) $lock && ! empty( $id ) );
        } finally {
            self::unlock( $lock );
        }
    }

    public static function ajax_cancel() {
        self::authorize_ajax();
        $lock = null;
        try {
            $storage = self::storage();
            $lock = self::lock( $storage );
            $id = (string) get_option( self::ACTIVE, '' );
            if ( $id ) {
                self::cleanup_job( $storage, $id );
                delete_option( self::ACTIVE );
            }
            wp_send_json_success( array( 'message' => __( 'Backup canceled. Temporary files removed.', 'reslvd-easy-backup' ) ) );
        } catch ( Throwable $e ) {
            self::respond_error( $e );
        } finally {
            self::unlock( $lock );
        }
    }

    public static function ajax_delete() {
        self::authorize_ajax();
        // Duplicate the guard locally so static analysis can verify each POST consumer.
        check_ajax_referer( self::NONCE, 'nonce' );
        $lock = null;
        try {
            $storage = self::storage();
            $lock = self::lock( $storage );
            $id = isset( $_POST['id'] ) && is_string( $_POST['id'] ) ? sanitize_text_field( wp_unslash( $_POST['id'] ) ) : '';
            $path = self::existing_backup_path( $storage, $id );
            // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- Remove only validated files in the private, owner-verified backup directory.
            if ( ! is_file( $path ) || is_link( $path ) || ! @unlink( $path ) ) {
                throw new RuntimeException( __( 'Couldn’t delete the backup. Check write permissions on the backup folder.', 'reslvd-easy-backup' ) );
            }
            // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- Remove only validated files in the private, owner-verified backup directory.
            @unlink( substr( $path, 0, -4 ) . '.json' );
            wp_send_json_success( array( 'message' => __( 'Backup deleted from the server.', 'reslvd-easy-backup' ), 'history' => self::history( $storage ) ) );
        } catch ( Throwable $e ) {
            self::respond_error( $e );
        } finally {
            self::unlock( $lock );
        }
    }

    /** Build an authenticated POST download form without a URL-encoded nonce. */
    private static function download_form( $id ) {
        ?>
        <form class="rb-download-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="reslvd_easy_backup_download">
            <input type="hidden" name="id" value="<?php echo esc_attr( $id ); ?>">
            <?php wp_nonce_field( self::NONCE, 'nonce' ); ?>
            <button type="submit" class="button rb-download-link"><svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-download"></use></svg><?php esc_html_e( 'Download ZIP', 'reslvd-easy-backup' ); ?></button>
        </form>
        <?php
    }

    public static function download() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You don’t have permission to do that.', 'reslvd-easy-backup' ), '', array( 'response' => 403 ) );
        }
        // The backup and download use exactly the same nonce action and login session.
        // Sending a POST form avoids HTML-entity corruption (&amp;) in long GET links.
        if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) && is_string( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '' ) ) {
            wp_die( esc_html__( 'Click “Download ZIP” in RESLVD Easy Backup.', 'reslvd-easy-backup' ), '', array( 'response' => 405 ) );
        }
        $nonce = isset( $_POST['nonce'] ) && is_string( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
        if ( ! wp_verify_nonce( $nonce, self::NONCE ) ) {
            wp_die( esc_html__( 'Session expired. Reopen RESLVD Easy Backup and try downloading again.', 'reslvd-easy-backup' ), '', array( 'response' => 403 ) );
        }
        $id = isset( $_POST['id'] ) && is_string( $_POST['id'] ) ? sanitize_text_field( wp_unslash( $_POST['id'] ) ) : '';
        try {
            $storage = self::storage();
            $path = self::existing_backup_path( $storage, $id );
            if ( ! is_file( $path ) || is_link( $path ) || ! is_readable( $path ) ) {
                throw new RuntimeException( __( 'ZIP missing or unreadable. Reload the page.', 'reslvd-easy-backup' ) );
            }
            while ( ob_get_level() ) {
                ob_end_clean();
            }
            if ( function_exists( 'set_time_limit' ) ) {
                // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged -- Permit large authenticated downloads when host configuration allows.
                @set_time_limit( 0 );
            }
            nocache_headers();
            status_header( 200 );
            header( 'Content-Type: application/zip' );
            header( 'Content-Disposition: attachment; filename="' . basename( $path ) . '"' );
            header( 'Content-Length: ' . filesize( $path ) );
            header( 'Cache-Control: private, no-store, no-cache, must-revalidate' );
            header( 'Pragma: no-cache' );
            header( 'X-Content-Type-Options: nosniff' );
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streamed backup requires a seekable file handle or an OS flock; WP_Filesystem loads whole files.
            $handle = @fopen( $path, 'rb' );
            if ( ! $handle ) {
                exit;
            }
            while ( ! feof( $handle ) && ! connection_aborted() ) {
                // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread -- Read a bounded chunk: WP_Filesystem get_contents loads entire potentially multi-GB backup.
                $part = fread( $handle, 1024 * 1024 );
                if ( false === $part ) {
                    break;
                }
                echo $part; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- binary download.
                flush();
            }
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the streaming file handle and release its operating-system resources.
            fclose( $handle );
            exit;
        } catch ( Throwable $e ) {
            wp_die( esc_html( $e->getMessage() ) );
        }
    }

    private static function review_invitation() {
        ?>
        <aside class="rb-invite rb-review" id="rb-review" aria-labelledby="rb-review-title">
            <svg class="rb-review-star" viewBox="0 0 144 120" width="144" height="120" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="rb-star-rim" x1=".2" y1="0" x2=".7" y2="1">
                        <stop stop-color="#ffc340"/><stop offset=".57" stop-color="#ff9d16"/><stop offset="1" stop-color="#ef6818"/>
                    </linearGradient>
                    <radialGradient id="rb-star-gold" cx=".4" cy=".2" r=".81">
                        <stop stop-color="#fff790"/><stop offset=".51" stop-color="#ffdc31"/><stop offset=".85" stop-color="#ffb118"/><stop offset="1" stop-color="#ff9716"/>
                    </radialGradient>
                    <radialGradient id="rb-star-shadow">
                        <stop stop-color="#cc5718" stop-opacity=".34"/><stop offset="1" stop-color="#ed7f23" stop-opacity="0"/>
                    </radialGradient>
                    <path id="rb-star-shape" d="M63 16 Q71 -1 80 16 L91 37 L114 40 Q133 42 119 56 L102 72 L106 94 Q109 112 92 103 L71.5 92 L51 103 Q34 112 37 94 L41 72 L24 56 Q10 42 29 40 L52 37 Z"/>
                    <path id="rb-star-flash" d="M0 -11 C1.5 -3 3 -1.5 10 0 C3 1.5 1.5 3 0 11 C-1.5 3 -3 1.5 -10 0 C-3 -1.5 -1.5 -3 0 -11Z"/>
                </defs>
                <ellipse class="rb-star-shadow" cx="70" cy="109" rx="45" ry="9" fill="url(#rb-star-shadow)"/>
                <g class="rb-star-float">
                    <g transform="rotate(-9 71 62)">
                        <use href="#rb-star-shape" transform="translate(0 4)" fill="url(#rb-star-rim)" stroke="#ec8515" stroke-width="1.5"/>
                        <use href="#rb-star-shape" fill="url(#rb-star-gold)" stroke="#ffa819" stroke-width="1.6" stroke-linejoin="round"/>
                        <path d="M50 42 30 45Q25 46 29 50M62 30l6-11q4-8 7-1" fill="none" stroke="#fffad3" stroke-width="4" opacity=".9" stroke-linecap="round"/>
                        <path d="M44 92 47 75M94 41l15 2" fill="none" stroke="#fff292" stroke-width="3" opacity=".6" stroke-linecap="round"/>
                        <g fill="#ff7c56" opacity=".78">
                            <ellipse cx="52" cy="67" rx="7.5" ry="4.6"/><ellipse cx="92" cy="67" rx="7.5" ry="4.6"/>
                        </g>
                        <g fill="#341943">
                            <g class="rb-star-eye">
                                <ellipse cx="58" cy="57" rx="4.2" ry="6"/><circle cx="59" cy="55" r="1.5" fill="#fff"/>
                            </g>
                            <g class="rb-star-eye rb-star-right">
                                <ellipse cx="86" cy="57" rx="4.2" ry="6"/><circle cx="87" cy="55" r="1.5" fill="#fff"/>
                            </g>
                            <path class="rb-star-wink" d="M81 59Q86 52 91 59" fill="none" stroke="#341943" stroke-width="3.6" stroke-linecap="round"/>
                            <path d="M63.5 67Q71.5 70 79.5 67Q82 66 81 69C78 81 65 81 62 69Q61 66 63.5 67Z"/>
                            <path d="M66.5 75Q71 70 77 74.5Q72 80.5 66.5 75Z" fill="#ff7990"/>
                        </g>
                    </g>
                </g>
                <g transform="translate(118 16)"><use class="rb-star-glint" href="#rb-star-flash" fill="#9224cf"/></g>
                <g transform="translate(15 35) scale(.65)"><use class="rb-star-glint" href="#rb-star-flash" fill="#ff9917"/></g>
                <g transform="translate(133 79) scale(.66)"><use class="rb-star-glint" href="#rb-star-flash" fill="#ff931c"/></g>
                <g transform="translate(23 87) scale(.49)"><use class="rb-star-glint" href="#rb-star-flash" fill="#681ae4"/></g>
                <circle cx="129" cy="29" r="2.5" fill="#ff8e43"/><circle cx="31" cy="22" r="2" fill="#a870f9"/>
            </svg>
            <div class="rb-review-copy">
                <h2 id="rb-review-title"><?php esc_html_e( 'How’s Easy Backup working for you?', 'reslvd-easy-backup' ); ?></h2>
                <p><?php esc_html_e( 'What worked well? What could be better? Your honest review helps other WordPress users.', 'reslvd-easy-backup' ); ?> <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-heart"></use></svg></p>
            </div>
            <a class="rb-review-link" href="<?php echo esc_url( 'https://wordpress.org/support/plugin/reslvd-easy-backup/reviews/#new-post' ); ?>" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e( 'Leave a review', 'reslvd-easy-backup' ); ?>
                <span class="screen-reader-text"><?php esc_html_e( 'on WordPress.org (opens in a new tab)', 'reslvd-easy-backup' ); ?></span>
                <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-external"></use></svg>
            </a>
        </aside>
        <?php
    }

    private static function community_links() {
        $coffee_url = plugins_url( 'assets/coffee.svg', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' );
        // Give the animation a separate cache entry from the static admin menu icon.
        $animated_url = add_query_arg( 'ver', RESLVD_EASY_BACKUP_VERSION, $coffee_url ) . '#animate';
        ?>
        <div class="rb-community">
            <aside class="rb-invite rb-coffee" id="rb-support" tabindex="-1" aria-labelledby="rb-coffee-title">
                <picture>
                    <source media="(prefers-reduced-motion: no-preference)" srcset="<?php echo esc_url( $animated_url ); ?>">
                    <img class="rb-coffee-cup" src="<?php echo esc_url( $coffee_url ); ?>" width="144" height="120" alt="" />
                </picture>
                <div>
                    <h2 id="rb-coffee-title"><?php esc_html_e( 'Buy me a coffee, or two!', 'reslvd-easy-backup' ); ?></h2>
                    <p><?php esc_html_e( 'Your donation helps me improve Easy Backup.', 'reslvd-easy-backup' ); ?><br>
                        <?php esc_html_e( 'Thank you very much', 'reslvd-easy-backup' ); ?>&nbsp;<svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-heart"></use></svg></p>
                </div>
                <a class="rb-donate" href="<?php echo esc_url( self::DONATE_URL ); ?>" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Donate via PayPal', 'reslvd-easy-backup' ); ?>
                    <span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'reslvd-easy-backup' ); ?></span>
                    <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-external"></use></svg>
                </a>
            </aside>
            <?php if ( self::show_pro_comparison() ) : ?>
                <a class="rb-pro-link" id="rb-pro-again" href="#rb-pro" hidden><?php echo self::pro_badge(); ?><?php esc_html_e( 'Compare Free & Pro', 'reslvd-easy-backup' ); ?> <span aria-hidden="true">→</span></a>
            <?php endif; ?>
        </div>
        <?php
    }

    public static function page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $settings = self::settings();
        $error = '';
        $storage = '';
        $history = array();
        try {
            self::ensure_compatible();
            $storage = self::storage();
            $settings = self::settings();
            $history = self::history( $storage );
        } catch ( Throwable $e ) {
            $error = $e->getMessage();
        }
        global $wpdb;
        ?>
        <div class="wrap reslvd-easy-backup" id="reslvd-easy-backup-app">
            <svg class="rb-glyphs" width="0" height="0" aria-hidden="true" focusable="false">
                <defs>
                    <path id="rb-glyph-external" d="M5 19 19 5M6.5 5H19v12.5"></path>
                    <path id="rb-glyph-heart" d="M12 20.5 3.8 12.3C-1.6 6.9 6.6-.9 12 5.6 17.4-.9 25.6 6.9 20.2 12.3Z"></path>
                    <path id="rb-glyph-backup" d="M3 11a9 9 0 1 1 2.2 7M3 5v6h6m.1 1.4 2.1 2.1 4.2-4.3"></path>
                    <path id="rb-glyph-archive" d="M3 6.5 12 2l9 4.5-9 4.6-9-4.6Zm0 5.3 9 4.6 9-4.6M3 17.2l9 4.6 9-4.6"></path>
                    <path id="rb-glyph-settings" d="M3 7h3m6 0h9M3 17h9m6 0h3M12 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM18 17a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path>
                    <path id="rb-glyph-info" d="M21.5 12a9.5 9.5 0 1 1-19 0 9.5 9.5 0 0 1 19 0ZM12 11v5m0-8.5v.1"></path>
                    <path id="rb-glyph-download" d="M12 3v12m-5-5 5 5 5-5M3.5 15.5v2.8a2.2 2.2 0 0 0 2.2 2.2h12.6a2.2 2.2 0 0 0 2.2-2.2v-2.8"></path>
                    <path id="rb-glyph-delete" d="M3.5 6h17M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M5.5 6l1 13a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2l1-13M10 10v7m4-7v7"></path>
                    <path id="rb-glyph-check" d="M5 12.5 9.5 17 19 7.5"></path>
                    <path id="rb-glyph-mail" d="M5 4.5h14a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-11a2 2 0 0 1 2-2Zm-2 2L12 13l9-6.5"></path>
                </defs>
            </svg>
            <div class="rb-shell">
                <div class="rb-heading">
                    <div class="rb-heading-main">
                        <a class="rb-brand-logo" href="<?php echo esc_url( self::PRODUCT_URL ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Easy Backup Free on RESLVD.com (opens in a new tab)', 'reslvd-easy-backup' ); ?>">
                            <img src="<?php echo esc_url( plugins_url( 'assets/reslvd-logo.svg', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ) ); ?>" alt="RESLVD" width="255" height="37" />
                            <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-external"></use></svg>
                        </a>
                        <h1>
                            <span class="screen-reader-text">RESLVD </span>
                            <img src="<?php echo esc_url( plugins_url( 'assets/easy-backup.svg', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ) ); ?>" alt="Easy Backup" width="353" height="63" />
                            <span class="rb-edition"><?php esc_html_e( 'FREE VERSION', 'reslvd-easy-backup' ); ?></span>
                        </h1>
                        <div class="rb-intro">
                            <p><?php esc_html_e( 'Manual backup', 'reslvd-easy-backup' ); ?> <span aria-hidden="true">·</span> v<?php echo esc_html( RESLVD_EASY_BACKUP_VERSION ); ?></p>
                            <div class="rb-guide">
                                <a href="<?php echo esc_url( self::TOUR_URL ); ?>" target="_blank" rel="noopener noreferrer">
                                    <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9.5"/><path d="M10 8.5v7l5.5-3.5Z" fill="currentColor" stroke="none"/></svg>
                                    <?php esc_html_e( '20-second tour', 'reslvd-easy-backup' ); ?>
                                    <span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'reslvd-easy-backup' ); ?></span>
                                </a>
                                <button type="button" hidden data-url="<?php echo esc_url( self::PRODUCT_URL ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'reslvd-easy-backup' ); ?>" aria-label="<?php esc_attr_e( 'Copy the link to the product page', 'reslvd-easy-backup' ); ?>" title="<?php esc_attr_e( 'Copy the link to the product page', 'reslvd-easy-backup' ); ?>">
                                    <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <rect x="8" y="8" width="12" height="13" rx="2"/><path d="M5 16H4a1 1 0 0 1-1-1V5a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                    </svg>
                                    <span><?php esc_html_e( 'Copy product link', 'reslvd-easy-backup' ); ?></span>
                                </button>
                                <span role="status"></span>
                            </div>
                        </div>
                    </div>
                    <div class="rb-art" aria-hidden="true">
                        <img src="<?php echo esc_url( plugins_url( 'assets/backup.svg', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ) ); ?>" alt="" width="360" height="220" />
                    </div>
                </div>

                <div id="rb-notice" class="rb-notice" role="status" aria-live="polite" hidden></div>
                <?php if ( $error ) : ?>
                    <div class="notice notice-info inline" id="reb-storage-help"><p><?php echo esc_html( $error ); ?></p></div>
                <?php endif; ?>



                <div class="rb-card rb-primary" id="rb-backups" tabindex="-1">
                    <div class="rb-card-top">
                        <div>
                            <h2><?php esc_html_e( 'Back up your site', 'reslvd-easy-backup' ); ?></h2>
                            <p id="rb-scope-summary">
                                <?php
                                $prefix_only = 'prefix' === $settings['scope'];
                                /* translators: %s: Database table prefix. */
                                $prefix_description = sprintf( __( 'WordPress files and tables with the prefix “%s”.', 'reslvd-easy-backup' ), $wpdb->prefix );
                                $all_description    = __( 'WordPress files and all tables in this database, including those used by other apps.', 'reslvd-easy-backup' );
                                ?>
                                <span data-scope="prefix" <?php echo $prefix_only ? '' : 'hidden'; ?>><?php echo esc_html( $prefix_description ); ?></span>
                                <span data-scope="all" <?php echo $prefix_only ? 'hidden' : ''; ?>><?php echo esc_html( $all_description ); ?></span>
                            </p>
                        </div>
                        <span class="rb-card-icon" aria-hidden="true">
                            <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-backup"></use></svg>
                        </span>
                    </div>

                    <div class="rb-progress" id="rb-progress" <?php echo get_option( self::ACTIVE, '' ) ? '' : 'hidden'; ?>>
                        <div class="rb-progress-track"><div id="rb-progress-fill"></div></div>
                        <div class="rb-progress-text"><span id="rb-progress-message"><?php esc_html_e( 'You can resume your backup.', 'reslvd-easy-backup' ); ?></span><strong id="rb-progress-percent">0%</strong></div>
                    </div>

                    <?php if ( ! $error ) : ?><strong class="reb-storage-ok">✓ <?php echo esc_html( __('Server folder ready', 'reslvd-easy-backup') ); ?></strong><?php endif; ?>
                    <div class="rb-actions">
                        <button type="button" class="button button-primary button-hero" id="rb-start" <?php disabled( (bool) $error || (bool) get_option( self::ACTIVE, '' ) ); ?>><?php esc_html_e( 'Create backup', 'reslvd-easy-backup' ); ?></button>
                        <button type="button" class="button button-primary" id="rb-resume" <?php echo get_option( self::ACTIVE, '' ) ? '' : 'hidden'; ?>><?php esc_html_e( 'Resume', 'reslvd-easy-backup' ); ?></button>
                        <button type="button" class="button" id="rb-cancel" <?php echo get_option( self::ACTIVE, '' ) ? '' : 'hidden'; ?>><?php esc_html_e( 'Cancel', 'reslvd-easy-backup' ); ?></button>
                        <span class="rb-inline-note">
                            <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-info"></use></svg>
                            <?php esc_html_e( 'Your last backup stays available until the new one is ready.', 'reslvd-easy-backup' ); ?>
                        </span>
                    </div>
                    <div class="reb-portable">
                        <div class="reb-portable-actions">
                            <button type="button" class="button <?php echo $error ? 'button-primary' : ''; ?>" id="reb-direct"><?php echo esc_html( __('Save ZIP to computer', 'reslvd-easy-backup') ); ?></button>
                            <button type="button" class="button" id="reb-stop" hidden><?php echo esc_html( __('Cancel', 'reslvd-easy-backup') ); ?></button>
                            <span id="reb-size" role="status"></span>
                        </div>
                        <p id="reb-buffer" hidden><?php esc_html_e('The browser encrypts temporary data with AES-GCM.', 'reslvd-easy-backup'); ?></p>
                        <p><?php echo esc_html( __('Keep this tab open and wait until the backup finishes before editing your site. Store the unencrypted ZIP securely.', 'reslvd-easy-backup') ); ?></p>
                    </div>
                    <p>
                        <a class="button" href="<?php echo esc_url( self::restore_guide_url() ); ?>" target="_blank" rel="noopener noreferrer">
                            <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-info"></use></svg>
                            <?php esc_html_e( 'Manual restore with a guide', 'reslvd-easy-backup' ); ?>
                            <span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'reslvd-easy-backup' ); ?></span>
                        </a>
                    </p>
                    <div class="rb-setup-check">
                        <button type="button" class="button" id="rb-preflight" aria-controls="rb-preflight-result"><?php esc_html_e( 'Check saved backup setup', 'reslvd-easy-backup' ); ?></button>
                        <p class="description"><?php esc_html_e( 'Checks PHP and the saved table selection without creating a backup. Save changed settings before checking.', 'reslvd-easy-backup' ); ?></p>
                        <div id="rb-preflight-result" class="notice notice-info inline" role="status" aria-live="polite" aria-atomic="true" hidden></div>
                    </div>
                </div>

                <div class="rb-card">
                    <div class="rb-card-top">
                        <div>
                            <h2><?php esc_html_e( 'Latest backup', 'reslvd-easy-backup' ); ?></h2>
                            <p><?php esc_html_e( 'The server keeps only your last completed backup. You can download it again anytime.', 'reslvd-easy-backup' ); ?></p>
                        </div>
                        <div class="rb-card-count">
                            <span class="rb-count" id="rb-count"><?php echo esc_html( count( $history ) ); ?></span>
                            <span class="rb-card-icon" aria-hidden="true">
                                <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-archive"></use></svg>
                            </span>
                        </div>
                    </div>
                    <div id="rb-history">
                        <?php if ( ! $history ) : ?>
                            <p class="rb-empty"><?php esc_html_e( 'Your first backup will appear here when it’s ready.', 'reslvd-easy-backup' ); ?></p>
                        <?php else : ?>
                            <?php foreach ( $history as $item ) : ?>
                                <div class="rb-history-item">
                                    <div>
                                        <strong><?php echo esc_html( $item['date'] ); ?></strong>
                                        <span><?php echo esc_html( $item['size'] . $item['counts'] ); ?></span>
                                    </div>
                                    <div class="rb-history-actions">
                                        <?php self::download_form( $item['id'] ); ?>
                                        <button type="button" class="button rb-delete" data-id="<?php echo esc_attr( $item['id'] ); ?>"><svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-delete"></use></svg><?php esc_html_e( 'Delete', 'reslvd-easy-backup' ); ?></button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <?php
                if ( self::show_pro_comparison() ) {
                    require RESLVD_EASY_BACKUP_DIR . 'includes/pro-comparison.php';
                }
                ?>

                <div class="rb-card" id="rb-settings-panel" tabindex="-1">
                    <div class="rb-card-top">
                        <div>
                            <h2><?php esc_html_e( 'Settings', 'reslvd-easy-backup' ); ?></h2>
                            <p><?php esc_html_e( 'Choose a folder, database tables and an email address.', 'reslvd-easy-backup' ); ?></p>
                        </div>
                        <span class="rb-card-icon" aria-hidden="true">
                            <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-settings"></use></svg>
                        </span>
                    </div>
                    <form id="rb-settings" autocomplete="off">
                        <label class="rb-toggle reb-auto-field"><input type="checkbox" name="automatic" id="reb-auto" value="1" <?php checked(!empty($settings['automatic']) || !isset(get_option(self::SETTINGS,[])['path'])); ?>><span><?php echo esc_html( __('Choose the backup folder automatically', 'reslvd-easy-backup') ); ?></span></label>
                        <div id="reb-custom">
                        <div class="rb-field">
                            <label for="rb-path"><?php esc_html_e( 'Backup folder', 'reslvd-easy-backup' ); ?> <span>– <?php esc_html_e( 'absolute path outside the web root', 'reslvd-easy-backup' ); ?></span></label>
                            <input id="rb-path" name="path" type="text" value="<?php echo esc_attr( $settings['path'] ); ?>" required spellcheck="false">
                            <small><?php esc_html_e( 'Use a path like /home/account/backups, outside public_html, www and wp-content. The plugin creates the folder if needed.', 'reslvd-easy-backup' ); ?></small>
                        </div>

                        </div>
                        <div class="rb-grid">
                            <div class="rb-field">
                                <label for="rb-scope"><?php esc_html_e( 'Database tables', 'reslvd-easy-backup' ); ?></label>
                                <select id="rb-scope" name="scope">
                                    <option value="prefix" <?php selected( $settings['scope'], 'prefix' ); ?>><?php esc_html_e( 'With WordPress prefix', 'reslvd-easy-backup' ); ?></option>
                                    <option value="all" <?php selected( $settings['scope'], 'all' ); ?>><?php esc_html_e( 'All tables', 'reslvd-easy-backup' ); ?></option>
                                </select>
                                <small><?php
                                    /* translators: %s: Database table prefix, wrapped in code tags. */
                                    printf( esc_html__( 'Your site’s prefix is “%s”. “All tables” includes tables used by other apps.', 'reslvd-easy-backup' ), '<code>' . esc_html( $wpdb->prefix ) . '</code>' );
                                ?></small>
                            </div>
                            <div class="rb-field">
                                <label for="rb-email"><?php esc_html_e( 'Email address', 'reslvd-easy-backup' ); ?></label>
                                <input id="rb-email" name="email" type="email" value="<?php echo esc_attr( $settings['email'] ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
                                <small><?php esc_html_e( 'Defaults to your WordPress admin email. Send a test email to check delivery.', 'reslvd-easy-backup' ); ?></small>
                                <label class="rb-toggle" for="rb-notify"><input type="checkbox" id="rb-notify" name="notify" value="1" <?php checked( ! empty( $settings['notify'] ) ); ?>> <?php esc_html_e( 'Email me when a backup succeeds or fails', 'reslvd-easy-backup' ); ?></label>
                            </div>
                        </div>

                        <div class="rb-system">
                            <div><span><?php esc_html_e( 'WordPress folder', 'reslvd-easy-backup' ); ?></span><code><?php echo esc_html( self::root() ); ?></code></div>
                            <div><span><?php esc_html_e( 'Database and prefix', 'reslvd-easy-backup' ); ?></span><code><?php echo esc_html( DB_NAME ); ?> / <?php echo esc_html( $wpdb->prefix ); ?></code></div>
                            <div><span>PHP</span><code><?php echo esc_html( PHP_VERSION ); ?> / <?php echo PHP_INT_SIZE >= 8 ? esc_html__( '64-bit', 'reslvd-easy-backup' ) : esc_html__( '32-bit', 'reslvd-easy-backup' ); ?></code></div>
                            <div>
                                <span><?php esc_html_e( 'Retention', 'reslvd-easy-backup' ); ?></span>
                                <div>
                                    <code><?php esc_html_e( 'Latest completed backup', 'reslvd-easy-backup' ); ?></code>
                                    <?php if ( self::show_pro_comparison() ) : ?>
                                        <a class="rb-pro-link" href="#rb-pro"><?php echo self::pro_badge(); ?><?php esc_html_e( 'Explore Pro for up to 90 restore points', 'reslvd-easy-backup' ); ?> <span aria-hidden="true">→</span></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="rb-setting-actions">
                            <button class="button button-secondary" type="submit" id="rb-save"><?php esc_html_e( 'Save settings', 'reslvd-easy-backup' ); ?></button>
                            <button class="button" type="button" id="rb-test-email"><svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-mail"></use></svg><?php esc_html_e( 'Send test email', 'reslvd-easy-backup' ); ?></button>
                        </div>
                    </form>
                </div>

                <?php
                self::review_invitation();
                self::community_links();
                ?>
                <p class="rb-footer"><?php
                    /* translators: 1: Site directory, 2: Database export, 3: Manifest file. */
                    printf(
                        esc_html__( 'The ZIP contains %1$s, %2$s and %3$s. It may include credentials. Keep a copy somewhere safe off the server. Restores are manual.', 'reslvd-easy-backup' ),
                        '<code>site/</code>', '<code>database.sql.gz</code>', '<code>manifest.json</code>'
                    );
                ?></p>
            </div>
        </div>
        <?php
    }
}
