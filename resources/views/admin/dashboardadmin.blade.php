<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Go-TIX Admin Dashboard</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        /* // ==========================================
           // BASE CONFIG - Variabel Warna Tema Go-TIX
           // ========================================== */
        :root { 
            --sidebar-width: 260px; 
            --header-height: 80px; 
            --gotix-orange: #ff8c00; 
            --bg-light: #f4f7f6;
            --bg-dark: #0a0a0a;
            --card-light: #ffffff;
            --card-dark: #161616;
            --text-light: #333333;
            --text-dark: #f8f9fa;
        }

        body { background-color: var(--bg-light); color: var(--text-light); transition: 0.3s; overflow-x: hidden; font-family: 'Segoe UI', sans-serif; }
        body.dark-mode { background-color: var(--bg-dark) !important; color: var(--text-dark); }

        /* // HEADER & LOGO */
        .nav-header { 
            width: var(--sidebar-width); height: var(--header-height); background: #000; 
            position: fixed; top: 0; left: 0; z-index: 1100; display: flex; align-items: center; justify-content: center; 
        }
        .nav-header h2 { color: var(--gotix-orange); font-weight: 800; margin: 0; transition: all 0.3s ease;}
        .nav-header a:hover h2 { transform: scale(1.1); text-shadow: 0 5px 15px rgba(255,140,0,0.5); }

        /* // FLOATING NAVBAR */
        .header { 
            height: var(--header-height); background: var(--card-light);
            width: calc(100% - var(--sidebar-width) - 40px); 
            margin: 15px 20px 0 var(--sidebar-width);
            position: fixed; top: 0; right: 0; z-index: 1000; 
            border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex; align-items: center; justify-content: space-between; padding: 0 25px;
            transition: 0.3s;
        }
        body.dark-mode .header { background: #1a1a1a !important; box-shadow: 0 4px 20px rgba(0,0,0,0.5); border: 1px solid #333; }

        /* // TOGGLE SWITCH */
        .switch-container { display: flex; align-items: center; gap: 10px; }
        .theme-switch {
            position: relative; width: 64px; height: 32px;
            background: #e4e4e4; border-radius: 20px; cursor: pointer; transition: 0.3s;
            border: 2px solid #ddd; display: flex; align-items: center; justify-content: space-between; padding: 0 6px;
        }
        .theme-switch i { font-size: 13px; z-index: 1; transition: 0.3s; }
        .theme-switch .fa-sun { color: #f39c12; }
        .theme-switch .fa-moon { color: #aaa; }
        .theme-switch::before {
            content: ''; position: absolute; width: 24px; height: 24px;
            background: #fff; border-radius: 50%; top: 2px; left: 2px;
            transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 2;
        }
        .theme-switch.active { background: #222; border-color: #444; }
        .theme-switch.active::before { left: 34px; background: #333; border: 1px solid #555; }
        .theme-switch.active .fa-sun { color: #555; }
        .theme-switch.active .fa-moon { color: #f1c40f; }
        .switch-label { font-size: 12px; font-weight: bold; color: var(--text-light); transition: 0.3s; }
        body.dark-mode .switch-label { color: var(--text-dark); }

        /* // SIDEBAR MENU */
        .nk-sidebar { 
            width: var(--sidebar-width); background: var(--card-light); height: 100vh; 
            position: fixed; top: 0; left: 0; z-index: 1050; padding-top: var(--header-height);
            transition: 0.3s;
        }
        body.dark-mode .nk-sidebar { background: #111 !important; border-right: 1px solid #222; }
        .metismenu a { 
            color: #555; padding: 12px 25px; display: flex; align-items: center; gap: 10px; 
            text-decoration: none; border-radius: 0 30px 30px 0; margin-right: 10px; 
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); 
        }
        body.dark-mode .metismenu a { color: #ccc; }
        .metismenu li.active a { background: var(--gotix-orange); color: #fff !important; }
        .metismenu a:hover {
            transform: translateX(12px) scale(1.03); 
            color: var(--gotix-orange) !important;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1); 
            background: rgba(255, 140, 0, 0.05); 
        }
        body.dark-mode .metismenu a:hover {
            background: rgba(255, 140, 0, 0.1);
            text-shadow: 2px 2px 8px rgba(255,140,0,0.5); 
        }
        .nav-label { font-size: 12px; font-weight: 700; color: #888; padding: 15px 25px 5px; text-transform: uppercase; }

        /* // CARDS & LAYOUT */
        .card { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: var(--card-light); margin-bottom: 24px; }
        body.dark-mode .card { background: var(--card-dark) !important; color: var(--text-dark); border: 1px solid #2a2a2a; }
        
        .tilt-card { cursor: pointer; transform-style: preserve-3d; transition: all 0.4s ease; }
        .tilt-card:hover { 
            transform: translateY(-10px) scale(1.02); 
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border: 1px solid var(--gotix-orange);
        }
        body.dark-mode .tilt-card:hover { box-shadow: 0 15px 35px rgba(255, 140, 0, 0.2); }

        .content-body { margin-left: var(--sidebar-width); padding-top: 110px; padding-right: 20px; padding-bottom: 50px; }
        
        /* // FIX TEXT COLORS */
        .text-header-main { color: var(--text-light); font-weight: 700; transition: 0.3s; }
        body.dark-mode .text-header-main { color: var(--text-dark) !important; }
        
        .text-dark-custom { color: var(--text-light); }
        body.dark-mode .text-dark-custom { color: var(--text-dark) !important; }
        
        .text-muted-custom { color: #888; }
        body.dark-mode .text-muted-custom { color: #adb5bd !important; } 

        .bg-user-pill { background-color: #f8f9fa; border: 1px solid #eee; }
        body.dark-mode .bg-user-pill { background-color: #222 !important; border: 1px solid #333; }

        .grad-orange { background: linear-gradient(135deg, #ff8c00, #ff4500); color: white !important; border:none !important; }
        .grad-dark { background: #222; color: white !important; border:none !important; }
        
        /* Pastikan teks dalam card gradien selalu putih, mengabaikan mode */
        .grad-orange h4, .grad-orange h6, .grad-dark h4, .grad-dark h6 { color: white !important; }

        /* // ==========================================
           // FIX CUSTOM TABLE & EXPORT AREA
           // ========================================== */
        .table-container { 
            width: 100%; overflow-x: auto; 
            background: var(--card-light); /* Default Light */
            padding: 15px; 
            border-radius: 15px; 
            transition: 0.3s;
        }
        body.dark-mode .table-container { background: var(--card-dark); border: 1px solid #2a2a2a; }

        /* Area Khusus Export PDF agar background-nya stabil saat di-download */
        #areaExportPDF { background: var(--card-light); }
        body.dark-mode #areaExportPDF { background: var(--card-dark); }

        .custom-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .custom-table th { 
            padding: 15px 20px; color: #666; font-size: 13px; font-weight: 700; 
            text-transform: uppercase; border-bottom: 2px solid #eee; text-align: left; 
        }
        body.dark-mode .custom-table th { border-bottom-color: #333; color: #aaa; }
        
        .custom-table td { 
            padding: 15px 20px; font-size: 14px; font-weight: 500; 
            border-bottom: 1px solid #f4f7f6; vertical-align: middle; color: #444; 
        }
        body.dark-mode .custom-table td { border-bottom-color: #2a2a2a; color: #ddd; }
        
        .custom-table tbody tr { transition: 0.2s; }
        .custom-table tbody tr:hover { background: rgba(0,0,0,0.03); }
        body.dark-mode .custom-table tbody tr:hover { background: rgba(255,255,255,0.03); }

        /* // COMPONENT STYLES */
        .filter-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        
        .badge-status { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }
        .badge-success { background: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.5); }
        .badge-pending { background: rgba(241, 196, 15, 0.15); color: #f39c12; border: 1px solid rgba(241, 196, 15, 0.5); }

        /* CSS Baru Khusus Kategori Oranye sesuai Gambar */
        .badge-kategori {
            background: linear-gradient(145deg, #ff9d2e, #e67e22);
            color: #ffffff !important;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(255, 140, 0, 0.25);
            display: inline-block;
            border: 1px solid #ff8c00;
            letter-spacing: 0.5px;
        }

        .product-info { display: flex; align-items: center; gap: 15px; }
        .product-name { font-weight: 700; display: block; margin-bottom: 3px; color: #222; }
        body.dark-mode .product-name { color: #fff; }
        .product-cat { font-size: 11px; color: #888; }
        
        /* Tombol PDF Custom */
        .btn-pdf { background-color: var(--gotix-orange); color: white; font-weight: bold; border-radius: 8px; padding: 8px 20px; border: none; transition: 0.3s; }
        .btn-pdf:hover { background-color: #e67e22; color: white; box-shadow: 0 4px 10px rgba(255, 140, 0, 0.3); transform: translateY(-2px); }

        /* ✅ DITAMBAHKAN: tampilan kartu grafik yang lebih menarik */
        .chart-title-row { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .chart-title-row h5 { margin: 0; }
        .chart-sub { font-size: 12px; font-weight: 600; color: var(--gotix-orange); background: rgba(255, 140, 0, 0.12); padding: 5px 12px; border-radius: 20px; }
        .chart-card { border-top: 3px solid var(--gotix-orange); }
        .chart-card:hover { box-shadow: 0 12px 30px rgba(255, 140, 0, 0.12); }

        /* ✅ DITAMBAHKAN: tampilan "belum ada data" di dalam kartu grafik */
        .chart-empty { height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: #999; }
        .chart-empty i { font-size: 42px; margin-bottom: 12px; color: rgba(255, 140, 0, 0.45); }
        .chart-empty p { margin: 0; font-size: 14px; max-width: 240px; }

        /* // ==========================================
           // FIX PDF MENCEGAH ELEMEN TERPOTONG (PAGE BREAK)
           // ========================================== */
        .card, .custom-table tr, canvas {
            page-break-inside: avoid;
            break-inside: avoid;
        }
    </style>
</head>

<body class="dark-mode"> 
    <div id="preloader" style="position:fixed; width:100%; height:100%; background:#fff; z-index:9999; display:flex; align-items:center; justify-content:center;">
        <div class="spinner-border text-warning"></div>
    </div>

    <div id="main-wrapper">

        <div class="nav-header">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                <h2><i class="fa-solid fa-film"></i> Go-TIX</h2>
            </a>
        </div>

        <div class="header shadow-sm">    
            <h5 class="m-0 text-header-main">System Overview</h5>
            <div class="d-flex align-items-center">
                <div class="switch-container mr-4" onclick="toggleTheme()">
                    <span class="switch-label" id="toggleText">ON</span>
                    <div class="theme-switch active" id="themePill">
                        <i class="fas fa-sun"></i>
                        <i class="fas fa-moon"></i>
                    </div>
                </div>

                <div class="user-info d-flex align-items-center bg-user-pill p-2 px-3 rounded-pill">
                    <span class="mr-2 text-dark-custom small"><strong>{{ Auth::user()->nama_lengkap ?? 'Administrator' }}</strong></span>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger" style="transition:0.3s;">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                </div>
            </div>
        </div>

        <div class="nk-sidebar shadow-sm">            
            <ul class="metismenu" style="list-style:none; padding-top:30px; padding-left: 0;">
                <li class="nav-label">Main Menu</li>
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="fa fa-chart-line"></i> <span>Dashboard</span></a>
                </li>
                <li class="{{ request()->routeIs('admin.grafik') ? 'active' : '' }}">
                    <a href="{{ route('admin.grafik') }}"><i class="fa fa-ticket-alt"></i> <span>Grafik Booking</span></a>
                </li>
                <li class="{{ request()->routeIs('admin.penjualan') ? 'active' : '' }}">
                    <a href="{{ route('admin.penjualan') }}"><i class="fa fa-wallet"></i> <span>Penjualan</span></a>
                </li>
                
                <li class="nav-label mt-3">Favorites</li>
                <li class="{{ request()->routeIs('admin.film') ? 'active' : '' }}">
                    <a href="{{ route('admin.film') }}"><i class="fa fa-star"></i> <span>Film Favorite</span></a>
                </li>
                <li class="{{ request()->routeIs('admin.kursi') ? 'active' : '' }}">
                    <a href="{{ route('admin.kursi') }}"><i class="fa fa-couch"></i> <span>Kursi Favorite</span></a>
                </li>
                <li class="{{ request()->routeIs('admin.makanan') ? 'active' : '' }}">
                    <a href="{{ route('admin.makanan') }}"><i class="fa fa-utensils"></i> <span>Makanan Terfavorite</span></a>
                </li>
                
                <li class="nav-label mt-3">Dokumentasi</li>
                <li><a href="#" data-toggle="modal" data-target="#creditModal"><i class="fa fa-users"></i> <span>Credits Team</span></a></li>
            </ul>
        </div>
        
        <div class="content-body">
            <div class="container-fluid">
                
                <h3 class="text-center mb-4 mt-2" style="color: var(--gotix-orange); display: none; font-weight: bold; border-bottom: 2px solid var(--gotix-orange); padding-bottom: 10px;" id="kopSurat">LAPORAN PEMBUKUAN DASHBOARD GO-TIX</h3>
                
                <div class="row mb-4 align-items-center">
                    <div class="col">
                        <h3 class="text-header-main m-0">Admin Control Panel</h3>
                        <p class="text-muted-custom small mb-0 mt-1">Update data penjualan dan statistik harian.</p>
                    </div>
                    <div class="col-auto" data-html2canvas-ignore="true">
                        <button onclick="downloadPDF()" class="btn-pdf shadow-sm">
                            <i class="fa-solid fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card grad-orange shadow tilt-card">
                            <div class="card-body p-4">
                                <h6>Top Movie</h6>
                                <h4 class="font-weight-bold m-0">{{ $data['film_terbanyak'] ?? 'Belum Ada Data' }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card shadow tilt-card border-bottom border-warning">
                            <div class="card-body p-4">
                                <h6 class="text-muted-custom">Best Seat</h6>
                                <h4 class="font-weight-bold m-0 text-dark-custom">{{ $data['kursi_favorit'] ?? '-' }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card grad-dark shadow tilt-card">
                            <div class="card-body p-4">
                                <h6>Peak Hour</h6>
                                <h4 class="font-weight-bold m-0 text-warning">{{ $data['jam_favorit'] ?? '00:00' }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card shadow tilt-card">
                            <div class="card-body p-4">
                                <h6 class="text-muted-custom">User Baru Bulan Ini</h6>
                                <h4 class="font-weight-bold m-0 text-dark-custom">{{ $data['user_baru_bulan_ini'] ?? '0' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card chart-card shadow-sm h-100">
                            <div class="card-body">
                                <!-- ✅ DIPERBAIKI: judul + badge total pendapatan tahun ini (diisi oleh JS) -->
                                <div class="chart-title-row">
                                    <h5 class="text-header-main"><i class="fa fa-chart-line text-warning mr-2"></i>Sales Progress</h5>
                                    <span class="chart-sub" id="salesTotal">Total tahun ini: Rp 0</span>
                                </div>
                                <div style="height: 300px;"><canvas id="salesChart"></canvas></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card chart-card shadow-sm h-100">
                            <div class="card-body">
                                <div class="chart-title-row">
                                    <h5 class="text-header-main"><i class="fa fa-credit-card text-warning mr-2"></i>Payments</h5>
                                </div>
                                <div style="height: 300px;"><canvas id="paymentChart"></canvas></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card chart-card shadow-sm h-100">
                            <div class="card-body">
                                <div class="chart-title-row">
                                    <h5 class="text-header-main"><i class="fa fa-hamburger text-warning mr-2"></i>Food Sales Distribution</h5>
                                </div>
                                <div style="height: 300px;"><canvas id="foodChart"></canvas></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card chart-card shadow-sm h-100">
                            <div class="card-body">
                                <div class="chart-title-row">
                                    <h5 class="text-header-main"><i class="fa fa-map-marker-alt text-danger mr-2"></i>Top Cinema Locations</h5>
                                </div>
                                <div style="height: 300px;"><canvas id="locationChart"></canvas></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="text-header-main mb-4">Recent Transactions</h5>
                                <div class="table-container">
                                    <table class="custom-table">
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Customer</th>
                                                <th>Items (Tickets)</th>
                                                <th>Date</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($transaksiTerbaru ?? [] as $trx)
                                            <tr>
                                                <td><strong>#GTX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                                <td>{{ $trx->user->nama_lengkap ?? 'User Dihapus' }}</td>
                                                <td>{{ $trx->movie_title }} ({{ $trx->seats }})</td>
                                                <td class="text-muted-custom">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                                                <td class="font-weight-bold" style="color: var(--gotix-orange);">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                                                <td>
                                                    {{-- ✅ DIPERBAIKI: status "paid" (dipakai checkout sekarang) kini ikut tampil Success. Sebelumnya tampil kuning "Paid". --}}
                                                    @if(in_array(strtolower($trx->status ?? ''), ['success', 'lunas', 'paid']))
                                                        <span class="badge-status badge-success">Success</span>
                                                    @else
                                                        <span class="badge-status badge-pending">{{ ucfirst($trx->status ?? 'Pending') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted-custom py-4">Belum ada transaksi saat ini. Silakan beli tiket terlebih dahulu.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                <div class="filter-header">
                                    <h5 class="text-header-main m-0">Laporan Kesimpulan Penjualan</h5>
                                    </div>
                                
                                <div class="table-container" id="areaExportPDF">
                                    <table class="custom-table">
                                        <thead>
                                            <tr>
                                                <th width="5%" class="text-center">No.</th>
                                                <th width="35%">Nama Produk / Tiket</th>
                                                <th width="15%" class="text-center">Kategori</th>
                                                <th width="15%" class="text-right">Harga Satuan</th>
                                                <th width="10%" class="text-center">Terjual</th>
                                                <th width="20%" class="text-right">Total Pendapatan (Revenue)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(isset($topProducts) && count($topProducts) > 0)
                                                @php $no = 1; $totalSemuaRevenue = 0; @endphp
                                                @foreach($topProducts as $prod)
                                                @php $totalSemuaRevenue += $prod['rev']; @endphp
                                                <tr>
                                                    <td class="text-center text-muted-custom">{{ $no++ }}</td>
                                                    <td>
                                                        <div class="product-info">
                                                            <div class="text-white bg-warning d-flex justify-content-center align-items-center font-weight-bold shadow-sm" style="width:35px; height:35px; border-radius:10px; font-size: 16px;">
                                                                {{ strtoupper(substr($prod['name'], 0, 1)) }}
                                                            </div>
                                                            <div>
                                                                <span class="product-name" style="font-size: 15px;">{{ $prod['name'] }}</span>
                                                                <span class="product-cat"><i class="fas fa-tag mr-1"></i>{{ $prod['cat'] ?? 'Product' }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge-kategori">{{ $prod['cat'] ?? 'Product' }}</span>
                                                    </td>
                                                    <td class="text-right text-muted-custom">Rp {{ number_format($prod['price'], 0, ',', '.') }}</td>
                                                    <td class="text-center font-weight-bold" style="font-size: 15px;">{{ number_format($prod['qty'], 0, ',', '.') }}</td>
                                                    <td class="text-right font-weight-bold text-success" style="font-size: 16px;">Rp {{ number_format($prod['rev'], 0, ',', '.') }}</td>
                                                </tr>
                                                @endforeach
                                                <tr style="background-color: rgba(255, 140, 0, 0.05);">
                                                    <td colspan="5" class="text-right font-weight-bold text-header-main" style="font-size: 16px; padding-top: 20px;">GRAND TOTAL REVENUE :</td>
                                                    <td class="text-right font-weight-bold" style="font-size: 18px; color: var(--gotix-orange); padding-top: 20px;">Rp {{ number_format($totalSemuaRevenue, 0, ',', '.') }}</td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted-custom py-5">
                                                        <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i><br>
                                                        Belum ada data kesimpulan penjualan.
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="modal fade" id="creditModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content" style="border-radius:20px; overflow:hidden; background: #1e1e1e; border: 1px solid #333;">
                    <div class="modal-header bg-black text-white border-0">
                        <h5 class="modal-title" style="color: var(--gotix-orange);">Go-TIX Team</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-center" style="color: #fff;">
                        <div class="row">
                            <div class="col-6 mb-3"><strong>Amru Iqbal</strong><br><small class="text-warning">Developer</small></div>
                            <div class="col-6 mb-3"><strong>Agung Slamet</strong><br><small class="text-warning">Laporan Bab 1-2</small></div>
                            <div class="col-6 mb-3"><strong>Mas Ucup</strong><br><small class="text-warning">Diagram</small></div>
                            <div class="col-6 mb-3"><strong>Gilang Yuda</strong><br><small class="text-warning">UI/UX Admin</small></div>
                            <div class="col-6 mb-3"><strong>Saifil Mubarok</strong><br><small class="text-warning">Laporan Bab 3-4</small></div>
                            <div class="col-6 mb-3"><strong>Brilian Niko</strong><br><small class="text-warning">UI/UX User</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <!-- ✅ DIPERBAIKI: Chart.js dikunci ke versi 4.4.1 supaya tampilan tidak berubah sendiri saat library update -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        // ✅ DITAMBAHKAN: daftar semua grafik, dipakai untuk mengganti warna saat mode terang/gelap
        const charts = [];

        // // UI Scripts
        $(window).on('load', function() { $('#preloader').fadeOut('fast'); });
        // ✅ DITAMBAHKAN: cadangan jika library dari CDN lambat, preloader tetap hilang setelah 4 detik
        setTimeout(function() { $('#preloader').fadeOut('fast'); }, 4000);

        function toggleTheme() {
            const body = document.body;
            const pill = document.getElementById('themePill');
            const label = document.getElementById('toggleText');
            
            body.classList.toggle('dark-mode');
            pill.classList.toggle('active');
            
            const isDark = body.classList.contains('dark-mode');
            label.textContent = isDark ? 'ON' : 'OFF';
            localStorage.setItem('theme', isDark ? 'dark' : 'light'); 

            applyThemeToCharts(); // ✅ DITAMBAHKAN: warna teks & garis grafik ikut berganti
        }

        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.remove('dark-mode');
            document.getElementById('themePill').classList.remove('active');
            document.getElementById('toggleText').textContent = 'OFF';
        }

        // // ==========================================
        // // SCRIPT EXPORT KE PDF LENGKAP DASHBOARD
        // // ==========================================
        function downloadPDF() {
            // Tampilkan Header Kop Surat hanya saat export
            document.getElementById('kopSurat').style.display = 'block';
            
            var element = document.querySelector('.content-body .container-fluid');
            var isDarkMode = document.body.classList.contains('dark-mode');
            
            // FIX TEKS PUTIH HILANG: Inject background color spesifik saat di-capture
            var originalBackground = element.style.background;
            element.style.background = isDarkMode ? '#0a0a0a' : '#f4f7f6';

            // Simpan posisi scroll saat ini
            var currentScroll = window.scrollY;
            window.scrollTo(0, 0);

            var opt = {
                margin:       0.3,
                filename:     'Laporan_Pembukuan_Dashboard_GoTIX.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                // FIX TABEL TERPOTONG: Tambahkan konfigurasi pagebreak untuk library ini
                pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] },
                html2canvas:  { 
                    scale: 2, 
                    useCORS: true, 
                    scrollY: 0, 
                    windowWidth: document.documentElement.offsetWidth 
                },
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' }
            };
            
            html2pdf().set(opt).from(element).save().then(() => {
                document.getElementById('kopSurat').style.display = 'none';
                
                // Kembalikan background dan posisi layar semula
                element.style.background = originalBackground;
                window.scrollTo(0, currentScroll);
            });
        }

        // // ==========================================
        // // RENDER GRAFIK DINAMIS DARI DATABASE
        // // ==========================================
        const salesChartData = @json($chartSales ?? ['labels'=>[], 'data'=>[]]);
        const paymentChartData = @json($chartPayment ?? ['labels'=>[], 'data'=>[]]);
        const foodChartData = @json($chartFood ?? ['labels'=>[], 'data'=>[]]);
        const locationChartData = @json($chartLocation ?? ['labels'=>[], 'data'=>[]]);

        // ✅ DITAMBAHKAN: fungsi bantu untuk format angka dan warna tema
        function rupiah(v) { return 'Rp ' + Number(v || 0).toLocaleString('id-ID'); }

        function rupiahSingkat(v) {
            v = Number(v || 0);
            if (v >= 1000000000) return 'Rp ' + (v / 1000000000).toFixed(1).replace('.0', '') + ' M';
            if (v >= 1000000)    return 'Rp ' + (v / 1000000).toFixed(1).replace('.0', '') + ' jt';
            if (v >= 1000)       return 'Rp ' + (v / 1000).toFixed(1).replace('.0', '') + ' rb';
            return 'Rp ' + v;
        }

        function adaData(arr) { return (arr || []).some(function(v) { return Number(v) > 0; }); }

        function themeColors() {
            const dark = document.body.classList.contains('dark-mode');
            return {
                text: dark ? '#ced4da' : '#555555',
                grid: dark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.06)'
            };
        }

        function applyThemeToCharts() {
            const c = themeColors();
            charts.forEach(function(ch) {
                const o = ch.options;
                if (o.plugins && o.plugins.legend && o.plugins.legend.labels) o.plugins.legend.labels.color = c.text;
                if (o.scales) {
                    Object.values(o.scales).forEach(function(s) {
                        if (s.ticks) s.ticks.color = c.text;
                        if (s.grid) s.grid.color = c.grid;
                    });
                }
                ch.update();
            });
        }

        // Tampilkan pesan rapi kalau data belum ada (menggantikan grafik kosong)
        function showEmpty(canvasId, pesan, ikon) {
            const wrap = document.getElementById(canvasId).parentElement;
            wrap.innerHTML = '<div class="chart-empty"><i class="fas ' + ikon + '"></i><p>' + pesan + '</p></div>';
        }

        // Pengaturan umum semua grafik
        const tooltipStyle = { backgroundColor: 'rgba(0,0,0,0.88)', padding: 12, cornerRadius: 10, titleFont: { size: 13, weight: '700' }, bodyFont: { size: 13 }, displayColors: true };
        const animasi = { duration: 1200, easing: 'easeOutQuart' };
        const warnaOranye = ['#ff8c00', '#ffb347', '#e8590c', '#ffd8a8', '#c2410c'];

        // Plugin: tulisan di tengah donat (total transaksi)
        const centerTextPlugin = {
            id: 'centerText',
            afterDraw: function(chart) {
                const opt = chart.config.options.plugins.centerText;
                if (!opt) return;
                const area = chart.chartArea;
                const x = (area.left + area.right) / 2;
                const y = (area.top + area.bottom) / 2;
                const ctx = chart.ctx;
                const c = themeColors();
                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = '#ff8c00';
                ctx.font = '800 30px "Segoe UI", sans-serif';
                ctx.fillText(opt.value, x, y - 8);
                ctx.fillStyle = c.text;
                ctx.font = '600 12px "Segoe UI", sans-serif';
                ctx.fillText(opt.label, x, y + 18);
                ctx.restore();
            }
        };

        const tc = themeColors();

        // ✅ DIPERBAIKI: SALES (garis halus + area gradasi + tooltip rupiah + sumbu Y mulai dari 0)
        const totalSetahun = (salesChartData.data || []).reduce(function(a, b) { return a + Number(b || 0); }, 0);
        document.getElementById('salesTotal').textContent = 'Total tahun ini: ' + rupiah(totalSetahun);

        if (adaData(salesChartData.data)) {
            charts.push(new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels: salesChartData.labels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: salesChartData.data,
                        borderColor: '#ff8c00',
                        backgroundColor: function(context) {
                            const chart = context.chart;
                            if (!chart.chartArea) return 'rgba(255,140,0,0.2)';
                            const g = chart.ctx.createLinearGradient(0, chart.chartArea.top, 0, chart.chartArea.bottom);
                            g.addColorStop(0, 'rgba(255,140,0,0.45)');
                            g.addColorStop(1, 'rgba(255,140,0,0)');
                            return g;
                        },
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#ff8c00',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: animasi,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: Object.assign({}, tooltipStyle, {
                            callbacks: { label: function(ctx) { return ' Pendapatan: ' + rupiah(ctx.parsed.y); } }
                        })
                    },
                    scales: {
                        x: { grid: { display: false, color: tc.grid }, ticks: { color: tc.text } },
                        y: {
                            beginAtZero: true,
                            grid: { color: tc.grid },
                            ticks: { color: tc.text, maxTicksLimit: 6, callback: function(v) { return rupiahSingkat(v); } }
                        }
                    }
                }
            }));
        } else {
            showEmpty('salesChart', 'Belum ada pendapatan tahun ini. Grafik muncul setelah ada transaksi.', 'fa-chart-line');
        }

        // ✅ DIPERBAIKI: PAYMENT (donat dengan total di tengah + persentase di tooltip)
        const totalPayment = (paymentChartData.data || []).reduce(function(a, b) { return a + Number(b || 0); }, 0);

        if (adaData(paymentChartData.data)) {
            charts.push(new Chart(document.getElementById('paymentChart'), {
                type: 'doughnut',
                data: {
                    labels: paymentChartData.labels,
                    datasets: [{ data: paymentChartData.data, backgroundColor: ['#ff8c00', '#ffb347', '#e8590c'], borderWidth: 0, hoverOffset: 10 }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    animation: animasi,
                    plugins: {
                        centerText: { value: String(totalPayment), label: 'Transaksi' },
                        legend: { position: 'bottom', labels: { color: tc.text, usePointStyle: true, padding: 16 } },
                        tooltip: Object.assign({}, tooltipStyle, {
                            callbacks: {
                                label: function(ctx) {
                                    const persen = totalPayment ? Math.round(ctx.parsed / totalPayment * 100) : 0;
                                    return ' ' + ctx.label + ': ' + ctx.parsed + ' transaksi (' + persen + '%)';
                                }
                            }
                        })
                    }
                },
                plugins: [centerTextPlugin]
            }));
        } else {
            showEmpty('paymentChart', 'Belum ada transaksi pembayaran.', 'fa-credit-card');
        }

        // ✅ DIPERBAIKI: FOOD (batang horizontal rounded, warna bertingkat)
        if (adaData(foodChartData.data)) {
            charts.push(new Chart(document.getElementById('foodChart'), {
                type: 'bar',
                data: {
                    labels: foodChartData.labels,
                    datasets: [{
                        label: 'Terjual (Qty)',
                        data: foodChartData.data,
                        backgroundColor: warnaOranye,
                        borderRadius: 10,
                        borderSkipped: false,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    animation: animasi,
                    plugins: {
                        legend: { display: false },
                        tooltip: Object.assign({}, tooltipStyle, {
                            callbacks: { label: function(ctx) { return ' Terjual: ' + ctx.parsed.x + ' porsi'; } }
                        })
                    },
                    scales: {
                        x: { beginAtZero: true, grid: { color: tc.grid }, ticks: { color: tc.text, precision: 0 } },
                        y: { grid: { display: false, color: tc.grid }, ticks: { color: tc.text } }
                    }
                }
            }));
        } else {
            showEmpty('foodChart', 'Belum ada makanan yang terjual.', 'fa-hamburger');
        }

        // ✅ DIPERBAIKI: LOCATION (pie dengan persentase di tooltip)
        const totalLokasi = (locationChartData.data || []).reduce(function(a, b) { return a + Number(b || 0); }, 0);

        if (adaData(locationChartData.data)) {
            charts.push(new Chart(document.getElementById('locationChart'), {
                type: 'pie',
                data: {
                    labels: locationChartData.labels,
                    datasets: [{ data: locationChartData.data, backgroundColor: warnaOranye, borderWidth: 0, hoverOffset: 12 }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: animasi,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: tc.text, usePointStyle: true, padding: 16 } },
                        tooltip: Object.assign({}, tooltipStyle, {
                            callbacks: {
                                label: function(ctx) {
                                    const persen = totalLokasi ? Math.round(ctx.parsed / totalLokasi * 100) : 0;
                                    return ' ' + ctx.label + ': ' + ctx.parsed + ' transaksi (' + persen + '%)';
                                }
                            }
                        })
                    }
                }
            }));
        } else {
            showEmpty('locationChart', 'Belum ada data lokasi bioskop.', 'fa-map-marker-alt');
        }
    </script>
</body>
</html>