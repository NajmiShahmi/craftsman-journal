# Password reset email

The forgot-password form sends an HTML and plain-text email containing a
single-use link that expires after 60 minutes. The application stores a hash
of the token. Requesting a new link invalidates earlier links.

## Configure delivery

Set these values in the project's local `.env` using your mail provider's
SMTP settings. The values below are placeholders.

```dotenv
APP_URL=http://localhost:8000
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS=verified-sender@your-domain.com
MAIL_FROM_NAME="AESSS"
```

Use the provider's required port and encryption scheme. For implicit TLS
on port 465, providers commonly specify `MAIL_SCHEME=smtps`. Store SMTP
credentials only in the local environment or secret manager.

Run `php artisan config:clear` from the project directory and restart the
development server. Set `APP_URL` to the actual reachable application URL.
For local testing, links using localhost work on the same computer.

## Verify

1. Open the login page and select Forgot password.
2. Enter the email of a test account you control.
3. Open the received email and select Reset password.
4. Set a new password and confirm that the link cannot be reused.

For local inspection without delivery, set `MAIL_MAILER=log`. The message
and reset link appear in `storage/logs/laravel.log`. Treat logs as secrets.
If delivery fails, inspect the application log and SMTP provider dashboard.
The public response is the same for registered and unregistered addresses.

Run `php vendor/phpunit/phpunit/phpunit --filter UserManagementTest` to
verify the email content and reset flow using a fake mail transport.
