<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;

class KursiTerfavoriteController extends Controller
{
    // ✅ DITAMBAHKAN: urutan hari dalam satu minggu (dipakai untuk grafik "Hari Paling Ramai")
    private array $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    // ✅ DITAMBAHKAN: menyamakan penulisan gender dari berbagai sumber data
    private function normalisasiGender($nilai): string
    {
        $v = strtolower(trim((string) $nilai));

        if (in_array($v, ['laki-laki', 'laki laki', 'pria', 'l', 'male', 'm'])) return 'Laki-laki';
        if (in_array($v, ['perempuan', 'wanita', 'p', 'female', 'f'])) return 'Perempuan';

        return 'Tidak diketahui';
    }

    // ✅ DIPERBAIKI: posisi kursi mengikuti jumlah baris sebenarnya (denah user hanya baris A-C).
    // Sebelumnya A dan B dianggap "Depan" dan C "Tengah", sehingga tidak ada kursi "Belakang" sama sekali.
    private function posisiKursi(string $huruf, int $jumlahBaris): string
    {
        $indeks = ord(strtoupper($huruf)) - 65;

        if ($jumlahBaris <= 3) {
            return ['Depan', 'Tengah', 'Belakang'][$indeks] ?? 'Belakang';
        }

        if ($indeks < $jumlahBaris / 3) return 'Depan';
        if ($indeks < 2 * $jumlahBaris / 3) return 'Tengah';
        return 'Belakang';
    }

