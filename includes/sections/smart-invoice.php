<div id="sec-smart-invoice" class="section active">

    <!-- PASTE -->
    <div id="paste-screen">
    <div class="card" style="max-width:800px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:20px;">
            <div class="card-title" style="font-size:20px;">Paste Excel Data → Get Invoices</div>
            <div class="card-subtitle">Copy rows from ARI ledger sheet and paste below</div>
        </div>
        <textarea id="paste-input" class="paste-area" placeholder="Select rows in Excel → Ctrl+C → Click here → Ctrl+V

Auto-detects:
• DC headers (DC-13658) with customer names
• Item rows (products, qty, rate) — handles both DC- text and plain numbers
• Discounts (2%, 5%, 15%)
• Converts Excel serial dates automatically
• Skips payment rows (ONLINE, CASH, FUND TRF)"></textarea>
        <button id="btn-parse" class="btn btn-primary btn-full" style="margin-top:14px;" onclick="parseAndShow()" disabled>
            <i class="ri-search-line"></i> Read & Show Dispatch Orders
        </button>
    </div>
    </div>

    <!-- DC TABLE -->
    <div id="dc-table-screen" style="display:none;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
            <div>
                <button class="btn btn-outline btn-sm" onclick="backToPaste()"><i class="ri-arrow-left-line"></i> Back</button>
                <h2 style="font-size:18px;font-weight:800;margin-top:6px;">Dispatch Orders Found</h2>
                <div style="font-size:13px;color:var(--text2);" id="dc-count"></div>
            </div>
        </div>
        <div class="card" style="padding:0;overflow:hidden;">
            <div class="table-wrap"><table>
                <thead><tr><th>#</th><th>DC</th><th>Customer</th><th>Date</th><th class="text-right">Items</th><th class="text-right">Gross</th><th class="text-right">Discount</th><th class="text-right">Net</th><th>Action</th></tr></thead>
                <tbody id="dc-tbody"></tbody>
            </table></div>
        </div>
    </div>

    <!-- INVOICE -->
    <div id="invoice-screen" style="display:none;">
        <div class="no-print" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;">
            <button class="btn btn-outline btn-sm" onclick="backToTable()"><i class="ri-arrow-left-line"></i> Back</button>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button class="btn btn-success btn-sm" onclick="addItemRow()"><i class="ri-add-line"></i> Add Item</button>
                <button class="btn btn-whatsapp btn-sm" onclick="shareWhatsApp()"><i class="ri-whatsapp-line"></i> WhatsApp</button>
                <button class="btn btn-outline btn-sm" onclick="printInvoice()"><i class="ri-printer-line"></i> Print</button>
                <button class="btn btn-primary btn-sm" onclick="saveInvoiceToDB()"><i class="ri-save-line"></i> Save to System</button>
            </div>
        </div>
        <div class="card" style="padding:0;"><div class="invoice-box" id="invoice-content"></div></div>
    </div>
</div>
