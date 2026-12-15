<?php
/**
 * Streaming ZIP64 writer. Stores entries without compression; the SQL dump is gzip-compressed.
 * One append step can be completed per HTTP request without holding archive data in memory.
 * Requires a 64-bit PHP runtime for reliable large-file offsets.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class RESLVD_Easy_Backup_Zip {
    private static function write( $handle, $data ) {
        $len = strlen( $data );
        $pos = 0;
        while ( $pos < $len ) {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- ZIP64 writer must append precise binary chunks and patch ZIP headers in place; WP_Filesystem buffers whole files.
            $written = fwrite( $handle, substr( $data, $pos ) );
            if ( false === $written || 0 === $written ) {
                throw new RuntimeException( __( 'The ZIP archive could not be written. Please check disk space and file permissions.', 'reslvd-easy-backup' ) );
            }
            $pos += $written;
        }
    }

    private static function le64( $number ) {
        if ( PHP_INT_SIZE < 8 || $number < 0 ) {
            throw new RuntimeException( __( 'ZIP64 requires a 64-bit PHP environment.', 'reslvd-easy-backup' ) );
        }
        return pack( 'P', $number );
    }

    private static function open_archive( $path ) {
        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- ZIP64 writer needs a seekable binary stream and append semantics for multi-GB files.
        $handle = @fopen( $path, 'c+b' );
        if ( false === $handle ) {
            throw new RuntimeException( __( 'The ZIP archive could not be opened.', 'reslvd-easy-backup' ) );
        }
        if ( 0 !== fseek( $handle, 0, SEEK_END ) ) {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the seekable ZIP64 binary stream after writing and patching headers.
            fclose( $handle );
            throw new RuntimeException( __( 'The ZIP archive could not be positioned.', 'reslvd-easy-backup' ) );
        }
        return $handle;
    }

    public static function start_entry( $path, $name ) {
        if ( '' === $name || strlen( $name ) > 65535 || ! preg_match( '//u', $name ) || strpos( $name, '\\' ) !== false || strpos( $name, '../' ) !== false || '/' === $name[0] ) {
            /* translators: %s: File or directory name. */
            throw new RuntimeException( sprintf( __( 'Invalid or excessively long filename for ZIP: %s', 'reslvd-easy-backup' ), esc_html( $name ) ) );
        }
        $handle = self::open_archive( $path );
        try {
            $offset = ftell( $handle );
            if ( false === $offset ) {
                throw new RuntimeException( __( 'The ZIP position could not be determined.', 'reslvd-easy-backup' ) );
            }
            // UTF-8 filename flag; uncompressed entry; ZIP64 sizes are patched when complete.
            self::write( $handle, pack( 'VvvvvvVVVvv', 0x04034b50, 45, 0x0800, 0, 0, 0, 0, 0xffffffff, 0xffffffff, strlen( $name ), 20 ) );
            self::write( $handle, $name );
            self::write( $handle, pack( 'vv', 0x0001, 16 ) . self::le64( 0 ) . self::le64( 0 ) );
            return array( 'name' => $name, 'offset' => $offset, 'size' => 0, 'crc' => 0 );
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the seekable ZIP64 binary stream after writing and patching headers.
            fclose( $handle );
        }
    }

    // Port of zlib's crc32_combine algorithm: CRC(a + b) from CRC(a), CRC(b), length(b).
    public static function combine_crc( $crc1, $crc2, $len2 ) {
        if ( $len2 <= 0 ) {
            return $crc1 & 0xffffffff;
        }
        $odd = array_fill( 0, 32, 0 );
        $even = $odd;
        $odd[0] = 0xedb88320;
        $row = 1;
        for ( $n = 1; $n < 32; ++$n ) {
            $odd[$n] = $row;
            $row <<= 1;
        }
        $even = self::matrix_square( $odd );
        $odd  = self::matrix_square( $even );
        do {
            $even = self::matrix_square( $odd );
            if ( $len2 & 1 ) {
                $crc1 = self::matrix_times( $even, $crc1 );
            }
            $len2 >>= 1;
            if ( 0 === $len2 ) {
                break;
            }
            $odd = self::matrix_square( $even );
            if ( $len2 & 1 ) {
                $crc1 = self::matrix_times( $odd, $crc1 );
            }
            $len2 >>= 1;
        } while ( $len2 );
        return ( $crc1 ^ $crc2 ) & 0xffffffff;
    }

    private static function matrix_times( $matrix, $vector ) {
        $sum = 0;
        $index = 0;
        while ( $vector ) {
            if ( $vector & 1 ) {
                $sum ^= $matrix[$index];
            }
            $vector >>= 1;
            ++$index;
        }
        return $sum & 0xffffffff;
    }

    private static function matrix_square( $matrix ) {
        $square = array();
        for ( $n = 0; $n < 32; ++$n ) {
            $square[$n] = self::matrix_times( $matrix, $matrix[$n] );
        }
        return $square;
    }

    public static function append( $path, &$entry, $data ) {
        $length = strlen( $data );
        if ( 0 === $length ) {
            return;
        }
        $handle = self::open_archive( $path );
        try {
            self::write( $handle, $data );
            $entry['crc'] = self::combine_crc( $entry['crc'], crc32( $data ), $length );
            $entry['size'] += $length;
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the seekable ZIP64 binary stream after writing and patching headers.
            fclose( $handle );
        }
    }

    public static function end_entry( $path, $entry ) {
        $handle = self::open_archive( $path );
        try {
            if ( 0 !== fseek( $handle, $entry['offset'] + 14 ) ) {
                throw new RuntimeException( __( 'The ZIP header could not be updated.', 'reslvd-easy-backup' ) );
            }
            self::write( $handle, pack( 'V', $entry['crc'] ) );
            if ( 0 !== fseek( $handle, $entry['offset'] + 30 + strlen( $entry['name'] ) + 4 ) ) {
                throw new RuntimeException( __( 'The ZIP64 header could not be updated.', 'reslvd-easy-backup' ) );
            }
            self::write( $handle, self::le64( $entry['size'] ) . self::le64( $entry['size'] ) );
            if ( ! fflush( $handle ) ) {
                throw new RuntimeException( __( 'The ZIP data could not be written to disk.', 'reslvd-easy-backup' ) );
            }
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the seekable ZIP64 binary stream after writing and patching headers.
            fclose( $handle );
        }
    }

    public static function add_text( $path, $name, $text ) {
        $entry = self::start_entry( $path, $name );
        self::append( $path, $entry, $text );
        self::end_entry( $path, $entry );
        return $entry;
    }

    public static function finish( $path, $entries, $count ) {
        $handle = self::open_archive( $path );
        try {
            $start = ftell( $handle );
            foreach ( $entries as $entry ) {
                $name = $entry['name'];
                $extra = pack( 'vv', 0x0001, 24 ) . self::le64( $entry['size'] ) . self::le64( $entry['size'] ) . self::le64( $entry['offset'] );
                self::write( $handle, pack( 'VvvvvvvVVVvvvvvVV',
                    0x02014b50, 45, 45, 0x0800, 0, 0, 0, $entry['crc'], 0xffffffff, 0xffffffff,
                    strlen( $name ), strlen( $extra ), 0, 0, 0, 0, 0xffffffff
                ) . $name . $extra );
            }
            $end = ftell( $handle );
            $size = $end - $start;
            $zip64 = ftell( $handle );
            self::write( $handle, pack( 'V', 0x06064b50 ) . self::le64( 44 ) . pack( 'vvVV', 45, 45, 0, 0 )
                . self::le64( $count ) . self::le64( $count ) . self::le64( $size ) . self::le64( $start ) );
            self::write( $handle, pack( 'VV', 0x07064b50, 0 ) . self::le64( $zip64 ) . pack( 'V', 1 ) );
            self::write( $handle, pack( 'VvvvvVVv', 0x06054b50, 0, 0, min( $count, 65535 ), min( $count, 65535 ), min( $size, 0xffffffff ), min( $start, 0xffffffff ), 0 ) );
            if ( ! fflush( $handle ) ) {
                throw new RuntimeException( __( 'The ZIP archive could not be finalized.', 'reslvd-easy-backup' ) );
            }
        } finally {
            // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Close the seekable ZIP64 binary stream after writing and patching headers.
            fclose( $handle );
        }
    }
}
