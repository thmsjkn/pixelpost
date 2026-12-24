# Security

This repository is a maintained fork of the abandoned PixelPost project.

Upstream: [pixelpost/pixelpost](https://github.com/pixelpost/pixelpost), archived in 2019.

The 1.7 line is not safe to expose on the public internet. PixelPost 2.0 is the clean restart that replaces that line. Until 2.0 is tagged, treat this tree as a local development baseline. Database access now uses PDO with bound parameters. Auth, CSRF, XSS, and upload hardening are later phases.

## Supported versions

| Version | Supported |
| --- | --- |
| 2.0.x | Planned first supported release |
| 1.7.x | Unsupported |

## Reporting

Report a suspected vulnerability privately to the repository owner. Do not open a public issue for an unfixed vulnerability.
