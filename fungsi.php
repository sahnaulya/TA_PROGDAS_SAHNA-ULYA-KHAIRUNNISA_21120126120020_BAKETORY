<?php

function teks($nilai)                                         
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

function hitungTotal($daftar, $kolom = null)                  
{
    $total = 0;                                   
    foreach ($daftar as $item) {                              
        $total += ($kolom === null) ? $item : $item[$kolom];  
    }
    return $total;                                
}


function statusBahan($gram)                                 
{
    if ($gram < 500) {                                       
        return ['teks' => 'Menipis', 'kelas' => 'badge-merah'];  
    } elseif ($gram < 1000) {                                
        return ['teks' => 'Cukup',   'kelas' => 'badge-kuning'];
    } else {                                               
        return ['teks' => 'Aman',    'kelas' => 'badge-hijau'];
    }
}

function tampilForm($judul, $keterangan, $aksi, $labelItem, $pilihan, $satuan, $teksTombol)  
{
    ?>
    <form method="post" class="kartu">
        <h3><?= teks($judul) ?></h3>                       
        <p class="subteks"><?= teks($keterangan) ?></p>
        <input type="hidden" name="aksi" value="<?= teks($aksi) ?>">

        <label>
            <?= teks($labelItem) ?>
            <select name="nama">
                <?php foreach (array_keys($pilihan) as $nama): ?>  
                    <option value="<?= teks($nama) ?>"><?= teks($nama) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Jumlah (<?= teks($satuan) ?>)
            <input type="number" name="jumlah" min="1" max="100000" value="1" required>
        </label>

        <button type="submit"><?= teks($teksTombol) ?></button>
    </form>
    <?php
}  