<?php
//CLASS INDUK
class Tabungan {
    // Property saldo (bersifat private, hanya bisa diakses lewat method)
    private $saldo;

    // Constructor, otomatis dijalankan saat objek dibuat
    public function __construct($saldo_awal = 0) {
        $this->saldo = $saldo_awal; // isi saldo awal
    }

    // Method untuk setor tunai
    public function setor($jumlah) {
        if ($jumlah > 0) { // validasi jumlah setor harus positif
            $this->saldo += $jumlah; // saldo ditambah
            echo "Setor berhasil: Rp$jumlah\n";
        } else {
            echo "Jumlah setor tidak valid!\n";
        }
    }

    // Method untuk tarik tunai
    public function tarik($jumlah) {
        // validasi: jumlah > 0 dan saldo cukup
        if ($jumlah > 0 && $jumlah <= $this->saldo) {
            $this->saldo -= $jumlah; // saldo dikurangi
            echo "Tarik berhasil: Rp$jumlah\n";
        } else {
            echo "Saldo tidak cukup atau jumlah tidak valid!\n";
        }
    }

    // Method untuk menampilkan saldo
    public function lihatSaldo() {
        return $this->saldo;
    }
}

// CLASS ANAK
class Siswa extends Tabungan {
    // Property tambahan khusus siswa, nama
    private $nama;

    // Constructor anak, menerima nama + saldo awal
    public function __construct($nama, $saldo_awal = 0) {
        parent::__construct($saldo_awal); // panggil constructor induk (isi saldo awal)
        $this->nama = $nama; // isi nama siswa
    }

    // Getter untuk mengambil nama siswa
    public function getNama() {
        return $this->nama;
    }
}

// PROGRAM UTAMA
// Membuat daftar siswa (array of object)
$siswaList = [
    new Siswa("Siswa 1", 10000), // saldo awal Rp 10.000
    new Siswa("Siswa 2", 20000), // saldo awal Rp 20.000
    new Siswa("Siswa 3", 30000)  // saldo awal Rp 30.000
];

// Buka file log untuk menyimpan aktivitas tabungan
$file = fopen("riwayat_tabungan.txt", "a");

// Perulangan utama (menu interaktif)
while (true) {
    echo "\n===== PROGRAM TABUNGAN SEKOLAH =====\n";
    
    // Tampilkan daftar siswa dan saldo mereka
    foreach ($siswaList as $index => $siswa) {
        echo ($index+1) . ". " . $siswa->getNama() . " (Saldo: Rp" . $siswa->lihatSaldo() . ")\n";
    }
    echo "0. Keluar\n";
    echo "Pilih siswa: ";
    $pilih = trim(fgets(STDIN)); // input pilihan siswa

    // Jika pilih 0 → keluar dari program
    if ($pilih == 0) {
        echo "Terima kasih, program selesai.\n";
        break;
    }

    // Validasi pilihan siswa
    if (!isset($siswaList[$pilih-1])) {
        echo "Pilihan tidak valid!\n";
        continue;
    }

    // Ambil objek siswa yang dipilih
    $siswaDipilih = $siswaList[$pilih-1];

    // Tampilkan menu untuk siswa tertentu
    echo "\nMenu untuk " . $siswaDipilih->getNama() . ":\n";
    echo "1. Lihat Saldo\n";
    echo "2. Setor Tunai\n";
    echo "3. Tarik Tunai\n";
    echo "Pilih menu: ";
    $menu = trim(fgets(STDIN)); // input pilihan menu

    // Switch untuk eksekusi menu
    switch ($menu) {
        case 1:
            // Tampilkan saldo siswa
            $saldo = $siswaDipilih->lihatSaldo();
            echo "Saldo saat ini: Rp$saldo\n";
            // Catat ke file log
            fwrite($file, $siswaDipilih->getNama()." cek saldo: Rp$saldo\n");
            break;
        case 2:
            // Input jumlah setor
            echo "Masukkan jumlah setor: ";
            $jumlah = trim(fgets(STDIN));
            $siswaDipilih->setor($jumlah);
            // Catat ke file log
            fwrite($file, $siswaDipilih->getNama()." setor Rp$jumlah\n");
            break;
        case 3:
            // Input jumlah tarik
            echo "Masukkan jumlah tarik: ";
            $jumlah = trim(fgets(STDIN));
            $siswaDipilih->tarik($jumlah);
            // Catat ke file log
            fwrite($file, $siswaDipilih->getNama()." tarik Rp$jumlah\n");
            break;
        default:
            echo "Menu tidak valid!\n";
    }
}

// Tutup file log setelah program selesai
fclose($file);
?>
