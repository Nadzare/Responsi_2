<?php
class Jadwal {
    public $praktikum;
    public $waktu;
    
    public function __construct($praktikum, $waktu) {
        $this->praktikum = $praktikum;
        $this->waktu = $waktu;
    }
}

class Genetika {
    private $populasi;
    private $praktikum;
    private $slotWaktu;

    public function __construct($praktikum, $slotWaktu) {
        $this->praktikum = $praktikum;
        $this->slotWaktu = $slotWaktu;
        $this->populasi = [];
    }

    // Membuat populasi awal secara acak
    public function buatPopulasiAwal($jumlah) {
        for ($i = 0; $i < $jumlah; $i++) {
            $jadwal = [];
            foreach ($this->praktikum as $p) {
                $waktu = $this->slotWaktu[array_rand($this->slotWaktu)];
                $jadwal[] = new Jadwal($p, $waktu);
            }
            $this->populasi[] = $jadwal;
        }
    }

    // Menghitung fitness: Menghitung jumlah bentrokan jadwal
    private function hitungFitness($jadwal) {
        $bentrokan = 0;
        $jadwalWaktu = [];
        
        foreach ($jadwal as $item) {
            if (isset($jadwalWaktu[$item->waktu])) {
                $bentrokan++; // Tambahkan bentrokan jika waktu sudah dipakai
            } else {
                $jadwalWaktu[$item->waktu] = true;
            }
        }
        
        return 1 / (1 + $bentrokan); // Semakin sedikit bentrokan, semakin tinggi fitness
    }

    // Seleksi: Memilih individu terbaik
    private function seleksi() {
        usort($this->populasi, function($a, $b) {
            return $this->hitungFitness($b) <=> $this->hitungFitness($a);
        });
    }

    // Crossover: Menggabungkan dua jadwal
    private function crossover($induk1, $induk2) {
        $titik = rand(0, count($induk1) - 1);
        $anak = array_merge(array_slice($induk1, 0, $titik), array_slice($induk2, $titik));
        return $anak;
    }

    // Mutasi: Mengubah salah satu waktu secara acak
    private function mutasi($individu) {
        $index = array_rand($individu);
        $individu[$index]->waktu = $this->slotWaktu[array_rand($this->slotWaktu)];
        return $individu;
    }

    // Evolusi: Menghasilkan generasi baru
    public function evolusi($generasi) {
        for ($i = 0; $i < $generasi; $i++) {
            $this->seleksi();
            $generasiBaru = [];
            $jumlah = count($this->populasi);
            
            // Proses crossover dan mutasi untuk menghasilkan generasi baru
            for ($j = 0; $j < $jumlah / 2; $j++) {
                $induk1 = $this->populasi[$j];
                $induk2 = $this->populasi[$jumlah - $j - 1];
                $anak = $this->crossover($induk1, $induk2);
                $generasiBaru[] = $this->mutasi($anak);
            }
            
            $this->populasi = $generasiBaru;
        }
        
        $this->seleksi();
        return $this->populasi[0];
    }
}

// Data praktikum dan slot waktu
$praktikum = ["Praktikum A", "Praktikum B", "Praktikum C", "Praktikum D"];
$slotWaktu = ["Senin Pagi", "Senin Siang", "Selasa Pagi", "Selasa Siang", "Rabu Pagi", "Rabu Siang"];

// Inisialisasi dan evolusi
$genetika = new Genetika($praktikum, $slotWaktu);
$genetika->buatPopulasiAwal(10);
$hasil = $genetika->evolusi(50);

// Menampilkan hasil jadwal
foreach ($hasil as $jadwal) {
    echo $jadwal->praktikum . " - " . $jadwal->waktu . "<br>";
}
?>