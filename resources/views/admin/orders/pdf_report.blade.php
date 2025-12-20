<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pesanan - Oh My Cake</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #5B3E31; }
        .header p { margin: 0; color: #777; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #5B3E31; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }

        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-weight: bold; font-size: 10px; }
        .bg-green { background-color: #10B981; color: white; } /* Lunas */
        .bg-red { background-color: #EF4444; color: white; }   /* Belum Bayar */
        .bg-yellow { background-color: #F59E0B; color: white; } /* Pending */
    </style>
</head>
<body>

    <div class="header">
        <h1>Oh My Cake - Laporan Penjualan</h1>
        <p>Dicetak pada: {{ date('d F Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Tipe Kue</th>
                <th>Metode</th>
                <th>Status Bayar</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->user->name }}</td>
                <td>
                    @php $item = $order->items->first(); @endphp
                    @if($item && $item->product_id)
                        Biasa
                    @elseif($item)
                        Custom
                    @else
                        -
                    @endif
                </td>
                <td>
                    {{ $order->delivery_method == 'ojek' ? 'Ojek Online' : 'Pickup' }}
                </td>
                <td>
                    @if($order->payment_status == 'verified')
                        <span class="badge bg-green">LUNAS</span>
                    @elseif($order->payment_status == 'paid')
                        <span class="badge bg-yellow">VERIFIKASI</span>
                    @else
                        <span class="badge bg-red">BELUM</span>
                    @endif
                </td>
                <td style="text-align: right;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" style="text-align: right; font-weight: bold;">Total Pendapatan (Verified):</td>
                <td style="text-align: right; font-weight: bold;">
                    Rp {{ number_format($orders->where('payment_status', 'verified')->sum('total_price'), 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

</body>
</html>
