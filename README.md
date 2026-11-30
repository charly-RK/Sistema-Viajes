# Sistema-Viajes

Web-based travel agency management system for booking travel packages, managing destinations, administering user profiles, and generating PDF reports.

## Tech stack
- **Backend:** PHP 8+
- **Database:** MySQL 8+ / MariaDB 10+ (via mysqli)
- **Frontend:** HTML5, CSS3, JavaScript, Ionicons
- **Reporting:** FPDF 1.86
- **Integrations:** Hunter.io API (optional email deliverability verification)

## Getting started

### Prerequisites
- PHP 8.0 or higher with `mysqli`, `curl`, and `session` extensions enabled
- MySQL 8.0 or MariaDB 10.4 or higher
- Web server: Apache, Nginx, or PHP built-in web server

### Database setup
1. Ensure your MySQL server is running.
2. Import the database schema from `database/schema.sql`:
```bash
mysql -u root -p < database/schema.sql
```
This creates the `agencia` database and all required tables: `destinos`, `usuarios`, `paquetes`, and `reservas`.

### Environment configuration
Copy the example environment configuration:
```bash
cp .env.example .env
```

Configurable environment variables:
- `DB_HOST`: Hostname of MySQL database server (default: `localhost`)
- `DB_PORT`: MySQL port (default: `3306`)
- `DB_USER`: Database username (default: `root`)
- `DB_PASS`: Database password (default: empty)
- `DB_NAME`: Database name (default: `agencia`)
- `HUNTER_API_KEY`: API key for Hunter.io email verification (optional)

### Running the application
Start the development server:
```bash
php -S localhost:8000
```
Then navigate to `http://localhost:8000` in your web browser.

## Project structure
- `Config/`: Centralized database connection logic.
- `Controlador/`: Central routing controller (`controlador.php`).
- `Model/`: Business logic, mutations, and PDF reporting scripts.
- `Vista/`: Administrative and authenticated user views.
- `vis/`: Public landing views for unauthenticated visitors.
- `contenido/`: Styles, client scripts, and authentication views (`login.php`, `registro.php`).
- `database/`: Database DDL schema script (`schema.sql`).
- `docs/`: System architecture documentation (`docs/architecture.md`).
- `fpdf186/`: FPDF library for generating PDF reports.

## Architecture and security
- Detailed architecture and boundaries: [docs/architecture.md](docs/architecture.md)
- Database schema and table references: [Base_Final_Agencia.md](Base_Final_Agencia.md)
- All user inputs are sanitized and executed using prepared SQL statements (`mysqli_prepare`).
- Booking reservations run within database transactions with row-level locks (`SELECT ... FOR UPDATE`) to prevent capacity conflicts.
