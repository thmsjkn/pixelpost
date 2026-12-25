# Security

This repository is a maintained fork of the abandoned PixelPost project.

Upstream: [pixelpost/pixelpost](https://github.com/pixelpost/pixelpost), archived in 2019.

PixelPost 2.0.0 is the supported release. The 1.7 line is not safe to expose on the public internet.

Database access uses PDO with bound parameters. Admin passwords use `password_hash()`, sessions no longer store the password hash, remember-me uses a selector/validator cookie, admin POSTs require a CSRF token, password recovery uses a time-limited reset token, and the installer locks after a successful install. Templates are read as text, image uploads are validated, EXIF is stored as JSON, and visitor pages hide database errors and filesystem paths. Comment posts require a session token and an image captcha.

HTTPS is required for every host except the host name `localhost`. The loopback addresses `127.0.0.1` and `::1` require HTTPS.

## Supported versions

| Version | Supported |
| --- | --- |
| 2.0.x | Yes |
| 1.7.x | No |

## Reporting

Report a suspected vulnerability privately to the repository owner. Do not open a public issue for an unfixed vulnerability.
