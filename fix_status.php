<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$proyeks = App\Models\Proyek::all();
foreach($proyeks as $p) {
    $totalKasMasuk = \App\Models\Kas::where('jenis', 'masuk')->where('proyek_id', $p->id)->sum('nominal');
    $sisaKas = $totalKasMasuk;
    $invoices = \App\Models\Invoice::where('proyek_id', $p->id)->orderBy('tanggal_invoice', 'asc')->get();
    foreach($invoices as $invoice) {
        if ($sisaKas >= $invoice->total_harga) {
            $invoice->update(['status' => 'lunas']);
            $sisaKas -= $invoice->total_harga;
        } else {
            if ($sisaKas > 0) {
                $invoice->update(['status' => 'sebagian']);
                $sisaKas = 0;
            } else {
                $invoice->update(['status' => 'ditagihkan']);
            }
        }
    }
}
echo "Status updated successfully.\n";
