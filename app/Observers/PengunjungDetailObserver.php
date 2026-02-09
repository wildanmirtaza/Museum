<?php

namespace App\Observers;

use App\Models\PengunjungDetail;

class PengunjungDetailObserver
{
    /**
     * Handle the PengunjungDetail "created" event.
     */
    public function created(PengunjungDetail $pengunjungDetail): void
    {
        $this->syncPengunjungCategory($pengunjungDetail);
    }

    /**
     * Handle the PengunjungDetail "updated" event.
     */
    public function updated(PengunjungDetail $pengunjungDetail): void
    {
        $this->syncPengunjungCategory($pengunjungDetail);
    }

    /**
     * Handle the PengunjungDetail "deleted" event.
     */
    public function deleted(PengunjungDetail $pengunjungDetail): void
    {
        $this->syncPengunjungCategory($pengunjungDetail);
    }

    /**
     * Sync category count to pengunjung table
     */
    private function syncPengunjungCategory(PengunjungDetail $pengunjungDetail): void
    {
        if ($pengunjungDetail->pengunjung) {
            $kategori = $pengunjungDetail->kategori;
            $total = $pengunjungDetail->pengunjung->details()
                ->where('kategori', $kategori)
                ->sum('jumlah');

            $pengunjungDetail->pengunjung->update([$kategori => $total]);
        }
    }
}
