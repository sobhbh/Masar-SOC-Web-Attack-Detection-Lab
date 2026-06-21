# Apache Hardening Notes

The upload directory should not execute server-side scripts.

Possible controls include:

- Store uploaded files outside the web root.
- Use random server-generated filenames.
- Allow only required extensions and verified MIME types.
- Deny execution of PHP, PHTML, PHAR, and CGI content in upload locations.
- Apply least-privilege ownership and permissions.
- Prevent directory listing.
- Serve user content from a separate domain where practical.

The included configuration is an example and may require changes depending on whether the server uses `mod_php` or PHP-FPM.
