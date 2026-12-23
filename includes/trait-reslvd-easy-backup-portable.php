<?php
defined( 'ABSPATH' ) || exit;

/**
 * A standalone ZIP64 export. Only the browser keeps the central directory.
 * Signed, short-lived cursors let each request resume without a work folder,
 * a DB option or a client-supplied path. No WP file is modified by this mode.
 */
trait RESLVD_Easy_Backup_Portable {
    private static $portable_sql = '';

    public static function portable_download() {
        self::authorize_ajax();
        nocache_headers();
        try {
            self::ensure_compatible();
            if ( ( ! is_ssl() && ! in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) ) || ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || get_option( self::ACTIVE ) || ! current_user_can( 'install_plugins' ) ) {
                throw new RuntimeException();
            }
            $cursor = isset( $_POST['cursor'] ) && is_string( $_POST['cursor'] ) ? wp_unslash( $_POST['cursor'] ) : '';
            $mode = isset( $_POST['mode'] ) && is_string( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : '';
            $result = self::portable_chunk( $cursor, $mode );
        } catch ( Throwable $e ) {
            wp_send_json_error( array( 'message' => __( 'Export stopped. Check access, available space and the selected files.', 'reslvd-easy-backup' ) ), 400 );
        }
        wp_send_json_success( $result );
    }

