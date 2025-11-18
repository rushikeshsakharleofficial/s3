<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class S3MU_S3_Client {
    private $access_key;
    private $secret_key;
    private $region;
    private $bucket;
    private $use_ssl = true;

    public function __construct( $args = array() ) {
        $this->access_key = isset( $args['access_key'] ) ? $args['access_key'] : '';
        $this->secret_key = isset( $args['secret_key'] ) ? $args['secret_key'] : '';
        $this->region     = isset( $args['region'] ) ? $args['region'] : 'us-east-1';
        $this->bucket     = isset( $args['bucket'] ) ? $args['bucket'] : '';
        $this->use_ssl    = isset( $args['use_ssl'] ) ? (bool) $args['use_ssl'] : true;
    }

    private function scheme() {
        return $this->use_ssl ? 'https' : 'http';
    }

    // Get credentials: explicit or IAM role
    private function get_credentials() {
        if ( ! empty( $this->access_key ) && ! empty( $this->secret_key ) ) {
            return array(
                'AccessKeyId'     => $this->access_key,
                'SecretAccessKey' => $this->secret_key,
                'Token'           => '',
            );
        }

        // Try IAM role credentials (IMDSv2 preferred)
        $creds = $this->fetch_iam_role_credentials();
        return $creds;
    }

    private function fetch_iam_role_credentials() {
        $base = 'http://169.254.169.254/latest/meta-data/iam/security-credentials';
        $token = null;

        // Try IMDSv2 token
        $ch = curl_init();
        curl_setopt( $ch, CURLOPT_URL, 'http://169.254.169.254/latest/api/token' );
        curl_setopt( $ch, CURLOPT_CUSTOMREQUEST, 'PUT' );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, array( 'X-aws-ec2-metadata-token-ttl-seconds: 21600' ) );
        curl_setopt( $ch, CURLOPT_TIMEOUT, 2 );
        $token = curl_exec( $ch );
        $httpc = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
        curl_close( $ch );

        $opts = array();
        if ( $httpc === 200 && $token ) {
            $opts['headers'] = array( 'X-aws-ec2-metadata-token: ' . $token );
        }

        // Get role name
        $role = $this->http_get( $base, isset( $opts['headers'] ) ? $opts['headers'] : array() );
        if ( ! $role ) {
            return array();
        }

        $role = trim( $role );
        $creds_json = $this->http_get( rtrim( $base, '/' ) . '/' . $role, isset( $opts['headers'] ) ? $opts['headers'] : array() );
        if ( ! $creds_json ) {
            return array();
        }
        $data = json_decode( $creds_json, true );
        if ( ! is_array( $data ) || empty( $data['AccessKeyId'] ) ) {
            return array();
        }

        return array(
            'AccessKeyId'     => $data['AccessKeyId'],
            'SecretAccessKey' => $data['SecretAccessKey'],
            'Token'           => isset( $data['Token'] ) ? $data['Token'] : '',
        );
    }

    private function http_get( $url, $headers = array() ) {
        $ch = curl_init();
        curl_setopt( $ch, CURLOPT_URL, $url );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch, CURLOPT_TIMEOUT, 3 );
        if ( ! empty( $headers ) ) {
            curl_setopt( $ch, CURLOPT_HTTPHEADER, $headers );
        }
        $res = curl_exec( $ch );
        $httpc = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
        curl_close( $ch );
        if ( $httpc >= 200 && $httpc < 300 ) {
            return $res;
        }
        return false;
    }

    // Public: Head bucket to check connectivity
    public function head_bucket() {
        $creds = $this->get_credentials();
        $host = $this->bucket . '.s3.' . $this->region . '.amazonaws.com';
        $endpoint = $this->scheme() . '://' . $host . '/';
        return $this->signed_request( 'HEAD', $endpoint, '/', '', $creds );
    }

    // Public: Upload file to bucket at given key
    public function put_object( $key, $file_path, $content_type = '' ) {
        if ( ! file_exists( $file_path ) ) {
            return new WP_Error( 'no_file', 'File not found: ' . $file_path );
        }

        $creds = $this->get_credentials();
        $host = $this->bucket . '.s3.' . $this->region . '.amazonaws.com';
        $endpoint = $this->scheme() . '://' . $host . '/' . ltrim( $key, '/' );

        $body = file_get_contents( $file_path );
        $res = $this->signed_request( 'PUT', $endpoint, '/' . ltrim( $key, '/' ), $body, $creds, $content_type );
        return $res;
    }

    private function signed_request( $method, $url, $path, $body = '', $creds = array(), $content_type = '' ) {
        $time = new DateTime( 'now', new DateTimeZone( 'UTC' ) );
        $amz_date = $time->format( 'Ymd\THis\Z' );
        $datestamp = $time->format( 'Ymd' );

        $service = 's3';
        $region = $this->region;

        $payload_hash = hash( 'sha256', $body );

        $u = parse_url( $url );
        $host = $u['host'];

        $headers = array();
        $headers['host'] = $host;
        $headers['x-amz-content-sha256'] = $payload_hash;
        $headers['x-amz-date'] = $amz_date;
        if ( ! empty( $creds['Token'] ) ) {
            $headers['x-amz-security-token'] = $creds['Token'];
        }
        if ( $content_type ) {
            $headers['content-type'] = $content_type;
        }

        ksort( $headers );
        $canonical_headers = '';
        $signed_headers_arr = array();
        foreach ( $headers as $k => $v ) {
            $canonical_headers .= strtolower( $k ) . ':' . trim( $v ) . "\n";
            $signed_headers_arr[] = strtolower( $k );
        }
        $signed_headers = implode( ';', $signed_headers_arr );

        $canonical_uri = $path;
        $canonical_querystring = '';

        $canonical_request = implode( "\n", array(
            $method,
            $canonical_uri,
            $canonical_querystring,
            $canonical_headers,
            $signed_headers,
            $payload_hash,
        ) );

        $algorithm = 'AWS4-HMAC-SHA256';
        $credential_scope = $datestamp . '/' . $region . '/' . $service . '/aws4_request';
        $string_to_sign = $algorithm . "\n" . $amz_date . "\n" . $credential_scope . "\n" . hash( 'sha256', $canonical_request );

        if ( empty( $creds['AccessKeyId'] ) || empty( $creds['SecretAccessKey'] ) ) {
            return new WP_Error( 'no_credentials', 'No AWS credentials available (manual or IAM).' );
        }

        $kSecret = 'AWS4' . $creds['SecretAccessKey'];
        $kDate = hash_hmac( 'sha256', $datestamp, $kSecret, true );
        $kRegion = hash_hmac( 'sha256', $region, $kDate, true );
        $kService = hash_hmac( 'sha256', $service, $kRegion, true );
        $kSigning = hash_hmac( 'sha256', 'aws4_request', $kService, true );

        $signature = hash_hmac( 'sha256', $string_to_sign, $kSigning );

        $authorization_header = $algorithm . ' ' . 'Credential=' . $creds['AccessKeyId'] . '/' . $credential_scope . ', ' . 'SignedHeaders=' . $signed_headers . ', ' . 'Signature=' . $signature;

        $curl_headers = array();
        foreach ( $headers as $hk => $hv ) {
            $curl_headers[] = $hk . ': ' . $hv;
        }
        $curl_headers[] = 'Authorization: ' . $authorization_header;

        $ch = curl_init();
        curl_setopt( $ch, CURLOPT_URL, $url );
        curl_setopt( $ch, CURLOPT_CUSTOMREQUEST, $method );
        curl_setopt( $ch, CURLOPT_HTTPHEADER, $curl_headers );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch, CURLOPT_HEADER, true );
        curl_setopt( $ch, CURLOPT_TIMEOUT, 30 );
        if ( in_array( $method, array( 'PUT', 'POST' ) ) ) {
            curl_setopt( $ch, CURLOPT_POSTFIELDS, $body );
        }
        $response = curl_exec( $ch );
        if ( $response === false ) {
            $err = curl_error( $ch );
            curl_close( $ch );
            return new WP_Error( 'curl_error', $err );
        }

        $http_code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
        $header_size = curl_getinfo( $ch, CURLINFO_HEADER_SIZE );
        $header = substr( $response, 0, $header_size );
        $body = substr( $response, $header_size );
        curl_close( $ch );

        return array(
            'code'   => $http_code,
            'header' => $header,
            'body'   => $body,
        );
    }

    // Helper: build public URL for object
    public function get_object_url( $key ) {
        $host = $this->bucket . '.s3.' . $this->region . '.amazonaws.com';
        return $this->scheme() . '://' . $host . '/' . ltrim( $key, '/' );
    }
}
