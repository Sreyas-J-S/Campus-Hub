# Campus Hub 🎓

Campus Hub is a modern, web-based College Event Management and Certificate Generation system. It features a sleek glassmorphic cyber-teal theme, responsive layouts for both desktop and mobile devices, and a high-fidelity vector PDF generation engine.

---

## 🚀 Features

### 1. Modern Glassmorphic Web UI
- **Frost Theme**: Cohesive dark-mode theme utilizing neon-accented borders (`#00f2ea`) and frosted glassmorphic card containers (`.glass-card`).
- **Responsive Navigation**: Adaptive mobile layout collapsing standard navbar items into vertical flex blocks below a conditional header banner.
- **Conditional Headers**: The hero banner is rendered exclusively on the homepage (`index.php`) and admin console (`adminPage.php`), while subpages feature a clean, compact navigation header.

### 2. Student Dashboard
- Browse upcoming college events.
- Register for events.
- Track registered events under **My Registered Events**.
- Download personalized event certificates instantly.

### 3. Administrator Portal
- **Event Manager**: Create, list, and delete events.
- **Coordinator Assignment**: Manage student and staff coordinators.
- **Results System**: Record event winners and manage participation logs.
- **Bulk Certificate Generator**: Upload a plain text list of names and generate separate certificates in one click.

### 4. Vector PDF Certificate Generation
- **Pure PHP Engine**: Uses the FPDF and FPDI libraries inside the `classes/` directory to overlay text onto a native PDF vector template, preserving sharp borders, vector designs, and text layers at any zoom level.
- **Exact baseline matching**: Calibrated baselines ensure overlaid variables (Name, Year, Department, Event) sit directly on the template's guidelines.
- **CLI and Web Integration**: Supports on-the-fly downloads via browser streams and CLI runner script triggers.

---

## 🛠️ Tech Stack
- **Frontend/Backend**: PHP, HTML5, CSS3 (Vanilla + Bootstrap custom grids)
- **Database**: MySQL (seeded with `samyoga.sql`)
- **PDF Generation**: FPDF (v1.86) + FPDI (v2.6)

---

## 📦 Getting Started

### 1. Prerequisites
- PHP 8.x
- MySQL / MariaDB
- Web Browser or Python 3 (for CLI generation)

### 2. Database Configuration
1. Start your local MySQL database.
2. Create a database named `samyoga`.
3. Import the database schema and seed data:
   ```bash
   mysql -u your_username -p samyoga < samyoga.sql
   ```
4. Verify/modify db credentials in `classes/db1.php`.

### 3. Run Web Server
Run the built-in PHP development server in the root directory:
```bash
php -S 127.0.0.1:8000
```
Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your web browser.

---

## 📜 Certificate Generation System

The certificate system renders values directly on top of [template.pdf](certificate/template.pdf).

### Web UI
- **For Students**: Registered students can click **Download Certificate** on their dashboard. It queries their registration from the database, builds the PDF, and streams it instantly.
- **For Admins**: Navigate to `/certificate/certificate.php` (must be logged in as admin), upload a `.txt` file containing names (one name per line), define custom fields (Year, Department, Event), and bulk generate the certificates.

### Command Line Interface (CLI)
You can generate certificates directly from the terminal. The Python runner acts as a lightweight wrapper that delegates processing to the PHP vector PDF generator:
```bash
python3 certificate/run.py certificate/name-data.txt
```
This reads the student names, deletes previous outputs, and generates crisp vector PDF certificates under `certificate/generated-certificates/`.

---

## 👥 Credits
- Adapted from the event portal base system.
- Designed and optimized by the Google DeepMind team.
