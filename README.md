# Alamgir Traders — Business Manager

## Quick Setup (XAMPP Localhost)

1. Install XAMPP from https://www.apachefriends.org
2. Copy this entire folder to: `C:\xampp\htdocs\alamgir-traders\`
3. Start Apache & MySQL from XAMPP Control Panel
4. Open: http://localhost/alamgir-traders/
5. Database creates automatically (no manual setup needed!)

## How to Use

### Adding Invoices (Smart Way):
1. Open your ARI Excel sheet (ALAMGIR_-_LAHORE.xlsx)
2. Select the invoice rows you want
3. Copy (Ctrl+C)
4. Go to Smart Invoice section → Paste (Ctrl+V)
5. Click "Read & Show Dispatch Orders"
6. Click any DC → Invoice auto-fills (everything editable)
7. Click "Save to System" → auto-creates:
   - Customer (if new)
   - Products (if new)
   - Dispatch + Invoice
   - Customer Ledger entry (DR)
   - ARI Ledger entry (CR + discount DR)
8. Print or WhatsApp share

### DC Duplicate Check:
If a DC number already exists, system blocks it with error message.
No duplicate invoices possible.

### What Goes Into Ledgers Automatically:
- Customer Ledger: Invoice net amount as DR (customer owes you)
- ARI Ledger: Goods total as CR (you owe ARI) + discount as DR

### What You Add Manually:
- Customer payments received (Payments section)
- Your payments to ARI (Payments section)
- Monthly freight/transport expenses (Expenses section)

### Profit Formula:
Net Profit = Selling Total - (ARI Total - ARI Discount) - Freight + 3% Commission on Collections

## File Structure
```
alamgir-traders/
├── index.php           ← Main page (all sections)
├── config.php          ← Database config (auto-setup)
├── api/data.php        ← All API endpoints
├── assets/css/style.css
└── assets/js/app.js    ← Frontend logic
```
