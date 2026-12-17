<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<aside id="rb-pro" class="rb-pro" aria-labelledby="rb-pro-title" data-user="<?php echo esc_attr( (string) get_current_user_id() ); ?>" hidden>
    <div class="rb-pro-banner">
        <svg class="rb-pro-lines" focusable="false" aria-hidden="true" viewBox="0 0 500 150" preserveAspectRatio="xMidYMid slice">
            <g fill="none" stroke="#ffeeaf" stroke-width="1.2" transform="rotate(-27 340 90)">
                <rect x="173" y="-76" width="332" height="332" rx="81"/>
                <rect x="185" y="-65" width="310" height="310" rx="75"/>
                <rect x="197" y="-54" width="288" height="288" rx="69"/>
                <rect x="209" y="-43" width="266" height="266" rx="63"/>
                <rect x="221" y="-32" width="244" height="244" rx="57"/>
                <rect x="233" y="-21" width="222" height="222" rx="51"/>
                <rect x="245" y="-10" width="200" height="200" rx="45"/>
                <rect x="257" y="1" width="178" height="178" rx="39"/>
                <rect x="269" y="12" width="156" height="156" rx="33"/>
                <rect x="281" y="23" width="134" height="134" rx="27"/>
            </g>
        </svg>
        <img class="rb-pro-art" alt="" width="116" height="116" loading="lazy" src="<?php echo esc_url( plugins_url( 'assets/pro-icon.svg', RESLVD_EASY_BACKUP_DIR . 'reslvd-easy-backup.php' ) ); ?>" />
        <div class="rb-pro-copy">
            <div class="rb-pro-name"><?php esc_html_e( 'Easy Backup Pro', 'reslvd-easy-backup' ); ?></div>
            <h2 id="rb-pro-title"><?php esc_html_e( 'Back up automatically.', 'reslvd-easy-backup' ); ?> <span><?php esc_html_e( 'Restore an earlier version.', 'reslvd-easy-backup' ); ?></span></h2>
        </div>
        <ul class="rb-pro-benefits">
            <li>
                <svg class="rb-icon" viewBox="0 0 28 28" aria-hidden="true" focusable="false">
                    <rect x="3" y="5" width="20" height="19" rx="4"/><path d="M8 3v5m10-5v5M3 11h20M8 16h2M8 20h1"/>
                    <circle cx="20" cy="20" r="6.2" fill="#241b4a"/><path d="M20 17v3l2 1"/>
                </svg>
                <div>
                    <strong><?php esc_html_e( 'Your schedule', 'reslvd-easy-backup' ); ?></strong>
                    <p><?php esc_html_e( 'Hourly, every 12 hours, daily or weekly.', 'reslvd-easy-backup' ); ?></p>
                </div>
            </li>
            <li>
                <svg class="rb-icon" viewBox="0 0 28 28" aria-hidden="true" focusable="false">
                    <path d="M3 10a11 11 0 1 1 .5 9M2.5 4.5v6h6M14 7v7l4.5 3"/>
                </svg>
                <div>
                    <strong><?php esc_html_e( 'Up to 90 restore points', 'reslvd-easy-backup' ); ?></strong>
                    <p><?php esc_html_e( 'Test an earlier version of your site before restoring it.', 'reslvd-easy-backup' ); ?></p>
                </div>
            </li>
            <li>
                <svg class="rb-icon" viewBox="0 0 28 28" aria-hidden="true" focusable="false">
                    <path d="M14 2 24 6v7c0 6-4 10-10 13C8 23 4 19 4 13V6Z"/>
                    <rect x="10" y="12" width="8" height="7" rx="1.5"/><path d="M11.5 12v-2a2.5 2.5 0 0 1 5 0v2"/>
                </svg>
                <div>
                    <strong><?php esc_html_e( 'Encrypted copies', 'reslvd-easy-backup' ); ?></strong>
                    <p><?php esc_html_e( 'Use your NAS, SFTP, WebDAV or S3-compatible storage.', 'reslvd-easy-backup' ); ?></p>
                </div>
            </li>
        </ul>
        <button type="button" class="rb-pro-toggle" id="rb-pro-toggle" aria-expanded="false" aria-controls="rb-pro-details">
            <span id="rb-pro-show-label"><?php esc_html_e( 'Compare Free & Pro', 'reslvd-easy-backup' ); ?></span>
            <span id="rb-pro-hide-label" hidden><?php esc_html_e( 'Hide comparison', 'reslvd-easy-backup' ); ?></span>
            <svg class="rb-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="m5 8 5 5 5-5"/></svg>
        </button>
        <button type="button" class="rb-pro-dismiss" id="rb-pro-dismiss" aria-label="<?php esc_attr_e( 'Hide Pro suggestion', 'reslvd-easy-backup' ); ?>">
            <svg class="rb-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="m5 5 10 10M15 5 5 15"/></svg>
        </button>
    </div>
    <div id="rb-pro-details" class="rb-pro-details" hidden>
        <table aria-label="<?php esc_attr_e( 'Compare Free and Pro', 'reslvd-easy-backup' ); ?>">
            <thead>
                <tr>
                    <th scope="col"><?php esc_html_e( 'Features', 'reslvd-easy-backup' ); ?></th>
                    <th scope="col"><?php esc_html_e( 'Free', 'reslvd-easy-backup' ); ?></th>
                    <th scope="col"><?php esc_html_e( 'Pro', 'reslvd-easy-backup' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Backups', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Manual', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Manual, hourly, every 12 hours, daily or weekly', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Backup history', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Latest completed backup', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Up to 90 restore points', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Files', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'A full ZIP every time', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Only new and changed files after the first backup', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Storage location', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'ZIP on your server', 'reslvd-easy-backup' ); ?><br><?php esc_html_e( 'Save ZIP to computer', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Local backups plus encrypted copies on a NAS or S3-compatible storage, or via SFTP or WebDAV', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Recovery', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Manual restore with a guide', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'Test restores and offline recovery', 'reslvd-easy-backup' ); ?><br><?php esc_html_e( 'Import from Free', 'reslvd-easy-backup' ); ?> · <?php esc_html_e( 'Selective restore and migration', 'reslvd-easy-backup' ); ?></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Price', 'reslvd-easy-backup' ); ?></th>
                    <td><?php esc_html_e( 'Free of charge', 'reslvd-easy-backup' ); ?></td>
                    <td><?php esc_html_e( 'CHF 49 once (planned)', 'reslvd-easy-backup' ); ?></td>
                </tr>
            </tbody>
        </table>
        <div class="rb-pro-offer">
            <div>
                <strong><?php esc_html_e( 'Pay once, no subscription', 'reslvd-easy-backup' ); ?></strong>
                <p><?php esc_html_e( 'Includes the purchased Pro version and support for one site. Future feature releases cost extra.', 'reslvd-easy-backup' ); ?>
                    <?php esc_html_e( 'Support is available in English and German only.', 'reslvd-easy-backup' ); ?></p>
                <p><?php esc_html_e( 'Separate plugin for one WordPress site. Requires 64-bit PHP 8.2 or later.', 'reslvd-easy-backup' ); ?></p>
            </div>
            <?php
            $checks = array(
                'PHP 8.2+' => PHP_VERSION_ID >= 80200 && PHP_INT_SIZE >= 8,
                'ZipArchive' => class_exists( 'ZipArchive' ),
                'zlib' => function_exists( 'gzencode' ),
                'OpenSSL AES-256-GCM' => function_exists( 'openssl_get_cipher_methods' ) && in_array( 'aes-256-gcm', openssl_get_cipher_methods(), true ),
                'Sodium' => extension_loaded( 'sodium' ),
                'MySQLi' => extension_loaded( 'mysqli' ),
                'WordPress' => current_user_can( 'install_plugins' ) && ! is_multisite(),
            );
            ?>
            <div class="reb-requirements"><strong><?php esc_html_e( 'Pro hosting check', 'reslvd-easy-backup' ); ?></strong>
            <p><?php foreach ( $checks as $feature => $ok ) : ?>
                <span><?php echo esc_html( ( $ok ? '✓ ' : '⚠ ' ) . $feature ); ?></span>
            <?php endforeach; ?></p></div>
            <a target="_blank" rel="noopener noreferrer" class="rb-pro-contact" href="<?php echo esc_url( 'https://reslvd.com/reslvd-easy-backup-pro/' ); ?>">
                <?php esc_html_e( 'Explore Pro', 'reslvd-easy-backup' ); ?>
                <svg class="rb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><use href="#rb-glyph-external"></use></svg>
            </a>
        </div>
    </div>
</aside>
