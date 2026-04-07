<?php

namespace App\Traits;

use App\Models\Kas;
use App\Models\Invoice;

trait FinanceHelper
{
    /**
     * Konversi angka numerik menjadi teks Bahasa Indonesia
     */
    public function terbilang($angka)
    {
        $angka = abs((float)$angka);
        $baca = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
        $terbilang = "";

        if ($angka < 12) {
            $terbilang = " " . $baca[(int)$angka];
        } else if ($angka < 20) {
            $terbilang = $this->terbilang($angka - 10) . " Belas";
        } else if ($angka < 100) {
            $terbilang = $this->terbilang(floor($angka / 10)) . " Puluh" . $this->terbilang(fmod($angka, 10));
        } else if ($angka < 200) {
            $terbilang = " Seratus" . $this->terbilang($angka - 100);
        } else if ($angka < 1000) {
            $terbilang = $this->terbilang(floor($angka / 100)) . " Ratus" . $this->terbilang(fmod($angka, 100));
        } else if ($angka < 2000) {
            $terbilang = " Seribu" . $this->terbilang($angka - 1000);
        } else if ($angka < 1000000) {
            $terbilang = $this->terbilang(floor($angka / 1000)) . " Ribu" . $this->terbilang(fmod($angka, 1000));
        } else if ($angka < 1000000000) {
            $terbilang = $this->terbilang(floor($angka / 1000000)) . " Juta" . $this->terbilang(fmod($angka, 1000000));
        } else if ($angka < 1000000000000) {
            $terbilang = $this->terbilang(floor($angka / 1000000000)) . " Milyar" . $this->terbilang(fmod($angka, 1000000000));
        }

        return $terbilang;
    }

    /**
     * Update secara sinkron status pelunasan seluruh Invoice pada Proyek Tertentu
     * Memusatkan algoritma kalkulabilitas agar tidak ambigu di antara Kas dan Invoice
     */
    public function syncInvoiceStatus($proyekId)
    {
        // 1. Ambil total kas masuk (uang diterima) untuk proyek ini
        $totalKasMasuk = Kas::where('jenis', 'masuk')
                            ->where('proyek_id', $proyekId)
                            ->sum('nominal');
        $sisaKas = $totalKasMasuk;

        // 2. Ambil semua tagihan invoice milik proyek ini sesuai urutan terbit paling awal
        $invoices = Invoice::where('proyek_id', $proyekId)
                            ->orderBy('tanggal_invoice', 'asc')
                            ->get();

        foreach($invoices as $invoice) {
            if ($sisaKas >= $invoice->total_harga) {
                // Sisa uang cukup untuk melunasi total harga invoice ini secara penuh
                if ($invoice->status != 'lunas') {
                    $invoice->update(['status' => 'lunas']);
                }
                $sisaKas -= $invoice->total_harga; // Sisihkan saldo untuk invoice berikutnya
            } else {
                if ($sisaKas > 0) {
                    // Masih ada sisa uang, tetapi tidak menutupi harga penuh invoice ini (Cicil)
                    if ($invoice->status != 'sebagian') {
                        $invoice->update(['status' => 'sebagian']);
                    }
                    $sisaKas = 0; // Uang habis digunakan 
                } else {
                    // Kas sudah kering, lepaskan lunas dan kembalikan ke awal
                    if ($invoice->status != 'ditagihkan') {
                        $invoice->update(['status' => 'ditagihkan']);
                    }
                }
            }
        }
    }
}
