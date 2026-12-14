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
        add_submenu_page( RESLVD_Easy_Backup::PAGE, 'Easy Backup Support', esc_html__( 'Support', 'reslvd-easy-backup' ), 'manage_options', self::PAGE, array( __CLASS__, 'page' ) );
    }

    private static function input( $key ) {
        return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '';
    }

    public static function proof() {
        $nonce     = self::input( 'nonce' );
        $challenge = self::input( 'challenge' );
        if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || ! preg_match( '/^[a-f0-9]{64}$/D', $nonce ) || ! preg_match( '/^[a-f0-9]{64}$/D', $challenge ) ) {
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
            'other' => 'Other question',
            'error' => 'Backup error',
            'restore' => 'Restore or data loss',
            'security' => 'Security concern',
            'download' => 'How do I download my backup?',
            'schedule' => 'Does the free version schedule backups?',
            'contents' => 'What is included in the ZIP?',
        );
    }

    private static function details() {
        return sprintf( 'Plugin %s · WordPress %s · PHP %s · zlib %s', RESLVD_EASY_BACKUP_VERSION, get_bloginfo( 'version' ), PHP_VERSION, extension_loaded( 'zlib' ) ? 'yes' : 'no' );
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
        if ( ! current_user_can( 'manage_options' ) || 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
            return new WP_Error( 'forbidden', 'Administrator access required.' );
        }
        check_admin_referer( self::PAGE );
        $action = self::input( 'ticket_action' );
        if ( ! in_array( $action, array( 'list', 'read', 'create', 'reply', 'resolve', 'reopen', 'human' ), true ) || 'yes' !== self::input( 'connect' ) ) {
            return new WP_Error( 'consent', 'Please confirm the support connection.' );
        }
        $site = untrailingslashit( site_url() );
        if ( ! is_ssl() || 0 !== strpos( $site, 'https://' ) ) {
            return new WP_Error( 'https', 'Private support requires HTTPS on this WordPress installation.' );
        }
        $account = get_user_meta( get_current_user_id(), 'reslvd_easy_backup_support_id', true );
        if ( ! $account ) {
            add_user_meta( get_current_user_id(), 'reslvd_easy_backup_support_id', bin2hex( random_bytes( 32 ) ), true );
            $account = get_user_meta( get_current_user_id(), 'reslvd_easy_backup_support_id', true );
        }
        if ( ! is_string( $account ) || ! preg_match( '/^[a-f0-9]{64}$/D', $account ) ) {
            return new WP_Error( 'account', 'Unable to verify this administrator.' );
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
            $payload['ai'] = 'yes' === self::input( 'allow_ai' );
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
        return new WP_Error( 'support', 'Could not reach private support. Check My tickets before resending or contact hello@reslvd.com.' );
    }

    private static function form( $ticket = array(), $consent = false ) {
        echo '<form method="post" action="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ) . '">';
        echo '<input type="hidden" name="_wpnonce" value="' . esc_attr( wp_create_nonce( self::PAGE ) ) . '">';
        if ( $consent ) {
            echo '<label><input type="checkbox" name="connect" value="yes" required> ' . esc_html__( 'Connect to reslvd.com for this request', 'reslvd-easy-backup' ) . '</label> ';
        } else {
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
        self::form( array(), true );
        ?>
        <h2><?php esc_html_e( 'New ticket', 'reslvd-easy-backup' ); ?></h2>
        <p><label for="rb-topic"><?php esc_html_e( 'Topic', 'reslvd-easy-backup' ); ?></label><br>
        <select name="category" id="rb-topic" style="max-width:100%;margin-inline:0">
        <?php foreach ( self::topics() as $id => $title ) : ?>
            <option value="<?php echo esc_attr( $id ); ?>" <?php selected( self::input( 'category' ), $id ); ?>><?php echo esc_html( $title ); ?></option>
        <?php endforeach; ?>
        </select></p>
        <p><label><?php esc_html_e( 'Subject (optional)', 'reslvd-easy-backup' ); ?><br>
        <input class="large-text" name="subject" maxlength="120" value="<?php echo esc_attr( self::input( 'subject' ) ); ?>"></label></p>
        <p><label><?php esc_html_e( 'Message', 'reslvd-easy-backup' ); ?><br>
        <textarea name="message" class="large-text" rows="5" maxlength="4000"><?php echo esc_textarea( self::input( 'message' ) ); ?></textarea></label><br>
        <?php esc_html_e( 'For a preset question, leave the subject and message blank. Otherwise describe what happened. Never include passwords, logs or private files.', 'reslvd-easy-backup' ); ?></p>
        <p><label><input type="checkbox" name="diagnostics" value="yes"> <?php esc_html_e( 'Include these system details', 'reslvd-easy-backup' ); ?> <code><?php echo esc_html( self::details() ); ?></code></label></p>
        <p><label><input type="checkbox" name="allow_ai" value="yes"> <?php esc_html_e( 'Optional: allow RESLVD to use OpenAI to draft replies for this conversation, including future messages and any selected details. A person reviews AI replies before sending.', 'reslvd-easy-backup' ); ?></label></p>
        <?php
        self::button( 'create', __( 'Send private ticket', 'reslvd-easy-backup' ), true );
        echo '</form>';
    }

    private static function conversation( $ticket ) {
        $labels = array( 'customer' => 'You', 'support' => 'RESLVD', 'automatic' => 'RESLVD · Automatic FAQ' );
        echo '<h2>' . esc_html( $ticket['subject'] ) . '</h2><p>#' . esc_html( $ticket['id'] ) . ' · ' . esc_html( $ticket['status'] ) . '</p>';
        foreach ( $ticket['messages'] as $message ) {
            echo '<div class="card"><strong>' . esc_html( $labels[ $message['author'] ] ?? 'RESLVD' ) . '</strong> · ' . esc_html( gmdate( 'Y-m-d H:i', (int) $message['created'] ) ) . ' UTC<p>' . nl2br( esc_html( $message['body'] ) ) . '</p></div>';
        }
        self::form( $ticket );
        if ( 'RESLVD' === $ticket['status'] ) {
            self::button( 'reopen', __( 'Reopen ticket', 'reslvd-easy-backup' ) );
        } else {
            echo '<p><label>' . esc_html__( 'Reply', 'reslvd-easy-backup' ) . '<textarea name="message" class="large-text" rows="4" maxlength="4000"></textarea></label></p>';
            self::button( 'reply', __( 'Send reply', 'reslvd-easy-backup' ), true );
            self::button( 'human', __( 'Request human support', 'reslvd-easy-backup' ) );
            self::button( 'resolve', __( 'Mark resolved', 'reslvd-easy-backup' ) );
        }
        self::button( 'read', __( 'Refresh', 'reslvd-easy-backup' ) );
        echo '</form>';
    }

    public static function page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Administrator access required.', '', array( 'response' => 403 ) );
        }
        $data = 'POST' === $_SERVER['REQUEST_METHOD'] ? self::request() : null;
        ?>
        <div class="wrap" style="max-width:760px;overflow-wrap:anywhere">
        <h1><?php esc_html_e( 'Easy Backup · Support', 'reslvd-easy-backup' ); ?></h1>
        <p><?php esc_html_e( 'Private tickets are linked to this site and your WordPress account. Check My tickets here for replies.', 'reslvd-easy-backup' ); ?></p>
        <p><?php esc_html_e( 'By submitting a form below you connect to reslvd.com and share the site URL, a pseudonymous account identifier and the submitted ticket details. RESLVD verifies the request with your site. No backups or logs are attached. Preset questions may receive automatic replies.', 'reslvd-easy-backup' ); ?>
        <a href="https://reslvd.com/support/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support & privacy', 'reslvd-easy-backup' ); ?></a></p>
        <?php
        self::form( array(), true );
        self::button( 'list', __( 'My tickets', 'reslvd-easy-backup' ) );
        echo ' <a class="button" href="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'New ticket', 'reslvd-easy-backup' ) . '</a></form><hr>';
        if ( is_wp_error( $data ) ) {
            echo '<div class="notice notice-error inline"><p>' . esc_html( $data->get_error_message() ) . '</p></div>';
            if ( 'create' === self::input( 'ticket_action' ) ) {
                self::compose();
            } elseif ( 'reply' === self::input( 'ticket_action' ) ) {
                echo '<p>' . esc_html__( 'Your unsent text. Copy it before reopening My tickets.', 'reslvd-easy-backup' ) . '</p><textarea class="large-text" rows="4" readonly>' . esc_textarea( self::input( 'message' ) ) . '</textarea>';
            }
        } elseif ( isset( $data['ticket'] ) ) {
            self::conversation( $data['ticket'] );
        } elseif ( isset( $data['tickets'] ) ) {
            if ( ! $data['tickets'] ) {
                echo '<p>' . esc_html__( 'No tickets yet.', 'reslvd-easy-backup' ) . '</p>';
            }
            foreach ( $data['tickets'] as $ticket ) {
                self::form( $ticket );
                echo '<p>';
                self::button( 'read', $ticket['subject'] );
                echo esc_html( $ticket['status'] . ' · ' . $ticket['updated'] ) . '</p></form>';
            }
        } else {
            self::compose();
        }
        echo '</div>';
    }
}
