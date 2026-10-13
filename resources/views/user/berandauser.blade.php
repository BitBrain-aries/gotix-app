<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Go-Tix | World of Cinema</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* // KUMPULAN VARIABEL WARNA (TEMA LUNA) */
        :root {
            --luna-1: #011C40; --luna-2: #023859; --luna-3: #26658C; 
            --luna-4: #54ACBF; --luna-5: #A7EBF2; 
            --gotix-yellow: #FFD700; --gotix-orange: #E67E22;
        }

        /* // RESET CSS DASAR */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background: var(--luna-1); color: #ffffff; min-height: 100vh; overflow-x: hidden; }

        /* // DESAIN NAVBAR UTAMA (ATAS) */
        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 50px; background: rgba(1, 28, 64, 0.85); 
            backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px);
            border-bottom: 1px solid rgba(167, 235, 242, 0.2); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            position: fixed; width: 100%; top: 0; z-index: 1000; transition: all 0.3s ease;
        }

        .nav-left { flex: 1; display: flex; justify-content: flex-start; align-items: center; }
        .nav-links { flex: 2; display: flex; justify-content: center; gap: 30px; }
        .nav-right { flex: 1.5; display: flex; justify-content: flex-end; align-items: center; gap: 15px; }

        .logo { font-size: 28px; font-weight: 800; color: var(--gotix-yellow); letter-spacing: 1px; display: flex; align-items: center; gap: 8px; text-shadow: 2px 2px 0px #a04000, 0 0 20px rgba(255, 215, 0, 0.5); }
        .logo span { color: #ffffff; text-shadow: 2px 2px 0px #000; }

        .nav-links a { color: var(--luna-4); text-decoration: none; font-weight: 700; font-size: 15px; transition: all 0.3s ease; position: relative; padding-bottom: 5px; }
        .nav-links a:hover, .nav-links a.active { color: #ffffff; text-shadow: 0 0 15px var(--luna-5); }
        .nav-links a::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0%; height: 3px; background: var(--luna-5); border-radius: 5px; transition: width 0.3s ease, background 0.3s ease; }
        .nav-links a.active::after { width: 100%; background: var(--gotix-yellow); box-shadow: 0 0 10px var(--gotix-yellow); }

        .location-selector { font-size: 14px; font-weight: 600; cursor: pointer; color: var(--luna-5); text-transform: capitalize; }
        .user-profile { display: flex; align-items: center; gap: 12px; background: linear-gradient(to bottom, rgba(38, 101, 140, 0.4), rgba(2, 56, 89, 0.6)); padding: 5px 15px; border-radius: 40px; border: 1px solid rgba(84, 172, 191, 0.5); cursor: pointer; transition: all 0.3s ease; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4); }
        .user-profile:hover { border-color: var(--luna-5); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.6); }
        .user-info { text-align: right; }
        .user-name { font-size: 13px; font-weight: 600; display: block; }
        .user-status { font-size: 10px; color: var(--gotix-yellow); font-weight: 700;}
        .avatar-circle { width: 35px; height: 35px; border-radius: 50%; border: 2px solid var(--luna-5); overflow: hidden; display: flex; justify-content: center; align-items: center; font-weight: 800; background: var(--luna-3);}

        .btn-logout {
            background: rgba(231, 76, 60, 0.1); border: 1px solid rgba(231, 76, 60, 0.5);
            color: #ff6b6b; padding: 8px 15px; border-radius: 20px; font-size: 12px; font-weight: 700;
            cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 5px; backdrop-filter: blur(5px);
        }
        .btn-logout:hover {
            background: #e74c3c; color: white; border-color: #c0392b; box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4); transform: translateY(-2px);
        }

        @media (max-width: 1024px) { .navbar { padding: 15px 20px; } }
        @media (max-width: 768px) {
            .navbar { flex-wrap: wrap; justify-content: space-between; gap: 15px; padding: 15px; }
            .nav-left { order: 1; flex: auto; justify-content: flex-start;}
            .nav-right { order: 2; flex: auto; justify-content: flex-end; flex-wrap: wrap;} 
            .nav-links { 
                order: 3; width: 100%; justify-content: flex-start; 
                overflow-x: auto; white-space: nowrap; padding-bottom: 5px; flex: auto;
            }
            .nav-links::-webkit-scrollbar { height: 4px; }
            .nav-links::-webkit-scrollbar-thumb { background: var(--luna-4); border-radius: 4px; }
            .hero-carousel { margin-top: 130px; } 
        }

        /* // STANDARISASI SISTEM BUTTON */
        .btn { 
            padding: 12px 25px; border-radius: 8px; font-weight: 800; cursor: pointer; 
            transition: all 0.1s ease; border: none; text-transform: uppercase; font-size: 13px; text-align: center; 
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn:active { transform: translateY(5px) !important; box-shadow: 0 0px 0 transparent !important; }
        .btn-block { width: 100%; display: flex; }

        .btn-primary { background: linear-gradient(to bottom, var(--gotix-orange), #d35400); color: white; box-shadow: 0 5px 0 #a04000; }
        .btn-primary:hover { filter: brightness(1.1); transform: translateY(-2px); box-shadow: 0 7px 0 #a04000, 0 10px 15px rgba(230, 126, 34, 0.4); }

        .btn-secondary { background: rgba(1, 28, 64, 0.8); color: var(--luna-5); border: 2px solid var(--luna-4); backdrop-filter: blur(5px); box-shadow: 0 5px 0 var(--luna-3); }
        .btn-secondary:hover { background: var(--luna-4); color: #000; border-color: var(--luna-5); box-shadow: 0 5px 0 var(--luna-3); transform: translateY(-2px);}

        .btn-success { background: linear-gradient(to bottom, #2ecc71, #27ae60); color: white; box-shadow: 0 5px 0 #1e8449; }
        .btn-success:hover { filter: brightness(1.1); transform: translateY(-2px); box-shadow: 0 7px 0 #1e8449, 0 10px 15px rgba(46, 204, 113, 0.4); }

        .btn-danger { background: linear-gradient(to bottom, #e74c3c, #c0392b); color: white; box-shadow: 0 5px 0 #922b21; }
        .btn-danger:hover { filter: brightness(1.1); transform: translateY(-2px); box-shadow: 0 7px 0 #922b21, 0 10px 15px rgba(231, 76, 60, 0.4); }

        /* ✅ DIPERBAIKI: tombol saat loading (PAY NOW dinonaktifkan sementara) */
        .btn:disabled { opacity: 0.6; cursor: not-allowed; filter: grayscale(0.4); }

        /* // DESAIN HERO CAROUSEL */
        .hero-carousel { position: relative; width: 100%; height: 80vh; margin-top: 70px; overflow: hidden; }
        .carousel-inner { display: flex; width: 100%; height: 100%; transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1); }
        
        .hero-slide { min-width: 100%; height: 100%; position: relative; background-size: cover; background-position: center 15%; }
        
        .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, var(--luna-1) 2%, rgba(1,28,64,0.4) 50%, rgba(0,0,0,0.8) 100%); display: flex; flex-direction: column; justify-content: flex-end; padding: 60px 80px; }
        .hero-content { max-width: 700px; margin-bottom: 20px; }
        .hero-badge { background: var(--gotix-yellow); color: #000; padding: 5px 12px; font-size: 12px; font-weight: 800; border-radius: 5px; display: inline-block; margin-bottom: 15px; }
        .hero-title { font-size: 45px; font-weight: 800; line-height: 1.1; margin-bottom: 15px; text-shadow: 2px 2px 10px #000; }
        .hero-desc { font-size: 15px; color: #ddd; margin-bottom: 30px; line-height: 1.6; text-shadow: 1px 1px 5px #000; }
        .hero-buttons { display: flex; gap: 15px; }
        
        .nav-arrow { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(1, 28, 64, 0.6); color: white; border: 2px solid var(--luna-5); width: 50px; height: 50px; border-radius: 50%; font-size: 20px; cursor: pointer; z-index: 10; display: flex; justify-content: center; align-items: center; transition: 0.3s ease; backdrop-filter: blur(5px); }
        .nav-arrow:hover { background: var(--gotix-yellow); color: black; border-color: var(--gotix-yellow); transform: translateY(-50%) scale(1.1); }
        .prev-btn { left: 30px; } .next-btn { right: 30px; }

        /* // BANNER PROMO BERJALAN */
        .promo-section { width: 100%; overflow: hidden; position: relative; padding: 50px 0; background: rgba(0,0,0,0.2); border-bottom: 1px solid rgba(255,255,255,0.05); scroll-margin-top: 60px;}
        .promo-track { display: flex; gap: 20px; width: max-content; animation: scrollPromo 25s linear infinite; padding-left: 20px;}
        .promo-track:hover { animation-play-state: paused; }
        @keyframes scrollPromo { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        
        .voucher-card { width: 350px; background: linear-gradient(135deg, rgba(2, 56, 89, 0.9), rgba(1, 28, 64, 0.9)); border: 2px dashed var(--luna-4); border-radius: 12px; padding: 15px 20px; display: flex; align-items: center; gap: 15px; flex-shrink: 0; cursor: pointer; transition: 0.3s ease; }
        .voucher-card:hover { border-color: var(--gotix-yellow); box-shadow: 0 10px 20px rgba(0,0,0,0.7), inset 0 0 15px rgba(255, 215, 0, 0.3); transform: translateY(-3px); }
        .voucher-icon { font-size: 35px; }
        .voucher-info h4 { color: var(--gotix-yellow); font-size: 15px; font-weight: 800; margin-bottom: 4px; text-transform: uppercase; }
        .voucher-info p { color: #ffffff; font-size: 11px; line-height: 1.3; }

        /* // STRUKTUR GRID UTAMA */
        section { padding: 60px 50px; scroll-margin-top: 70px; } 
        .section-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; border-bottom: 1px solid rgba(84, 172, 191, 0.2); padding-bottom: 10px;}
        .section-header h2 { font-size: 26px; font-weight: 800; text-shadow: 2px 2px 5px rgba(0,0,0,0.8); display: flex; align-items: center; gap: 10px;}
        .section-header h2 span { color: var(--luna-5); font-weight: 300; font-size: 20px;}
        .item-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 30px; }

        /* // KARTU ITEM UMUM (FILM) */
        .item-card { position: relative; background: var(--luna-2); border-radius: 15px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.6); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); aspect-ratio: 2/3; }
        .item-card:hover { transform: translateY(-10px); box-shadow: 0 20px 30px rgba(0,0,0,0.8); border: 1px solid var(--luna-4); z-index: 2;}
        .item-poster { width: 100%; height: 100%; object-fit: cover; }
        
        .mist-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(1, 28, 64, 0.98) 10%, rgba(2, 56, 89, 0.8) 60%, transparent); display: flex; flex-direction: column; justify-content: flex-end; padding: 20px; opacity: 0; transform: translateY(20px); transition: all 0.3s ease; }
        .item-card:hover .mist-overlay { opacity: 1; transform: translateY(0); }
        
        .badge-tag { position: absolute; top: 12px; right: 12px; background: rgba(0, 0, 0, 0.8); color: var(--gotix-yellow); padding: 4px 10px; border-radius: 8px; font-size: 12px; font-weight: 800; border: 1px solid var(--gotix-yellow); z-index: 10; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        .item-title { font-size: 16px; font-weight: 800; margin-bottom: 4px; text-shadow: 2px 2px 4px rgba(0,0,0,0.9); }
        .item-price { font-size: 15px; color: var(--gotix-yellow); font-weight: 800; margin-bottom: 8px; }
        .item-desc { font-size: 11px; color: #ddd; margin-bottom: 15px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        
        .qty-box { display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.5); border-radius: 8px; padding: 5px; margin-bottom: 12px; border: 1px solid var(--luna-3);}
        .qty-btn { background: transparent; border: none; color: white; font-size: 18px; font-weight: 800; width: 25px; cursor: pointer; transition: 0.2s;}
        .qty-btn:hover { color: var(--gotix-yellow); transform: scale(1.2);}
        .qty-val { font-size: 14px; font-weight: 800; }

        /* // DESAIN OVERLAY MAKANAN */
        .food-card { aspect-ratio: 3/4; border-radius: 20px;}
        .food-card .mist-overlay { padding: 15px; justify-content: flex-end; background: linear-gradient(to top, rgba(1, 28, 64, 0.98) 30%, rgba(2, 56, 89, 0.8) 70%, transparent); }
        .sub-header { font-size: 18px; font-weight: 700; color: var(--luna-5); margin: 30px 0 15px 0; border-left: 4px solid var(--gotix-yellow); padding-left: 10px;}

        /* // MAP INTERAKTIF KOTA SATELLITE */
        .map-section { background: rgba(2, 56, 89, 0.3); border-top: 1px solid rgba(84, 172, 191, 0.1); position: relative;}
        .custom-map-container { 
            width: 100%; height: 500px;
            background-image: 
                linear-gradient(rgba(1, 28, 64, 0.7), rgba(2, 56, 89, 0.85)),
                url('https://images.unsplash.com/photo-1519501025264-65ba15a82390?q=80&w=1000&auto=format&fit=crop');
            background-size: cover; background-position: center;
            border-radius: 20px; border: 2px solid var(--luna-3); 
            position: relative; overflow: hidden; 
            box-shadow: inset 0 0 60px rgba(0,0,0,0.9), 0 15px 35px rgba(0,0,0,0.6); 
        }
        
        .map-scanner {
            position: absolute; top: 0; left: 0; width: 100%; height: 3px;
            background: var(--luna-5);
            box-shadow: 0 0 20px 5px var(--luna-4), 0 0 40px 10px rgba(84, 172, 191, 0.5);
            animation: scanCity 3s linear infinite; z-index: 5; opacity: 0.6; pointer-events: none;
        }
        @keyframes scanCity { 0% { top: -10%; } 100% { top: 110%; } }

        .map-radar { 
            position: absolute; top: 50%; left: 50%; width: 100px; height: 100px; 
            transform: translate(-50%, -50%); border-radius: 50%; 
            background: radial-gradient(circle, rgba(84, 172, 191, 0.3) 0%, transparent 60%);
            border: 2px solid rgba(84, 172, 191, 0.5); 
            animation: pulseRadar 3s infinite ease-out; pointer-events: none; z-index: 1;
        }
        @keyframes pulseRadar { 
            0% { width: 0; height: 0; opacity: 1; border-width: 4px; } 
            100% { width: 900px; height: 900px; opacity: 0; border-width: 1px;} 
        }

        .map-pin { 
            position: absolute; display: flex; flex-direction: column; align-items: center; 
            cursor: pointer; transition: 0.3s ease; z-index: 10;
            transform: translate(-50%, -50%);
        }
        
        .pin-dot { 
            width: 24px; height: 24px; background: var(--luna-4); 
            border-radius: 50%; border: 3px solid #fff; 
            box-shadow: 0 0 20px var(--luna-4), 0 5px 15px rgba(0,0,0,0.8); 
            position: relative; transition: 0.3s ease;
        }
        .pin-dot::after {
            content: ''; position: absolute; top: -6px; left: -6px; right: -6px; bottom: -6px;
            border-radius: 50%; border: 2px solid var(--luna-4);
            animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
        }
        @keyframes ping { 75%, 100% { transform: scale(1.8); opacity: 0; } }

        .pin-label { 
            background: rgba(1, 28, 64, 0.95); padding: 6px 15px; border-radius: 8px; 
            font-size: 13px; font-weight: 700; margin-top: 10px; 
            border: 1px solid var(--luna-4); color: white; white-space: nowrap;
            box-shadow: 0 8px 20px rgba(0,0,0,0.6); backdrop-filter: blur(8px);
            transition: 0.3s ease;
        }

        .pin-tooltip {
            position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%) translateY(15px);
            background: rgba(1, 28, 64, 0.95); border: 2px solid var(--gotix-yellow);
            padding: 12px; border-radius: 12px; width: 180px; text-align: center;
            opacity: 0; visibility: hidden; transition: 0.3s ease;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.7); z-index: 100; backdrop-filter: blur(10px);
            pointer-events: none; 
        }
        .pin-tooltip img { width: 100%; height: 80px; object-fit: cover; border-radius: 8px; margin-bottom: 8px; border: 1px solid rgba(255,255,255,0.2);}
        .pin-tooltip span { font-size: 11px; color: var(--luna-5); display: block; line-height: 1.3; font-weight: 500; white-space: normal;}
        
        .map-pin:hover { transform: translate(-50%, -60%); z-index: 20;}
        .map-pin:hover .pin-dot { transform: scale(1.2); }
        .map-pin:hover .pin-tooltip { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(-10px); }

        .map-pin.selected .pin-dot { background: var(--gotix-yellow); box-shadow: 0 0 30px var(--gotix-yellow); border-color: #000; }
        .map-pin.selected .pin-label { background: var(--gotix-yellow); color: #000; font-weight: 800; border-color: #000;}
        .map-pin.selected .pin-dot::after { border-color: var(--gotix-yellow); animation: ping 1s infinite;}

        /* // EFEK PEMILIHAN KURSI BIOSKOP (SEATS) */
        .cinema-room { background: rgba(0,0,0,0.4); padding: 40px; border-radius: 20px; border: 1px solid var(--luna-2); text-align: center; }
        .screen { width: 80%; height: 50px; background: linear-gradient(to bottom, #fff, #bbb); margin: 0 auto 50px; border-radius: 50% 50% 0 0 / 100% 100% 0 0; box-shadow: 0 -15px 30px rgba(255,255,255,0.4); color: #000; font-weight: 800; line-height: 50px; text-transform: uppercase; letter-spacing: 5px; }
        .seat-row { display: flex; justify-content: center; gap: 15px; margin-bottom: 15px; }
        .seat { width: 35px; height: 35px; background: var(--luna-3); border-radius: 8px 8px 12px 12px; cursor: pointer; position: relative; transition: 0.2s; box-shadow: 0 4px 0 var(--luna-2); font-size: 11px; font-weight: 600; line-height: 35px; color: rgba(255,255,255,0.7); }
        .seat::after { content: ''; position: absolute; bottom: 5px; left: 10%; width: 80%; height: 5px; background: rgba(0,0,0,0.3); border-radius: 10px; }
        .seat:hover { background: var(--luna-4); transform: translateY(-2px); }
        .seat.sold { background: #555; box-shadow: 0 4px 0 #333; cursor: not-allowed; color: #888; }
        .seat.selected { background: var(--gotix-yellow); box-shadow: 0 4px 0 #c2a300; transform: translateY(2px); color: #000; font-weight: 800; }
        .seat-legend { display: flex; justify-content: center; gap: 30px; margin-top: 30px; font-size: 13px; font-weight: 600; }
        .legend-item { display: flex; align-items: center; gap: 10px; }
        .legend-box { width: 20px; height: 20px; border-radius: 5px; }

        /* // KOTAK KONFIRMASI PEMBAYARAN (CHECKOUT) */
        .checkout-box { background: rgba(1, 28, 64, 0.9); padding: 40px; border-radius: 20px; border: 1px solid var(--gotix-yellow); box-shadow: 0 10px 40px rgba(0,0,0,0.6), inset 0 0 20px rgba(255, 215, 0, 0.1); max-width: 600px; margin: 0 auto; }
        .checkout-detail { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 15px; border-bottom: 1px dashed rgba(255,255,255,0.2); padding-bottom: 10px;}
        .total-price { font-size: 24px; font-weight: 800; color: var(--gotix-yellow); text-align: right; margin-top: 20px; margin-bottom: 30px;}
        .payment-methods { display: flex; gap: 15px; margin-bottom: 30px; justify-content: center;}
        
        .pay-method { 
            padding: 10px 20px; border: 1px solid var(--luna-4); border-radius: 8px; cursor: pointer; transition: 0.3s; 
            font-weight: 600; flex: 1; text-align: center; 
            display: flex; justify-content: center; align-items: center; 
        }
        .pay-method:hover, .pay-method.active { background: var(--luna-3); border-color: var(--luna-5); }
        
        .bank-options { display: none; margin-bottom: 20px; background: rgba(0,0,0,0.5); padding: 15px; border-radius: 10px; border: 1px solid var(--luna-4); text-align: left;}
        .bank-options.active { display: block; animation: fadeIn 0.3s ease; }
        /* ✅ DIPERBAIKI: keyframes fadeIn sebelumnya dipakai tapi belum didefinisikan */
        @keyframes fadeIn { 0% { opacity: 0; transform: translateY(-5px); } 100% { opacity: 1; transform: translateY(0); } }
        
        /* // DESAIN POP UP MODAL */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.85); backdrop-filter: blur(10px); display: flex; justify-content: center; align-items: center; z-index: 10000; opacity: 0; visibility: hidden; transition: all 0.4s ease; }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal-box { background: linear-gradient(145deg, rgba(2, 56, 89, 0.98), rgba(1, 28, 64, 0.98)); width: 480px; padding: 40px; border-radius: 25px; border: 2px solid rgba(84, 172, 191, 0.5); transform: scale(0.9); transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); opacity: 0; box-shadow: 0 20px 50px rgba(0,0,0,0.8); position: relative; overflow: hidden;}
        .modal-overlay.active .modal-box { transform: scale(1); opacity: 1; }
        .modal-box::before { content: ''; position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; background: var(--luna-4); filter: blur(80px); opacity: 0.3; pointer-events: none;}

        .modal-header { font-size: 22px; font-weight: 800; color: var(--luna-5); margin-bottom: 25px; border-bottom: 2px solid rgba(84, 172, 191, 0.3); padding-bottom: 15px; text-align: center; letter-spacing: 1px;}
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; color: var(--luna-5); margin-bottom: 8px; font-weight: 600;}
        .form-group input, .form-group select { width: 100%; background: rgba(0, 0, 0, 0.4); border: 1px solid var(--luna-3); color: white; padding: 14px; border-radius: 12px; outline: none; transition: 0.3s; font-size: 14px;}
        .form-group input:focus, .form-group select:focus { border-color: var(--gotix-yellow); box-shadow: 0 0 15px rgba(255, 215, 0, 0.3); background: rgba(0, 0, 0, 0.6);}
        .form-row { display: flex; gap: 15px; } .form-row .form-group { flex: 1; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 15px; margin-top: 35px; }

        /* // CUSTOM SUCCESS POPUP ANIMATION */
        .success-box { text-align: center; }
        .check-circle { width: 80px; height: 80px; border-radius: 50%; border: 4px solid #2ecc71; display: flex; justify-content: center; align-items: center; margin: 0 auto 20px; animation: scaleUp 0.5s ease-out; }
        .check-icon { color: #2ecc71; font-size: 40px; font-weight: bold; }
        @keyframes scaleUp { 0% { transform: scale(0); } 80% { transform: scale(1.2); } 100% { transform: scale(1); } }

        /* // CUSTOM TOAST NOTIFICATION CSS */
        #toast-container {
            position: fixed; top: 90px; right: 20px; z-index: 10001; 
            display: flex; flex-direction: column; gap: 10px; pointer-events: none;
        }
        .custom-toast {
            background: rgba(1, 28, 64, 0.9); backdrop-filter: blur(10px);
            border-left: 5px solid var(--gotix-yellow); color: white;
            padding: 15px 25px; border-radius: 8px; font-size: 13px; font-weight: 600;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5); display: flex; align-items: center; gap: 15px;
            animation: slideInToast 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards,
            fadeOutToast 0.4s ease 2.6s forwards; 
            position: relative; overflow: hidden;
        }
        .custom-toast::after {
            content: ''; position: absolute; bottom: 0; left: 0; height: 3px; background: var(--gotix-yellow);
            animation: toastProgress 2.6s linear forwards;
        }
        @keyframes slideInToast { 0% { transform: translateX(100%); opacity: 0; } 100% { transform: translateX(0); opacity: 1; } }
        @keyframes fadeOutToast { 100% { transform: translateX(120%); opacity: 0; visibility: hidden; } }
        @keyframes toastProgress { 0% { width: 100%; } 100% { width: 0%; } }

        /* // CUSTOMER SERVICE BUBBLE CSS (TEMA LUNA) */
        .cs-bubble-btn {
            position: fixed; bottom: 30px; right: 30px; z-index: 9999;
            width: 60px; height: 60px; 
            background: linear-gradient(135deg, var(--luna-4), var(--luna-2));
            border-radius: 50%; box-shadow: 0 10px 20px rgba(0,0,0,0.6);
            display: flex; justify-content: center; align-items: center;
            font-size: 28px; cursor: pointer; transition: 0.3s ease; border: 3px solid rgba(84, 172, 191, 0.4);
            color: white;
        }
        .cs-bubble-btn:hover { transform: scale(1.1) rotate(10deg); box-shadow: 0 15px 25px rgba(84, 172, 191, 0.4); }

        /* // FEEDBACK BUBBLE CSS (TEMA LUNA) */
        .feedback-bubble-btn {
            position: fixed; bottom: 105px; right: 35px; z-index: 9998;
            width: 50px; height: 50px; 
            background: linear-gradient(135deg, var(--luna-3), var(--luna-1));
            border-radius: 50%; box-shadow: 0 10px 20px rgba(0,0,0,0.6);
            display: flex; justify-content: center; align-items: center;
            font-size: 20px; cursor: pointer; transition: 0.3s ease; border: 2px solid rgba(84, 172, 191, 0.3);
            color: white;
        }
        .feedback-bubble-btn:hover { transform: scale(1.1) rotate(-10deg); box-shadow: 0 15px 25px rgba(84, 172, 191, 0.3); }

        /* // CHAT BOX GLOBAL SETTING */
        .cs-chat-box {
            position: fixed; bottom: 30px; right: 110px; z-index: 9999; /* Digeser ke kiri sedikit biar gak nabrak bubble */
            width: 320px; background: rgba(1, 28, 64, 0.95); backdrop-filter: blur(10px);
            border: 1px solid var(--luna-4); border-radius: 15px; overflow: hidden;
            box-shadow: 0 15px 30px rgba(0,0,0,0.6);
            opacity: 0; visibility: hidden; transform: translateX(20px); transition: 0.3s ease;
        }
        .cs-chat-box.active { opacity: 1; visibility: visible; transform: translateX(0); }
        .cs-header { background: var(--luna-3); padding: 15px; font-weight: 700; color: white; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--luna-5);}
        .cs-body { padding: 15px; height: 250px; overflow-y: auto; font-size: 12px; color: #fff; display:flex; flex-direction: column; gap: 10px;}
        .cs-msg-bot { background: rgba(84, 172, 191, 0.3); padding: 10px 15px; border-radius: 15px 15px 15px 0; max-width: 85%; border: 1px solid var(--luna-4);}
        .cs-msg-user { background: var(--luna-3); padding: 10px 15px; border-radius: 15px 15px 0 15px; max-width: 85%; align-self: flex-end; font-weight: 500;}
        .cs-input { display: flex; border-top: 1px solid var(--luna-3); }
        .cs-input input, .cs-input textarea { flex: 1; padding: 12px; border: none; background: rgba(0,0,0,0.6); color: white; outline: none; font-size: 13px; font-family: inherit;}
        .cs-input button { padding: 10px 18px; background: var(--luna-4); border: none; color: #000; font-weight: 800; cursor: pointer; transition: 0.2s;}
        .cs-input button:hover { background: var(--luna-5); }

    </style>
</head>
<body>

    <div id="toast-container"></div>

    <div class="cs-bubble-btn" onclick="toggleCSChat()" title="Butuh Bantuan?">🎧</div>
    <div class="cs-chat-box" id="csChatBox">
        <div class="cs-header">
            <span>🎧 CS Go-Tix</span>
            <span style="cursor:pointer; font-size: 18px;" onclick="toggleCSChat()">✖</span>
        </div>
        <div class="cs-body" id="csChatBody">
            <div class="cs-msg-bot">Halo broo! 👋 Ada yang bisa kami bantu seputar web atau pemesanan tiket hari ini?</div>
        </div>
        <div class="cs-input">
            <input type="text" id="csInputText" placeholder="Ketik pesan..." onkeypress="handleCSEnter(event)">
            <button onclick="sendCSMessage()">KIRIM</button>
        </div>
    </div>

    <div class="feedback-bubble-btn" onclick="toggleFeedbackBox()" title="Kirim Saran & Feedback">📝</div>
    <div class="cs-chat-box" id="feedbackBox">
        <div class="cs-header">
            <span>📝 Kritik & Saran</span>
            <span style="cursor:pointer; font-size: 18px;" onclick="toggleFeedbackBox()">✖</span>
        </div>
        <div class="cs-body" style="height: auto;">
            <div class="cs-msg-bot" style="max-width: 100%; border-radius: 15px;">Hai broo! Punya saran atau nemu bug? Kasih tau kita di sini ya biar UI/UX Go-Tix makin sempurna!</div>
            <textarea id="feedbackText" rows="4" placeholder="Ketik saran atau masukan kamu di sini..." style="width:100%; padding: 10px; margin-top: 10px; border-radius: 8px; background: rgba(0,0,0,0.4); border: 1px solid var(--luna-3); color: white; outline:none; font-family:inherit; resize:none;"></textarea>
        </div>
        <div class="cs-input">
            <button style="width: 100%;" onclick="submitFeedback()">KIRIM FEEDBACK</button>
        </div>
    </div>

    <nav class="navbar" id="mainNav">
        <div class="nav-left">
            <div class="logo">GO-<span>TIX</span></div>
        </div>
        
        <div class="nav-links">
            <a href="#hero" class="nav-item active">Home</a>
            <a href="#promo" class="nav-item">Promo</a>
            <a href="#movies" class="nav-item">Movies</a>
            <a href="#map" class="nav-item">Location</a> 
            <a href="#seats" class="nav-item">Seats</a>
            <a href="#food" class="nav-item">Food</a>
            <a href="#payment" class="nav-item">Payment</a>
        </div>

        <div class="nav-right">
            <div class="location-selector">📍 {{ $user['domisili'] ?? 'Semarang' }} ▾</div>
            <div class="user-profile" onclick="openProfileModal()">
                <div class="user-info">
                    <span class="user-name">{{ Auth::check() ? Auth::user()->nama_lengkap : ($user['nama_lengkap'] ?? 'Amru Iqbal') }}</span>
                    <span class="user-status">⚙️ Edit Profil</span>
                </div>
                <div class="avatar-circle">
                    @if(isset($user['foto']) && $user['foto'])
                        <img src="{{ asset('storage/' . $user['foto']) }}" alt="Foto" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        US
                    @endif
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout" title="Keluar">
                    🚪 <span style="margin-left: 2px;">Keluar</span>
                </button>
            </form>
        </div>
    </nav>

    <section class="hero-carousel" id="hero">
        <button class="nav-arrow prev-btn" onclick="moveSlide(-1)">❮</button>
        <button class="nav-arrow next-btn" onclick="moveSlide(1)">❯</button>
        <div class="carousel-inner" id="carouselInner">
            
            <div class="hero-slide" style="background-image: url('{{ asset('images/Spider-Man No Way Home.jpg') }}');">
                <div class="hero-overlay">
                    <div class="hero-content">
                        <div class="hero-badge">🔥 TOP ACTION</div>
                        <h1 class="hero-title">Spider-Man No Way Home</h1>
                        <p class="hero-desc">Mantra Multiverse yang salah membawa musuh-musuh terkuat dari universe lain. Peter Parker harus berjuang mengembalikan keseimbangan.</p>
                        <div class="hero-buttons">
                            <button class="btn btn-primary" onclick="openBookingModal('Spider-Man: No Way Home')">🎟️ BOOK TICKETS</button>
                            <button class="btn btn-secondary">▶ PLAY TRAILER</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="hero-slide" style="background-image: url('{{ asset('images/Finding Dory.jpg') }}');">
                <div class="hero-overlay">
                    <div class="hero-content">
                        <div class="hero-badge">😂 TOP COMEDY</div>
                        <h1 class="hero-title">Finding Dory</h1>
                        <p class="hero-desc">Ikuti petualangan kocak dan mengharukan Dory, ikan pelupa yang mencari kembali keluarganya di lautan luas.</p>
                        <div class="hero-buttons">
                            <button class="btn btn-primary" onclick="openBookingModal('Finding Dory')">🎟️ BOOK TICKETS</button>
                            <button class="btn btn-secondary">▶ PLAY TRAILER</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-slide" style="background-image: url('{{ asset('images/The Batman.jpg') }}');">
                <div class="hero-overlay">
                    <div class="hero-content">
                        <div class="hero-badge">🕵️ TOP THRILLER</div>
                        <h1 class="hero-title">The Batman</h1>
                        <p class="hero-desc">Teror teka-teki The Riddler menyelimuti Gotham. Sang ksatria kegelapan harus membongkar korupsi terbesar di kotanya.</p>
                        <div class="hero-buttons">
                            <button class="btn btn-primary" onclick="openBookingModal('The Batman')">🎟️ BOOK TICKETS</button>
                            <button class="btn btn-secondary">▶ PLAY TRAILER</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-slide" style="background-image: url('{{ asset('images/Inside Out II.jpg') }}');">
                <div class="hero-overlay">
                    <div class="hero-content">
                        <div class="hero-badge">✨ TOP FAMILY</div>
                        <h1 class="hero-title">Inside Out 2</h1>
                        <p class="hero-desc">Riley beranjak remaja! Emosi-emosi baru mulai berdatangan ke markas besar. Siapkah Joy dan kawan-kawan menghadapinya?</p>
                        <div class="hero-buttons">
                            <button class="btn btn-primary" onclick="openBookingModal('Inside Out 2')">🎟️ BOOK TICKETS</button>
                            <button class="btn btn-secondary">▶ PLAY TRAILER</button>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    <section id="promo" class="promo-section">
        <div class="section-header" style="padding: 0 50px;">
            <h2 style="font-size: 20px;">SPECIAL OFFERS <span>| Diskon Spesial Hari Ini</span></h2>
        </div>
        <div class="promo-track" style="margin-top: 15px;">
            <div class="voucher-card"><div class="voucher-icon">🍿</div><div class="voucher-info"><h4>Diskon Snack 50%</h4><p>Klaim sekarang buat nemenin nonton asik bareng ayang!</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">🎟️</div><div class="voucher-info"><h4>Buy 1 Get 1 Free</h4><p>Khusus pengguna baru Go-Tix, berlaku untuk film lokal.</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">💳</div><div class="voucher-info"><h4>Cashback GoPay 20Rb</h4><p>Bayar pakai GoPay dapat cashback langsung tanpa diundi!</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">🍿</div><div class="voucher-info"><h4>Promo Combo Berdua</h4><p>Nonton berdua lebih hemat, free refill minuman besar.</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">🎟️</div><div class="voucher-info"><h4>Midnight Sale</h4><p>Nonton jam malam tiket diskon gila-gilaan 30%!</p></div></div>
            
            <div class="voucher-card"><div class="voucher-icon">🍿</div><div class="voucher-info"><h4>Diskon Snack 50%</h4><p>Klaim sekarang buat nemenin nonton asik bareng ayang!</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">🎟️</div><div class="voucher-info"><h4>Buy 1 Get 1 Free</h4><p>Khusus pengguna baru Go-Tix, berlaku untuk film lokal.</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">💳</div><div class="voucher-info"><h4>Cashback GoPay 20Rb</h4><p>Bayar pakai GoPay dapat cashback langsung tanpa diundi!</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">🍿</div><div class="voucher-info"><h4>Promo Combo Berdua</h4><p>Nonton berdua lebih hemat, free refill minuman besar.</p></div></div>
            <div class="voucher-card"><div class="voucher-icon">🎟️</div><div class="voucher-info"><h4>Midnight Sale</h4><p>Nonton jam malam tiket diskon gila-gilaan 30%!</p></div></div>
        </div>
    </section>

    @php
        // // PERBAIKAN BUG POSTER FILM: Nama file image diperbaiki menyesuaikan judul yang benar agar tidak error 404
        $movies = [
            ['title' => 'Aladin', 'rating' => '4.7', 'image' => 'Aladin.jpg', 'summary' => 'Petualangan pemuda jalanan dan jin di lampu ajaib.'],
            ['title' => 'Aquaman', 'rating' => '4.8', 'image' => 'Aquaman.jpg', 'summary' => 'Arthur Curry harus mewarisi tahta Atlantis.'],
            ['title' => 'Avengers End Game', 'rating' => '4.9', 'image' => 'Avengers End Game.jpg', 'summary' => 'Pertarungan pamungkas pahlawan bumi melawan Thanos.'],
            ['title' => 'Avatar: The Last Air bender', 'rating' => '4.6', 'image' => 'Avatar The Last Air bender.jpg', 'summary' => 'Aang sang Avatar terakhir harus menguasai 4 elemen.'],
            ['title' => 'Avatar: The Way of Water', 'rating' => '4.9', 'image' => 'Avatar The Way of Water.jpg', 'summary' => 'Keluarga Sully berjuang bertahan hidup di planet Pandora.'],
            ['title' => 'Big Hero 6', 'rating' => '4.8', 'image' => 'Big Hero.jpg', 'summary' => 'Hiro dan robot Baymax menyelamatkan kota San Fransokyo.'],
            ['title' => 'Captain Marvel', 'rating' => '4.5', 'image' => 'Captain Marvel.jpg', 'summary' => 'Kisah Carol Danvers menjadi pahlawan terkuat di alam semesta.'],
            ['title' => 'Doctor Strange', 'rating' => '4.8', 'image' => 'Doctor Strange.jpg', 'summary' => 'Penyihir agung melindungi bumi dari ancaman mistis.'],
            ['title' => 'Finding Dory', 'rating' => '4.7', 'image' => 'Finding Dory.jpg', 'summary' => 'Petualangan ikan pelupa Dory mencari keluarganya yang hilang.'],
            ['title' => 'Frozen', 'rating' => '4.8', 'image' => 'Frozen.jpg', 'summary' => 'Kisah Elsa dan kutukan es abadi di kerajaan Arendelle.'],
            ['title' => 'Frozen II', 'rating' => '4.7', 'image' => 'Frozen II.jpg', 'summary' => 'Perjalanan ke hutan ajaib mencari asal usul kekuatan Elsa.'],
            ['title' => 'Inside Out 2', 'rating' => '4.9', 'image' => 'Inside Out II.jpg', 'summary' => 'Petualangan emosi Riley yang mulai beranjak remaja.'],
            ['title' => 'Jumanji', 'rating' => '4.6', 'image' => 'Jumanji.jpg', 'summary' => 'Empat remaja tersedot ke dalam video game berbahaya.'],
            ['title' => 'Jumbo', 'rating' => '4.5', 'image' => 'Jumbo.jpg', 'summary' => 'Kisah menyentuh gajah sirkus ajaib yang ingin terbang.'],
            ['title' => 'Moana 2', 'rating' => '4.8', 'image' => 'Moana 2.jpg', 'summary' => 'Pelayaran baru Moana mengarungi ganasnya samudra pasifik.'],
            ['title' => 'Spider-Man No Way Home', 'rating' => '4.9', 'image' => 'Spider-Man No Way Home.jpg', 'summary' => 'Mantra multiverse yang membawa musuh lama kembali.'],
            ['title' => 'The Batman', 'rating' => '4.8', 'image' => 'The Batman.jpg', 'summary' => 'Pembalasan dendam ksatria kegelapan di kota Gotham.'],
            ['title' => 'War Lord', 'rating' => '4.6', 'image' => 'War Lord.jpg', 'summary' => 'Pertempuran epik memperebutkan kekuasaan tertinggi dinasti.'],
            ['title' => 'Zootopia', 'rating' => '4.8', 'image' => 'Zootopia.jpg', 'summary' => 'Kelinci polisi dan rubah penipu memecahkan misteri kota besar.']
        ];
    @endphp

    <section id="movies">
        <div class="section-header">
            <h2>NOW SHOWING <span>| Bioskop Pilihan</span></h2>
            <div class="filter-options" style="font-size: 13px; font-weight: 600; color: #A7EBF2; cursor:pointer;">
                Genre: All ▾ &nbsp;&nbsp;|&nbsp;&nbsp; Format: 2D IMAX &nbsp;&nbsp;|&nbsp;&nbsp; Rating ★ 5 ▾
            </div>
        </div>
        <div class="item-grid">
            @foreach($movies as $movie)
            <div class="item-card">
                <div class="badge-tag">★ {{ $movie['rating'] }}</div>
                <img src="{{ asset('images/' . $movie['image']) }}" onerror="this.src='{{ asset('images/Jumbo.jpg') }}'" alt="{{ $movie['title'] }}" class="item-poster">
                <div class="mist-overlay">
                    <h3 class="item-title">{{ $movie['title'] }}</h3>
                    <p class="item-desc">{{ $movie['summary'] }}</p>
                    
                    <button class="btn btn-primary btn-block" onclick='openBookingModal(@json($movie["title"]))'>BOOK TICKET</button>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section id="map" class="map-section">
        <div class="section-header"><h2>CHOOSE LOCATION <span>| Pilih Cabang Bioskop</span></h2></div>
        <p style="margin-bottom: 20px; font-size: 14px; color: var(--luna-5);">Peta satelit aktif: Arahkan kursor ke pin untuk melihat foto bioskop, lalu klik untuk memilih lokasi.</p>
        
        <div class="custom-map-container">
            <div class="map-scanner"></div>
            <div class="map-radar"></div>
            
            <div class="map-pin selected" style="top: 35%; left: 30%;" onclick="selectLocation(this, 'XXI Paragon Mall')">
                <div class="pin-dot"></div>
                <div class="pin-label">XXI Paragon Mall</div>
                <div class="pin-tooltip">
                    <img src="https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=300&q=80" alt="Bioskop">
                    <span>Mall Paragon Lantai 3, Semarang</span>
                </div>
            </div>
            
            <div class="map-pin" style="top: 60%; left: 20%;" onclick="selectLocation(this, 'CGV DP Mall')">
                <div class="pin-dot"></div>
                <div class="pin-label">CGV DP Mall</div>
                <div class="pin-tooltip">
                    <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=300&q=80" alt="Bioskop">
                    <span>DP Mall Lantai Dasar, Semarang</span>
                </div>
            </div>
            
            <div class="map-pin" style="top: 45%; left: 70%;" onclick="selectLocation(this, 'Cinepolis Java Mall')">
                <div class="pin-dot"></div>
                <div class="pin-label">Cinepolis Java Mall</div>
                <div class="pin-tooltip">
                    <img src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=300&q=80" alt="Bioskop">
                    <span>Java Supermall Lt.4, Semarang</span>
                </div>
            </div>

            <div class="map-pin" style="top: 75%; left: 55%;" onclick="selectLocation(this, 'Central City XXI')">
                <div class="pin-dot"></div>
                <div class="pin-label">Central City XXI</div>
                <div class="pin-tooltip">
                    <img src="https://images.unsplash.com/photo-1598899134739-24c46f58b8c0?auto=format&fit=crop&w=300&q=80" alt="Bioskop">
                    <span>Central City Mall, Penggaron</span>
                </div>
            </div>
        </div>
    </section>

    <section id="seats">
        <div class="section-header" style="justify-content: center; text-align:center;">
            <h2>CHOOSE SEAT <span>| Pilih Tempat Duduk Nyamanmu</span></h2>
        </div>
        
        <div class="cinema-room">
            <div class="screen">CINEMA SCREEN</div>
            
            <div class="seat-row">
                <div class="seat" onclick="toggleSeat(this, 'A1')">A1</div><div class="seat sold">A2</div><div class="seat" onclick="toggleSeat(this, 'A3')">A3</div><div class="seat" onclick="toggleSeat(this, 'A4')">A4</div>
                &nbsp;&nbsp;&nbsp;&nbsp; 
                <div class="seat" onclick="toggleSeat(this, 'A5')">A5</div><div class="seat" onclick="toggleSeat(this, 'A6')">A6</div><div class="seat sold">A7</div><div class="seat sold">A8</div>
            </div>
            <div class="seat-row">
                <div class="seat" onclick="toggleSeat(this, 'B1')">B1</div><div class="seat" onclick="toggleSeat(this, 'B2')">B2</div><div class="seat" onclick="toggleSeat(this, 'B3')">B3</div><div class="seat sold">B4</div>
                &nbsp;&nbsp;&nbsp;&nbsp; 
                <div class="seat sold">B5</div><div class="seat sold">B6</div><div class="seat" onclick="toggleSeat(this, 'B7')">B7</div><div class="seat" onclick="toggleSeat(this, 'B8')">B8</div>
            </div>
            <div class="seat-row">
                <div class="seat" onclick="toggleSeat(this, 'C1')">C1</div><div class="seat" onclick="toggleSeat(this, 'C2')">C2</div><div class="seat" onclick="toggleSeat(this, 'C3')">C3</div><div class="seat" onclick="toggleSeat(this, 'C4')">C4</div>
                &nbsp;&nbsp;&nbsp;&nbsp; 
                <div class="seat" onclick="toggleSeat(this, 'C5')">C5</div><div class="seat" onclick="toggleSeat(this, 'C6')">C6</div><div class="seat" onclick="toggleSeat(this, 'C7')">C7</div><div class="seat" onclick="toggleSeat(this, 'C8')">C8</div>
            </div>

            <div class="seat-legend">
                <div class="legend-item"><div class="legend-box" style="background: var(--luna-3);"></div> Available</div>
                <div class="legend-item"><div class="legend-box" style="background: var(--gotix-yellow);"></div> Selected</div>
                <div class="legend-item"><div class="legend-box" style="background: #555;"></div> Sold</div>
            </div>
            <br>
            <div style="display:flex; justify-content:center;">
                <button class="btn btn-primary" style="width: 250px;" onclick="confirmSeatsSelection()">CONFIRM SEATS</button>
            </div>
        </div>
    </section>

    @php
        $recommended = [
            ['title' => 'Jagung Bakar', 'price' => 'Rp 65.000', 'image' => 'Jagung Bakar.jpg', 'desc' => '1 Jagung Bakar Jumbo + 2 Coca Cola ekstra segar. Hemat 20%!'],
            ['title' => 'Croffle Sweet', 'price' => 'Rp 30.000', 'image' => 'Croffle.jpg', 'desc' => 'Croffle renyah manis lumer di mulut. Pilihan terbaik hari ini!']
        ];
        $snacks = [
            ['title' => 'Chicken Wing', 'price' => 'Rp 45.000', 'image' => 'Chicken Wing.jpg', 'desc' => 'Sayap ayam panggang bumbu BBQ manis gurih nikmat.'],
            ['title' => 'French Fries', 'price' => 'Rp 30.000', 'image' => 'French fries.jpg', 'desc' => 'Kentang goreng renyah disiram saus gurih lumer.'],
            ['title' => 'Nachos', 'price' => 'Rp 40.000', 'image' => 'Nachos.jpg', 'desc' => 'Keripik jagung renyah dengan saus keju spesial.'],
            ['title' => 'Jagung Bakar', 'price' => 'Rp 35.000', 'image' => 'Jagung Bakar.jpg', 'desc' => 'Jagung Bakar rasa asin gurih klasik bioskop yang legendaris.']
        ];
        $drinks = [
            ['title' => 'Coca Cola', 'price' => 'Rp 20.000', 'image' => 'Coca Cola.jpg', 'desc' => 'Kesegaran soda dingin pelepas dahaga saat nonton.'],
            ['title' => 'Sprite', 'price' => 'Rp 20.000', 'image' => 'Sprite.jpg', 'desc' => 'Sensasi lemon lime yang menyegarkan tenggorokan.'],
            ['title' => 'Lemon Tea', 'price' => 'Rp 18.000', 'image' => 'Lemon tea.jpg', 'desc' => 'Perpaduan teh pilihan dengan segarnya lemon asli.'],
            ['title' => 'Mineral Water', 'price' => 'Rp 10.000', 'image' => 'MIneral Water.jpg', 'desc' => 'Air mineral murni segarkan tubuh dan fokus.'],
            ['title' => 'Coffe Latte', 'price' => 'Rp 35.000', 'image' => 'Coffe Latte.jpg', 'desc' => 'Kopi espresso dengan paduan susu lembut hangat.'],
            ['title' => 'Chocolate Milkshake', 'price' => 'Rp 28.000', 'image' => 'Chocolate Milkshake.jpg', 'desc' => 'Susu kocok cokelat kental manis penambah mood.'],
            ['title' => 'Strawberry Milkshake', 'price' => 'Rp 28.000', 'image' => 'Strawberry Milkshake.jpg', 'desc' => 'Susu kocok stroberi segar nan manis.'],
            ['title' => 'Vanilla Oreo', 'price' => 'Rp 30.000', 'image' => 'Vanilla Oreo.jpg', 'desc' => 'Paduan vanilla dan biskuit oreo lumer di mulut.']
        ];
        $desserts = [
            ['title' => 'Brownis', 'price' => 'Rp 25.000', 'image' => 'Brownis.jpg', 'desc' => 'Brownis cokelat pekat panggang super legit.'],
            ['title' => 'Cookies', 'price' => 'Rp 20.000', 'image' => 'Cookies.jpg', 'desc' => 'Kue kering choco chip renyah untuk ngemil santai.'],
            ['title' => 'Donut Chocolate', 'price' => 'Rp 15.000', 'image' => 'Donut Chocolate.jpg', 'desc' => 'Donat empuk dilapisi saus cokelat lumer tebal.'],
            ['title' => 'Waffle Ice Cream', 'price' => 'Rp 35.000', 'image' => 'Waffle Ice Cream.jpg', 'desc' => 'Waffle hangat dengan topping es krim manis dingin.']
        ];
    @endphp

    <section id="food" style="background: rgba(0,0,0,0.2);">
        <div class="section-header"><h2>FOOD & BEVERAGE <span>| Teman Nonton Asik</span></h2></div>

        <h3 class="sub-header">🔥 Paling Banyak Dibeli</h3>
        <div class="item-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
            @foreach($recommended as $item)
            <div class="item-card food-card">
                <div class="badge-tag">BEST SELLER</div>
                <img src="{{ asset('images/' . $item['image']) }}" onerror="this.src='{{ asset('images/Jumbo.jpg') }}'" class="item-poster">
                <div class="mist-overlay">
                    <h3 class="item-title">{{ $item['title'] }}</h3>
                    <div class="item-price">{{ $item['price'] }}</div>
                    <p class="item-desc">{{ $item['desc'] }}</p>
                    <div class="qty-box"><button class="qty-btn" onclick="minQty(this)">-</button><span class="qty-val">1</span><button class="qty-btn" onclick="addQty(this)">+</button></div>
                    
                    <button class="btn btn-primary btn-block" onclick='addToCart(this, @json($item["title"]), @json($item["price"]), "🔥")'>+ KERANJANG</button>
                </div>
            </div>
            @endforeach
        </div>

        <h3 class="sub-header">🍿 Snacks & Fast Food</h3>
        <div class="item-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
            @foreach($snacks as $item)
            <div class="item-card food-card">
                <img src="{{ asset('images/' . $item['image']) }}" onerror="this.src='{{ asset('images/Jumbo.jpg') }}'" class="item-poster">
                <div class="mist-overlay">
                    <h3 class="item-title">{{ $item['title'] }}</h3><div class="item-price">{{ $item['price'] }}</div><p class="item-desc">{{ $item['desc'] }}</p>
                    <div class="qty-box"><button class="qty-btn" onclick="minQty(this)">-</button><span class="qty-val">1</span><button class="qty-btn" onclick="addQty(this)">+</button></div>
                
                    <button class="btn btn-primary btn-block" onclick='addToCart(this, @json($item["title"]), @json($item["price"]), "🍟")'>+ KERANJANG</button>
                </div>
            </div>
            @endforeach
        </div>

        <h3 class="sub-header">🥤 Refreshing Beverages</h3>
        <div class="item-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
            @foreach($drinks as $item)
            <div class="item-card food-card">
                <img src="{{ asset('images/' . $item['image']) }}" onerror="this.src='{{ asset('images/Jumbo.jpg') }}'" class="item-poster">
                <div class="mist-overlay">
                    <h3 class="item-title">{{ $item['title'] }}</h3><div class="item-price">{{ $item['price'] }}</div><p class="item-desc">{{ $item['desc'] }}</p>
                    <div class="qty-box"><button class="qty-btn" onclick="minQty(this)">-</button><span class="qty-val">1</span><button class="qty-btn" onclick="addQty(this)">+</button></div>
                
                    <button class="btn btn-primary btn-block" onclick='addToCart(this, @json($item["title"]), @json($item["price"]), "🥤")'>+ KERANJANG</button>
                </div>
            </div>
            @endforeach
        </div>

        <h3 class="sub-header">🍰 Sweet Desserts</h3>
        <div class="item-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
            @foreach($desserts as $item)
            <div class="item-card food-card">
                <img src="{{ asset('images/' . $item['image']) }}" onerror="this.src='{{ asset('images/Jumbo.jpg') }}'" class="item-poster">
                <div class="mist-overlay">
                    <h3 class="item-title">{{ $item['title'] }}</h3><div class="item-price">{{ $item['price'] }}</div><p class="item-desc">{{ $item['desc'] }}</p>
                    <div class="qty-box"><button class="qty-btn" onclick="minQty(this)">-</button><span class="qty-val">1</span><button class="qty-btn" onclick="addQty(this)">+</button></div>
                
                    <button class="btn btn-primary btn-block" onclick='addToCart(this, @json($item["title"]), @json($item["price"]), "🍰")'>+ KERANJANG</button>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section id="payment">
        <div class="section-header" style="justify-content: center; text-align:center;">
            <h2>PAYMENT <span>| Konfirmasi Pembayaran</span></h2>
        </div>

        <div class="checkout-box">
            <h3 style="color: var(--luna-5); margin-bottom: 20px;">Order Summary</h3>
            
            <div id="checkoutSummary">
                <div class="checkout-detail"><span>Belum ada pesanan</span></div>
            </div>
            
            <div class="total-price" id="grandTotalText">TOTAL: Rp 0</div>

            <h4 style="text-align: center; margin-bottom: 15px; color: var(--luna-5);">Select Payment Method</h4>
            <div class="payment-methods">
                <div class="pay-method active" onclick="selectPayment(this, 'GoPay')">GoPay</div>
                <div class="pay-method" onclick="selectPayment(this, 'Virtual Account')">Virtual Account</div>
                <div class="pay-method" onclick="selectPayment(this, 'Debit')">Debit Card</div>
            </div>

            <div class="bank-options" id="bankOptionsBox">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Pilih Provider Bank</label>
                    <select id="bankSelect">
                        <option value="BCA">BCA (Bank Central Asia)</option>
                        <option value="Mandiri">Bank Mandiri</option>
                        <option value="BNI">Bank BNI</option>
                        <option value="BRI">Bank BRI</option>
                    </select>
                </div>
            </div>

        
            <button type="button" class="btn btn-primary btn-block" id="payBtn" style="font-size: 16px; padding: 15px;" onclick="processPayment(event)">PAY NOW</button>
        </div>
    </section>

    <div class="modal-overlay" id="bookingModal">
        <div class="modal-box">
            <div class="modal-header" id="bookMovieTitle">Judul Film</div>
            <p style="color: var(--luna-5); font-size:12px; margin-bottom: 20px; text-align:center;">Pilih Jadwal Tayang</p>
            
            <div class="form-group">
                <label>Pilih Hari Tayang</label>
            
                <select id="bookDay" onchange="updateDynamicPrice()"></select>
            </div>
            <div class="form-group">
                <label>Pilih Jam</label>
                <select id="bookTime">
                    <option value="10:00 WIB">10:00 WIB</option>
                    <option value="14:30 WIB">14:30 WIB</option>
                    <option value="19:00 WIB">19:00 WIB</option>
                </select>
            </div>

            <div style="margin-top: 15px; font-size: 14px; color: var(--luna-5); text-align: center; font-weight:600;">
                Harga per Tiket: <strong style="color: var(--gotix-yellow); font-size:20px;" id="displayPriceModal">Rp 35.000</strong>
            </div>

            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="closeBookingModal()">BATAL</button>
                <button class="btn btn-primary" onclick="confirmBooking()">LANJUT PILIH LOKASI & KURSI</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="afterSeatModal">
        <div class="modal-box success-box">
            <div class="check-circle" style="border-color: var(--luna-4);"><div class="check-icon" style="color: var(--luna-4);">💺</div></div>
            <h2 style="margin-bottom: 10px; color:#fff;">Kursi Diamankan!</h2>
            <p style="color: var(--luna-5); font-size: 13px; margin-bottom: 25px;">Mantap, kursi pilihanmu udah berhasil di-booking sementara. Mau sekalian pesen cemilan buat nemenin nonton atau langsung gass bayar?</p>
            <div class="modal-actions" style="justify-content: center; margin-top:0;">
                <button class="btn btn-secondary" onclick="goToFood()">🍿 PILIH MAKANAN</button>
                <button class="btn btn-primary" onclick="goToPayment()">💳 LANJUT BAYAR</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="editProfileModal">
        <div class="modal-box">
            <div class="modal-header" style="color:#fff;">Pengaturan Profil</div>
            <form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Nama Lengkap (Sesuai KTP)</label>
                    <input type="text" name="nama_lengkap" value="{{ Auth::check() ? Auth::user()->nama_lengkap : ($user['nama_lengkap'] ?? '') }}" required placeholder="Masukkan nama lengkap...">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin"><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select>
                    </div>
                    <div class="form-group">
                        <label>Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" style="padding: 11px; font-size: 11px;">
                    </div>
                </div>
                <div class="form-group">
                    <label>Kota Domisili</label>
                    <input type="text" name="domisili" value="{{ $user['domisili'] ?? '' }}" required placeholder="Contoh: Semarang">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeProfileModal()">BATAL</button>
                    <button type="submit" class="btn btn-primary">SIMPAN PERUBAHAN</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="successModal">
        <div class="modal-box success-box">
            <div class="check-circle"><div class="check-icon">✓</div></div>
            <h2 style="margin-bottom: 10px; color:#fff;">Pembayaran Berhasil!</h2>
            <p style="color: var(--luna-5); font-size: 13px; margin-bottom: 25px;">Yuhuu! Tiket nonton & snack kamu sudah diamankan. Silahkan cek struk digital untuk penukaran.</p>
            <button class="btn btn-success btn-block" onclick="goToReceipt()">LIHAT E-TICKET SEKARANG</button>
        </div>
    </div>

    <script>
        // // --- FUNGSI CUSTOM TOAST NOTIFICATION UNTUK KERANJANG MAKANAN ---
        function showToast(message, emoji) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'custom-toast';
            toast.innerHTML = `<span style="font-size:24px;">${emoji}</span> <div>${message}</div>`;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // // --- STATE MANAGEMENT (ARRAY SEMENTARA SEBELUM DI POST KE DATABASE) ---
        let bookingState = {
            movie: '-', day: '-', time: '-', ticketPrice: 35000, 
            branch: 'XXI Paragon Mall', seats: [], foodItems: [], paymentMethod: 'GoPay'
        };

        // ✅ DIPERBAIKI (BARU): membuat pilihan hari otomatis untuk 7 hari ke depan.
        // Harga: Senin-Rabu Rp 35.000 | Kamis-Jumat Rp 40.000 | Sabtu-Minggu Rp 50.000 (sama seperti aturan lama)
        function buildDayOptions() {
            const select = document.getElementById('bookDay');
            const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const namaBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            select.innerHTML = '';

            for (let i = 0; i < 7; i++) {
                const d = new Date();
                d.setDate(d.getDate() + i);
                const hari = d.getDay();

                let harga = 35000;
                if (hari === 4 || hari === 5) harga = 40000;
                if (hari === 6 || hari === 0) harga = 50000;

                const label = namaHari[hari] + ', ' + d.getDate() + ' ' + namaBulan[d.getMonth()];
                const opt = document.createElement('option');
                opt.value = label;
                opt.setAttribute('data-price', harga);
                opt.textContent = label + ((hari === 6 || hari === 0) ? ' (Weekend Rp ' : ' (Rp ') + harga.toLocaleString('id-ID') + ')';
                select.appendChild(opt);
            }
        }

        // // --- LOGIKA BUKA TUTUP MODAL ---
        function openProfileModal() { document.getElementById('editProfileModal').classList.add('active'); }
        function closeProfileModal() { document.getElementById('editProfileModal').classList.remove('active'); }
        
        // Membuka modal pemilihan waktu tiket
        function openBookingModal(movieTitle) {
            document.getElementById('bookMovieTitle').innerText = movieTitle;
            document.getElementById('bookingModal').classList.add('active');
            updateDynamicPrice();
        }
        function closeBookingModal() { document.getElementById('bookingModal').classList.remove('active'); }

        // // --- LOGIKA HARGA TIKET DINAMIS BERDASARKAN HARI ---
        function updateDynamicPrice() {
            let selectDay = document.getElementById('bookDay');
            let price = parseInt(selectDay.options[selectDay.selectedIndex].getAttribute('data-price'));
            bookingState.ticketPrice = price; 
            document.getElementById('displayPriceModal').innerText = 'Rp ' + price.toLocaleString('id-ID');
            updateCheckout(); // ✅ DIPERBAIKI: ringkasan order ikut berubah saat hari/harga diganti
        }

        // Konfirmasi di tahap 1 (Film & Waktu) dan lanjut ke Map (Lokasi) & Kursi
        function confirmBooking() {
            bookingState.movie = document.getElementById('bookMovieTitle').innerText;
            bookingState.day = document.getElementById('bookDay').value.split(" (")[0]; 
            bookingState.time = document.getElementById('bookTime').value;
            closeBookingModal();
            updateCheckout(); 
            // ✅ DIPERBAIKI: sebelumnya location.href = '#map' (bikin "#map" nempel di URL). Sekarang scroll halus tanpa ubah URL
            document.getElementById('map').scrollIntoView({ behavior: 'smooth' });
        }

        // // --- LOGIKA PETA (MAP) ---
        function selectLocation(element, branchName) {
            document.querySelectorAll('.map-pin').forEach(pin => pin.classList.remove('selected'));
            element.classList.add('selected');
            bookingState.branch = branchName; 
            updateCheckout(); 
        }

        // // --- LOGIKA PEMILIHAN KURSI ---
        function toggleSeat(element, seatId) {
            if (element.classList.contains('sold')) return;
            if (element.classList.contains('selected')) {
                element.classList.remove('selected');
                bookingState.seats = bookingState.seats.filter(s => s !== seatId); 
            } else {
                element.classList.add('selected');
                bookingState.seats.push(seatId);
            }
            updateCheckout(); 
        }

        // // --- LOGIKA BARU: MENU POP UP SETELAH KONFIRMASI KURSI ---
        function confirmSeatsSelection() {
            // ✅ DIPERBAIKI (BARU): cek film sudah dipilih atau belum
            if(bookingState.movie === '-') {
                alert("Pilih film dulu ya broo! Klik BOOK TICKET di salah satu film.");
                document.getElementById('movies').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            // Cek dulu apakah user udah pilih kursi atau belum
            if(bookingState.seats.length === 0) {
                alert("Wajib pilih minimal 1 kursi dulu ya broo!");
                return;
            }
            // Memicu modal opsi Makanan / Bayar
            document.getElementById('afterSeatModal').classList.add('active');
        }

        // Aksi A: Lompat ke section makanan
        function goToFood() {
            document.getElementById('afterSeatModal').classList.remove('active');
            // ✅ DIPERBAIKI: scroll halus tanpa menambah "#food" di URL
            document.getElementById('food').scrollIntoView({ behavior: 'smooth' });
        }

        // Aksi B: Skip makanan, langsung lompat bayar
        function goToPayment() {
            document.getElementById('afterSeatModal').classList.remove('active');
            // ✅ DIPERBAIKI: scroll halus tanpa menambah "#payment" di URL
            document.getElementById('payment').scrollIntoView({ behavior: 'smooth' });
        }

        // // --- LOGIKA MAKANAN & CART DENGAN TOAST ALERT ---
        function addQty(btn) { let span = btn.previousElementSibling; span.innerText = parseInt(span.innerText) + 1; }
        function minQty(btn) { let span = btn.nextElementSibling; if(parseInt(span.innerText) > 1) { span.innerText = parseInt(span.innerText) - 1; } }

        function addToCart(btn, foodName, priceString, emojiSymbol) {
            let price = parseInt(priceString.replace(/[^0-9]/g, ''));
            let qtySpan = btn.previousElementSibling.querySelector('.qty-val');
            let qty = parseInt(qtySpan.innerText);

            // Mengecek apakah item sudah ada di array (Biar nggak duplikat di struk)
            let existingItem = bookingState.foodItems.find(item => item.name === foodName);
            if(existingItem) {
                existingItem.qty += qty;
                existingItem.total = existingItem.qty * existingItem.price;
            } else {
                bookingState.foodItems.push({ name: foodName, qty: qty, price: price, total: qty * price });
            }
            
            qtySpan.innerText = '1'; // Reset counter
            showToast(`<b>${qty}x ${foodName}</b><br>Berhasil masuk keranjang!`, emojiSymbol);
            updateCheckout();
        }

        // // --- LOGIKA PEMBAYARAN ---
        function selectPayment(element, method) {
            document.querySelectorAll('.pay-method').forEach(m => m.classList.remove('active'));
            element.classList.add('active');
            bookingState.paymentMethod = method;

            if(method === 'Debit' || method === 'Virtual Account') {
                document.getElementById('bankOptionsBox').classList.add('active');
            } else {
                document.getElementById('bankOptionsBox').classList.remove('active');
            }
        }

        // // --- LOGIKA RENDER STRUK ORDER SUMMARY TER-UPDATE SECARA REAL-TIME ---
        function updateCheckout() {
            let ticketTotal = bookingState.seats.length * bookingState.ticketPrice;
            let foodTotal = bookingState.foodItems.reduce((sum, item) => sum + item.total, 0);
            let subtotal = ticketTotal + foodTotal;
            // ✅ DIPERBAIKI: pajak dibulatkan agar tidak muncul angka desimal (mis. 12.345,5)
            let tax = Math.round(subtotal * 0.1); // Pajak 10%
            let grandTotal = subtotal + tax;

            // HTML Struk bagian film & tiket
            let html = '<div class="checkout-detail" style="border-bottom:2px solid var(--luna-4); margin-bottom:15px; padding-bottom:15px; flex-direction:column;">' +
                            '<strong style="color:var(--gotix-yellow); margin-bottom:5px;">🎬 ' + bookingState.movie + '</strong>' +
                            '<span style="font-size:12px; color:#ddd;">📍 ' + bookingState.branch + '</span>' +
                            '<span style="font-size:12px; color:#ddd;">🕒 ' + bookingState.day + ' | ' + bookingState.time + '</span>' +
                        '</div>';
            
            let seatText = bookingState.seats.length > 0 ? bookingState.seats.join(', ') : 'Belum pilih kursi';
            html += '<div class="checkout-detail">' +
                        '<span>🎟️ Kursi: ' + seatText + ' (' + bookingState.seats.length + 'x)</span>' +
                        '<span>Rp ' + ticketTotal.toLocaleString('id-ID') + '</span>' +
                     '</div>';

            // HTML Struk iterasi data array makanan
            bookingState.foodItems.forEach(item => {
                html += '<div class="checkout-detail">' +
                            '<span>🍔 ' + item.qty + 'x ' + item.name + '</span>' +
                            '<span>Rp ' + item.total.toLocaleString('id-ID') + '</span>' +
                         '</div>';
            });

            // HTML Struk kalkulasi pajak akhir
            html += '<div class="checkout-detail" style="color: var(--luna-5); margin-top:10px; border-top: 1px dashed rgba(255,255,255,0.2); padding-top: 15px;">' +
                        '<span>Tax & Service (10%)</span>' +
                        '<span>Rp ' + tax.toLocaleString('id-ID') + '</span>' +
                     '</div>';

            // Update UI
            document.getElementById('checkoutSummary').innerHTML = html;
            document.getElementById('grandTotalText').innerText = 'TOTAL: Rp ' + grandTotal.toLocaleString('id-ID');
            document.getElementById('payBtn').innerText = 'PAY NOW (Rp ' + grandTotal.toLocaleString('id-ID') + ')';
            bookingState.grandTotal = grandTotal; 
        }

        // // --- PROSES KIRIM DATA (FETCH API KE CONTROLLER LARAVEL) ---
        // ✅ DIPERBAIKI TOTAL: inilah penyebab error 422.
        // Dulu mengirim movie_id (selalu kosong) dan tidak mengirim movie_title / cinema_branch.
        // Sekarang field cocok dengan validasi di CheckoutController@process.
        function processPayment(e) {
            if (e) e.preventDefault();

            if (bookingState.movie === '-') return alert("Pilih film dulu ya broo!");
            if (bookingState.seats.length === 0) return alert("Pilih kursi dulu broo!");

            let finalPaymentMethod = bookingState.paymentMethod;
            if(finalPaymentMethod === 'Debit' || finalPaymentMethod === 'Virtual Account') {
                finalPaymentMethod += ' - ' + document.getElementById('bankSelect').value;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const payloadData = {
                movie_title: bookingState.movie,
                cinema_branch: bookingState.branch,
                schedule_day: bookingState.day,
                show_time: bookingState.time,
                selected_seats: bookingState.seats.join(', '),
                foods: JSON.stringify(bookingState.foodItems),
                total_price: Math.round(bookingState.grandTotal),
                payment_method: finalPaymentMethod
            };

            const btn = document.getElementById('payBtn');
            const originalText = btn.innerText;
            btn.innerText = "PROSESING...";
            btn.disabled = true; // ✅ DIPERBAIKI: cegah klik ganda (transaksi dobel)

            fetch('/checkout/process', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken 
                },
                body: JSON.stringify(payloadData)
            })
            .then(async response => {
                // ✅ DIPERBAIKI: tampilkan pesan error asli dari server (validasi 422 / error 500)
                const data = await response.json().catch(() => ({}));
                if (!response.ok) {
                    let msg = data.message || ('Server error ' + response.status);
                    if (data.errors) msg += '\n' + Object.values(data.errors).flat().join('\n');
                    throw new Error(msg);
                }
                return data;
            })
            .then(data => {
                btn.innerText = originalText;
                btn.disabled = false;
                if(data.success) {
                    window.transactionId = data.transaction_id;
                    document.getElementById('successModal').classList.add('active'); 
                } else {
                    alert(data.message || "Waduh, pembayaran gagal diproses broo!");
                }
            })
            .catch(error => {
                btn.innerText = originalText;
                btn.disabled = false;
                console.error("Error Detail:", error);
                alert("Gagal menyimpan:\n" + error.message);
            });
        } 

        function goToReceipt() { window.location.href = '/receipt/' + window.transactionId; }

        // // --- DETEKSI POSISI SCROLL UNTUK EFEK NAVBAR AKTIF ---
        const sections = document.querySelectorAll('section');
        const navItems = document.querySelectorAll('.nav-item');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= (sectionTop - 250)) { current = section.getAttribute('id'); }
            });
            navItems.forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('href') === '#' + current) { item.classList.add('active'); }
            });
        });

        // // --- LOGIKA AUTOPLAY HERO CAROUSEL ---
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        function moveSlide(direction) {
            currentSlide += direction;
            if (currentSlide < 0) currentSlide = slides.length - 1;
            if (currentSlide >= slides.length) currentSlide = 0;
            document.getElementById('carouselInner').style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
        }
        setInterval(() => { moveSlide(1); }, 5000); 

        // // --- LOGIKA FITUR CUSTOMER SERVICE & FEEDBACK ---
        function toggleCSChat() {
            document.getElementById('csChatBox').classList.toggle('active');
            document.getElementById('feedbackBox').classList.remove('active'); // Otomatis tutup box feedback kalau ada
        }

        function toggleFeedbackBox() {
            document.getElementById('feedbackBox').classList.toggle('active');
            document.getElementById('csChatBox').classList.remove('active'); // Otomatis tutup box CS kalau ada
        }

        // // Fungsi buat nangkep Enter di CS
        function handleCSEnter(event) {
            if (event.key === "Enter") {
                sendCSMessage();
            }
        }

        // // Fungsi Chat Bot CS
        // ✅ DIPERBAIKI: pesan user tidak lagi dimasukkan lewat innerHTML (rawan injeksi HTML/XSS), sekarang pakai textContent
        function sendCSMessage() {
            let inputField = document.getElementById('csInputText');
            let message = inputField.value.trim();
            if(message === '') return;

            let chatBody = document.getElementById('csChatBody');

            const userMsg = document.createElement('div');
            userMsg.className = 'cs-msg-user';
            userMsg.textContent = message;
            chatBody.appendChild(userMsg);

            inputField.value = '';
            chatBody.scrollTop = chatBody.scrollHeight;

            setTimeout(() => {
                const botMsg = document.createElement('div');
                botMsg.className = 'cs-msg-bot';
                botMsg.textContent = 'Mohon ditunggu broo, admin kami sedang mengecek pesan kamu ya!';
                chatBody.appendChild(botMsg);
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 1000);
        }

        // // Fungsi Submit Feedback (Nge-trigger Toast Notifikasi)
        function submitFeedback() {
            let text = document.getElementById('feedbackText').value;
            if(text.trim() === '') return;
            
            showToast("Mantap! Saran kamu udah masuk ke database admin.", "📝");
            document.getElementById('feedbackText').value = ''; 
            toggleFeedbackBox(); 
        }

        // ✅ DIPERBAIKI (BARU): isi pilihan hari saat halaman selesai dimuat
        buildDayOptions();
        updateDynamicPrice();

    </script>
</body>
</html>