# Telehealth & Pharmacy Web API


![PHP](https://img.shields.io/badge/PHP-%5E7.2.5-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-%5E7.24-FF2D20?style=flat&logo=laravel&logoColor=white)
![OAuth2](https://img.shields.io/badge/Auth-OAuth2-2C3E50?style=flat)
![Database](https://img.shields.io/badge/DB-MySQL%20%7C%20SQLite%20(Tests)-4479A1?style=flat&logo=mysql&logoColor=white)
![PHPUnit](https://img.shields.io/badge/Tests-59%20passing-4CAF50?style=flat)

English | [Español](README.es.md)

Multi-tenant REST API built with Laravel 7 for managing telehealth workflows, pharmacy fulfillment, tenant storefronts, patient profiles, prescriptions, orders, and analytics.

---

## Architecture Diagram

```mermaid
flowchart LR
    Client["Client Apps (Storefront / Admin / Integrator)"] -->|HTTPS / Bearer Token| API["Laravel API (routes/api.php)"]

    subgraph Routing["Domain Route Groups (routes/api/*)"]
        RAuth["auth.php"]
        ROrders["orders.php"]
        RTenants["tenants.php"]
        RCatalog["catalog.php"]
        RPatients["patients.php"]
        RAnalytics["analytics.php"]
    end

    API --> Middleware["Middleware (ApiAuthenticate / GuestAuthenticate / WebhookAuthenticate)"]
    Middleware --> Routing
    Routing --> Controllers["Controllers (43 Controllers)"]
    Controllers --> Repos["Repositories & Models (Eloquent + UUID)"]
    Repos --> DB["Database (MySQL / SQLite in-memory tests)"]

    subgraph Integrations["External Services"]
        OAuth["OAuth2 Server (bshaffer/oauth2-server-php)"]
        GenieMD["GenieMD Telehealth"]
        Medvantx["Medvantx Pharmacy"]
        Easyship["Easyship Shipping"]
        Comms["Mailgun / Twilio / Azure Storage"]
    end

    Middleware --> OAuth
    Controllers --> GenieMD
    Controllers --> Medvantx
    Controllers --> Easyship
    Controllers --> Comms
```

---

## Key Features

- **Multi-Tenant Storefronts & Catalog**: Tenants, sites, UI blocks/styles, drugs, products, shipping methods, and discounts (`routes/api/tenants.php`, `routes/api/catalog.php`).
- **Authentication & Role Scopes**: OAuth2 token issuance and refresh with role-based scopes configured in `config/scopes.php` (`routes/api/auth.php`).
- **Patient & Clinical Management**: Patient profiles, addresses, allergies, medical conditions, communication preferences, prescriptions, and limbo-list matching (`routes/api/patients.php`).
- **Orders & Fulfillment**: Server-side product price and discount validation, Easyship shipment creation, and pharmacy/telehealth integrations (`routes/api/orders.php`).
- **Metrics & Webhooks**: Partner, patient, product, and transfer metrics plus HMAC-SHA256 verified partner webhooks (`routes/api/analytics.php`).

---

## Setup

1. Install dependencies:
   ```bash
   composer install
   ```
2. Copy `.env.example` to `.env` and configure your environment variables (`APP_KEY`, database credentials, `APP_NAME`, `GUEST_TOKEN`, `WEBHOOK_SHARED_KEY_GENIEMD`, `EASYSHIP_TOKEN`, `AZURE_STORAGE_*`, etc.).
3. Generate the application key and run migrations:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```

---

## Running Tests

Tests run against an in-memory SQLite database configured in `phpunit.xml` with external notifications/events faked:

```bash
php vendor/bin/phpunit
```

Current test suite: **59 tests, 98 assertions** covering security endpoints, OAuth2/user security, webhook HMAC verification, server-side order pricing, and unit tests for all 43 controllers.
