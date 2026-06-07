<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket | Go-Tix</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;800&display=swap" rel="stylesheet">
    <style>
        /* // VARIABEL WARNA TEMA LUNA */
        :root { 
            --luna-bg: #011C40; 
            --luna-2: #023859;
            --gotix-yellow: #FFD700; 
            --gotix-orange: #E67E22;
            --luna-blue: #54ACBF; 
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        /* // ANIMASI BACKGROUND BERGERAK DI LAYAR */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body { 
            background: linear-gradient(-45deg, #000000, var(--luna-bg), var(--luna-2), var(--luna-bg));
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite; 
            font-family: 'Poppins', sans-serif; 
            color: white; 
            display: flex; 
            justify-content: center; 
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px; 
            overflow-x: hidden;
        }

        /* // ANIMASI MUNCUL TIKET DI LAYAR */
        @keyframes floatUp {
            0% { opacity: 0; transform: translateY(30px) scale(0.98); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* // WRAPPER TIKET STABIL */
        .ticket-wrapper {
            width: 100%;
            max-width: 360px;
            animation: floatUp 0.6s cubic-bezier(0.175, 0.885, 0.32, 1) forwards;
            position: relative;
        }

        /* // KARTU TIKET UTAMA */
        .receipt-card { 
            background: linear-gradient(135deg, rgba(2, 56, 89, 0.95), rgba(1, 28, 64, 0.98)); 
            border-radius: 20px; 
            border: 1px solid rgba(84, 172, 191, 0.4); 
            box-shadow: 0 10px 30px rgba(0,0,0,0.6); 
            position: relative; 
            overflow: hidden;
            z-index: 1;
        }

        /* // GARIS DEKORASI EMAS */
        .receipt-card::before { 
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px; 
            background: linear-gradient(to right, var(--gotix-orange), var(--gotix-yellow)); 
        }

        /* // ISI KONTEN TIKET */
        .ticket-content { padding: 30px 25px 20px; }

        .header { text-align: center; margin-bottom: 20px; }
        .logo { font-size: 26px; font-weight: 800; color: var(--gotix-yellow); letter-spacing: 2px; } 
        .logo span { color: white; }
        .order-id { font-size: 11px; color: var(--luna-blue); margin-top: 4px; letter-spacing: 1px; font-weight: 500;}
        .customer-name { font-size: 14px; color: white; font-weight: 600; margin-top: 10px; text-transform: uppercase; background: rgba(0,0,0,0.4); display: inline-block; padding: 5px 18px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); }

        .info-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; font-size: 13px; }
        .label { color: var(--luna-blue); font-weight: 400; flex: 1; font-size: 12px; }
        .value { text-align: right; font-weight: 600; flex: 1.5; color: #ffffff;}
        
        .seat-badge { background: rgba(255, 215, 0, 0.15); color: var(--gotix-yellow); padding: 3px 10px; border-radius: 6px; font-size: 13px; border: 1px solid var(--gotix-yellow); display: inline-block; }

        .section-title { font-size: 11px; font-weight: 800; color: var(--luna-blue); margin: 20px 0 12px; letter-spacing: 1px; display: flex; align-items: center; gap: 8px; text-transform: uppercase; }
        .section-title::after { content: ''; flex: 1; height: 1px; background: rgba(84, 172, 191, 0.2); }

        /* // PEMBATAS BERLUBANG KIRI KANAN */
        .ticket-divider { position: relative; border-top: 2px dashed rgba(84, 172, 191, 0.3); margin: 5px 0; }
        .ticket-divider::before, .ticket-divider::after { content: ''; position: absolute; top: -12px; width: 24px; height: 24px; background: var(--luna-bg); border-radius: 50%; z-index: 2; }
        .ticket-divider::before { left: -12px; border-right: 1px solid rgba(84, 172, 191, 0.3); }
        .ticket-divider::after { right: -12px; border-left: 1px solid rgba(84, 172, 191, 0.3); }

        .total-box { background: rgba(0,0,0,0.4); padding: 12px; border-radius: 10px; margin-top: 20px; border: 1px solid rgba(255, 215, 0, 0.2); }
        .grand-total { font-size: 22px; font-weight: 800; color: var(--gotix-yellow); text-align: right; }

        /* // AREA QR CODE LOKAL (.PNG) */
        .qr-section { text-align: center; padding: 25px 20px; background: rgba(0,0,0,0.2); }
        .qr-wrapper { 
            position: relative; 
            display: inline-block; 
            border-radius: 10px; 
            box-shadow: 0 6px 20px rgba(0,0,0,0.4); 
            overflow: hidden; 
            font-size: 0; 
            line-height: 0;
            background: transparent;
        }
        .qr-wrapper img { 
            display: block; 
            width: 150px; 
            height: auto; 
            object-fit: contain; 
        }
        
        .scanner-line { position: absolute; top: 0; left: 0; width: 100%; height: 3px; background: #00f3ff; box-shadow: 0 0 12px rgba(0, 243, 255, 0.8); animation: scanLaser 2s infinite ease-in-out; z-index: 10; }
        @keyframes scanLaser { 0% { top: 0%; opacity: 0; } 15% { opacity: 1; } 85% { opacity: 1; } 100% { top: 100%; opacity: 0; } }
        .qr-text { font-size: 11px; margin-top: 15px; color: var(--luna-blue); font-weight: 500;}

        /* // TOMBOL AKSI LAYAR */
        .btn-group { display: flex; flex-direction: column; gap: 10px; margin-top: 20px; }
        .btn-print, .btn-back { width: 100%; padding: 14px; border-radius: 10px; font-size: 13px; font-weight: 800; cursor: pointer; transition: 0.2s ease; text-align: center; text-decoration: none; text-transform: uppercase; }
        .btn-print { background: var(--luna-blue); border: none; color: #000; }
        .btn-print:hover { background: var(--gotix-yellow); }
        .btn-back { background: transparent; border: 2px solid rgba(255,255,255,0.2); color: white; }
        .btn-back:hover { border-color: var(--gotix-yellow); color: var(--gotix-yellow); }

        /* =========================================================
           [PERBAIKAN] TIKET TETAP GELAP EKSKLUSIF, KERTAS 100% PUTIH
           ========================================================= */
        @media print { 
            @page { 
                margin: 15mm; 
                size: A4 portrait; 
            }
            
            /* 1. KUNCI KERTAS PUTIH BERSIH, ANIMASI BACKGROUND DIMATIKAN */
            html, body { 
                background-color: #ffffff !important; 
                background-image: none !important; /* Mencegah warna gradient biru bocor ke kertas */
                display: block !important;
                padding: 0 !important; 
                margin: 0 !important;
                min-height: auto !important;
                -webkit-print-color-adjust: exact !important; 
                print-color-adjust: exact !important;
            }

            /* 2. Ukuran Tiket Pas (Anti Kebesaran / Anti Halaman ke-2) */
            .ticket-wrapper { 
                width: 360px !important; 
                max-width: 360px !important; 
                margin: 20px auto !important; 
                animation: none !important; 
                transform: none !important;
            }

            /* 3. TIKET TETAP GELAP & MEWAH SEPERTI DI WEB */
            .receipt-card { 
                background-color: #023859 !important; 
                background-image: linear-gradient(135deg, rgba(2, 56, 89, 1), rgba(1, 28, 64, 1)) !important;
                border: 1px solid #54ACBF !important; 
                box-shadow: none !important;
                page-break-inside: avoid !important; 
            }

            /* 4. Lubang Tiket Kiri Kanan Berubah Putih Menyesuaikan Kertas */
            .ticket-divider::before, .ticket-divider::after { 
                background-color: #ffffff !important; 
                background-image: none !important;
                border: none !important;
            }

            /* Sembunyikan Tombol & Scanner Saat Cetak */
            .btn-group, .scanner-line, .receipt-card::before { 
                display: none !important; 
            } 
        }
    </style>
</head>
<body>

<div class="ticket-wrapper">
    <div class="receipt-card">
        
        <div class="ticket-content">
            <div class="header">
                <div class="logo">GO-<span>TIX</span></div>
                <div class="order-id">ORDER ID: #TRX-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="customer-name">{{ $transaction->user->nama_lengkap }}</div>
            </div>

            <div class="section-title">🎬 MOVIE INFO</div>
            <div class="info-row"><div class="label">Film</div> <div class="value">{{ $transaction->movie_title }}</div></div>
            <div class="info-row"><div class="label">Bioskop</div> <div class="value">{{ $transaction->cinema_branch }}</div></div>
            <div class="info-row"><div class="label">Jadwal</div> <div class="value">{{ $transaction->schedule_day }}, {{ $transaction->schedule_time }}</div></div>
            <div class="info-row" style="margin-top: 15px;"><div class="label">Kursi</div> <div class="value"><span class="seat-badge">{{ $transaction->seats }}</span></div></div>

            @if(count($foods) > 0)
            <div class="section-title">🍔 FOOD & SNACKS</div>
            @foreach($foods as $food)
            <div class="info-row">
                <div class="label" style="flex: 2;">{{ $food['qty'] }}x {{ $food['name'] }}</div>
                <div class="value" style="flex: 1;">Rp {{ number_format($food['total'], 0, ',', '.') }}</div>
            </div>
            @endforeach
            @endif

            <div class="section-title">💳 PAYMENT</div>
            <div class="info-row"><div class="label">Metode</div> <div class="value">{{ $transaction->payment_method }}</div></div>
            <div class="info-row"><div class="label">Waktu Cetak</div> <div class="value">{{ date('d/m/Y H:i') }}</div></div>

            <div class="total-box">
                <div class="info-row" style="margin-bottom: 5px;"><div class="label">Biaya Layanan (10%)</div><div class="value" style="font-weight: 400; color: var(--gotix-yellow);">Termasuk</div></div>
                <div class="grand-total">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="ticket-divider"></div>

        <div class="qr-section">
            <div class="qr-wrapper">
                <div class="scanner-line"></div>
                <img src="{{ asset('images/Qr-Code.png') }}" alt="QR Code">
            </div>
            <div class="qr-text">Tunjukkan QR Code ini saat pengecekan tiket</div>
            
            <div class="btn-group">
                <button class="btn-print" onclick="window.print()">🖨️ PRINT / PDF E-TICKET</button>
                <a href="{{ route('berandauser') }}" class="btn-back">⬅️ KEMBALI KE BERANDA</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>