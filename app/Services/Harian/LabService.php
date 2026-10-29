<?php
namespace App\Services\Harian;

use App\Models\LabHarian;
use Illuminate\Support\Facades\DB;

class LabService
{
    public static function getHarian($tanggal)
    {
        $lab = LabHarian::where('tanggal', $tanggal)->first();
        if (!$lab) return null;
        
        // Standard losses factors (mocked or loaded from DB if available)
        // Hardcoded for now based on prompt standard
        $factors = [
            'ol_jjk' => 0.148, 'ol_cyclone_fibre' => 0.071, 'ol_nut_basah' => 0.06, 'ol_final_effluent' => 0.62,
            'kl_cyclone_fibre' => 0.05, 'kl_ltds_1' => 0.007, 'kl_ltds_2' => 0.007, 'kl_claybath' => 0.04
        ];
        // TODO: Actually fetch these from standar_tahunan or master data

        $oil_jjk = ($lab->ols_jjk ?? 0) * ($factors['ol_jjk'] ?? 1);
        $oil_cyclone = ($lab->ols_cyclone_fibre ?? 0) * ($factors['ol_cyclone_fibre'] ?? 1);
        $oil_nut = ($lab->ols_nut_basah ?? 0) * ($factors['ol_nut_basah'] ?? 1);
        $oil_effluent = ($lab->ols_final_effluent ?? 0) * ($factors['ol_final_effluent'] ?? 1);
        $oil_total = $oil_jjk + $oil_cyclone + $oil_nut + $oil_effluent + ($lab->ol_berondolan_tbs ?? 0) + ($lab->ol_usb_tbs ?? 0) + ($lab->ol_solid_decanter_tbs ?? 0);

        $ker_cyclone = ($lab->kls_cyclone_fibre ?? 0) * ($factors['kl_cyclone_fibre'] ?? 1);
        $ker_ltds1 = ($lab->kls_ltds_1 ?? 0) * ($factors['kl_ltds_1'] ?? 1);
        $ker_ltds2 = ($lab->kls_ltds_2 ?? 0) * ($factors['kl_ltds_2'] ?? 1);
        $ker_claybath = ($lab->kls_claybath ?? 0) * ($factors['kl_claybath'] ?? 1);
        $ker_total = $ker_cyclone + $ker_ltds1 + $ker_ltds2 + $ker_claybath + ($lab->kls_berondolan ?? 0);

        return [
            'oil_jjk' => $oil_jjk,
            'oil_cyclone' => $oil_cyclone,
            'oil_nut' => $oil_nut,
            'oil_effluent' => $oil_effluent,
            'oil_jumlah' => $oil_total,
            
            'ker_cyclone' => $ker_cyclone,
            'ker_ltds1' => $ker_ltds1,
            'ker_ltds2' => $ker_ltds2,
            'ker_claybath' => $ker_claybath,
            'ker_jumlah' => $ker_total,
            
            'cpo_ffa' => $lab->cpo_ffa,
            'kalsium' => $lab->kalsium_kg,
        ];
    }
}