    public function index()
    {
        // 1. Ambil transaksi yang statusnya lunas
        // ✅ DIPERBAIKI: status "paid" (checkout sekarang) ikut dihitung. Sebelumnya hanya success/lunas, jadi semua data kosong.
        $transactions = Transaction::with('user')
            ->where(function ($q) {
                $q->whereIn('status', ['paid', 'success', 'lunas'])
                  ->orWhereNull('status');
            })
            ->get();
        
        $seatStats = []; 
        $hariStats = array_fill_keys($this->urutanHari, 0); // ✅ DIPERBAIKI: semua hari selalu tampil di grafik
        $genderStats = [];
        $bioskopStats = [];

        foreach ($transactions as $trx) {
            // ==========================================
            // LOGIKA KURSI FAVORIT
            // ==========================================
            if (!empty($trx->seats)) {
                $seatsArray = explode(',', $trx->seats);
                foreach ($seatsArray as $seat) {
                    $seat = strtoupper(trim($seat)); // ✅ DIPERBAIKI: huruf besar agar "b3" dan "B3" dianggap sama
                    if ($seat === '') continue; 

                    if (!isset($seatStats[$seat])) {
                        $seatStats[$seat] = ['seat' => $seat, 'qty' => 0];
                    }
                    $seatStats[$seat]['qty'] += 1;
                }
            }

            // ==========================================
            // LOGIKA HARI FAVORIT
            // ==========================================
            // ✅ DIPERBAIKI: memakai hari tayang (schedule_day, contoh "Senin, 12 Oktober").
            // Jika kosong, baru memakai hari saat transaksi dibuat. Tidak lagi bergantung pada locale bahasa Carbon.
            $hari = null;
            if (!empty($trx->schedule_day)) {
                $kata = trim(explode(',', $trx->schedule_day)[0]);
                if (in_array($kata, $this->urutanHari)) {
                    $hari = $kata;
                }
            }
            if ($hari === null) {
                $hari = $this->urutanHari[Carbon::parse($trx->created_at)->dayOfWeekIso - 1];
            }
            $hariStats[$hari]++;

            // ==========================================
            // LOGIKA GENDER
            // ==========================================
            // ✅ DIPERBAIKI: data asli, tidak lagi acak (rand). Sumbernya berurutan:
            // kolom gender di transaksi -> jenis_kelamin di user -> jenis_kelamin di profil user.
            // Jika semuanya kosong, dihitung sebagai "Tidak diketahui".
            $gender = $this->normalisasiGender(
                $trx->gender
                ?? $trx->user?->jenis_kelamin
                ?? $trx->user?->profile?->jenis_kelamin
            );
            $genderStats[$gender] = ($genderStats[$gender] ?? 0) + 1;

            // ==========================================
            // LOGIKA BIOSKOP FAVORIT
            // ==========================================
            // ✅ DIPERBAIKI: memakai kolom cinema_branch (nama kolom yang benar, sebelumnya cinema_name)
            // dan tidak lagi mengisi bioskop secara acak.
            $bioskop = trim((string) $trx->cinema_branch);
            if ($bioskop === '') {
                $bioskop = 'Tidak diketahui';
            }
            $bioskopStats[$bioskop] = ($bioskopStats[$bioskop] ?? 0) + 1;
        }

        // ✅ DITAMBAHKAN: denah kursi (heatmap) agar legenda Tersedia / Terisi / Paling Favorit bermakna.
        // Dihitung sebelum usort karena usort mengubah kunci array.
        $qtyPerKursi = [];
        $hurufMax = 'C';  // denah user: baris A-C
        $kolomMax = 8;    // denah user: kursi 1-8
        foreach ($seatStats as $kode => $s) {
            $qtyPerKursi[$kode] = $s['qty'];
            if (preg_match('/^([A-Z])(\d+)$/', $kode, $m)) {
                if ($m[1] > $hurufMax) $hurufMax = $m[1];
                $kolomMax = max($kolomMax, (int) $m[2]);
            }
        }
        $maxQty = $qtyPerKursi ? max($qtyPerKursi) : 0;

        $petaKursi = [];
        foreach (range('A', $hurufMax) as $huruf) {
            $barisKursi = [];
            for ($i = 1; $i <= $kolomMax; $i++) {
                $kode = $huruf . $i;
                $qty = $qtyPerKursi[$kode] ?? 0;

                if ($qty === 0) {
                    $status = 'tersedia';
                } elseif ($qty === $maxQty) {
                    $status = 'favorit';
                } else {
                    $status = 'terisi';
                }

                $barisKursi[] = [
                    'kode'   => $kode,
                    'qty'    => $qty,
                    'status' => $status,
                    'lorong' => ($i === intdiv($kolomMax, 2)), // jarak lorong di tengah
                ];
            }
            $petaKursi[] = ['huruf' => $huruf, 'seats' => $barisKursi];
        }
        $jumlahBaris = count($petaKursi);

        // Urutkan dan Ambil 5 Kursi Teratas (jika sama, urut berdasarkan kode kursi)
        usort($seatStats, function($a, $b) {
            return [$b['qty'], $a['seat']] <=> [$a['qty'], $b['seat']];
        });
        $topSeats = array_slice($seatStats, 0, 5);
        $dataKursi = [];
        
        foreach ($topSeats as $index => $seat) {
            $posisi = $this->posisiKursi(substr($seat['seat'], 0, 1), $jumlahBaris);
            
            $dataKursi[] = [
                'rank' => '#' . ($index + 1),
                'seat' => $seat['seat'],
                'position' => $posisi,
                'qty' => number_format($seat['qty'], 0, ',', '.'),
                'admin' => 'Sistem Go-TIX'
            ];
        }

        // Urutkan data grafik gender dan bioskop dari yang terbanyak (hari tetap urut Senin-Minggu)
        arsort($genderStats);
        arsort($bioskopStats);

        $dataChart = [
            'hari_labels' => array_keys($hariStats),
            'hari_data' => array_values($hariStats),
            'gender_labels' => array_keys($genderStats),
            'gender_data' => array_values($genderStats),
            'bioskop_labels' => array_keys(array_slice($bioskopStats, 0, 5)),
            'bioskop_data' => array_values(array_slice($bioskopStats, 0, 5)),
        ];

        return view('admin.kursiterfavorite', compact('dataKursi', 'dataChart', 'petaKursi'));
    }
}