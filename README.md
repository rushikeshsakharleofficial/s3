S3 Media Uploader

This plugin uploads image attachments to an S3 bucket and serves image URLs directly from S3.

Features
- Uploads images (only) to S3 when they are added to Media Library
- Replaces attachment URLs for images to point to the S3 object
- Credential sources: `wp-config.php` constants, manual admin entry, or EC2 IAM role
- Connection test button in Settings > S3 Media Uploader

Configuration
- Settings are available at Settings → S3 Media Uploader
- If using `wp-config.php`, set these constants in `wp-config.php`:
  - `AWS_S3_KEY`
  - `AWS_S3_SECRET`
  - `AWS_S3_REGION` (e.g., `us-east-1`)
  - `AWS_S3_BUCKET`

Notes
- This plugin implements a minimal AWS Signature v4 client for PUT/HEAD requests. It also attempts to read EC2 IAM credentials from instance metadata (IMDSv2 preferred).
- For stability and edge cases (large files, retries, multipart upload), consider using the official AWS SDK for PHP.

Installation
1. Copy the plugin folder into `wp-content/plugins/`.
2. Activate the plugin in WP Admin.
3. Configure settings at Settings → S3 Media Uploader.

Security
- Keep your AWS credentials safe. If possible prefer EC2 IAM roles or put credentials in `wp-config.php`.

Limitations
- This is a minimal implementation aimed at uploading images and serving them from S3. It does not implement advanced features like caching headers, ACLs, or multipart uploads.

Contributing
- If you want to use the AWS SDK instead, install `aws/aws-sdk-php` and adapt `class-s3-client.php` accordingly.
