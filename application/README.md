# Reconstructed Application

The original PHP source files were no longer available when this portfolio repository was prepared.

The code in this directory was therefore **reconstructed from the original project screenshots and written documentation**. It demonstrates the same four lab scenarios and corresponding remediation patterns, but it must not be presented as the exact original source code.

## Folders

- `reconstructed-vulnerable/`: intentionally vulnerable local lab.
- `reconstructed-patched/`: remediated version for re-testing.

## Local Setup on Kali Linux

Install the required packages:

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php php-sqlite3
```

Choose one version and copy it to the local Apache document root:

```bash
sudo rm -rf /var/www/html/masar
sudo cp -r reconstructed-vulnerable /var/www/html/masar
sudo chown -R www-data:www-data /var/www/html/masar
sudo chmod -R 755 /var/www/html/masar
sudo chmod 775 /var/www/html/masar/uploads
sudo systemctl restart apache2
```

Open:

```text
http://127.0.0.1/masar/
```

For the patched version, replace `reconstructed-vulnerable` with `reconstructed-patched`.

## Safety

- Bind the lab to localhost.
- Do not expose the vulnerable version to a shared or public network.
- Do not upload active web shells or malware.
- The SQLite records are synthetic training data.
