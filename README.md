# Headscale Admin Panel

A clean admin panel for [Headscale](https://github.com/juanfont/headscale) — a self-hosted Tailscale control server.

Built with **Laravel 11**, **Filament v5**, and a **Modular Monolith** using `nwidart/laravel-modules`.

## Features

- 📱 **Devices** — List, view, rename, expire, and delete Headscale nodes
- 👥 **Users** — List, view, create, rename, delete users; generate PreAuth keys
- 🔄 **Sync** — One-click sync from Headscale API to local SQLite cache
- 🚀 **No auth** — Single-admin panel, open access

## Requirements

- PHP 8.3+
- Composer
- SQLite (or any other database)
- A running Headscale instance with API key

## Installation

```bash
git clone https://github.com/fatihalp/tail.git
cd tail
composer install
cp .env.example .env
php artisan key:generate
```

## Configuration

Edit `.env`:

```env
HEADSCALE_URL=http://your-headscale-server:8080
HEADSCALE_API_KEY=your-api-key-here
```

## Setup

```bash
php artisan migrate
php artisan filament:assets
php artisan serve
```

Open `http://localhost:8000/admin` in your browser.

## Usage

1. Navigate to **Devices** or **Users** in the sidebar
2. Click **Sync from Headscale** to pull the latest data from your Headscale instance
3. Use the table actions to manage devices and users

## Architecture

```
Modules/
  Devices/
    app/
      Filament/Resources/
        DeviceResource.php           — Filament Resource (list, view)
        DeviceResource/Pages/
          ListDevices.php
          ViewDevice.php
      Models/
        Device.php                   — Eloquent model + API sync methods
      Providers/
        DevicesServiceProvider.php
  Users/
    app/
      Filament/Resources/
        UserResource.php             — Filament Resource (list, view, create, preauth)
        UserResource/Pages/
          ListUsers.php
          ViewUser.php
      Models/
        HeadscaleUser.php            — Eloquent model + API sync methods
      Providers/
        UsersServiceProvider.php
app/
  Services/
    HeadscaleClient.php              — Central HTTP client for Headscale API
  Providers/
    Filament/
      AdminPanelProvider.php         — Filament panel (no auth, open admin)
```

## Headscale API

The `HeadscaleClient` wraps the [Headscale REST API](https://headscale.net/ref/api/):

| Endpoint | Description |
|---|---|
| `GET /api/v1/node` | List all nodes |
| `GET /api/v1/node/{id}` | Get node by ID |
| `DELETE /api/v1/node/{id}` | Delete node |
| `POST /api/v1/node/{id}/expire` | Expire node |
| `POST /api/v1/node/{id}/rename/{name}` | Rename node |
| `GET /api/v1/user` | List all users |
| `POST /api/v1/user` | Create user |
| `DELETE /api/v1/user/{name}` | Delete user |
| `POST /api/v1/user/{name}/rename/{new}` | Rename user |
| `GET /api/v1/preauthkey` | List pre-auth keys |
| `POST /api/v1/preauthkey` | Create pre-auth key |
