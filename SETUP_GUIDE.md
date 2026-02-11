# Magento 2 Local Development Setup with DDEV

A step-by-step guide to get this Magento 2 project running locally using DDEV (Docker-based).

---

## Prerequisites

### 1. Install Docker Desktop

1. Download **Docker Desktop for Windows** from: https://www.docker.com/products/docker-desktop/
2. Run the installer and follow the prompts.
3. **Enable WSL 2 backend** when prompted (recommended for best performance).
4. After installation, restart your PC if prompted.
5. Open Docker Desktop and make sure it's running (whale icon in the system tray).

### 2. Install DDEV

Open **PowerShell as Administrator** and run:

```powershell
# Install DDEV via Chocolatey (if you have Chocolatey):
choco install ddev -y

# OR install via the official installer:
# Download from https://github.com/ddev/ddev/releases/latest
# Run the .exe installer
```

**Alternative — Install via WSL2 (recommended):**

```bash
# Inside WSL2 terminal:
curl -fsSL https://ddev.com/install.sh | bash
```

Verify DDEV is installed:

```powershell
ddev version
```

### 3. Get Adobe Commerce Marketplace Keys

You need Composer authentication keys for the Magento repo (`repo.magento.com`).

1. Go to https://marketplace.magento.com/
2. Sign in (or create an account).
3. Navigate to **My Profile → Access Keys**.
4. Click **Create a New Access Key** and give it a name.
5. Copy your **Public Key** (this is your Composer username) and **Private Key** (this is your Composer password).

---

## Project Setup

### Step 1: Configure Composer Auth

Before running `composer install`, DDEV needs your Magento repo credentials.

```powershell
cd C:\Users\dg9226\magento
```

Create the auth file:

```powershell
ddev auth compose
```

**Or manually** create `auth.json` in the project root:

```json
{
    "http-basic": {
        "repo.magento.com": {
            "username": "YOUR_PUBLIC_KEY_HERE",
            "password": "YOUR_PRIVATE_KEY_HERE"
        }
    }
}
```

> ⚠️ **Never commit `auth.json` to Git.** Add it to `.gitignore`.

### Step 2: Start DDEV

```powershell
cd C:\Users\dg9226\magento
ddev start
```

This will:
- Pull and start Docker containers (web server, database, etc.)
- Set up the project at **https://magento.ddev.site**

Wait for it to fully start (may take a few minutes the first time).

### Step 3: Install Magento via Composer

```powershell
ddev composer install
```

This downloads all Magento dependencies into the `vendor/` directory and sets up the full Magento file structure (`app/`, `bin/`, `setup/`, `lib/`, etc.).

> 🕐 This can take **5–15 minutes** depending on your internet speed.

### Step 4: Install Magento (Database Setup & Configuration)

Run the Magento setup installer inside the DDEV container:

```powershell
ddev exec bin/magento setup:install ^
  --base-url=https://magento.ddev.site ^
  --db-host=db ^
  --db-name=db ^
  --db-user=db ^
  --db-password=db ^
  --admin-firstname=Admin ^
  --admin-lastname=User ^
  --admin-email=admin@example.com ^
  --admin-user=admin ^
  --admin-password=Admin123! ^
  --language=en_US ^
  --currency=USD ^
  --timezone=America/Los_Angeles ^
  --use-rewrites=1 ^
  --search-engine=opensearch ^
  --opensearch-host=opensearch ^
  --opensearch-port=9200 ^
  --opensearch-index-prefix=magento2 ^
  --opensearch-timeout=15
```

> **Note:** DDEV provides the database credentials automatically:
> - Host: `db`
> - Database: `db`
> - User: `db`
> - Password: `db`

If you prefer **Elasticsearch** instead of OpenSearch, replace the search engine flags:

```
  --search-engine=elasticsearch7 ^
  --elasticsearch-host=elasticsearch ^
  --elasticsearch-port=9200
```

> You may need to add an Elasticsearch service first:
> ```powershell
> ddev get ddev/ddev-elasticsearch
> ddev restart
> ```

### Step 5: Disable Two-Factor Auth (for local dev)

```powershell
ddev exec bin/magento module:disable Magento_AdminAdobeImsTwoFactorAuth Magento_TwoFactorAuth
ddev exec bin/magento setup:upgrade
ddev exec bin/magento cache:flush
```

### Step 6: Set Developer Mode

```powershell
ddev exec bin/magento deploy:mode:set developer
```

### Step 7: Build Static Content (if needed)

```powershell
ddev exec bin/magento setup:static-content:deploy -f
```

### Step 8: Reindex

```powershell
ddev exec bin/magento indexer:reindex
```

### Step 9: Flush Cache

```powershell
ddev exec bin/magento cache:flush
```

---

## Access Your Site

| URL                                       | Purpose            |
| ----------------------------------------- | ------------------ |
| https://magento.ddev.site                  | Storefront         |
| https://magento.ddev.site/admin            | Admin Panel        |
| https://magento.ddev.site:8026             | Mailpit (email)    |

**Admin Credentials:**
- Username: `admin`
- Password: `Admin123!`

---

## Useful DDEV Commands

| Command                          | Description                              |
| -------------------------------- | ---------------------------------------- |
| `ddev start`                     | Start the project containers             |
| `ddev stop`                      | Stop the project containers              |
| `ddev restart`                   | Restart containers                       |
| `ddev ssh`                       | SSH into the web container               |
| `ddev describe`                  | Show project info and URLs               |
| `ddev composer <cmd>`            | Run Composer inside the container        |
| `ddev exec bin/magento <cmd>`    | Run Magento CLI commands                 |
| `ddev logs`                      | View container logs                      |
| `ddev import-db --file=dump.sql` | Import a database dump                   |
| `ddev export-db`                 | Export the database                       |
| `ddev poweroff`                  | Stop all DDEV projects and containers    |

---

## Adding Your Custom Module (Vt_ProductInquiry)

Once Magento is running, place your module at:

```
app/code/Vt/ProductInquiry/
```

Then run:

```powershell
ddev exec bin/magento module:enable Vt_ProductInquiry
ddev exec bin/magento setup:upgrade
ddev exec bin/magento setup:di:compile
ddev exec bin/magento cache:flush
```

---

## Troubleshooting

### Port conflicts
```powershell
ddev poweroff
# Then restart Docker Desktop and try again
ddev start
```

### Permission issues
```powershell
ddev exec find var generated vendor pub/static pub/media app/etc -type f -exec chmod g+w {} +
ddev exec find var generated vendor pub/static pub/media app/etc -type d -exec chmod g+ws {} +
```

### Reset everything
```powershell
ddev delete -O   # Delete project containers and database
ddev start       # Recreate from scratch
```

---

## Current Project Configuration

| Setting           | Value                          |
| ----------------- | ------------------------------ |
| Project Name      | `magento`                      |
| Project Type      | `magento2`                     |
| PHP Version       | `8.3`                          |
| Web Server        | `nginx-fpm`                    |
| Database          | MariaDB `10.6`                 |
| Composer Version  | `2`                            |
| Docroot           | `pub`                          |
| Magento Version   | `2.4.8-p3` (Community Edition) |
