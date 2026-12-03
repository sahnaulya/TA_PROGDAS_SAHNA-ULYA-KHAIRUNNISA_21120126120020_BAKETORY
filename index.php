<?php

session_start();  

require_once __DIR__ . '/classes/DaftarTransaksi.php';  
require_once __DIR__ . '/classes/AntreanProduksi.php';   
require_once __DIR__ . '/classes/RiwayatPenjualan.php';  
require_once __DIR__ . '/classes/Persediaan.php';
require_once __DIR__ . '/fungsi.php';
$resep = require __DIR__ . '/resep.php';

if (!isset($_SESSION['dapur'])) {                          
    $stokAwal = new Persediaan();                            
    $_SESSION['dapur'] = [                                   
        'bahan'     => $stokAwal->bahan,    
        'produk'    => $stokAwal->produk,  
        'antrean'   => [],                 
        'penjualan' => [],                 
    ];
}


$stok      = new Persediaan($_SESSION['dapur']['bahan'], $_SESSION['dapur']['produk']);
$antrean   = new AntreanProduksi($_SESSION['dapur']['antrean']);                      
$penjualan = new RiwayatPenjualan($_SESSION['dapur']['penjualan']);                   

$pesan = $_SESSION['pesan'] ?? '';  
$gagal = $_SESSION['gagal'] ?? false; 
unset($_SESSION['pesan'], $_SESSION['gagal']); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {  

    $aksi   = $_POST['aksi'] ?? '';           
    $nama   = $_POST['nama'] ?? '';           
    $jumlah = (int)($_POST['jumlah'] ?? 0);  

    try {
      
        switch ($aksi) {

            case 'masuk':  
                if ($jumlah <= 0) {                               
                    throw new Exception('Jumlah bahan harus lebih dari 0.');
                }
                $stok->tambahBahan($nama, $jumlah);               
                $pesan = "Berhasil menambah $jumlah g $nama.";    
                break;

            case 'antre':  
                if ($jumlah <= 0) {                               
                    throw new Exception('Jumlah produksi harus lebih dari 0.');
                }
                if (!isset($resep[$nama])) {                  
                    throw new Exception('Pilih produk yang tersedia.');
                }
                $antrean->tambah($nama, $jumlah);                
                $pesan = "$nama ($jumlah buah) masuk ke antrean produksi.";
                break;

            case 'proses': 
                if ($antrean->kosong()) {                      
                    throw new Exception('Antrean produksi masih kosong.');
                }
                $pertama = $antrean->isi[0];                     
                $stok->produksi($pertama['nama'], $pertama['jumlah'], $resep); 
                $antrean->ambil();                               
                $pesan = "Produksi {$pertama['nama']} ({$pertama['jumlah']} buah) selesai.";
                break;

            case 'jual':  
                if ($jumlah <= 0) {                              
                    throw new Exception('Jumlah penjualan harus lebih dari 0.');
                }
                $stok->jual($nama, $jumlah);                    
                $penjualan->tambah($nama, $jumlah);            
                $pesan = "Berhasil menjual $jumlah buah $nama.";
                break;

            case 'batal':  
                if ($penjualan->kosong()) {                      
                    throw new Exception('Belum ada penjualan yang bisa dibatalkan.');
                }
                $terakhir = $penjualan->ambil();                 
                $stok->tambahProduk($terakhir['nama'], $terakhir['jumlah']); 
                $pesan = "Penjualan {$terakhir['nama']} ({$terakhir['jumlah']} buah) dibatalkan.";
                break;

            case 'reset': 
                unset($_SESSION['dapur']);                        
                $_SESSION['pesan'] = 'Data berhasil direset ke kondisi awal.';
                $_SESSION['gagal'] = false;
                header('Location: index.php');
                exit;

            default:
                throw new Exception('Aksi tidak dikenali.');
        }


        $_SESSION['dapur'] = [                                 
            'bahan'     => $stok->bahan,       
            'produk'    => $stok->produk,     
            'antrean'   => $antrean->isi,      
            'penjualan' => $penjualan->isi,   
        ];
        $_SESSION['pesan'] = $pesan;           
        $_SESSION['gagal'] = false;          

    } catch (Exception $e) {
        $_SESSION['pesan'] = $e->getMessage(); 
        $_SESSION['gagal'] = true;           
    }


    header('Location: index.php');
    exit;
}

$halaman      = ($_GET['hal'] ?? 'dasbor') === 'resep' ? 'resep' : 'dasbor'; 
$totalProduk  = hitungTotal($stok->produk);          
$totalTerjual = hitungTotal($penjualan->isi, 'jumlah'); 
$bahanMax     = max(1, max($stok->bahan));              

require __DIR__ . '/tampilan.php';
