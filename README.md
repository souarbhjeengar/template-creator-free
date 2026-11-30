# Legal Template Creator (Standalone Project)

A dedicated, standalone Laravel 12 + Inertia.js React application for creating, managing, editing, and previewing high-fidelity legal notice templates with full KrutiDev (Remington Hindi typing) and mPDF support.

---

## Features

- **Standalone Architecture:** Runs entirely independent of external CRM databases using an internal SQLite database (`database/database.sqlite`).
- **Rich Text Editor:** TinyMCE 7 integration with support for:
  - Formatted tables, headers, lists, and font sizes
  - KrutiDev 010 and Devanagari Hindi font typing
  - Microsoft Word (.docx) template importing via Mammoth.js
- **Dynamic Variable Substitution:**
  - Categorized chips for Borrower & Contact, Loan & Financials, Dates, Agriculture / KCC, Bank & Branch, and Company & Notice
  - Direct 1-click variable token insertion into the editor
  - Self-contained realistic sample data in English and Hindi
- **High-Fidelity PDF Generation:**
  - Powered by mPDF with embedded TrueType font `krutidev-010.ttf`
  - Automatic Remington typing artifact normalization (commas, dots, slashes)
  - Number shielding so amounts and dates always render with clean crisp digits
- **Image Branding:**
  - Header image, signature image, and custom footer (text or image) support
- **Template Management:**
  - Create, edit, clone/duplicate, and delete templates with instant live PDF preview

---

## How to Run

### 1. Start the PHP Built-in Server:
```powershell
cd C:\xampp\htdocs\template-creator
php artisan serve --port=8002
```

### 2. (Optional for frontend development) Start Vite dev server:
```powershell
cd C:\xampp\htdocs\template-creator
npm run dev
```
*(Production assets are already pre-compiled in `public/build`, so running `php artisan serve` is sufficient to access the app immediately!)*

### 3. Open in Browser:
Visit:
```
http://localhost:8002
```

---

## Running Automated Tests

To run the complete test suite:
```powershell
cd C:\xampp\htdocs\template-creator
php artisan test
```
All 13 automated tests verify:
- Database migrations and seeders
- English and Hindi template rendering
- Remington artifact cleaning
- PDF binary output generation
- Controller CRUD actions (index, store, update, duplicate, delete, preview)
