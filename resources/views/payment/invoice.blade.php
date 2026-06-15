<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $booking->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background: #f5f5f5;
            padding: 40px 20px;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .invoice-header {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .company-name {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .invoice-title {
            font-size: 20px;
            opacity: 0.9;
        }
        
        .invoice-body {
            padding: 30px;
        }
        
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .info-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        th {
            background: #f3f4f6;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }
        
        .total-section {
            text-align: right;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
        }
        
        .total-label {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }
        
        .total-value {
            font-size: 28px;
            font-weight: bold;
            color: #4F46E5;
            margin-top: 5px;
        }
        
        .footer {
            background: #f9fafb;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-pending {
            background: #fed7aa;
            color: #92400e;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="company-name">Tiles GTart System</div>
            <div class="invoice-title">INVOICE</div>
        </div>
        
        <div class="invoice-body">
            <div class="info-section">
                <div>
                    <div class="info-label">INVOICE NUMBER</div>
                    <div class="info-value">#INV-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div>
                    <div class="info-label">TANGGAL</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($booking->created_at)->format('d F Y H:i') }}</div>
                </div>
                <div>
                    <div class="info-label">CUSTOMER</div>
                    <div class="info-value">{{ $booking->user->name }}</div>
                </div>
                <div>
                    <div class="info-label">EMAIL</div>
                    <div class="info-value">{{ $booking->user->email }}</div>
                </div>
                <div>
                    <div class="info-label">STATUS PEMBAYARAN</div>
                    <div class="info-value">
                        <span class="status-badge {{ $booking->payment_status == 'paid' ? 'status-paid' : 'status-pending' }}">
                            {{ $booking->payment_status == 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                        </span>
                    </div>
                </div>
            </div>
            
             <table
                <thead>
                    <tr>
                        <th>LAYANAN</th>
                        <th>TANGGAL</th>
                        <th>JUMLAH</th>
                        <th>HARGA</th>
                        <th>SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $booking->service->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</td>
                        <td>{{ $booking->quantity }}</td>
                        <td>Rp {{ number_format($booking->service->price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="total-section">
                <div class="total-label">TOTAL</div>
                <div class="total-value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
            </div>
        </div>
        
        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda kepada Tiles GTart System.</p>
            <p style="margin-top: 10px;">📞 Customer Service: 0812-3456-7890 | 📧 Email: cs@mcbooking.com</p>
            <p style="margin-top: 5px;">🏢 Jl. Contoh No. 123, Jakarta, Indonesia</p>
            <hr style="margin: 15px 0; border-color: #e5e7eb;">
            <p style="font-size: 10px;">Invoice ini dibuat secara otomatis oleh sistem. Mohon simpan invoice ini sebagai bukti pembayaran.</p>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="background: #4F46E5; color: white; border: none; padding: 10px 24px; border-radius: 8px; cursor: pointer; font-size: 14px; margin-right: 10px;">
            🖨️ Cetak Invoice
        </button>
        <button onclick="window.close()" style="background: #9CA3AF; color: white; border: none; padding: 10px 24px; border-radius: 8px; cursor: pointer; font-size: 14px;">
            ❌ Tutup
        </button>
    </div>
    
    <script>
        // Auto print when page loads (optional - uncomment if needed)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>