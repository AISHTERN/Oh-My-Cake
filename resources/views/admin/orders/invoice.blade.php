<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }} - Oh My Cake</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 16px;
            color: #555;
        }
        /* Desain Header */
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .header-left h1 { margin: 0; color: #5B3E31; font-size: 28px; } /* Warna Cokelat */
        .header-right { text-align: right; }

        /* Tabel Info */
        .info-table { width: 100%; margin-bottom: 30px; }
        .info-table td { vertical-align: top; }

        /* Tabel Item */
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .item-table th { background: #5B3E31; color: white; padding: 10px; text-align: left; }
        .item-table td { border-bottom: 1px solid #eee; padding: 10px; }
        .item-table tr:last-child td { border-bottom: none; }

        /* Total */
        .total-section { text-align: right; margin-top: 20px; }
        .total-row { display: flex; justify-content: flex-end; padding: 5px 0; }
        .total-label { font-weight: bold; width: 150px; }
        .total-value { width: 150px; text-align: right; }
        .grand-total { font-size: 20px; color: #D4AF37; font-weight: bold; border-top: 2px solid #eee; padding-top: 10px; }

        /* Footer */
        .footer { text-align: center; font-size: 12px; color: #aaa; margin-top: 50px; border-top: 1px solid #eee; padding-top: 20px; }

        /* PRINT ONLY: Sembunyikan tombol cetak saat diprint */
        @media print {
            .no-print { display: none; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>

    <div style="text-align: center; margin: 20px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; background: #5B3E31; color: white; border: none; cursor: pointer; border-radius: 5px; font-size: 16px;">
            🖨️ Cetak Invoice Sekarang
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #ccc; color: #333; border: none; cursor: pointer; border-radius: 5px; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div class="header-left">
                <h1>Oh My Cake</h1>
                <p>Jl. Peta Selatan Gg. Assalam No.29, RT.10/RW.1, Kalideres, Kec. Kalideres<br>Jakarta Barat, 11840<br>0812-3456-7890</p>
            </div>
            <div class="header-right">
                <h2 style="margin:0; color:#888;">INVOICE</h2>
                <p>
                    <strong>No. Order:</strong> #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}<br>
                    <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }}<br>
                    <strong>Status:</strong> {{ strtoupper($order->payment_status) }}
                </p>
            </div>
        </div>

        <table class="info-table">
            <tr>
                <td style="width: 50%;">
                    <strong>Ditagihkan Kepada:</strong><br>
                    {{ $order->user->name }}<br>
                    {{ $order->user->email }}<br>
                    {{ $order->contact_phone ?? $order->user->phone }}
                </td>
                <td style="width: 50%; text-align: right;">
                    <strong>Dikirim Ke:</strong><br>
                    @if($order->delivery_method == 'ojek')
                        Metode: Ojek Online<br>
                        Alamat: {{ $order->delivery_address }}
                    @else
                        Metode: Pickup di Toko<br>
                        (Ambil Sendiri)
                    @endif
                    <br>
                    <strong>Tgl Ambil: {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}</strong>
                </td>
            </tr>
        </table>

        <table class="item-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th style="text-align:center">Qty</th>
                    <th style="text-align:right">Harga</th>
                    <th style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        @if($item->product_id)
                            <strong>{{ $item->product->name }}</strong><br>
                            <span style="font-size: 12px; color: #777;">Kue Biasa</span>
                        @else
                            <strong>Custom Cake</strong><br>
                            <span style="font-size: 12px; color: #777;">
                                {{ $item->custom_shape }} | {{ $item->custom_flavor }} | {{ $item->custom_size }}<br>
                                Ucapan: "{{ $item->custom_text }}"
                            </span>
                        @endif
                    </td>
                    <td style="text-align:center">{{ $item->quantity }}</td>
                    <td style="text-align:right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td style="text-align:right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Subtotal:</span>
                <span class="total-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span class="total-label">Ongkos Kirim:</span>
                <span class="total-value">Rp 0</span>
            </div>
            <div class="total-row grand-total">
                <span class="total-label">Total Tagihan:</span>
                <span class="total-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih telah memesan di Oh My Cake!</p>
            <p>Bukti pembayaran yang sah.</p>
        </div>
    </div>

    <script>
        window.onload = function() { window.print(); }
    </script>

</body>
</html>
