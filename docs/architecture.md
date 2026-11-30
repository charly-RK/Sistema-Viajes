# Sistema-Viajes - Architecture

## 1. Purpose
A web-based travel agency management system for booking travel packages, managing tourist destinations, controlling user and administrator profiles, tracking passenger availability, and exporting administrative reports to PDF.

## 2. Stack
- **Server Runtime:** PHP 8+
- **Database Engine:** MySQL 8+ / MariaDB 10+ (via mysqli extension)
- **Frontend Technologies:** HTML5, CSS3, JavaScript (vanilla), Google Fonts, Ionicons
- **Reporting Engine:** FPDF 1.86 library
- **External Services:** Hunter.io API (optional email deliverability verification)

## 3. Structure
```
Sistema-Viajes/
├── Config/
│   └── conexion.php           # Centralized database connection with environment variable support
├── Controlador/
│   └── controlador.php        # Central request dispatcher and routing controller
├── database/
│   └── schema.sql             # SQL schema and DDL definitions
├── Model/
│   ├── Eliminar_Destino.php   # Destination deletion handler
│   ├── Eliminar_Paquete.php   # Package deletion handler
│   ├── Ingresar_D.php         # Destination creation handler
│   ├── Ingresar_P.php         # Package creation handler
│   ├── Modificar_Destino.php  # Destination modification handler
│   ├── Modificar_Paquete.php  # Package modification handler
│   ├── Reservaciones.php      # Transactional booking handler with capacity locking
│   └── Reporte_*.php          # FPDF PDF report generation scripts
├── Vista/
│   ├── admin.php              # Administrative dashboard
│   ├── Destinos.php           # Destinations catalog view
│   ├── Paquetes.php           # Travel packages catalog view
│   ├── Reservaciones.php      # User reservations booking view
│   ├── mostrar_Destinos.php   # Admin destinations listing
│   ├── mostrar_Paquetes.php   # Admin packages listing
│   └── *.php                  # Supporting views and modals
├── vis/                       # Public visitor views (unauthenticated landing)
├── contenido/
│   ├── admin.css / admin.js   # Admin dashboard styling and scripts
│   └── RegistroU/
│       ├── login.php          # Authentication verification and session assignment
│       ├── registro.php       # Account creation with input validation
│       └── Ingreso.php        # Login / registration UI
├── fpdf186/                   # FPDF library for PDF document generation
├── docs/
│   └── architecture.md        # Architectural documentation
├── Base_Final_Agencia.md      # Database tables and schema reference
├── index.php                  # Main public landing page
├── .env.example               # Environment variables template
└── README.md                  # Project overview and setup guide
```

## 4. Layers and boundaries
- **Front Controller / Router (`Controlador/controlador.php`):**
  Accepts query parameters (`campo`) and dispatches requests to the corresponding view or admin module.
- **Views Layer (`Vista/`, `vis/`, `index.php`):**
  Renders HTML interfaces, consumes session state, and presents travel catalogs and booking forms.
- **Action Models (`Model/`):**
  Processes mutations (create, update, delete, reserve) using prepared statements against MySQL.
- **Configuration Layer (`Config/`):**
  Provides a single database connection instance (`$conn`) configured through environment variables with standard local fallbacks.

## 5. Data
- **Database Engine:** MySQL 8+ / MariaDB 10+ (`agencia`).
- **Core Entities:**
  - `usuarios`: Accounts with username, email, bcrypt password hash, and role (`admin`, `usuario`, `visitante`).
  - `destinos`: Geographical destination records with name, image, description, and reviews.
  - `paquetes`: Booking packages tied to a destination, defined by start date, end date, price, and maximum passenger capacity (`cantidad_personas_max`).
  - `reservas`: Bookings created by users for a specific package and quantity of passengers.
- **Transactions & Concurrency Control:**
  - Booking reservations (`Model/Reservaciones.php`) runs inside `mysqli_begin_transaction`.
  - The target package is locked using `SELECT cantidad_personas_max FROM paquetes WHERE id_paquete = ? FOR UPDATE`.
  - Capacity check, reservation creation, and capacity decrement execute atomically before `mysqli_commit`.

## 6. Cross-cutting rules
- **Authentication & Sessions:**
  - Uses native PHP sessions (`session_start()`).
  - On successful login, sets `$_SESSION['id_user']`, `$_SESSION['usuario']`, and `$_SESSION['rol']`.
  - Passwords hashed using `password_hash($raw, PASSWORD_BCRYPT)` and verified via `password_verify`.
- **SQL Security:**
  - All input parameters are bound using prepared statements (`mysqli_prepare`, `mysqli_stmt_bind_param`) to prevent SQL injection.
- **File Uploads:**
  - Image uploads for destinations and profiles validate file errors and store images as binary data or verified image assets.
- **Error Handling:**
  - Database errors are logged via `error_log` rather than exposed to clients. Client messages are sanitized and passed through URL encoding.

## 7. Integrations
- **FPDF (v1.86):** Standalone PHP class library used for generating formatted PDF documents for bookings, destinations, and administrative reports.
- **Hunter.io API:** Optional email validation service during registration. If `HUNTER_API_KEY` is omitted, registration falls back to RFC standard email validation without failing.

## 8. Testing strategy
- Syntax and lint validation: `php -l <file>` for all PHP source files.
- Manual verification of booking flow: user login -> package selection -> capacity decrement in database.

## 9. Operations
- Environment configured via `.env` or system environment variables:
  - `DB_HOST`: Hostname of MySQL server (default: `localhost`).
  - `DB_PORT`: Port of MySQL server (default: `3306`).
  - `DB_USER`: Database username (default: `root`).
  - `DB_PASS`: Database password (default: empty).
  - `DB_NAME`: Database name (default: `agencia`).
  - `HUNTER_API_KEY`: API key for email deliverability verification (optional).
- Execution via PHP built-in server or Apache:
  `php -S localhost:8000`

## 10. Decisions
- **ADR-001: Row-level locking on reservations:** Applied `SELECT ... FOR UPDATE` inside transactions to prevent double booking and negative inventory counts under concurrent user requests.
- **ADR-002: Centralized DB Configuration:** Centralized all database credentials to `Config/conexion.php` with environment variable overrides to eliminate hardcoded secrets and duplicate connections.
- **ADR-003: Graceful Email Validation Fallback:** Made Hunter.io verification optional based on environment variable presence, preventing registration breakage when third-party quotas expire.