    private static function portable_chunk( $cursor, $mode ) {
        global $wpdb, $wp_version;
        $root = self::root();
        $scope = isset( $_POST['scope'] ) && is_string( $_POST['scope'] )
            ? sanitize_key( wp_unslash( $_POST['scope'] ) ) : self::settings()['scope'];
        if ( ! in_array( $scope, array( 'prefix', 'all' ), true ) ) {
            throw new RuntimeException();
        }
        $context = array( self::PAGE, $root, home_url( '/' ), $wpdb->prefix, $scope, get_current_user_id(), wp_get_session_token() );
        $key = hash_hmac( 'sha256', wp_json_encode( $context ), wp_salt( 'auth' ), true );
        if ( '' === $cursor ) {
            if ( 'full' !== $mode ) {
                throw new RuntimeException();
            }
            // Check the actual download selection before sending any archive bytes.
            self::database_tables( $scope );
            $state = array(
                'mode' => $mode, 'dirs' => array( array( '', 0, '' ) ), 'stage' => 'files',
                'offset' => 0, 'count' => 0, 'central' => 0, 'files' => 0, 'outer' => false,
                'db' => array( 'id' => gmdate( 'Ymd-His' ) . '-' . bin2hex( random_bytes( 6 ) ) ),
            );
        } else {
            if ( strlen( $cursor ) > 2097152 || ! hash_equals( hash_hmac( 'sha256', substr( $cursor, 64 ), $key ), substr( $cursor, 0, 64 ) ) ) {
                throw new RuntimeException();
            }
            $state = json_decode( base64_decode( substr( $cursor, 64 ), true ), true, 32, JSON_THROW_ON_ERROR );
            if ( $state['until'] < time() || $mode !== $state['mode'] ) {
                throw new RuntimeException();
            }
        }
        $out = '';
        $central = '';
        $tail = '';
        $deadline = microtime( true ) + 1.5;
        $budget = 2 * 1024 * 1024;
        $listings = array();
        $visited = 0;
        while ( 'done' !== $state['stage'] && strlen( $out ) < $budget && microtime( true ) < $deadline && ++$visited < 512 ) {
            if ( isset( $state['file'] ) ) {
                list( $file, $size, $stamp ) = $state['file'];
                clearstatcache( true, $file );
                if ( is_link( $file ) || realpath( $file ) !== $file || ! is_file( $file ) || filesize( $file ) !== $size || filemtime( $file ) !== $stamp ) {
                    throw new RuntimeException();
                }
                $pos = $state['entry']['bytes'];
                if ( $size > $pos ) {
                    $fp = @fopen( $file, 'rb' );
                    if ( ! $fp ) {
                        throw new RuntimeException();
                    }
                    try {
                        if ( 0 !== fseek( $fp, $pos ) ) {
                            throw new RuntimeException();
                        }
                        $bytes = fread( $fp, min( $size - $pos, $budget - strlen( $out ) ) );
                        if ( false === $bytes || '' === $bytes ) {
                            throw new RuntimeException();
                        }
                        self::portable_data( $state, $out, $bytes );
                    } finally {
                        fclose( $fp );
                    }
                }
                if ( $state['entry']['bytes'] === $size ) {
                    self::portable_end( $state, $out, $central );
                    unset( $state['file'] );
                    ++$state['files'];
                }
                continue;
            }
            if ( 'files' === $state['stage'] && $state['dirs'] ) {
                $i = count( $state['dirs'] ) - 1;
                list( $rel, $at, $signature ) = $state['dirs'][ $i ];
                $dir = $root . ( '' === $rel ? '' : DIRECTORY_SEPARATOR . str_replace( '/', DIRECTORY_SEPARATOR, $rel ) );
                if ( ! isset( $listings[ $dir ] ) ) {
                    if ( realpath( $dir ) !== $dir || is_link( $dir ) || false === ( $items = @scandir( $dir ) ) ) {
                        throw new RuntimeException();
                    }
                    $listings[ $dir ] = array_values( array_diff( $items, array( '.', '..' ) ) );
                    $hash = hash( 'sha256', implode( "\0", $items ) );
                    if ( $signature && $signature !== $hash ) {
                        throw new RuntimeException();
                    }
                    $state['dirs'][ $i ][2] = $hash;
                }
                if ( ! isset( $listings[ $dir ][ $at ] ) ) {
                    array_pop( $state['dirs'] );
                    unset( $listings[ $dir ] );
                    continue;
                }
                ++$state['dirs'][ $i ][1];
                $name = $listings[ $dir ][ $at ];
                $relative = '' === $rel ? $name : $rel . '/' . $name;
                if ( '.maintenance' === $relative ) {
                    continue;
                }
                $file = $dir . DIRECTORY_SEPARATOR . $name;
                if ( is_link( $file ) || realpath( $file ) !== $file || ! is_readable( $file ) || ( ! is_dir( $file ) && ! is_file( $file ) ) ) {
                    throw new RuntimeException();
                }
                if ( is_dir( $file ) ) {
                    self::portable_start( $state, $out, 'site/' . $relative . '/' );
                    self::portable_end( $state, $out, $central );
                    $state['dirs'][] = array( $relative, 0, '' );
                } else {
                    self::portable_start( $state, $out, 'site/' . $relative );
                    $state['file'] = array( $file, filesize( $file ), filemtime( $file ) );
                }
                continue;
            }
            if ( 'files' === $state['stage'] ) {
                $state['stage'] = 'database';
                $outer = dirname( $root ) . DIRECTORY_SEPARATOR . 'wp-config.php';
                if ( ! is_file( $root . '/wp-config.php' )
                    && @is_file( $outer ) && ! @is_file( dirname( $root ) . '/wp-settings.php' ) ) {
                    self::portable_start( $state, $out, 'external-config/wp-config.php' );
                    $state['file'] = array( $outer, filesize( $outer ), filemtime( $outer ) );
                    $state['outer'] = true;
                }
                continue;
            }
            $job = &$state['db'];
            if ( 'database' === $state['stage'] ) {
                self::$portable_sql = '';
                if ( ! isset( $job['stage'] ) ) {
                    self::portable_start( $state, $out, 'database.sql.gz' );
                    self::database_init( null, $job, $scope );
                    $state['tables'] = count( $job['tables'] );
                }
                self::database( null, $job );
                self::portable_data( $state, $out, self::$portable_sql );
                self::$portable_sql = '';
                if ( 'pack' === $job['stage'] ) {
                    self::portable_end( $state, $out, $central );
                    $state['stage'] = 'manifest';
                }
                break;
            }
            $manifest = array(
                'format' => 'RESLVD Easy Backup 1.1.4',
                'limits' => __( 'Data may change during backup. Test your restore separately. The plugin doesn’t verify restores automatically.', 'reslvd-easy-backup' ),
                'selection' => $mode, 'plugin_version' => RESLVD_EASY_BACKUP_VERSION, 'created_utc' => gmdate( 'c' ),
                'site_url' => site_url( '/' ), 'home_url' => home_url( '/' ), 'wordpress_version' => $wp_version,
                'table_prefix' => $wpdb->prefix, 'database_scope' => $scope, 'table_count' => $state['tables'] ?? 0,
                'database_rows' => $job['row_count'] ?? 0, 'file_count' => $state['files'], 'external_wp_config' => $state['outer'],
            );
            self::portable_start( $state, $out, 'manifest.json' );
            self::portable_data( $state, $out, json_encode( $manifest, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT ) );
            self::portable_end( $state, $out, $central );
            $n = $state['count'];
            $size = $state['central'];
            $offset = $state['offset'] + strlen( $out );
            $tail = pack( 'VPvvVVPPPP', 0x06064b50, 44, 45, 45, 0, 0, $n, $n, $size, $offset )
                . pack( 'VVPV', 0x07064b50, 0, $offset + $size, 1 )
                . pack( 'VvvvvVVv', 0x06054b50, 0, 0, min( $n, 65535 ), min( $n, 65535 ), min( $size, 0xffffffff ), min( $offset, 0xffffffff ), 0 );
            $state['stage'] = 'done';
        }
        $state['offset'] += strlen( $out );
        $state['until'] = time() + 900;
        $next = base64_encode( json_encode( $state, JSON_THROW_ON_ERROR ) );
        return array(
            'data' => base64_encode( $out ), 'index' => base64_encode( $central ), 'tail' => base64_encode( $tail ),
            'cursor' => $tail ? '' : hash_hmac( 'sha256', $next, $key ) . $next,
        );
    }

