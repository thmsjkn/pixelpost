# Security

This repository is a maintained fork of the abandoned PixelPost project.

Upstream: [pixelpost/pixelpost](https://github.com/pixelpost/pixelpost), archived in 2019.

The 1.7 line is not safe to expose on the public internet. PixelPost 2.0 is the clean restart that replaces that line. Until 2.0 is tagged, treat this tree as a local development baseline. Database access now uses PDO with bound parameters. Admin passwords use `password_hash()`, sessions no longer store the password hash, remember-me uses a selector/validator cookie, admin POSTs require a CSRF token, password recovery uses a time-limited reset token, and the installer locks after a successful install. Templates are read as text, image uploads are validated, EXIF is stored as JSON, and visitor pages hide database errors and filesystem paths. Comment posts require a session token and an image captcha. Akismet and Defensio are no longer part of the tree.

## Supported versions

| Version | Supported |
| --- | --- |
| 2.0.x | Planned first supported release |
| 1.7.x | Unsupported |

## Reporting

Report a suspected vulnerability privately to the repository owner. Do not open a public issue for an unfixed vulnerability.
