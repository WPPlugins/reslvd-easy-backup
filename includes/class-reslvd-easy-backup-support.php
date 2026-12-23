<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class RESLVD_Easy_Backup_Support {
    const PAGE = 'reslvd-easy-backup-support';
    const ENDPOINT = 'https://reslvd.com/support/api.php';

    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'menu' ), 11 );
        add_action( 'wp_ajax_nopriv_reslvd_easy_backup_proof', array( __CLASS__, 'proof' ) );
    }

    public static function menu() {
        add_submenu_page( RESLVD_Easy_Backup::PAGE, esc_html__( 'Easy Backup Support', 'reslvd-easy-backup' ), esc_html__( 'Support', 'reslvd-easy-backup' ), 'manage_options', self::PAGE, array( __CLASS__, 'page' ) );
    }

    private static function input( $key ) {
        return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '';
    }

    public static function proof() {
        $nonce     = self::input( 'nonce' );
        $challenge = self::input( 'challenge' );
        if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || ! preg_match( '/^[a-f0-9]{64}$/D', $nonce ) || ! preg_match( '/^[a-f0-9]{64}$/D', $challenge ) ) {
            wp_send_json_error( null, 400 );
        }
        $key = 'reslvd_proof_' . $nonce;
        $value = get_transient( $key );
        if ( ! is_array( $value ) || empty( $value['secret'] ) || empty( $value['hash'] ) || ! delete_transient( $key ) ) {
            wp_send_json_error( null, 403 );
        }
        wp_send_json( array( 'proof' => hash_hmac( 'sha256', $challenge . ':' . $value['hash'], $value['secret'] ) ) );
    }

    private static function topics() {
        return array(
            'other' => __( 'Other question', 'reslvd-easy-backup' ),
            'error' => __( 'Backup error', 'reslvd-easy-backup' ),
            'restore' => __( 'Restore or data loss', 'reslvd-easy-backup' ),
            'security' => __( 'Security question', 'reslvd-easy-backup' ),
            'download' => __( 'How do I download my backup?', 'reslvd-easy-backup' ),
            'schedule' => __( 'Can I schedule backups in the free version?', 'reslvd-easy-backup' ),
            'contents' => __( 'What’s in the ZIP?', 'reslvd-easy-backup' ),
        );
    }

    private static function details( $display = false ) {
        $zlib = extension_loaded( 'zlib' );
        if ( $display ) {
            /* translators: 1: Plugin version, 2: WordPress version, 3: PHP version, 4: zlib availability. */
            return sprintf( __( 'Plugin %1$s · WordPress %2$s · PHP %3$s · zlib %4$s', 'reslvd-easy-backup' ), RESLVD_EASY_BACKUP_VERSION, get_bloginfo( 'version' ), PHP_VERSION, $zlib ? __( 'available', 'reslvd-easy-backup' ) : __( 'unavailable', 'reslvd-easy-backup' ) );
        }
        return sprintf( 'Plugin %s · WordPress %s · PHP %s · zlib %s', RESLVD_EASY_BACKUP_VERSION, get_bloginfo( 'version' ), PHP_VERSION, $zlib ? 'yes' : 'no' );
    }

    /** Check the fields used by the list, conversation and action forms. */
    private static function valid_response( $data ) {
        if ( ! is_array( $data ) ) {
            return false;
        }
        $single  = isset( $data['ticket'] );
        $tickets = $single ? array( $data['ticket'] ) : ( $data['tickets'] ?? null );
        if ( ! is_array( $tickets ) ) {
            return false;
        }
        foreach ( $tickets as $ticket ) {
            if ( ! is_array( $ticket ) || ! is_scalar( $ticket['id'] ?? null ) || ! is_numeric( $ticket['version'] ?? null )
                || ! is_string( $ticket['subject'] ?? null ) || ! is_string( $ticket['status'] ?? null ) ) {
                return false;
            }
            if ( ! $single ) {
                if ( ! is_scalar( $ticket['updated'] ?? null ) ) {
                    return false;
                }
                continue;
            }
            if ( ! is_array( $ticket['messages'] ?? null ) ) {
                return false;
            }
            foreach ( $ticket['messages'] as $message ) {
                if ( ! is_array( $message ) || ! is_string( $message['author'] ?? null )
                    || ! is_numeric( $message['created'] ?? null ) || ! is_string( $message['body'] ?? null ) ) {
                    return false;
                }
            }
        }
        return true;
    }

    public static function request() {
        if ( ! current_user_can( 'manage_options' ) || ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
            return new WP_Error( 'forbidden', __( 'You need administrator access.', 'reslvd-easy-backup' ) );
        }
        check_admin_referer( self::PAGE );
        $action = self::input( 'ticket_action' );
        if ( ! in_array( $action, array( 'list', 'read', 'create', 'reply', 'resolve', 'reopen', 'human' ), true ) || 'yes' !== self::input( 'connect' ) ) {
            return new WP_Error( 'consent', __( 'Allow this request to connect to reslvd.com.', 'reslvd-easy-backup' ) );
        }
        $site = untrailingslashit( site_url() );
        if ( ! is_ssl() || 0 !== strpos( $site, 'https://' ) ) {
            return new WP_Error( 'https', __( 'Private tickets require HTTPS. You can also email hello@reslvd.com.', 'reslvd-easy-backup' ) );
        }
        $account = get_user_meta( get_current_user_id(), 'reslvd_easy_backup_support_id', true );
        if ( ! $account ) {
            add_user_meta( get_current_user_id(), 'reslvd_easy_backup_support_id', bin2hex( random_bytes( 32 ) ), true );
            $account = get_user_meta( get_current_user_id(), 'reslvd_easy_backup_support_id', true );
        }
        if ( ! is_string( $account ) || ! preg_match( '/^[a-f0-9]{64}$/D', $account ) ) {
            return new WP_Error( 'account', __( 'Couldn’t verify your account. Email hello@reslvd.com.', 'reslvd-easy-backup' ) );
        }
        $nonce = bin2hex( random_bytes( 32 ) );
        $secret = bin2hex( random_bytes( 32 ) );
        $payload = array(
            'plugin'  => RESLVD_Easy_Backup::PAGE,
            'site'    => $site,
            'account' => $account,
            'action'  => $action,
            'nonce'   => $nonce,
            'time'    => time(),
        );
        if ( 'create' === $action ) {
            $payload['category'] = self::input( 'category' );
            $payload['subject'] = self::input( 'subject' );
            if ( 'yes' === self::input( 'diagnostics' ) ) {
                $payload['diagnostics'] = self::details();
            }
        } elseif ( 'list' !== $action ) {
            $payload['ticket'] = self::input( 'ticket' );
            $payload['version'] = absint( self::input( 'ticket_version' ) );
        }
        if ( in_array( $action, array( 'create', 'reply' ), true ) ) {
            $payload['body'] = self::input( 'message' );
        }
        $body = wp_json_encode( $payload );
        $key = 'reslvd_proof_' . $nonce;
        set_transient( $key, array( 'hash' => hash( 'sha256', $body ), 'secret' => $secret ), 90 );
        try {
            $response = wp_remote_post( self::ENDPOINT, array(
                'timeout' => 16,
                'redirection' => 0,
                'user-agent' => 'RESLVD Support',
                'headers' => array( 'Content-Type' => 'application/json', 'X-Reslvd-Proof' => $secret ),
                'body' => $body,
                'limit_response_size' => 2097152,
            ) );
        } finally {
            delete_transient( $key );
        }
        if ( ! is_wp_error( $response ) ) {
            $data = json_decode( wp_remote_retrieve_body( $response ), true );
            if ( 200 === wp_remote_retrieve_response_code( $response ) && self::valid_response( $data ) ) {
                return $data;
            }
            if ( isset( $data['error'] ) && is_string( $data['error'] ) ) {
                return new WP_Error( 'support', $data['error'] );
            }
        }
        return new WP_Error( 'support', __( 'Support is unavailable. Check “My tickets” before sending again or email hello@reslvd.com.', 'reslvd-easy-backup' ) );
    }

    private static function form( $ticket = array(), $action = '' ) {
        echo '<form method="post" action="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ) . '">';
        echo '<input type="hidden" name="_wpnonce" value="' . esc_attr( wp_create_nonce( self::PAGE ) ) . '">';
        if ( 'list' === $action ) {
            echo '<label><input type="checkbox" name="connect" value="yes" required> ' . esc_html__( 'Connect to reslvd.com to view my tickets', 'reslvd-easy-backup' ) . '</label> ';
        } elseif ( 'create' !== $action ) {
            echo '<input type="hidden" name="connect" value="yes">';
        }
        if ( $ticket ) {
            echo '<input type="hidden" name="ticket" value="' . esc_attr( $ticket['id'] ) . '">';
            echo '<input type="hidden" name="ticket_version" value="' . (int) $ticket['version'] . '">';
        }
    }

    private static function button( $name, $label, $primary = false ) {
        echo '<button class="button' . ( $primary ? ' button-primary' : '' ) . '" type="submit" name="ticket_action" value="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</button> ';
    }

    private static function compose() {
        self::form( array(), 'create' );
        ?>
        <h2><?php esc_html_e( 'New ticket', 'reslvd-easy-backup' ); ?></h2>
        <p><label for="rb-topic"><?php esc_html_e( 'What do you need help with?', 'reslvd-easy-backup' ); ?></label><br>
        <select name="category" id="rb-topic" style="max-width:100%;margin-inline:0">
        <?php foreach ( self::topics() as $id => $title ) : ?>
            <option value="<?php echo esc_attr( $id ); ?>" <?php selected( self::input( 'category' ), $id ); ?>><?php echo esc_html( $title ); ?></option>
        <?php endforeach; ?>
        </select></p>
        <p><label><?php esc_html_e( 'Subject (optional)', 'reslvd-easy-backup' ); ?><br>
        <input class="large-text" name="subject" maxlength="120" value="<?php echo esc_attr( self::input( 'subject' ) ); ?>"></label></p>
        <p><label><?php esc_html_e( 'Your message', 'reslvd-easy-backup' ); ?><br>
        <textarea name="message" class="large-text" rows="5" maxlength="4000"><?php echo esc_textarea( self::input( 'message' ) ); ?></textarea></label><br>
        <?php esc_html_e( 'Selected a preset question? Leave the subject and message blank. Otherwise, briefly describe the issue. Don’t send passwords, logs or private files.', 'reslvd-easy-backup' ); ?></p>
        <p><label><input type="checkbox" name="diagnostics" value="yes"> <?php esc_html_e( 'Include system details', 'reslvd-easy-backup' ); ?> <code><?php echo esc_html( self::details( true ) ); ?></code></label></p>
        <p><label><input type="checkbox" name="connect" value="yes" required> <?php esc_html_e( 'Send this ticket to RESLVD.', 'reslvd-easy-backup' ); ?></label></p>
        <?php
        self::button( 'create', __( 'Send private ticket', 'reslvd-easy-backup' ), true );
        echo '</form>';
    }

    private static function status_label( $status ) {
        $labels = array(
            'open'     => __( 'Open', 'reslvd-easy-backup' ),
            'pending'  => __( 'Pending', 'reslvd-easy-backup' ),
            'answered' => __( 'Answered', 'reslvd-easy-backup' ),
            'resolved' => __( 'Resolved', 'reslvd-easy-backup' ),
            'reslvd'   => __( 'Resolved', 'reslvd-easy-backup' ),
            'closed'   => __( 'Closed', 'reslvd-easy-backup' ),
        );
        return $labels[ strtolower( $status ) ] ?? $status;
    }

    private static function conversation( $ticket ) {
        $labels = array( 'customer' => __( 'You', 'reslvd-easy-backup' ), 'support' => 'RESLVD', 'automatic' => 'RESLVD · FAQ' );
        echo '<h2>' . esc_html( $ticket['subject'] ) . '</h2><p>#' . esc_html( $ticket['id'] ) . ' · ' . esc_html( self::status_label( $ticket['status'] ) ) . '</p>';
        foreach ( $ticket['messages'] as $message ) {
            echo '<div class="card"><strong>' . esc_html( $labels[ $message['author'] ] ?? 'RESLVD' ) . '</strong> · ' . esc_html( gmdate( 'Y-m-d H:i', (int) $message['created'] ) ) . ' UTC<p>' . nl2br( esc_html( $message['body'] ) ) . '</p></div>';
        }
        self::form( $ticket );
        if ( 'RESLVD' === $ticket['status'] ) {
            self::button( 'reopen', __( 'Reopen ticket', 'reslvd-easy-backup' ) );
        } else {
            echo '<p><label>' . esc_html__( 'Your reply', 'reslvd-easy-backup' ) . '<textarea name="message" class="large-text" rows="4" maxlength="4000"></textarea></label></p>';
            self::button( 'reply', __( 'Send reply', 'reslvd-easy-backup' ), true );
            self::button( 'human', __( 'Ask the support team for help', 'reslvd-easy-backup' ) );
            self::button( 'resolve', __( 'Mark resolved', 'reslvd-easy-backup' ) );
        }
        self::button( 'read', __( 'Refresh', 'reslvd-easy-backup' ) );
        echo '</form>';
    }

    public static function page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You need administrator access.', 'reslvd-easy-backup' ), '', array( 'response' => 403 ) );
        }
        $data = isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] ? self::request() : null;
        ?>
        <div class="wrap" style="max-width:760px;overflow-wrap:anywhere">
        <h1><?php esc_html_e( 'Easy Backup · Support', 'reslvd-easy-backup' ); ?></h1>
        <p><strong><?php esc_html_e( 'Support is available in English and German only.', 'reslvd-easy-backup' ); ?></strong>
        <?php esc_html_e( 'Find replies for this site and your WordPress account under “My tickets”.', 'reslvd-easy-backup' ); ?></p>
        <p><?php esc_html_e( 'When you submit a form, reslvd.com receives your site URL, a pseudonymous account ID and the ticket details. RESLVD verifies the request with your site. No backups or logs are attached. Preset questions may get an FAQ answer.', 'reslvd-easy-backup' ); ?></p>
        <p><a href="https://reslvd.com/support/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support and privacy', 'reslvd-easy-backup' ); ?></a>
        &middot; <a href="mailto:hello@reslvd.com">hello@reslvd.com</a></p>
        <?php
        self::form( array(), 'list' );
        self::button( 'list', __( 'My tickets', 'reslvd-easy-backup' ) );
        echo ' <a class="button" href="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'New ticket', 'reslvd-easy-backup' ) . '</a></form><hr>';
        if ( is_wp_error( $data ) ) {
            echo '<div class="notice notice-error inline"><p>' . esc_html( $data->get_error_message() ) . '</p></div>';
            if ( 'create' === self::input( 'ticket_action' ) ) {
                self::compose();
            } elseif ( 'reply' === self::input( 'ticket_action' ) ) {
                echo '<p>' . esc_html__( 'Sending wasn’t confirmed. Copy your text before opening “My tickets”.', 'reslvd-easy-backup' ) . '</p><textarea class="large-text" rows="4" readonly>' . esc_textarea( self::input( 'message' ) ) . '</textarea>';
            }
        } elseif ( isset( $data['ticket'] ) ) {
            self::conversation( $data['ticket'] );
        } elseif ( isset( $data['tickets'] ) ) {
            if ( ! $data['tickets'] ) {
                echo '<p>' . esc_html__( 'No tickets for this site and account yet.', 'reslvd-easy-backup' ) . '</p>';
            }
            foreach ( $data['tickets'] as $ticket ) {
                self::form( $ticket );
                echo '<p>';
                self::button( 'read', $ticket['subject'] );
                echo esc_html( self::status_label( $ticket['status'] ) . ' · ' . $ticket['updated'] ) . '</p></form>';
            }
        } else {
            self::compose();
        }
        echo '</div>';
    }
}
