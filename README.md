# LogistikPro

LogistikPro is a comprehensive logistics business management web application built with Laravel. It streamlines the day-to-day operations of logistics and transportation companies, handling everything from trip tracking to vendor payouts and automated invoicing.

## Features

- **Trip Management:**
  - Dual-date tracking system: Track both Loading Date (*Tanggal Muat*) and Unloading Date (*Tanggal Bongkar*) for accurate reporting.
  - Multi-date handling for discrepancies in loading and unloading times.
- **Invoicing System:**
  - Dynamic invoice generation and editing (manage invoice dates, numbers, and associated trips).
  - Material price deductions (*Potong Harga Material*) calculated per trip.
  - Export invoices to beautifully formatted Excel files (integrates `maatwebsite/excel`).
- **Vendor & Payout Management:**
  - Vendor payment slip generation.
  - Transparent payout documentation.
- **Financial & Loan (Kas Bon) Module:**
  - Comprehensive Owner Loan / Cash Bond (*Kas Bon*) tracking.
  - Includes owner selection and transfer proof documentation.
  - Tracks remaining loan balances directly on payment slips.

## Technology Stack

- **Backend:** PHP 8.2+, Laravel 12.0
- **Frontend:** Blade, Vite
- **Export:** Maatwebsite Excel

## Installation

Follow these steps to set up the project locally:

1. **Clone the repository**
   ```bash
   git clone https://github.com/IssandraF/logistikpro.git
   cd logistikpro
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install NPM Dependencies**
   ```bash
   npm install
   npm run build
   ```

4. **Environment Setup**
   Copy the example environment file and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Update your `.env` file with the correct database credentials.*

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Serve the Application**
   ```bash
   php artisan serve
   ```
   You can also run Vite for frontend assets:
   ```bash
   npm run dev
   ```

## License

This project is licensed under the MIT License.
