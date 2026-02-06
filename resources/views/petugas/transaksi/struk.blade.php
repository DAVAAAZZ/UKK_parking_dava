<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk Parkir #{{ $transaksi->id }}</title>
    <style>
        @page {
            margin: 0;
            size: 58mm auto; /* Ukuran kertas thermal standar 58mm */
        }

        body {
            width: 58mm;
            margin: 0;
            padding: 5px 8px; /* Padding kiri kanan agar tidak terpotong */
            background: #fff;
            color: #000;
            font-family: 'Courier New', Courier, monospace; /* Font khas struk */
            font-size: 10px;
            line-height: 1.2;
        }

        /* Helper Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        
        /* Layout Elements */
        .header {
            margin-bottom: 10px;
        }
        
        .logo {
            font-size: 14px;
            font-weight: 900;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .address {
            font-size: 8px;
            margin-bottom: 5px;
        }

        /* Garis Putus-putus khas struk */
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
            width: 100%;
        }

        .double-divider {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            height: 3px;
            margin: 8px 0;
        }

        /* Table Layout for Key-Value pairs */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table td {
            vertical-align: top;
            padding: 1px 0;
        }

        .col-label {
            width: 40%;
        }

        /* Plat Nomor Besar */
        .plate-number {
            font-size: 16px;
            font-weight: 900;
            text-align: center;
            padding: 8px 0;
            border: 2px solid #000;
            margin: 10px 0;
            background-color: #eee; /* Sedikit abu agar terlihat jelas di layar */
            letter-spacing: 2px;
        }

        /* Total Section */
        .total-section {
            font-size: 12px;
            margin: 10px 0;
        }

        .big-total {
            font-size: 16px;
            font-weight: bold;
        }

        /* Footer */
        .footer {
            margin-top: 15px;
            font-size: 8px;
            text-align: center;
        }

        .disclaimer {
            font-size: 7px;
            text-align: justify;
            margin-top: 5px;
            line-height: 1.1;
        }
    </style>
</head>

<body>
    <div class="header text-center">
        <div class="logo">PARKIRKU</div>
        <div class="address">
            Jl. Salakan love Peace<br>
            Jawir, Indonesia
        </div>
    </div>

    <table class="data-table">
        <tr>
            <td>TGL</td>
            <td class="text-right">{{ now()->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td>JAM</td>
            <td class="text-right">{{ now()->format('H:i') }}</td>
        </tr>
        <tr>
            <td>KASIR</td>
            <td class="text-right">{{ strtoupper($transaksi->user->name ?? 'SYSTEM') }}</td>
        </tr>
        <tr>
            <td>NO. TRX</td>
            <td class="text-right">#{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="text-center bold uppercase" style="margin-bottom: 5px;">
        {{ $transaksi->area->nama_area ?? 'AREA UMUM' }}
    </div>

    <div class="plate-number uppercase">
        {{ $transaksi->kendaraan->plat_nomor }}
    </div>
    
    <div class="text-center" style="font-size: 9px; margin-bottom: 5px;">
        ({{ ucfirst($transaksi->kendaraan->jenis_kendaraan ?? '-') }})
    </div>

    <div class="divider"></div>

    <table class="data-table">
        <tr>
            <td class="col-label">MASUK</td>
            <td class="text-right">{{ \Carbon\Carbon::parse($transaksi->waktu_masuk)->format('d/m/y H:i') }}</td>
        </tr>
        <tr>
            <td class="col-label">KELUAR</td>
            <td class="text-right">
                {{ $transaksi->waktu_keluar ? \Carbon\Carbon::parse($transaksi->waktu_keluar)->format('d/m/y H:i') : 'Active' }}
            </td>
        </tr>
        <tr>
            <td class="col-label">DURASI</td>
            <td class="text-right bold">{{ $transaksi->durasi_jam ?? 0 }} JAM</td>
        </tr>
    </table>

    <div class="double-divider"></div>
    
    <table class="data-table total-section">
        <tr>
            <td class="bold">TOTAL BAYAR</td>
        </tr>
        <tr>
            <td class="text-right big-total">
                Rp {{ number_format($transaksi->biaya_total ?? 0, 0, ',', '.') }}
            </td>
        </tr>
    </table>
    <div class="double-divider"></div>

    <div class="footer">
        <div class="bold">TERIMA KASIH</div>
        <div>SELAMAT JALAN</div>
        
        <div class="disclaimer">
            <br>
            <strong>PERHATIAN:</strong><br>
            Karcis ini adalah bukti pembayaran yang sah. Segala kehilangan barang/kendaraan bukan tanggung jawab pengelola parkir. Harap kunci ganda kendaraan Anda.
        </div>
        
        <br>
        <div style="font-size: 7px; color: #555;">Printed: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
</body>
</html>