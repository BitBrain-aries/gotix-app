<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kursi Terfavorit | Go-TIX Admin</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        :root { --sidebar-width: 260px; --header-height: 80px; --gotix-orange: #ff8c00; --bg-light: #f4f7f6; --bg-dark: #0a0a0a; --card-dark: #161616; }
        body { background-color: var(--bg-light); transition: 0.3s; overflow-x: hidden; font-family: 'Segoe UI', sans-serif; }
        body.dark-mode { background-color: var(--bg-dark) !important; color: #ffffff; }

        .nav-header { width: var(--sidebar-width); height: var(--header-height); background: #000; position: fixed; top: 0; left: 0; z-index: 1100; display: flex; align-items: center; justify-content: center; }
        .nav-header h2 { color: var(--gotix-orange); font-weight: 800; margin: 0; transition: all 0.3s ease;}
        .nav-header a:hover h2 { transform: scale(1.1); text-shadow: 0 5px 15px rgba(255,140,0,0.5); }

        .header { height: var(--header-height); background: #fff; width: calc(100% - var(--sidebar-width) - 40px); margin: 15px 20px 0 var(--sidebar-width); position: fixed; top: 0; right: 0; z-index: 1000; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; padding: 0 25px; transition: 0.3s; }
        body.dark-mode .header { background: #1a1a1a !important; box-shadow: 0 4px 20px rgba(0,0,0,0.5); border: 1px solid #333; }

        .switch-container { display: flex; align-items: center; gap: 10px; }
        .theme-switch { position: relative; width: 64px; height: 32px; background: #e4e4e4; border-radius: 20px; cursor: pointer; transition: 0.3s; border: 2px solid #ddd; display: flex; align-items: center; justify-content: space-between; padding: 0 6px; }
        .theme-switch i { font-size: 13px; z-index: 1; transition: 0.3s; }
        .theme-switch .fa-sun { color: #f39c12; } .theme-switch .fa-moon { color: #aaa; }
        .theme-switch::before { content: ''; position: absolute; width: 24px; height: 24px; background: #fff; border-radius: 50%; top: 2px; left: 2px; transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 2; }
        .theme-switch.active { background: #222; border-color: #444; }
        .theme-switch.active::before { left: 34px; background: #333; border: 1px solid #555; }
        .theme-switch.active .fa-sun { color: #555; } .theme-switch.active .fa-moon { color: #f1c40f; }
        .switch-label { font-size: 12px; font-weight: bold; color: #333; transition: 0.3s; } body.dark-mode .switch-label { color: #fff; }

        .nk-sidebar { width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1050; padding-top: var(--header-height); transition: 0.3s; }
        body.dark-mode .nk-sidebar { background: #111 !important; border-right: 1px solid #222; }
        .metismenu a { color: #555; padding: 12px 25px; display: flex; align-items: center; gap: 10px; text-decoration: none; border-radius: 0 30px 30px 0; margin-right: 10px; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); }
        body.dark-mode .metismenu a { color: #ccc; }
        .metismenu li.active a { background: var(--gotix-orange); color: #fff !important; }
        .metismenu a:hover { transform: translateX(12px) scale(1.03); color: var(--gotix-orange) !important; text-shadow: 2px 2px 4px rgba(0,0,0,0.1); background: rgba(255, 140, 0, 0.05); }
        body.dark-mode .metismenu a:hover { background: rgba(255, 140, 0, 0.1); text-shadow: 2px 2px 8px rgba(255,140,0,0.5); }
        .nav-label { font-size: 12px; font-weight: 700; color: #888; padding: 15px 25px 5px; text-transform: uppercase; }

        .card { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: #fff; margin-bottom: 24px; }
        body.dark-mode .card { background: var(--card-dark) !important; color: #fff; border: 1px solid #222; }
        .tilt-card { transition: all 0.4s ease; }
        .tilt-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); border-color: var(--gotix-orange); }
        body.dark-mode .tilt-card:hover { box-shadow: 0 15px 35px rgba(255, 140, 0, 0.2); }

        .content-body { margin-left: var(--sidebar-width); padding-top: 110px; padding-right: 20px; padding-bottom: 50px; }
        .text-header-main { color: #333; font-weight: 700; transition: 0.3s; }
        body.dark-mode .text-header-main { color: #fff !important; } body.dark-mode .text-dark { color: #f8f9fa !important; } body.dark-mode .text-muted { color: #adb5bd !important; } body.dark-mode .bg-light { background-color: #222 !important; border: 1px solid #333; }

        .table-container { width: 100%; overflow-x: auto; background: rgba(0,0,0,0.02); border-radius: 15px; padding: 10px; }
        body.dark-mode .table-container { background: rgba(255,255,255,0.02); }
        .custom-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .custom-table th { padding: 15px 20px; color: #888; font-size: 12px; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #eee; text-align: left; }
        body.dark-mode .custom-table th { border-bottom-color: #333; color: #aaa; }
        .custom-table td { padding: 15px 20px; font-size: 14px; font-weight: 500; border-bottom: 1px solid #f4f7f6; vertical-align: middle; color: #444; }
        body.dark-mode .custom-table td { border-bottom-color: #222; color: #ddd; }
        .custom-table tbody tr { transition: 0.2s; }
        .custom-table tbody tr:hover { background: rgba(0,0,0,0.05); }
        body.dark-mode .custom-table tbody tr:hover { background: rgba(255,255,255,0.05); }
        .rank-badge { background: var(--gotix-orange); color: white; padding: 5px 12px; border-radius: 8px; font-weight: bold; font-size: 12px;}
        
        /* // ==========================================
           // PERBAIKAN BUG KETERANGAN KURSI (LEGEND)
           // ========================================== */
        .legend-container { display: flex; align-items: center; justify-content: center; gap: 30px; margin: 20px 0; padding: 15px; border-radius: 12px; background: rgba(0,0,0,0.03); flex-wrap: wrap; }
        body.dark-mode .legend-container { background: rgba(255,255,255,0.05); }
        .legend-item { display: flex; align-items: center; gap: 10px; }
        .legend-box { width: 24px; height: 24px; border-radius: 6px; }
        .legend-text { font-size: 14px; font-weight: 600; color: #555; }
        body.dark-mode .legend-text { color: #ddd; }
        
        .box-tersedia { background-color: #444; }
        .box-terisi { background-color: #e74c3c; }
        .box-favorit { background-color: var(--gotix-orange); box-shadow: 0 0 15px var(--gotix-orange); }

        /* ✅ DITAMBAHKAN: denah kursi (heatmap) supaya legenda di atas punya arti */
        .seat-map { text-align: center; padding: 10px 0 5px; }
        .screen-bar { width: 70%; max-width: 520px; height: 38px; margin: 0 auto 30px; background: linear-gradient(to bottom, #fff, #bbb); border-radius: 50% 50% 0 0 / 100% 100% 0 0; box-shadow: 0 -12px 28px rgba(255,255,255,0.25); color: #000; font-weight: 800; font-size: 12px; line-height: 38px; letter-spacing: 5px; text-transform: uppercase; }
        .seat-row-map { display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 12px; }
        .row-label { width: 26px; font-weight: 800; color: #888; font-size: 14px; }
        .seat-box { width: 46px; height: 46px; border-radius: 10px 10px 14px 14px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; transition: all 0.25s ease; cursor: default; }
        .seat-box small { font-size: 10px; font-weight: 600; opacity: 0.9; }
        .seat-box:hover { transform: translateY(-4px) scale(1.08); }
        .seat-box.tersedia { background: #dfe6e9; color: #636e72; }
        body.dark-mode .seat-box.tersedia { background: #444; color: #bbb; }
        .seat-box.terisi { background: #e74c3c; color: #fff; }
        .seat-box.favorit { background: var(--gotix-orange); color: #fff; box-shadow: 0 0 18px var(--gotix-orange); }
        .seat-gap { width: 28px; }

        /* ✅ DITAMBAHKAN: tampilan kartu grafik dan pesan data kosong */
        .chart-empty { height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: #999; }
        .chart-empty i { font-size: 38px; margin-bottom: 10px; color: rgba(255, 140, 0, 0.45); }
        .chart-empty p { margin: 0; font-size: 13px; max-width: 220px; }

        /* ✅ DITAMBAHKAN: tombol Export PDF (sama seperti halaman Film dan Makanan) */
        .btn-pdf { background-color: var(--gotix-orange); color: white; font-weight: bold; border-radius: 8px; padding: 8px 20px; border: none; transition: 0.3s; }
        .btn-pdf:hover { background-color: #e67e22; color: white; box-shadow: 0 4px 10px rgba(255, 140, 0, 0.3); transform: translateY(-2px); }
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
            <h5 class="m-0 text-header-main">Seat Analytics</h5>
            <div class="d-flex align-items-center">
                <div class="switch-container mr-4" onclick="toggleTheme()">
                    <span class="switch-label" id="toggleText">ON</span>
                    <div class="theme-switch active" id="themePill">
                        <i class="fas fa-sun"></i><i class="fas fa-moon"></i>
                    </div>
                </div>
                <div class="user-info d-flex align-items-center bg-light p-2 px-3 rounded-pill">
                    <span class="mr-2 text-dark small"><strong>{{ Auth::user()->nama_lengkap ?? 'Administrator' }}</strong></span>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                </div>
            </div>
        </div>

        <div class="nk-sidebar shadow-sm">          
            <ul class="metismenu" style="list-style:none; padding-top:30px; padding-left: 0;">
                <li class="nav-label">Main Menu</li>
                <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-chart-line"></i> <span>Dashboard</span></a></li>
                <li><a href="{{ route('admin.grafik') }}"><i class="fa fa-ticket-alt"></i> <span>Grafik Booking</span></a></li>
                <li><a href="{{ route('admin.penjualan') }}"><i class="fa fa-wallet"></i> <span>Penjualan</span></a></li>
                
                <li class="nav-label mt-3">Favorites</li>
                <li><a href="{{ route('admin.film') }}"><i class="fa fa-star"></i> <span>Film Favorite</span></a></li>
                <li class="active"><a href="{{ route('admin.kursi') }}"><i class="fa fa-couch"></i> <span>Kursi Favorite</span></a></li>
                <li><a href="{{ route('admin.makanan') }}"><i class="fa fa-utensils"></i> <span>Makanan Terfavorite</span></a></li>

                <li class="nav-label mt-3">Dokumentasi</li>
                <li><a href="#" data-toggle="modal" data-target="#creditModal"><i class="fa fa-users"></i> <span>Credits Team</span></a></li>
            </ul>
        </div>

        <div class="content-body">
            <div class="container-fluid">
                
                <!-- ✅ DIPERBAIKI: ditambah tombol Export PDF di pojok kanan atas -->
                <div class="row mb-4 align-items-center">
                    <div class="col">
                        <h3 class="text-header-main"><i class="fa fa-couch text-warning"></i> Data Kursi Terfavorit</h3>
                        <p class="text-muted small mb-0">Analisis pemilihan kursi, jadwal hari, gender, dan bioskop terfavorit pengunjung.</p>
                    </div>
                    <div class="col-auto" data-html2canvas-ignore="true">
                        <button type="button" onclick="downloadPDF()" class="btn-pdf shadow-sm">
                            <i class="fa-solid fa-download"></i> Export PDF
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 mb-4">
                        <div class="card shadow-sm tilt-card"> 
                            <div class="card-body p-4">
                                
                                <div class="legend-container">
                                    <div class="legend-item">
                                        <div class="legend-box box-tersedia"></div>
                                        <span class="legend-text">Tersedia <small class="text-muted">(belum pernah dipesan)</small></span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-box box-terisi"></div>
                                        <span class="legend-text">Terisi <small class="text-muted">(pernah dipesan)</small></span>
                                    </div>
                                    <div class="legend-item">
                                        <div class="legend-box box-favorit"></div>
                                        <span class="legend-text" style="color: var(--gotix-orange);">Paling Favorit</span>
                                    </div>
                                </div>

                                <!-- ✅ DITAMBAHKAN: denah kursi. Warna kursi mengikuti jumlah pemesanan; arahkan kursor ke kursi untuk melihat jumlahnya -->
                                <div class="seat-map">
                                    <div class="screen-bar">Cinema Screen</div>
                                    @foreach($petaKursi as $baris)
                                    <div class="seat-row-map">
                                        <span class="row-label">{{ $baris['huruf'] }}</span>
                                        @foreach($baris['seats'] as $s)
                                            <div class="seat-box {{ $s['status'] }}" title="{{ $s['kode'] }} : {{ $s['qty'] }}x dipesan">
                                                {{ $s['kode'] }}
                                                @if($s['qty'] > 0)<small>{{ $s['qty'] }}x</small>@endif
                                            </div>
                                            @if($s['lorong'])<span class="seat-gap"></span>@endif
                                        @endforeach
                                        <span class="row-label">{{ $baris['huruf'] }}</span>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="table-container mt-4">
                                    <table class="custom-table">
                                        <thead>
                                            <tr>
                                                <th>Peringkat</th>
                                                <th>Kode Kursi</th>
                                                <th>Area Posisi</th>
                                                <th>Total Dipesan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($dataKursi as $kursi)
                                            <tr>
                                                <td><span class="rank-badge">{{ $kursi['rank'] }}</span></td>
                                                <td class="font-weight-bold text-warning" style="font-size: 18px;">{{ $kursi['seat'] }}</td>
                                                <td class="text-muted">{{ $kursi['position'] }}</td>
                                                <td class="font-weight-bold text-success">{{ $kursi['qty'] }} Kali</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4">Belum ada data kursi.</td>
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
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body p-4">
                                <h6 class="text-header-main mb-4"><i class="fa fa-calendar-alt text-info"></i> Hari Paling Ramai</h6>
                                <div style="height: 250px;"><canvas id="hariChart"></canvas></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body p-4">
                                <h6 class="text-header-main mb-4"><i class="fa fa-venus-mars text-danger"></i> Demografi Gender</h6>
                                <div style="height: 250px;"><canvas id="genderChart"></canvas></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body p-4">
                                <h6 class="text-header-main mb-4 font-weight-bold"><i class="fa fa-map-marker-alt text-danger"></i> Top Cinema Locations</h6>
                                <div style="height: 250px;"><canvas id="bioskopChart"></canvas></div>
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
    <!-- ✅ DIPERBAIKI: Chart.js dikunci ke versi 4.4.1 agar tampilan stabil -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <!-- ✅ DITAMBAHKAN: library untuk Export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <script>
        // ✅ DITAMBAHKAN: daftar grafik, dipakai untuk mengganti warna teks saat mode terang/gelap
        const charts = [];

        $(window).on('load', function() { $('#preloader').fadeOut('fast'); });

        function toggleTheme() {
            const body = document.body; 
            const pill = document.getElementById('themePill'); 
            const label = document.getElementById('toggleText');
            
            body.classList.toggle('dark-mode'); 
            pill.classList.toggle('active');
            
            const isDark = body.classList.contains('dark-mode'); 
            label.textContent = isDark ? 'ON' : 'OFF';
            localStorage.setItem('theme', isDark ? 'dark' : 'light'); 

            applyThemeToCharts(); // ✅ DITAMBAHKAN: warna teks dan garis grafik ikut berganti
        }

        if (localStorage.getItem('theme') === 'light') { 
            document.body.classList.remove('dark-mode'); 
            document.getElementById('themePill').classList.remove('active'); 
            document.getElementById('toggleText').textContent = 'OFF'; 
        }

        // ==========================================
        // INISIALISASI CHART.JS MENGGUNAKAN DATA DINAMIS
        // ==========================================
        const dataChart = @json($dataChart);

        // ✅ DITAMBAHKAN: fungsi bantu warna tema dan data kosong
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

        function adaData(arr) { return (arr || []).some(function(v) { return Number(v) > 0; }); }

        function showEmpty(canvasId, pesan, ikon) {
            const wrap = document.getElementById(canvasId).parentElement;
            wrap.innerHTML = '<div class="chart-empty"><i class="fas ' + ikon + '"></i><p>' + pesan + '</p></div>';
        }

        const tc = themeColors();
        const tooltipStyle = { backgroundColor: 'rgba(0,0,0,0.88)', padding: 12, cornerRadius: 10, titleFont: { size: 13, weight: '700' }, bodyFont: { size: 13 } };
        const animasi = { duration: 1200, easing: 'easeOutQuart' };

        // 1. ✅ DIPERBAIKI: Chart Hari (hari terbanyak diberi warna oranye penuh, sumbu Y bilangan bulat)
        if (adaData(dataChart.hari_data)) {
            const maxHari = Math.max.apply(null, dataChart.hari_data);
            charts.push(new Chart(document.getElementById('hariChart'), {
                type: 'bar',
                data: {
                    labels: dataChart.hari_labels,
                    datasets: [{
                        label: 'Jumlah Booking',
                        data: dataChart.hari_data,
                        backgroundColor: dataChart.hari_data.map(function(v) { return v === maxHari ? '#ff8c00' : 'rgba(255,140,0,0.35)'; }),
                        borderRadius: 8,
                        maxBarThickness: 34
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: animasi,
                    plugins: {
                        legend: { display: false },
                        tooltip: Object.assign({}, tooltipStyle, { callbacks: { label: function(ctx) { return ' ' + ctx.parsed.y + ' booking'; } } })
                    },
                    scales: {
                        x: { grid: { display: false, color: tc.grid }, ticks: { color: tc.text } },
                        y: { beginAtZero: true, grid: { color: tc.grid }, ticks: { color: tc.text, precision: 0 } }
                    }
                }
            }));
        } else {
            showEmpty('hariChart', 'Belum ada data booking.', 'fa-calendar-alt');
        }

        // 2. ✅ DIPERBAIKI: Chart Gender (warna per label supaya selalu terlihat di mode gelap, ada persentase)
        const warnaGender = { 'Laki-laki': '#3498db', 'Perempuan': '#e84393', 'Tidak diketahui': '#95a5a6' };
        const totalGender = (dataChart.gender_data || []).reduce(function(a, b) { return a + Number(b || 0); }, 0);

        if (adaData(dataChart.gender_data)) {
            charts.push(new Chart(document.getElementById('genderChart'), {
                type: 'doughnut',
                data: {
                    labels: dataChart.gender_labels,
                    datasets: [{
                        data: dataChart.gender_data,
                        backgroundColor: dataChart.gender_labels.map(function(l) { return warnaGender[l] || '#f1c40f'; }),
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    animation: animasi,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: tc.text, usePointStyle: true, padding: 14 } },
                        tooltip: Object.assign({}, tooltipStyle, {
                            callbacks: {
                                label: function(ctx) {
                                    const persen = totalGender ? Math.round(ctx.parsed / totalGender * 100) : 0;
                                    return ' ' + ctx.label + ': ' + ctx.parsed + ' transaksi (' + persen + '%)';
                                }
                            }
                        })
                    }
                }
            }));
        } else {
            showEmpty('genderChart', 'Belum ada data gender.', 'fa-venus-mars');
        }

        // 3. ✅ DIPERBAIKI: Chart Bioskop (pie oranye, legenda ikut warna tema, ada persentase)
        const totalBioskop = (dataChart.bioskop_data || []).reduce(function(a, b) { return a + Number(b || 0); }, 0);

        if (adaData(dataChart.bioskop_data)) {
            charts.push(new Chart(document.getElementById('bioskopChart'), {
                type: 'pie',
                data: {
                    labels: dataChart.bioskop_labels,
                    datasets: [{
                        data: dataChart.bioskop_data,
                        backgroundColor: ['#ff8c00', '#ffcc80', '#d84315', '#ffa726', '#ffab91'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: { 
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: animasi,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: tc.text, usePointStyle: true, padding: 14 } },
                        tooltip: Object.assign({}, tooltipStyle, {
                            callbacks: {
                                label: function(ctx) {
                                    const persen = totalBioskop ? Math.round(ctx.parsed / totalBioskop * 100) : 0;
                                    return ' ' + ctx.label + ': ' + ctx.parsed + ' transaksi (' + persen + '%)';
                                }
                            }
                        })
                    }
                } 
            }));
        } else {
            showEmpty('bioskopChart', 'Belum ada data bioskop.', 'fa-map-marker-alt');
        }

        // ✅ DITAMBAHKAN: EXPORT PDF (judul + denah kursi + tabel + grafik)
        function downloadPDF() {
            const element = document.querySelector('.content-body .container-fluid');
            const isDark = document.body.classList.contains('dark-mode');

            // beri background supaya teks putih tidak hilang saat di-capture
            const originalBackground = element.style.background;
            element.style.background = isDark ? '#0a0a0a' : '#f4f7f6';

            const currentScroll = window.scrollY;
            window.scrollTo(0, 0);

            const opt = {
                margin:      0.3,
                filename:    'Laporan_Kursi_Terfavorit_GoTIX.pdf',
                image:       { type: 'jpeg', quality: 0.98 },
                pagebreak:   { mode: ['avoid-all', 'css', 'legacy'] },
                html2canvas: { scale: 2, useCORS: true, scrollY: 0, windowWidth: document.documentElement.offsetWidth },
                jsPDF:       { unit: 'in', format: 'a4', orientation: 'landscape' }
            };

            html2pdf().set(opt).from(element).save().then(function() {
                element.style.background = originalBackground;
                window.scrollTo(0, currentScroll);
            });
        }
    </script>
</body>
</html>