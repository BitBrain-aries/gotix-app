<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Penjualan - Go-TIX Admin</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        /* // ==========================================
           // VARIABEL WARNA TEMA GO-TIX
           // ========================================== */
        :root { 
            --sidebar-width: 260px; 
            --header-height: 80px; 
            --gotix-orange: #ff8c00; 
            --bg-light: #f4f7f6;
            --bg-dark: #0a0a0a;
            --card-dark: #161616;
        }

        /* // Pengaturan dasar halaman dan efek mode gelap */
        body { background-color: var(--bg-light); transition: 0.3s; overflow-x: hidden; font-family: 'Segoe UI', sans-serif; }
        body.dark-mode { background-color: var(--bg-dark) !important; color: #ffffff; }

        /* // ==========================================
           // BAGIAN LOGO GO-TIX (POJOK KIRI ATAS)
           // ========================================== */
        .nav-header { width: var(--sidebar-width); height: var(--header-height); background: #000; position: fixed; top: 0; left: 0; z-index: 1100; display: flex; align-items: center; justify-content: center; }
        .nav-header h2 { color: var(--gotix-orange); font-weight: 800; margin: 0; transition: all 0.3s ease;}
        
        /* // [EFEK 3D] Logo membesar dan bercahaya saat disentuh mouse */
        .nav-header a:hover h2 { transform: scale(1.1); text-shadow: 0 5px 15px rgba(255,140,0,0.5); }

        /* // ==========================================
           // BAGIAN NAVBAR ATAS (HEADER)
           // ========================================== */
        .header { height: var(--header-height); background: #fff; width: calc(100% - var(--sidebar-width) - 40px); margin: 15px 20px 0 var(--sidebar-width); position: fixed; top: 0; right: 0; z-index: 1000; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; padding: 0 25px; transition: 0.3s; }
        body.dark-mode .header { background: #1a1a1a !important; box-shadow: 0 4px 20px rgba(0,0,0,0.5); border: 1px solid #333; }

        /* // ==========================================
           // TOMBOL SWITCH TEMA (TERANG/GELAP)
           // ========================================== */
        .switch-container { display: flex; align-items: center; gap: 10px; }
        .theme-switch { position: relative; width: 64px; height: 32px; background: #e4e4e4; border-radius: 20px; cursor: pointer; transition: 0.3s; border: 2px solid #ddd; display: flex; align-items: center; justify-content: space-between; padding: 0 6px; }
        .theme-switch i { font-size: 13px; z-index: 1; transition: 0.3s; }
        .theme-switch .fa-sun { color: #f39c12; }
        .theme-switch .fa-moon { color: #aaa; }
        
        /* // Lingkaran indikator pada tombol switch */
        .theme-switch::before { content: ''; position: absolute; width: 24px; height: 24px; background: #fff; border-radius: 50%; top: 2px; left: 2px; transition: 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 2; }
        
        /* // Kondisi saat mode gelap diaktifkan */
        .theme-switch.active { background: #222; border-color: #444; }
        .theme-switch.active::before { left: 34px; background: #333; border: 1px solid #555; }
        .theme-switch.active .fa-sun { color: #555; }
        .theme-switch.active .fa-moon { color: #f1c40f; }
        .switch-label { font-size: 12px; font-weight: bold; color: #333; transition: 0.3s; }
        body.dark-mode .switch-label { color: #fff; }

        /* // ==========================================
           // BAGIAN SIDEBAR MENU (KIRI)
           // ========================================== */
        .nk-sidebar { width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed; top: 0; left: 0; z-index: 1050; padding-top: var(--header-height); transition: 0.3s; }
        body.dark-mode .nk-sidebar { background: #111 !important; border-right: 1px solid #222; }
        
        /* // Desain dasar menu list di sidebar */
        .metismenu a { 
            color: #555; padding: 12px 25px; display: flex; align-items: center; gap: 10px; 
            text-decoration: none; border-radius: 0 30px 30px 0; margin-right: 10px; 
            /* // Transisi untuk efek 3D saat disentuh mouse */
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); 
        }
        body.dark-mode .metismenu a { color: #ccc; }
        .metismenu li.active a { background: var(--gotix-orange); color: #fff !important; }
        
        /* // [EFEK 3D] Animasi menu bergeser ke kanan dan menyala saat di-hover */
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
        
        /* // Desain kartu (box) pembungkus data */
        .card { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: #fff; margin-bottom: 24px;}
        body.dark-mode .card { background: var(--card-dark) !important; color: #fff; }
        
        /* // Efek kartu terangkat (3D) saat disentuh mouse */
        .tilt-card { cursor: pointer; transform-style: preserve-3d; }
        .tilt-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); border: 1px solid var(--gotix-orange); }
        body.dark-mode .tilt-card:hover { box-shadow: 0 10px 20px rgba(255, 140, 0, 0.2); }
        
        /* // Warna background khusus kartu data ringkasan */
        .grad-orange { background: linear-gradient(135deg, #ff8c00, #ff4500); color: white; }
        .grad-dark { background: #222; color: white; }

        /* // Perbaikan warna teks agar menyesuaikan saat mode gelap */
        .text-header-main { color: #333; font-weight: 700; transition: 0.3s; }
        body.dark-mode .text-header-main { color: #fff !important; }
        body.dark-mode .text-dark { color: #f8f9fa !important; }
        body.dark-mode .text-muted { color: #adb5bd !important; } 
        body.dark-mode .bg-light { background-color: #222 !important; border: 1px solid #333; }

        /* // ==========================================
           // CUSTOM DESAIN TABEL PENJUALAN
           // ========================================== */
        .table-container { width: 100%; overflow-x: auto; }
        .custom-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .custom-table th { padding: 15px 20px; color: #888; font-size: 12px; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #eee; text-align: left; }
        body.dark-mode .custom-table th { border-bottom-color: #333; color: #aaa; }
        
        .custom-table td { padding: 15px 20px; font-size: 14px; font-weight: 500; border-bottom: 1px solid #f4f7f6; vertical-align: middle; color: #444; }
        body.dark-mode .custom-table td { border-bottom-color: #222; color: #ddd; }
        
        .custom-table tbody tr { transition: 0.2s; }
        .custom-table tbody tr:hover { background: rgba(0,0,0,0.02); }
        body.dark-mode .custom-table tbody tr:hover { background: rgba(255,255,255,0.02); }

        /* // Desain Badge Status Pembayaran (Sukses/Pending) */
        .badge-status { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }
        .badge-success { background: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.5); }
        .badge-pending { background: rgba(241, 196, 15, 0.15); color: #f39c12; border: 1px solid rgba(241, 196, 15, 0.5); }
        
        /* // Kotak Pencarian (Search Box) */
        .search-box { position: relative; width: 300px; }
        .search-box input { width: 100%; padding: 10px 15px 10px 40px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa; font-size: 13px; outline: none; transition: 0.3s; }
        .search-box i { position: absolute; left: 15px; top: 12px; color: #888; font-size: 14px; }
        body.dark-mode .search-box input { background: #222; border-color: #333; color: #fff; }

        /* ✅ DITAMBAHKAN: pesan saat hasil pencarian tidak ditemukan */
        #hasilKosong { display: none; }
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
            <h5 class="m-0 text-header-main">Laporan Keuangan</h5>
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
                
                <li class="active"><a href="{{ route('admin.penjualan') }}"><i class="fa fa-wallet"></i> <span>Penjualan</span></a></li>
                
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
                        <h3 class="text-header-main">Rekapitulasi Penjualan</h3>
                        <p class="text-muted small">Kelola dan pantau seluruh transaksi tiket maupun F&B di Go-TIX.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card grad-orange shadow tilt-card">
                            <div class="card-body p-4">
                                <h6 class="text-white-50">Pendapatan Hari Ini</h6>
                                <h4 class="font-weight-bold m-0">{{ $data['total_pendapatan_hari_ini'] }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card shadow tilt-card">
                            <div class="card-body p-4">
                                <h6 class="text-muted">Pendapatan Bulan Ini</h6>
                                <h4 class="font-weight-bold m-0 text-dark">{{ $data['total_pendapatan_bulan_ini'] }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card shadow tilt-card border-bottom border-success">
                            <div class="card-body p-4">
                                <h6 class="text-muted">Transaksi Sukses</h6>
                                <h3 class="font-weight-bold m-0 text-success">{{ $data['transaksi_sukses'] }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="card grad-dark shadow tilt-card">
                            <div class="card-body p-4">
                                <h6 class="text-white-50">Transaksi Pending</h6>
                                <h3 class="font-weight-bold m-0 text-warning">{{ $data['transaksi_pending'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                
                                <!-- ✅ DIPERBAIKI: baris pencarian + tombol export diberi data-html2canvas-ignore agar tidak ikut tercetak di PDF -->
                                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                                    <h5 class="text-header-main m-0"><i class="fa fa-list-alt text-warning"></i> Data Transaksi Masuk</h5>
                                    <div class="d-flex gap-2" data-html2canvas-ignore="true">
                                        <div class="search-box">
                                            <i class="fa fa-search"></i>
                                            <!-- ✅ DIPERBAIKI: kolom pencarian diberi id agar berfungsi (sebelumnya hanya tampilan) -->
                                            <input type="text" id="searchInput" placeholder="Cari No. Invoice atau Nama Pelanggan...">
                                        </div>
                                        <!-- ✅ DIPERBAIKI: tombol Export PDF sekarang berfungsi -->
                                        <button type="button" onclick="exportPDF()" class="btn btn-warning font-weight-bold ml-2" style="border-radius:8px;"><i class="fa fa-download"></i> Export PDF</button>
                                    </div>
                                </div>

                                <div class="table-container">
                                    <table class="custom-table" id="tabelTransaksi">
                                        <thead>
                                            <tr>
                                                <th>No. Invoice</th>
                                                <th>Waktu Pembayaran</th>
                                                <th>Nama Pelanggan</th>
                                                <th>Detail Pesanan</th>
                                                <th>Metode Pembayaran</th>
                                                <th>Total Bayar</th>
                                                <th>Status</th>
                                                <th data-html2canvas-ignore="true">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($transactions as $trx)
                                                {{-- ✅ DIPERBAIKI: status "paid" dihitung lunas (sebelumnya tampil kuning "Paid" dan tombol cetak mati) --}}
                                                @php $lunas = in_array(strtolower($trx->status ?? ''), ['paid', 'success', 'lunas']); @endphp
                                                <tr class="baris-trx">
                                                    <td><strong style="color: var(--gotix-orange);">#INV-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                                                    <td class="text-muted">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }}</td>
                                                    <td>{{ $trx->user->nama_lengkap ?? 'Pelanggan' }}</td>
                                                    <!-- ✅ DIPERBAIKI: detail pesanan menampilkan kursi juga -->
                                                    <td>{{ $trx->movie_title ?? 'Tiket Bioskop' }}@if($trx->seats) <small class="text-muted">({{ $trx->seats }})</small>@endif</td>
                                                    <td>{{ $trx->payment_method ?? 'Transfer' }}</td>
                                                    <td class="font-weight-bold">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                                                    <td>
                                                        @if($lunas)
                                                            <span class="badge-status badge-success">Lunas</span>
                                                        @else
                                                            <span class="badge-status badge-pending">{{ ucfirst($trx->status ?? 'Pending') }}</span>
                                                        @endif
                                                    </td>
                                                    <td data-html2canvas-ignore="true">
                                                        <!-- ✅ DIPERBAIKI: tombol cetak sekarang membuka struk transaksi di tab baru -->
                                                        <a href="{{ route('receipt', $trx->id) }}" target="_blank" class="btn btn-sm btn-outline-warning {{ $lunas ? '' : 'disabled' }}" style="border-radius: 6px;" title="Cetak Struk">
                                                            <i class="fa fa-print"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi masuk.</td>
                                                </tr>
                                            @endforelse
                                            <!-- ✅ DITAMBAHKAN: baris pesan jika pencarian tidak menemukan hasil -->
                                            <tr id="hasilKosong">
                                                <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi yang cocok dengan pencarian.</td>
                                            </tr>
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
    <!-- ✅ DITAMBAHKAN: library untuk Export PDF (dipasang di bawah agar tidak memperlambat tampilan halaman) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <script>
        // // --- FUNGSI MENGHILANGKAN LOADING SCREEN KETIKA HALAMAN SELESAI DIMUAT ---
        $(window).on('load', function() { $('#preloader').fadeOut('fast'); });

        // // --- FUNGSI MENGUBAH TEMA (GELAP/TERANG) ---
        function toggleTheme() {
            const body = document.body;
            const pill = document.getElementById('themePill');
            const label = document.getElementById('toggleText');
            
            // // Tambah atau hapus class 'dark-mode' pada tag body
            body.classList.toggle('dark-mode');
            // // Geser tombol switch toggle
            pill.classList.toggle('active');
            
            // // Ubah teks indikator ON/OFF
            const isDark = body.classList.contains('dark-mode');
            label.textContent = isDark ? 'ON' : 'OFF';
            
            // // Simpan pilihan tema ke dalam sistem browser pengguna agar permanen
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }

        // // --- CEK TEMA SAAT HALAMAN DIRE-LOAD ---
        // // Jika sebelumnya user memilih mode terang, maka hapus mode gelap
        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.remove('dark-mode');
            document.getElementById('themePill').classList.remove('active');
            document.getElementById('toggleText').textContent = 'OFF';
        }

        // ✅ DITAMBAHKAN: PENCARIAN TRANSAKSI (No. Invoice, nama pelanggan, film, metode bayar, dll.)
        document.getElementById('searchInput').addEventListener('input', function() {
            const kata = this.value.toLowerCase().trim();
            const baris = document.querySelectorAll('#tabelTransaksi tbody tr.baris-trx');
            let ditemukan = 0;

            baris.forEach(function(tr) {
                const cocok = tr.textContent.toLowerCase().indexOf(kata) > -1;
                tr.style.display = cocok ? '' : 'none';
                if (cocok) ditemukan++;
            });

            // tampilkan pesan "tidak ada hasil" hanya jika ada data tapi tidak ada yang cocok
            document.getElementById('hasilKosong').style.display = (baris.length > 0 && ditemukan === 0) ? 'table-row' : 'none';
        });

        // ✅ DITAMBAHKAN: EXPORT PDF (kartu ringkasan + tabel transaksi, tanpa kolom Aksi dan kolom pencarian)
        function exportPDF() {
            const element = document.querySelector('.content-body .container-fluid');
            const isDark = document.body.classList.contains('dark-mode');

            // beri background supaya teks putih tidak hilang saat di-capture
            const originalBackground = element.style.background;
            element.style.background = isDark ? '#0a0a0a' : '#f4f7f6';

            const currentScroll = window.scrollY;
            window.scrollTo(0, 0);

            const opt = {
                margin:      0.3,
                filename:    'Laporan_Penjualan_GoTIX.pdf',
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