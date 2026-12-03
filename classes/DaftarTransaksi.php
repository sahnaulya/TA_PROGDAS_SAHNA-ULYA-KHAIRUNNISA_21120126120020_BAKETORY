<?php
abstract class DaftarTransaksi
{
    public $isi = [];                                        

    public function __construct($dataAwal = [])              
    {
        $this->isi = $dataAwal;        
    }
    public function tambah($nama, $jumlah)                  
    {
        $this->isi[] = [                                     
            'nama'   => $nama,                    
            'jumlah' => $jumlah,                      
        ];
    }

    public function kosong()                      
    {
        return empty($this->isi);                           
    }
    abstract public function ambil();               
}
