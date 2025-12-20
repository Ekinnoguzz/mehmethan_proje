<?php
// Email configuration. Prefer setting environment variables (e.g. in your system or .env loader):
// EMAIL_SMTP_USER, EMAIL_SMTP_PASS, EMAIL_FROM_NAME

return [
    // SMTP user (Gmail address when using Gmail SMTP)
    'user' => getenv('EMAIL_SMTP_USER') ?: 'sizin-gmail@gmail.com',

    // SMTP password (Gmail App Password - 16 chars)
    'pass' => getenv('EMAIL_SMTP_PASS') ?: 'xxxx xxxx xxxx xxxx',

    // From name used in the message headers
    'from_name' => getenv('EMAIL_FROM_NAME') ?: 'Next Uni',
];
