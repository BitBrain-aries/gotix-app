<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Grafik Booking - Go-TIX Admin</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        /* // ==========================================
           // BASE CONFIG - VARIABEL TEMA WARNA GO-TIX
           // ========================================== */
        :root { 
            --sidebar-width: 260px; 
            --header-height: 80px; 
            --gotix-orange: #ff8c00; 
            --bg-light: #f4f7f6;
            --bg-dark: #0a0a0a;
            --card-dark: #161616;
        }

        /* // Pengaturan dasar halaman dan efek transisi antar mode */
        body { background-color: var(--bg-light); transition: background-color 0.3s ease; overflow-x: hidden; font-family: 'Segoe UI', sans-serif; }
        body.dark-mode { background-color: var(--bg-dark) !important; color: #ffffff; }

        /* // ==========================================
           // NAV HEADER (LOGO KIRI ATAS)
           // ========================================== */
        .nav-header { width: var(--sidebar-width); height: var(--header-height); background: #000; position: fixed; top: 0; left: 0; z-index: 1100; display: flex; align-items: center; justify-content: center; }
        .nav-header h2 { color: var(--gotix-orange); font-weight: 800; margin: 0; transition: all 0.3s ease;}
        
        /* // [EFEK 3D BARU] Logo Go-TIX timbul saat di-hover */
        .nav-header a:hover h2 { transform: scale(1.1); text-shadow: 0 5px 15px rgba(255,140,0,0.5); }
        
        /* // ==========================================
           // HEADER ATAS TENGAH (NAVBAR FLOATING)
           // ========================================== */
        .header { height: var(--header-height); background: #fff; width: calc(100% - var(--sidebar-width) - 40px); margin: 15px 20px 0 var(--sidebar-width); position: fixed; top: 0; right: 0; z-index: 1000; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; padding: 0 25px; transition: 0.3s; }
        body.dark-mode .header { background: #1a1a1a !important; box-shadow: 0 4px 20px rgba(0,0,0,0.5); border: 1px solid #333; }

        /* // ==========================================
           // LOGIKA TOMBOL TOGGLE TEMA (TERANG/GELAP)
           // ========================================== */
        .switch-container { display: flex; align-items: center; gap: 10px; }
        .theme-switch { position: relative; width: 64px; height: 32px; background: #e4e4e4; border-radius: 20px; cursor: pointer; transition: 0.3s; border: 2px solid #ddd; display: flex; align-items: center; justify-content: space-between; padding: 0 6px; }
        .theme-switch i { font-size: 13px; z-index: 1; transition: 0.3s; }
        .theme-switch .fa-sun { color: #f39c12; }
        .theme-switch .fa-moon { color: #aaa; }
        
        /* // Lingkaran putih indikator toggle */
        .theme-switch::before { content: ''; position: absolute; width: 24px; height: 24px; background: #fff; border-radius: 50%; top: 2px; left: 2px; transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 2; }
        
        /* // Kondisi saat Dark Mode aktif */
        .theme-switch.active { background: #222; border-color: #444; }
        .theme-switch.active::before { left: 34px; background: #333; border: 1px solid #555; }
        .theme-switch.active .fa-sun { color: #555; }
        .theme-switch.active .fa-moon { color: #f1c40f; }
        .switch-label { font-size: 12px; font-weight: bold; color: #333; transition: 0.3s; }
        body.dark-mode .switch-label { color: #fff; }

        /* // ==========================================
           // SIDEBAR MENU (KIRI)
           // ========================================== */
        .nk-sidebar { width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1050; padding-top: var(--header-height); transition: 0.3s; }
        body.dark-mode .nk-sidebar { background: #111 !important; border-right: 1px solid #222; }
        
        /* // Desain dasar link menu di sidebar */
        .metismenu a { 
            color: #555; padding: 12px 25px; display: flex; align-items: center; gap: 10px; 
            text-decoration: none; border-radius: 0 30px 30px 0; margin-right: 10px; 
            /* // Transisi smooth untuk efek 3D hover di bawah */
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); 
        }
        body.dark-mode .metismenu a { color: #ccc; }
        .metismenu li.active a { background: var(--gotix-orange); color: #fff !important; }
        
        /* // [EFEK 3D BARU] Animasi teks navbar timbul/loncat ke kanan saat di-hover! */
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

        /* // ==========================================
           // AREA KONTEN UTAMA & KARTU DATA
           // ========================================== */
        .content-body { margin-left: var(--sidebar-width); padding-top: 110px; padding-right: 20px; padding-bottom: 50px; }
        
        /* // Desain dasar box kartu ringkasan */
        .card { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: #fff; margin-bottom: 24px;}
        body.dark-mode .card { background: var(--card-dark) !important; color: #fff; }
        
        /* // Efek kartu terangkat (3D) saat kursor mouse di atasnya */
        .tilt-card { cursor: pointer; transform-style: preserve-3d; }
        .tilt-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); border: 1px solid var(--gotix-orange); }
        body.dark-mode .tilt-card:hover { box-shadow: 0 10px 20px rgba(255, 140, 0, 0.2); }
        
        /* // Background custom untuk kartu statistik */
        .grad-orange { background: linear-gradient(135deg, #ff8c00, #ff4500); color: white; }
        .grad-dark { background: #222; color: white; }

        /* // Perbaikan warna teks agar cocok dengan mode terang & gelap */
        .text-header-main { color: #333; font-weight: 700; transition: 0.3s; }
        body.dark-mode .text-header-main { color: #fff !important; }
        body.dark-mode .text-dark { color: #f8f9fa !important; }
        body.dark-mode .text-muted { color: #adb5bd !important; } 
        body.dark-mode .bg-light { background-color: #222 !important; border: 1px solid #333; }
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
            <h5 class="m-0 text-header-main">Booking Analytics</h5>
            <div class="d-flex align-items-center">
                
                <div class="switch-container mr-4" onclick="toggleTheme()">
                    <span class="switch-label" id="toggleText">ON</span>
                    <div class="theme-switch active" id="themePill">
                        <i class="fas fa-sun"></i><i class="fas fa-moon"></i>
                    </div>
                </div>
                
                <div class="user-info d-flex align-items-center bg-light p-2 px-3 rounded-pill">
                    <span class="mr-2 text-dark small"><strong>{{ Auth::user()->nama_lengkap ?? 'Admin' }}</strong></span>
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
                <li class="active"><a href="{{ route('admin.grafik') }}"><i class="fa fa-ticket-alt"></i> <span>Grafik Booking</span></a></li>
                <li><a href="{{ route('admin.penjualan') }}"><i class="fa fa-wallet"></i> <span>Penjualan</span></a></li>
                
                <li class="nav-label mt-3">Favorites</li>
                <li><a href="{{ route('admin.film') }}"><i class="fa fa-star"></i> <span>Film Favorite</span></a></li>
                <li><a href="{{ route('admin.kursi') }}"><i class="fa fa-couch"></i> <span>Kursi Favorite</span></a></li>
                <li><a href="{{ route('admin.makanan') }}"><i class="fa fa-utensils"></i> <span>Makanan Terfavorite</span></a></li>
                
                <li class="nav-label mt-3">Dokumentasi</li>
                <li><a href="#" data-toggle="modal" data-target="#creditModal"><i class="fa fa-users"></i> <span>Credits Team</span></a></li>
            </ul>
        </div>

        <div class="content-body">
            <div class="container-fluid">
                
                <div class="row mb-4">
                    <div class="col">
                        <h3 class="text-header-main">Grafik & Analisis Booking</h3>
                        <p class="text-muted small">Data statistik pemesanan tiket bioskop Go-TIX secara real-time.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card grad-orange shadow tilt-card">
                            <div class="card-body p-4">
                                <h6 class="text-white-50">Tiket Terjual Hari Ini</h6>
                                <h3 class="font-weight-bold m-0">{{ $data['tiket_terjual_hari_ini'] }} <small>Tiket</small></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card shadow tilt-card">
                            <div class="card-body p-4">
                                <h6 class="text-muted">Tiket Minggu Ini</h6>
                                <h3 class="font-weight-bold m-0 text-dark">{{ $data['tiket_terjual_minggu_ini'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card shadow tilt-card border-bottom border-warning">
                            <div class="card-body p-4">
                                <h6 class="text-muted">Paling Diminati</h6>
                                <h5 class="font-weight-bold m-0 text-dark">{{ $data['film_paling_diminati'] }}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card grad-dark shadow tilt-card">
                            <div class="card-body p-4">
                                <h6 class="text-white-50">Puncak Jam Booking</h6>
                                <h3 class="font-weight-bold m-0 text-warning">{{ $data['jam_sibuk'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    
                    <div class="col-lg-12 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="text-header-main mb-4"><i class="fa fa-chart-area text-warning"></i> Tren Booking Tiket 7 Hari Terakhir</h5>
                                <div style="height: 350px;"><canvas id="weeklyBookingChart"></canvas></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="text-header-main mb-4"><i class="fa fa-film text-danger"></i> Distribusi Film Favorit</h5>
                                <div style="height: 300px;"><canvas id="genreChart"></canvas></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="text-header-main mb-4"><i class="fa fa-clock text-info"></i> Booking Berdasarkan Waktu</h5>
                                <div style="height: 300px;"><canvas id="hourChart"></canvas></div>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // // --- FUNGSI MENGHILANGKAN LOADING SCREEN KETIKA HALAMAN SELESAI DIMUAT ---
        $(window).on('load', function() { $('#preloader').fadeOut('fast'); });

        // // --- FUNGSI MENGUBAH TEMA (GELAP/TERANG) ---
        function toggleTheme() {
            const body = document.body;
            const pill = document.getElementById('themePill');
            const label = document.getElementById('toggleText');
            
            // // Toggle class 'dark-mode' pada body HTML
            body.classList.toggle('dark-mode');
            pill.classList.toggle('active');
            
            // // Update teks label ON/OFF
            const isDark = body.classList.contains('dark-mode');
            label.textContent = isDark ? 'ON' : 'OFF';
            
            // // Simpan tema ke Local Storage browser agar tetap sama saat refresh
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }

        // // --- CEK TEMA SAAT WEB DIMUAT ULANG ---
        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.remove('dark-mode');
            document.getElementById('themePill').classList.remove('active');
            document.getElementById('toggleText').textContent = 'OFF';
        }

        // // ==========================================
        // // KONFIGURASI DAN RENDER DATA CHART.JS (DINAMIS DARI DATABASE)
        // // ==========================================

        // // 1. RENDER CHART TREN MINGGUAN (Line Chart)
        new Chart(document.getElementById('weeklyBookingChart'), {
            type: 'line',
            data: {
                labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
                datasets: [{ 
                    label: 'Jumlah Tiket Booking', 
                    // Menarik array data mingguan dari Controller
                    data: @json($data['chart_weekly']), 
                    borderColor: '#ff8c00', // Warna garis
                    backgroundColor: 'rgba(255, 140, 0, 0.15)', // Warna isian bawah garis
                    borderWidth: 3, 
                    tension: 0.4, // Membuat garis melengkung (smooth)
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#ff8c00',
                    pointRadius: 5
                }]
            },
            options: { maintainAspectRatio: false }
        });

        // // 2. RENDER CHART FILM FAVORIT (Doughnut Chart)
        new Chart(document.getElementById('genreChart'), {
            type: 'doughnut',
            data: { 
                // Menarik array nama film/genre dari Controller
                labels: @json($data['chart_genre_labels']), 
                datasets: [{ 
                    // Menarik angka total dari Controller
                    data: @json($data['chart_genre_values']), 
                    backgroundColor: ['#ff8c00', '#e67e22', '#222222', '#555555', '#888888'],
                    borderWidth: 0
                }] 
            },
            // // Cutout digunakan untuk mengatur ketebalan donat
            options: { maintainAspectRatio: false, cutout: '70%' }
        });

        // // 3. RENDER CHART JAM BOOKING SIBUK (Bar Chart)
        new Chart(document.getElementById('hourChart'), {
            type: 'bar',
            data: {
                // Menarik list jam dari database
                labels: @json($data['chart_hour_labels']),
                datasets: [{ 
                    label: 'Pengunjung', 
                    // Menarik jumlah pengunjung per jam
                    data: @json($data['chart_hour_values']), 
                    backgroundColor: '#ff8c00',
                    borderRadius: 5 // Membuat ujung balok membulat
                }]
            },
            options: { maintainAspectRatio: false }
        });
    </script>
</body>
</html>