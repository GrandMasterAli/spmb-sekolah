<?php

namespace App\Observers;

use App\Models\Spmb;

class SpmbObserver
{
    /**
     * Handle the Spmb "created" event.
     */
    public function created(Spmb $spmb): void
    {
        //
    }

    /**
     * Handle the Spmb "updated" event.
     */
    public function updated(Spmb $spmb): void
    {
        // Jika status berubah jadi Diterima dan nominal_bonus masih 0
        if ($spmb->status_pendaftaran === 'Diterima' && $spmb->nominal_bonus == 0) {
            $setting = \App\Models\ReferralSetting::where([
                'tahun_ajaran_id' => $spmb->tahun_ajaran_id,
                'gelombang_id' => $spmb->gelombang_id,
                'jurusan_id' => $spmb->jurusan_id,
                'jalur_pendaftaran_id' => $spmb->jalur_pendaftaran_id,
            ])->first();

            if ($setting) {
                $spmb->updateQuietly([
                    'nominal_bonus' => $setting->nominal_per_siswa
                ]);
            }
        }
    }

    /**
     * Handle the Spmb "deleted" event.
     */
    public function deleted(Spmb $spmb): void
    {
        //
    }

    /**
     * Handle the Spmb "restored" event.
     */
    public function restored(Spmb $spmb): void
    {
        //
    }

    /**
     * Handle the Spmb "force deleted" event.
     */
    public function forceDeleted(Spmb $spmb): void
    {
        //
    }
}
