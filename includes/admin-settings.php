<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class S3MU_Admin_Settings {
    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
        add_action( 'wp_ajax_s3mu_check_connection', array( __CLASS__, 'ajax_check_connection' ) );
    }

    public static function add_menu() {
        add_options_page( 'S3 Media Uploader', 'S3 Media Uploader', 'manage_options', 's3-media-uploader', array( __CLASS__, 'settings_page' ) );
    }

    public static function enqueue( $hook ) {
        if ( $hook !== 'settings_page_s3-media-uploader' ) {
            return;
        }
        wp_enqueue_script( 's3mu-admin', plugins_url( '../assets/js/admin.js', __FILE__ ), array( 'jquery' ), '1.0', true );
        wp_localize_script( 's3mu-admin', 'S3MU', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 's3mu-check' ),
        ) );
    }

    public static function get_options() {
        $defaults = array(
            'access_key' => '',
            'secret_key' => '',
            'region'     => 'us-east-1',
            'bucket'     => '',
            'use_ssl'    => 1,
            'creds_source' => 'manual', // manual, wp-config, iam
        );
        $opts = get_option( 's3mu_options', array() );
        return wp_parse_args( $opts, $defaults );
    }

    public static function settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        if ( isset( $_POST['s3mu_save'] ) && check_admin_referer( 's3mu_save_action', 's3mu_nonce' ) ) {
            $opts = array();
            $opts['access_key'] = isset( $_POST['access_key'] ) ? sanitize_text_field( $_POST['access_key'] ) : '';
            $opts['secret_key'] = isset( $_POST['secret_key'] ) ? sanitize_text_field( $_POST['secret_key'] ) : '';
            $opts['region'] = isset( $_POST['region'] ) ? sanitize_text_field( $_POST['region'] ) : 'us-east-1';
            $opts['bucket'] = isset( $_POST['bucket'] ) ? sanitize_text_field( $_POST['bucket'] ) : '';
            $opts['use_ssl'] = isset( $_POST['use_ssl'] ) ? 1 : 0;
            $opts['creds_source'] = isset( $_POST['creds_source'] ) ? sanitize_text_field( $_POST['creds_source'] ) : 'manual';
            update_option( 's3mu_options', $opts );
            echo '<div class="updated"><p>Settings saved.</p></div>';
        }

        $opts = self::get_options();

        ?>
        <div class="wrap">
            <h1>S3 Media Uploader</h1>
            <form method="post">
                <?php wp_nonce_field( 's3mu_save_action', 's3mu_nonce' ); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row"><label>Credentials Source</label></th>
                        <td>
                            <select name="creds_source">
                                <option value="manual" <?php selected( $opts['creds_source'], 'manual' ); ?>>Manual (enter keys below)</option>
                                <option value="wp-config" <?php selected( $opts['creds_source'], 'wp-config' ); ?>>wp-config.php constants</option>
                                <option value="iam" <?php selected( $opts['creds_source'], 'iam' ); ?>>EC2 IAM Role (no keys)</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="access_key">Access Key</label></th>
                        <td><input name="access_key" id="access_key" value="<?php echo esc_attr( $opts['access_key'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="secret_key">Secret Key</label></th>
                        <td><input name="secret_key" id="secret_key" value="<?php echo esc_attr( $opts['secret_key'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="region">Region</label></th>
                        <td><input name="region" id="region" value="<?php echo esc_attr( $opts['region'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="bucket">Bucket</label></th>
                        <td><input name="bucket" id="bucket" value="<?php echo esc_attr( $opts['bucket'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row">Use SSL</th>
                        <td><label><input type="checkbox" name="use_ssl" <?php checked( $opts['use_ssl'], 1 ); ?> /> Use HTTPS for S3 requests</label></td>
                    </tr>
                </table>

                <p class="submit"><input type="submit" name="s3mu_save" id="submit" class="button button-primary" value="Save Changes"></p>
            </form>

            <h2>Connection Test</h2>
            <p>Use this to verify the plugin can reach your bucket with the configured credentials.</p>
            <p><button id="s3mu-test" class="button">Check Bucket Connectivity</button> <span id="s3mu-test-result"></span></p>

            <h2>Notes</h2>
            <ul>
                <li>If you choose <strong>wp-config.php</strong> as credentials source, set the constants <code>AWS_S3_KEY</code>, <code>AWS_S3_SECRET</code>, <code>AWS_S3_REGION</code>, and <code>AWS_S3_BUCKET</code> in your <code>wp-config.php</code>.</li>
                <li>EC2 IAM role option will attempt to use instance metadata (IMDSv2 preferred).</li>
                <li>Only images are uploaded to S3 and will be served from S3 URLs; other media are left on server.</li>
            </ul>
        </div>
        <?php
    }

    public static function ajax_check_connection() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'permission' );
        }
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 's3mu-check' ) ) {
            wp_send_json_error( 'nonce' );
        }

        $opts = self::get_options();

        // If wp-config source, read constants
        if ( $opts['creds_source'] === 'wp-config' ) {
            $opts['access_key'] = defined( 'AWS_S3_KEY' ) ? AWS_S3_KEY : '';
            $opts['secret_key'] = defined( 'AWS_S3_SECRET' ) ? AWS_S3_SECRET : '';
            $opts['region'] = defined( 'AWS_S3_REGION' ) ? AWS_S3_REGION : $opts['region'];
            $opts['bucket'] = defined( 'AWS_S3_BUCKET' ) ? AWS_S3_BUCKET : $opts['bucket'];
        }

        $client = new S3MU_S3_Client( array(
            'access_key' => $opts['access_key'],
            'secret_key' => $opts['secret_key'],
            'region'     => $opts['region'],
            'bucket'     => $opts['bucket'],
            'use_ssl'    => $opts['use_ssl'],
        ) );

        $res = $client->head_bucket();
        if ( is_wp_error( $res ) ) {
            wp_send_json_error( $res->get_error_message() );
        }

        $code = is_array( $res ) && isset( $res['code'] ) ? (int) $res['code'] : 0;
        if ( $code >= 200 && $code < 300 ) {
            wp_send_json_success( 'ok' );
        }

        wp_send_json_error( 'http:' . $code );
    }
}
