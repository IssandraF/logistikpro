<?php

namespace App\Observers;

use App\Models\Trip;
use App\Models\Hutang;

class TripObserver
{
    /**
     * Before Trip Created
     */
    public function creating(Trip $trip): void
    {
        // total harga trip berdasarkan volume
        $trip->total_harga = $trip->volume * $trip->harga_trip;
    }

    /**
     * After Trip Created
     */
    public function created(Trip $trip): void
    {
        $this->updateHutang($trip);

        if ($trip->invoice_id) {
            $this->updateInvoice($trip);
        }
    }

    /**
     * Before Trip Updated
     */
    public function updating(Trip $trip): void
    {
        // total harga trip berdasarkan volume
        $trip->total_harga = $trip->volume * $trip->harga_trip;
    }

    /**
     * After Trip Updated
     */
    public function updated(Trip $trip): void
    {
        $this->updateHutang($trip);

        if ($trip->invoice_id) {
            $this->updateInvoice($trip);
        }
    }

    /**
     * After Trip Deleted
     */
    public function deleted(Trip $trip): void
    {
        $this->updateHutang($trip);

        if ($trip->invoice_id) {
            $this->updateInvoice($trip);
        }
    }

    /**
     * Update Hutang Kuari (berdasarkan jumlah trip)
     */
    protected function updateHutang(Trip $trip): void
    {
        $hutang = Hutang::firstOrCreate(
            ['lokasi_kuari_id' => $trip->lokasi_kuari_id],
            [
                'total_hutang' => 0,
                'total_pembayaran' => 0,
                'sisa_hutang' => 0
            ]
        );

        // hutang dihitung dari jumlah trip
        $totalMaterial = Trip::where('lokasi_kuari_id', $trip->lokasi_kuari_id)
            ->sum('harga_material');

        $hutang->total_hutang = $totalMaterial;

        $hutang->sisa_hutang = $hutang->total_hutang - $hutang->total_pembayaran;

        $hutang->save();
    }

    /**
     * Update Total Invoice
     */
    protected function updateInvoice(Trip $trip): void
    {
        $invoice = $trip->invoice;

        if (!$invoice) {
            return;
        }

        $totalVolume = $invoice->trips()->sum('volume');
        $totalHarga = $invoice->trips()->sum('total_harga');

        $invoice->update([
            'total_kubikasi' => $totalVolume,
            'total_harga' => $totalHarga
        ]);
    }
}