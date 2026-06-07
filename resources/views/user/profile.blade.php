<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Go-TIX | Setup Profile Identity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* // --- 1. SETTING DASAR & ANIMASI LUNA GRADIENT --- */
        body, html {
            margin: 0; padding: 0;
            width: 100%; min-height: 100vh;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; 
            perspective: 1200px; 
            
            background: linear-gradient(-45deg, #011C40, #023859, #26658C, #023859, #011C40);
            background-size: 400% 400%;
            animation: lunaGradient 15s ease infinite;
        }

        @keyframes lunaGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .static-glow {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 900px; 
            height: 600px;
            background: radial-gradient(circle, rgba(167, 235, 242, 0.15) 0%, rgba(84, 172, 191, 0.1) 40%, transparent 70%);
            filter: blur(60px);
            z-index: 0;
            pointer-events: none;
        }

        /* // --- 2. GLASS CARD & 3D PROPERTIES --- */
        .glass-card {
            position: relative;
            z-index: 10;
            background: rgba(1, 28, 64, 0.75); 
            backdrop-filter: blur(16px);
            border: 1px solid rgba(167, 235, 242, 0.15); 
            transform-style: preserve-3d;
            transition: transform 0.15s ease-out, box-shadow 0.15s ease-out;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .glass-card > div, .glass-card > form {
            transform: translateZ(30px);
        }

        /* // FIX: Mengakali background putih dari Autofill Browser */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px #023859 inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* // Neon Glowing Ring untuk Foto Profil */
        .neon-glow-ring {
            border: 2px solid #54ACBF; 
            box-shadow: 0 0 15px rgba(84, 172, 191, 0.4), inset 0 0 10px rgba(84, 172, 191, 0.2);
            transform: translateZ(50px); 
        }

        .aurora-input:focus {
            border-color: #A7EBF2;
            box-shadow: 0 0 15px rgba(167, 235, 242, 0.2);
            background: rgba(2, 56, 89, 0.95);
        }

        select option {
            background-color: #011C40;
            color: white;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(0.8) sepia(1) saturate(5) hue-rotate(180deg);
            cursor: pointer;
        }
    </style>
</head>
<body class="p-4">

    <div class="static-glow"></div>

    <div id="3d-card" class="glass-card w-full max-w-4xl rounded-[2.5rem] p-10 mx-auto">
        
        <div class="text-center mb-10">
            <div class="flex justify-center items-center gap-3 mb-2">
                <div class="bg-yellow-500 p-2 rounded-lg shadow-lg">
                    <svg class="w-6 h-6 text-[#011C40]" fill="currentColor" viewBox="0 0 24 24"><path d="M2 8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8zm2 0v8h16V8H4zm2 2h3v4H6v-4zm10 0h2v4h-2v-4z"/></svg>
                </div>
                <h1 class="text-3xl font-bold text-white tracking-tight italic">Go-Tix <span style="color: #A7EBF2;" class="font-light">Profile</span></h1>
            </div>
            <p style="color: #54ACBF;" class="text-sm tracking-wide">Kuy Broo Lengkapi Profile Dulu😉</p>
        </div>

        <form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-12">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-[15px] font-bold text-white mb-2 capitalize italic">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" placeholder="Contoh : Amru Iqbal" required
                        class="aurora-input w-full px-5 py-3 bg-[#023859]/60 border border-[#26658C] rounded-xl text-white placeholder-[#54ACBF] transition-all outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[15px] font-bold text-white mb-2 capitalize italic">Nomor Telepon</label>
                        <input type="text" name="no_telepon" placeholder="08xx..." required
                            class="aurora-input w-full px-5 py-3 bg-[#023859]/60 border border-[#26658C] rounded-xl text-white placeholder-[#54ACBF] outline-none">
                    </div>
                    <div>
                        <label class="block text-[15px] font-bold text-white mb-2 capitalize italic">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required
                            class="aurora-input w-full px-5 py-3 bg-[#023859]/60 border border-[#26658C] rounded-xl text-white outline-none cursor-pointer appearance-none">
                            <option value="" disabled selected>Pilih Gender</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[15px] font-bold text-white mb-2 capitalize italic">Domisili</label>
                        <input type="text" name="domisili" placeholder="Contoh: Semarang" required
                            class="aurora-input w-full px-5 py-3 bg-[#023859]/60 border border-[#26658C] rounded-xl text-white placeholder-[#54ACBF] outline-none">
                    </div>
                    <div>
                        <label class="block text-[15px] font-bold text-white mb-2 capitalize italic">Tgl Lahir</label>
                        <input type="date" name="tgl_lahir" required
                            class="aurora-input w-full px-5 py-3 bg-[#023859]/60 border border-[#26658C] rounded-xl text-white transition-all outline-none">
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center justify-between">
                <div class="relative group">
                    <label class="block text-[15px] font-bold text-white mb-6 text-center capitalize italic">Foto Kecenya Mana..?</label>
                    
                    <div class="relative w-48 h-48 rounded-full neon-glow-ring p-1 flex items-center justify-center bg-[#011C40]/50 transition-all duration-300">
                        <div class="w-full h-full rounded-full overflow-hidden">
                            <img id="image-preview" src="https://ui-avatars.com/api/?name=User&background=023859&color=A7EBF2&size=256" class="w-full h-full object-cover">
                        </div>
                        
                        <label for="foto_input" style="background-color: #A7EBF2;" class="absolute bottom-2 right-2 w-10 h-10 hover:bg-white text-[#011C40] rounded-full flex items-center justify-center shadow-lg cursor-pointer transition-all transform hover:scale-110 border-4 border-[#011C40]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </label>
                        <input type="file" id="foto_input" name="foto_profil" class="hidden" accept="image/*" onchange="previewFile()">
                    </div>
                </div>

                <button type="submit" 
                    class="mx-auto block w-max px-12 py-3 mt-10
                    text-white font-bold rounded-xl 
                    capitalize italic text-sm 
                    transition-all duration-300 ease-out
                    hover:scale-110 active:scale-95"
                    style="transform: translateZ(40px); background: linear-gradient(90deg, #26658C, #54ACBF); box-shadow: 0 10px 20px -5px rgba(84, 172, 191, 0.4);">
                    Gass Join Bro!
                </button>
            </div>
        </form>
    </div>

    <script>
        // // 1. PREVIEW FOTO PROFIL
        function previewFile() {
            const preview = document.getElementById('image-preview');
            const file = document.getElementById('foto_input').files[0];
            const reader = new FileReader();
            reader.onloadend = () => { preview.src = reader.result; }
            if (file) { reader.readAsDataURL(file); }
        }

        // // 2. EFEK 3D TILT
        const card = document.getElementById('3d-card');
        
        document.addEventListener('mousemove', (e) => {
            let xAxis = (window.innerWidth / 2 - e.pageX) / 75; 
            let yAxis = (window.innerHeight / 2 - e.pageY) / 75;
            
            card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
            card.style.boxShadow = `${-xAxis * 2}px ${yAxis * 2}px 40px rgba(84, 172, 191, 0.15)`;
        });
        
        document.addEventListener('mouseleave', () => { 
            card.style.transform = `rotateY(0deg) rotateX(0deg)`; 
            card.style.boxShadow = `0 25px 50px -12px rgba(0, 0, 0, 0.5)`;
        });
    </script>
</body>
</html>