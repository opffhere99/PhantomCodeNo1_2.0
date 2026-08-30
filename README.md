# PhantomCode Security Lab

Educational C2 lab for red team / blue team practice.

## Components

- `c2.php` – C2 server with API, auth tokens, logging
- `phantom.bat` – Windows agent (self-replication, keylogger, watchdog)
- `phantom.sh` – Linux agent (self-replication, keylogger, watchdog)
- `phantom_master.sh` – Master control dashboard
- `config.php` – Central configuration (secrets via environment)
- `docker-compose.yml` – Lab isolation with C2, MySQL, Splunk, Windows
- `detection/` – YARA and Sigma rules for detection practice

## Setup

1. Copy files to your server.
2. Set environment variables (or edit `config.php`).
3. Run `docker-compose up -d` for lab isolation.
4. Upload `c2.php` and `config.php` to web server (if not using Docker).
5. Deploy `phantom.bat` on a **test Windows VM** only.
6. Use `phantom_master.sh` on Arch Linux to control.

## ⚠️ Legal Warning

**For educational use only. Do not deploy on systems without explicit permission.**