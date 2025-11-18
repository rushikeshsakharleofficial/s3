<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class S3MU_Hooks {
    public static function init() {
        add_filter( 'wp_get_attachment_url', array( __CLASS__, 'filter_attachment_url' ), 10, 2 );
        add_action( 'add_attachment', array( __CLASS__, 'maybe_upload_to_s3' ) );
    }

    private static function get_client_from_options() {
        $opts = S3MU_Admin_Settings::get_options();
        if ( $opts['creds_source'] === 'wp-config' ) {
            $opts['access_key'] = defined( 'AWS_S3_KEY' ) ? AWS_S3_KEY : '';
            $opts['secret_key'] = defined( 'AWS_S3_SECRET' ) ? AWS_S3_SECRET : '';
            $opts['region'] = defined( 'AWS_S3_REGION' ) ? AWS_S3_REGION : $opts['region'];
            $opts['bucket'] = defined( 'AWS_S3_BUCKET' ) ? AWS_S3_BUCKET : $opts['bucket'];
        }

        return new S3MU_S3_Client( array(
            'access_key' => $opts['access_key'],
            'secret_key' => $opts['secret_key'],
            'region'     => $opts['region'],
            'bucket'     => $opts['bucket'],
            'use_ssl'    => $opts['use_ssl'],
        ) );
    }

    public static function maybe_upload_to_s3( $attachment_id ) {
        $mime = get_post_mime_type( $attachment_id );
        if ( ! wp_attachment_is_image( $attachment_id ) ) {
            return; // only images
        }

        $file = get_attached_file( $attachment_id );
        if ( ! file_exists( $file ) ) {
            return;
        }

        $client = self::get_client_from_options();
        $upload_key = 'wp-uploads/' . basename( $file );
        $res = $client->put_object( $upload_key, $file, $mime );
        if ( is_wp_error( $res ) ) {
            error_log( 'S3MU upload error: ' . $res->get_error_message() );
            return;
        }

        if ( is_array( $res ) && isset( $res['code'] ) && $res['code'] >= 200 && $res['code'] < 300 ) {
            // Save the S3 key as post meta so we can build URL later
            update_post_meta( $attachment_id, '_s3mu_s3_key', $upload_key );
        } else {
            error_log( 'S3MU upload failed: ' . print_r( $res, true ) );
        }
    }

    public static function filter_attachment_url( $url, $post_id ) {
        // Only adjust for images
        if ( ! wp_attachment_is_image( $post_id ) ) {
            return $url;
        }

        $s3_key = get_post_meta( $post_id, '_s3mu_s3_key', true );
        if ( empty( $s3_key ) ) {
            return $url;
        }

        $client = self::get_client_from_options();
        return $client->get_object_url( $s3_key );
    }
}
