<?php
require_once __DIR__ . '/classes/DaftarTransaksi.php';
require_once __DIR__ . '/classes/AntreanProduksi.php';
require_once __DIR__ . '/classes/RiwayatPenjualan.php';
require_once __DIR__ . '/classes/Persediaan.php';
require_once __DIR__ . '/fungsi.php';

$halaman      = $halaman      ?? 'dasbor';
$pesan        = $pesan        ?? '';
$gagal        = $gagal        ?? false;
$stok         = $stok         ?? new Persediaan();
$antrean      = $antrean      ?? new AntreanProduksi();
$penjualan    = $penjualan    ?? new RiwayatPenjualan();
$resep        = $resep        ?? require __DIR__ . '/resep.php';
$totalProduk  = $totalProduk  ?? 0;
$totalTerjual = $totalTerjual ?? 0;
$bahanMax     = $bahanMax     ?? 1;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Baketory · Bakery Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="wadah baris">
        <a class="merek" href="?hal=dasbor">Baketory</a>
        <nav>
          
            <a href="?hal=dasbor" class="<?= $halaman === 'dasbor' ? 'aktif' : '' ?>">Dasbor</a>
            <a href="?hal=resep"  class="<?= $halaman === 'resep'  ? 'aktif' : '' ?>">Resep</a>
        </nav>
        <div class="baris">
           
            <form method="post">
                <input type="hidden" name="aksi" value="reset">
                <button type="submit" class="sekunder">Reset</button>
            </form>
        </div>
    </div>
</header>

<main class="wadah">


    <?php if ($pesan !== ''): ?>
       
        <p class="pesan <?= $gagal ? 'gagal' : '' ?>"><?= teks($pesan) ?></p>
    <?php endif; ?>

  
    <?php if ($halaman === 'dasbor'): ?>

        <section class="grid-4">
            <div class="kartu stat"><span>Bahan Baku</span><strong><?= count($stok->bahan) ?></strong></div>
            <div class="kartu stat"><span>Roti Siap Jual</span><strong><?= $totalProduk ?></strong></div>
            <div class="kartu stat"><span>Antrean Produksi</span><strong><?= count($antrean->isi) ?></strong></div>
            <div class="kartu stat sorot"><span>Roti Terjual</span><strong><?= $totalTerjual ?></strong></div>
        </section>

       
        <section class="grid-2">
            <div class="kartu">
                <h2>Stok Bahan Baku</h2>
                <?php foreach ($stok->bahan as $nama => $gram):  ?>
                    <?php $status = statusBahan($gram); ?>
                    <div class="bahan">
                        <div class="baris">
                            <strong><?= teks($nama) ?></strong>
                            <span>
       
                                <small class="badge <?= teks($status['kelas']) ?>"><?= teks($status['teks']) ?></small>
                                <?= number_format($gram, 0, ',', '.') ?> g
                            </span>
                        </div>
                       
                        <div class="bar"><div style="width: <?= round($gram / $bahanMax * 100) ?>%"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="kartu">
                <h2>Produk Siap Jual</h2>
                <table>
                    <tr><th>Nama Roti</th><th>Stok</th></tr>
                    <?php foreach ($stok->produk as $nama => $jumlah):  ?>
                        <tr>
                            <td><?= teks($nama) ?></td>
                            <td><strong><?= teks($jumlah) ?></strong> buah</td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </section>

       
        <section class="grid-3">
            <?php
            tampilForm('1. Bahan Masuk',    'Tambah stok bahan dapur.',      'masuk', 'Bahan', $stok->bahan,  'gram', 'Tambah Bahan');
            tampilForm('2. Antre Produksi', 'Masukkan ke antrean produksi.', 'antre', 'Roti',  $stok->produk, 'buah', 'Masuk Antrean');
            tampilForm('3. Jual Roti',      'Catat penjualan roti.',         'jual',  'Roti',  $stok->produk, 'buah', 'Jual Roti');
            ?>
        </section>


        <section class="grid-2">


            <form method="post" class="kartu queue">
                <h2>Antrean Produksi</h2>
                <p class="subteks">Pesanan pertama masuk diproses lebih dulu.</p>

               
                <?php if (!$antrean->kosong()):  ?>
                    <ol>

                        <?php foreach ($antrean->isi as $i => $item): ?>
                            <li>
                                <?= teks($item['nama']) ?> · <strong><?= teks($item['jumlah']) ?> buah</strong>

                                <?= $i === 0 ? '<small class="badge badge-hijau">Depan</small>' : '' ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <input type="hidden" name="aksi" value="proses">
                    <button type="submit">Proses Antrean Pertama</button>
                <?php else: ?>
                    <p class="subteks">Belum ada pesanan di antrean.</p>
                <?php endif; ?>
            </form>

            
            <form method="post" class="kartu stack">
                <h2>Riwayat Penjualan</h2>
                <p class="subteks">Penjualan terakhir berada di paling atas.</p>

             
                <?php if (!$penjualan->kosong()): ?>
                    <ol>
                       
                        <?php foreach (array_reverse($penjualan->isi) as $i => $item): ?>
                            <li>
                                <?= teks($item['nama']) ?> · <strong><?= teks($item['jumlah']) ?> buah</strong>
                           
                                <?= $i === 0 ? '<small class="badge badge-kuning">Terbaru</small>' : '' ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <input type="hidden" name="aksi" value="batal">
                  
                    <button type="submit">Batalkan Penjualan Terakhir</button>
                <?php else: ?>
                  
                    <p class="subteks">Belum ada penjualan tercatat.</p>
                <?php endif; ?>
            </form>

        </section>

    <?php else: ?>

    
       
        <section class="grid-3">
            <?php foreach ($resep as $namaRoti => $takaran): /* MODUL 3 - Perulangan luar */ ?>
                <div class="kartu">
                    <h2><?= teks($namaRoti) ?></h2>
                    <p class="subteks">Takaran per 1 buah roti</p>
                    <table>
                        <tr><th>Bahan</th><th>Berat</th></tr>
                        <?php foreach ($takaran as $namaBahan => $gram): /* MODUL 3 - Perulangan dalam */ ?>
                            <tr><td><?= teks($namaBahan) ?></td><td><?= teks($gram) ?> g</td></tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endforeach; ?>
        </section>

    <?php endif; ?>
</main>

<footer class="wadah baris">
    <strong>Baketory</strong>
    <span>Tugas Akhir Praktikum Pemrograman Dasar</span>
</footer>

</body>
</html>
