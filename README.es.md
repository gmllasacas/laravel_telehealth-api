# API Web de Telesalud y Farmacia

![PHP](https://img.shields.io/badge/PHP-%5E7.2.5-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-%5E7.24-FF2D20?style=flat&logo=laravel&logoColor=white)
![OAuth2](https://img.shields.io/badge/Auth-OAuth2-2C3E50?style=flat)
![Database](https://img.shields.io/badge/BD-MySQL%20%7C%20SQLite%20(Tests)-4479A1?style=flat&logo=mysql&logoColor=white)
![PHPUnit](https://img.shields.io/badge/Pruebas-59%20pasando-4CAF50?style=flat)

[English](README.md) | Español

API REST multi-tenant construida con Laravel 7 para gestionar flujos de telesalud, despacho farmaceutico, portales por tenant, perfiles de pacientes, recetas, pedidos y metricas.

---

## Diagrama de Arquitectura

```mermaid
flowchart LR
    Client["Aplicaciones Cliente (Portal / Admin / Integrador)"] -->|HTTPS / Bearer Token| API["API Laravel (routes/api.php)"]

    subgraph Routing["Grupos de Rutas por Dominio (routes/api/*)"]
        RAuth["auth.php"]
        ROrders["orders.php"]
        RTenants["tenants.php"]
        RCatalog["catalog.php"]
        RPatients["patients.php"]
        RAnalytics["analytics.php"]
    end

    API --> Middleware["Middleware (ApiAuthenticate / GuestAuthenticate / WebhookAuthenticate)"]
    Middleware --> Routing
    Routing --> Controllers["Controladores (43 Controladores)"]
    Controllers --> Repos["Repositorios y Modelos (Eloquent + UUID)"]
    Repos --> DB["Base de Datos (MySQL / SQLite en memoria para pruebas)"]

    subgraph Integrations["Servicios Externos"]
        OAuth["Servidor OAuth2 (bshaffer/oauth2-server-php)"]
        GenieMD["GenieMD Telesalud"]
        Medvantx["Medvantx Farmacia"]
        Easyship["Easyship Envios"]
        Comms["Mailgun / Twilio / Azure Storage"]
    end

    Middleware --> OAuth
    Controllers --> GenieMD
    Controllers --> Medvantx
    Controllers --> Easyship
    Controllers --> Comms
```

---

## Caracteristicas Principales

- **Portales y Catalogo Multi-Tenant**: Tenants, sitios, bloques y estilos de UI, medicamentos, productos, metodos de envio y descuentos (`routes/api/tenants.php`, `routes/api/catalog.php`).
- **Autenticacion y Permisos por Rol**: Emision y renovacion de tokens OAuth2 con scopes por rol configurados en `config/scopes.php` (`routes/api/auth.php`).
- **Gestion Clinica y de Pacientes**: Perfiles de pacientes, direcciones, alergias, condiciones medicas, preferencias de comunicacion, recetas y conciliacion de registros (`routes/api/patients.php`).
- **Pedidos y Despacho**: Validacion en servidor de precios y descuentos, creacion de envios en Easyship e integraciones con farmacia y telesalud (`routes/api/orders.php`).
- **Metricas y Webhooks**: Metricas de socios, pacientes, productos y transferencias, ademas de webhooks verificados con HMAC-SHA256 (`routes/api/analytics.php`).

---

## Configuracion

1. Instalar dependencias:
   ```bash
   composer install
   ```
2. Copiar `.env.example` a `.env` y configurar las variables de entorno (`APP_KEY`, credenciales de base de datos, `APP_NAME`, `GUEST_TOKEN`, `WEBHOOK_SHARED_KEY_GENIEMD`, `EASYSHIP_TOKEN`, `AZURE_STORAGE_*`, etc.).
3. Generar la clave de la aplicacion y ejecutar las migraciones:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```

---

## Ejecucion de Pruebas

Las pruebas se ejecutan sobre SQLite en memoria configurado en `phpunit.xml`, simulando correos, colas y eventos externos:

```bash
php vendor/bin/phpunit
```

Suite actual: **59 pruebas, 98 aserciones** cubriendo endpoints de seguridad, seguridad de OAuth2/usuarios, verificacion HMAC de webhooks, validacion de precios en pedidos y pruebas unitarias para los 43 controladores.
