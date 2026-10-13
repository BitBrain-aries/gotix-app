<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Makanan Terfavorite | Go-TIX Admin</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        /* // ==========================================
           // BASE CONFIG - Variabel Warna Tema Go-TIX
           // ========================================== */
        :root { --sidebar-width: 260px; --header-height: 80px; --gotix-orange: #ff8c00; --bg-light: #f4f7f6; --bg-dark: #0a0a0a; --card-dark: #161616; }
        body { background-color: var(--bg-light); transition: 0.3s; overflow-x: hidden; font-family: 'Segoe UI', sans-serif; }
        body.dark-mode { background-color: var(--bg-dark) !important; color: #ffffff; }

        /* // ==========================================
           // AREA HEADER (LOGO KIRI ATAS)
           // ========================================== */
        .nav-header { width: var(--sidebar-width); height: var(--header-height); background: #000; position: fixed; top: 0; left: 0; z-index: 1100; display: flex; align-items: center; justify-content: center; }
        .nav-header h2 { color: var(--gotix-orange); font-weight: 800; margin: 0; transition: all 0.3s ease;}
        /* // [EFEK 3D] Logo Go-TIX timbul saat di-hover */
        .nav-header a:hover h2 { transform: scale(1.1); text-shadow: 0 5px 15px rgba(255,140,0,0.5); }

        /* // ==========================================
           // FLOATING NAVBAR (NAVBAR ATAS TENGAH)
           // ========================================== */
        .header { height: var(--header-height); background: #fff; width: calc(100% - var(--sidebar-width) - 40px); margin: 15px 20px 0 var(--sidebar-width); position: fixed; top: 0; right: 0; z-index: 1000; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; padding: 0 25px; transition: 0.3s; }
        body.dark-mode .header { background: #1a1a1a !important; box-shadow: 0 4px 20px rgba(0,0,0,0.5); border: 1px solid #333; }

        /* // LOGIKA TOGGLE SWITCH (Matahari & Bulan) */
        .switch-container { display: flex; align-items: center; gap: 10px; }
        .theme-switch { position: relative; width: 64px; height: 32px; background: #e4e4e4; border-radius: 20px; cursor: pointer; transition: 0.3s; border: 2px solid #ddd; display: flex; align-items: center; justify-content: space-between; padding: 0 6px; }
        .theme-switch i { font-size: 13px; z-index: 1; transition: 0.3s; }
        .theme-switch .fa-sun { color: #f39c12; } .theme-switch .fa-moon { color: #aaa; }
        /* // Lingkaran putih/hitam di dalam toggle */
        .theme-switch::before { content: ''; position: absolute; width: 24px; height: 24px; background: #fff; border-radius: 50%; top: 2px; left: 2px; transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 2; }
        .theme-switch.active { background: #222; border-color: #444; }
        .theme-switch.active::before { left: 34px; background: #333; border: 1px solid #555; }
        .theme-switch.active .fa-sun { color: #555; } .theme-switch.active .fa-moon { color: #f1c40f; }
        .switch-label { font-size: 12px; font-weight: bold; color: #333; transition: 0.3s; } body.dark-mode .switch-label { color: #fff; }

        /* // ==========================================
           // AREA SIDEBAR MENU (KIRI) & EFEK 3D
           // ========================================== */
        .nk-sidebar { width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1050; padding-top: var(--header-height); transition: 0.3s; }
        body.dark-mode .nk-sidebar { background: #111 !important; border-right: 1px solid #222; }
        .metismenu a { color: #555; padding: 12px 25px; display: flex; align-items: center; gap: 10px; text-decoration: none; border-radius: 0 30px 30px 0; margin-right: 10px; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); }
        body.dark-mode .metismenu a { color: #ccc; }
        .metismenu li.active a { background: var(--gotix-orange); color: #fff !important; }
        /* // [EFEK 3D BARU] Animasi teks navbar timbul/loncat ke kanan saat di-hover! */
        .metismenu a:hover { transform: translateX(12px) scale(1.03); color: var(--gotix-orange) !important; text-shadow: 2px 2px 4px rgba(0,0,0,0.1); background: rgba(255, 140, 0, 0.05); }
        body.dark-mode .metismenu a:hover { background: rgba(255, 140, 0, 0.1); text-shadow: 2px 2px 8px rgba(255,140,0,0.5); }
        .nav-label { font-size: 12px; font-weight: 700; color: #888; padding: 15px 25px 5px; text-transform: uppercase; }

        /* // ==========================================
           // KARTU TILT 3D (WIDGET TENGAH)
           // ========================================== */
        .card { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: #fff; margin-bottom: 24px; }
        body.dark-mode .card { background: var(--card-dark) !important; color: #fff; }
        /* // Efek kartu timbul 3D saat disentuh mouse (Hover) */
        .tilt-card { cursor: pointer; transform-style: preserve-3d; transition: all 0.4s ease; }
        .tilt-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 15px 35px rgba(0,0,0,0.15); border: 1px solid var(--gotix-orange); }
        body.dark-mode .tilt-card:hover { box-shadow: 0 15px 35px rgba(255, 140, 0, 0.2); }

        /* // Pembungkus Konten Utama */
        .content-body { margin-left: var(--sidebar-width); padding-top: 110px; padding-right: 20px; padding-bottom: 50px; }
        .text-header-main { color: #333; font-weight: 700; transition: 0.3s; }
        body.dark-mode .text-header-main { color: #fff !important; } body.dark-mode .text-dark { color: #f8f9fa !important; } body.dark-mode .text-muted { color: #adb5bd !important; } body.dark-mode .bg-light { background-color: #222 !important; border: 1px solid #333; }

        /* // ==========================================
           // [TAMBAHAN CSS] FEATURED MAKANAN & OVERLAY RATING
           // ========================================== */
        .featured-wrapper { display: flex; flex-wrap: wrap; gap: 30px; margin-bottom: 40px; padding: 20px; align-items: center; }
        
        /* Gambar F&B dibuat lebih kotak (square) agar berbeda dengan rasio poster film */
        .poster-container { position: relative; width: 280px; height: 280px; border-radius: 12px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.4); flex-shrink: 0; }
        .poster-container img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.5s ease; }
        
        /* // Desain Overlay Hitam Transparan & Bintang */
        .poster-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); display: flex; flex-direction: column; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease; backdrop-filter: blur(3px); }
        .poster-container:hover .poster-overlay { opacity: 1; }
        .poster-container:hover img { transform: scale(1.1); } /* // Gambar zoom in dikit saat di-hover */
        
        .star-rating { color: #f1c40f; font-size: 45px; margin-bottom: 10px; text-shadow: 0 0 20px rgba(241, 196, 15, 0.6); }
        .rating-text { color: #fff; font-size: 24px; font-weight: bold; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        
        .featured-info { display: flex; flex-direction: column; justify-content: center; max-width: 600px; }
        .featured-title { font-size: 32px; font-weight: 800; font-style: italic; margin-bottom: 15px; color: var(--gotix-orange); letter-spacing: 1px; }
        body.dark-mode .featured-title { color: #fff; } 
        
        .featured-synopsis-label { font-size: 18px; font-weight: bold; margin-bottom: 8px; color: #555; }
        body.dark-mode .featured-synopsis-label { color: #ccc; }
        
        .featured-synopsis-text { font-size: 18px; line-height: 1.6; color: #444; }
        body.dark-mode .featured-synopsis-text { color: #ddd; }

        /* // ==========================================
           // CUSTOM TABLE UNTUK DATA DASHBOARD
           // ========================================== */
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
        
        /* // Badge Peringkat Custom */
        .rank-badge { background: var(--gotix-orange); color: white; padding: 5px 12px; border-radius: 8px; font-weight: bold; font-size: 12px;}

        /* ✅ DITAMBAHKAN: tombol Export PDF (sama seperti halaman Film Favorite) */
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
            <h5 class="m-0 text-header-main">Favorites Data</h5>
            <div class="d-flex align-items-center">
                
                <div class="switch-container mr-4" onclick="toggleTheme()">
                    <span class="switch-label" id="toggleText">ON</span>
                    <div class="theme-switch active" id="themePill">
                        <i class="fas fa-sun"></i><i class="fas fa-moon"></i>
                    </div>
                </div>

                <div class="user-info d-flex align-items-center bg-light p-2 px-3 rounded-pill">
                    <span class="mr-2 text-dark small"><strong>{{ Auth::user()->nama_lengkap ?? 'Administrator' }}</strong></span>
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
                <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-chart-line"></i> <span>Dashboard</span></a></li>
                <li><a href="{{ route('admin.grafik') }}"><i class="fa fa-ticket-alt"></i> <span>Grafik Booking</span></a></li>
                <li><a href="{{ route('admin.penjualan') }}"><i class="fa fa-wallet"></i> <span>Penjualan</span></a></li>
                
                <li class="nav-label mt-3">Favorites</li>
                <li><a href="{{ route('admin.film') }}"><i class="fa fa-star"></i> <span>Film Favorite</span></a></li>
                <li><a href="{{ route('admin.kursi') }}"><i class="fa fa-couch"></i> <span>Kursi Favorite</span></a></li>
                <li class="active"><a href="{{ route('admin.makanan') }}"><i class="fa fa-utensils"></i> <span>Makanan Terfavorite</span></a></li>

                <li class="nav-label mt-3">Dokumentasi</li>
                <li><a href="#" data-toggle="modal" data-target="#creditModal"><i class="fa fa-users"></i> <span>Credits Team</span></a></li>
            </ul>
        </div>

        <div class="content-body">
            <div class="container-fluid">
                
                <!-- ✅ DIPERBAIKI: ditambah tombol Export PDF di pojok kanan atas, sama seperti halaman Film Favorite -->
                <div class="row mb-4 align-items-center">
                    <div class="col">
                        <h3 class="text-header-main"><i class="fa fa-hamburger text-warning"></i> Data Makanan Terfavorit</h3>
                        <p class="text-muted small mb-0">Peringkat F&B berdasarkan pesanan terbanyak.</p>
                    </div>
                    <div class="col-auto" data-html2canvas-ignore="true">
                        <button type="button" onclick="downloadPDF()" class="btn-pdf shadow-sm">
                            <i class="fa-solid fa-download"></i> Export PDF
                        </button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card shadow-sm tilt-card"> 
                            <div class="card-body p-4">

                                @if(count($dataMakanan) > 0)
                                <div class="featured-wrapper">
                                    <div class="poster-container">
                                        <!-- ✅ DIPERBAIKI: jika gambar tidak ditemukan, otomatis diganti gambar cadangan (tidak ada ikon rusak) -->
                                        <img src="{{ $dataMakanan[0]['poster'] }}" onerror="this.onerror=null;this.src='{{ asset('images/Jumbo.jpg') }}'" alt="{{ $dataMakanan[0]['name'] }}">
                                        
                                        <div class="poster-overlay">
                                            <i class="fa fa-star star-rating"></i>
                                            <span class="rating-text">{{ $dataMakanan[0]['rating'] }}</span>
                                        </div>
                                    </div>
                                    <div class="featured-info">
                                        <div class="featured-title">{{ $dataMakanan[0]['name'] }}</div>
                                        <div class="featured-synopsis-label">Deskripsi :</div>
                                        <div class="featured-synopsis-text">
                                            {{ $dataMakanan[0]['synopsis'] }}
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="table-container">
                                    <table class="custom-table">
                                        <thead>
                                            <tr>
                                                <th>Peringkat</th>
                                                <th>Nama Menu</th>
                                                <th>Porsi Terjual</th>
                                                <th>Pendapatan</th>
                                                <th>Diinput Oleh</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($dataMakanan as $makanan)
                                            <tr>
                                                <td><span class="rank-badge">{{ $makanan['rank'] }}</span></td>
                                                <td class="font-weight-bold text-dark">{{ $makanan['name'] }}</td>
                                                <td>{{ $makanan['qty'] }} Porsi</td>
                                                <td class="font-weight-bold text-success">{{ $makanan['revenue'] }}</td>
                                                <td class="text-muted">{{ $makanan['admin'] }}</td>
                                            </tr>
                                            @empty
                                            {{-- ✅ DITAMBAHKAN: pesan saat belum ada makanan yang terjual --}}
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-5">
                                                    <i class="fas fa-utensils fa-2x mb-3 d-block" style="opacity:0.4;"></i>
                                                    Belum ada makanan yang terjual.
                                                </td>
                                            </tr>
                                            @endforelse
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
    <!-- ✅ DITAMBAHKAN: library untuk Export PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <script>
        // // --- FUNGSI MENGHILANGKAN LOADING SCREEN ---
        $(window).on('load', function() { $('#preloader').fadeOut('fast'); });

        // // --- FUNGSI TOMBOL TEMA GELAP/TERANG ---
        function toggleTheme() {
            const body = document.body; 
            const pill = document.getElementById('themePill'); 
            const label = document.getElementById('toggleText');
            
            // // Toggle class 'dark-mode' di elemen body HTML
            body.classList.toggle('dark-mode'); 
            pill.classList.toggle('active');
            
            const isDark = body.classList.contains('dark-mode'); 
            label.textContent = isDark ? 'ON' : 'OFF';
            
            // // Simpan pilihan tema di memori browser (Local Storage)
            localStorage.setItem('theme', isDark ? 'dark' : 'light'); 
        }

        // // --- PENGECEKAN TEMA SAAT WEB DIMUAT ULANG ---
        if (localStorage.getItem('theme') === 'light') { 
            document.body.classList.remove('dark-mode'); 
            document.getElementById('themePill').classList.remove('active'); 
            document.getElementById('toggleText').textContent = 'OFF'; 
        }

        // ✅ DITAMBAHKAN: EXPORT PDF (judul halaman + kartu makanan favorit + tabel peringkat)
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
                filename:    'Laporan_Makanan_Terfavorit_GoTIX.pdf',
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