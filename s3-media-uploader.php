<?php
/**
 * Plugin Name: S3 Media Uploader
 * Description: Uploads images to S3 and serves image URLs directly from the S3 bucket. Supports credentials from `wp-config.php`, manual admin entry, or EC2 IAM role.
 * Version: 1.0.0
 * Author: GitHub Copilot (assistant)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'S3MU_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

require_once S3MU_PLUGIN_DIR . 'includes/class-s3-client.php';
require_once S3MU_PLUGIN_DIR . 'includes/admin-settings.php';
require_once S3MU_PLUGIN_DIR . 'includes/hooks.php';

// Initialize admin
S3MU_Admin_Settings::init();
S3MU_Hooks::init();