    private static function portable_start( &$state, &$out, $name ) {
        if ( strlen( $name ) > 65535 || ! preg_match( '//u', $name ) || preg_match( '~[\\\\:\x00-\x1f]~', $name ) ) {
            throw new RuntimeException();
        }
        $state['entry'] = array( 'name' => $name, 'bytes' => 0, 'crc' => 0, 'start' => $state['offset'] + strlen( $out ) );
        $out .= pack( 'VvvvvvVVVvv', 0x04034b50, 45, 0x0808, 0, 0, 33, 0, 0xffffffff, 0xffffffff, strlen( $name ), 20 )
            . $name . pack( 'vvPP', 1, 16, 0, 0 );
    }

    private static function portable_data( &$state, &$out, $bytes ) {
        $entry = &$state['entry'];
        $entry['crc'] = RESLVD_Easy_Backup_Zip::combine_crc( $entry['crc'], crc32( $bytes ), strlen( $bytes ) );
        $entry['bytes'] += strlen( $bytes );
        $out .= $bytes;
    }

    private static function portable_end( &$state, &$out, &$central ) {
        $e = $state['entry'];
        $len = $e['bytes'];
        $out .= pack( 'VVPP', 0x08074b50, $e['crc'], $len, $len );
        $record = pack( 'VvvvvvvVVVvvvvvVV', 0x02014b50, 45, 45, 0x0808, 0, 0, 33, $e['crc'], 0xffffffff, 0xffffffff,
            strlen( $e['name'] ), 28, 0, 0, 0, 0, 0xffffffff ) . $e['name'] . pack( 'vvPPP', 1, 24, $len, $len, $e['start'] );
        $central .= $record;
        $state['central'] += strlen( $record );
        ++$state['count'];
        unset( $state['entry'] );
    }
}
