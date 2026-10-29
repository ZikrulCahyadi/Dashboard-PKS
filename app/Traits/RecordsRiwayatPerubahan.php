<?php
namespace App\Traits;
use App\Models\RiwayatPerubahan;
use Illuminate\Support\Facades\Auth;

trait RecordsRiwayatPerubahan
{
    public static function bootRecordsRiwayatPerubahan()
    {
        static::created(function ($model) {
            self::recordRiwayat($model, 'tambah');
        });

        static::updated(function ($model) {
            self::recordRiwayat($model, 'ubah');
        });

        static::deleted(function ($model) {
            self::recordRiwayat($model, 'hapus');
        });
    }

    protected static function recordRiwayat($model, $aksi)
    {
        if (!Auth::check()) return;

        $kunci = [];
        $keyName = $model->getKeyName();
        if (is_array($keyName)) {
            foreach ($keyName as $k) $kunci[$k] = $model->$k;
        } else {
            $kunci[$keyName] = $model->getKey();
        }

        $nilaiLama = null;
        $nilaiBaru = null;

        if ($aksi === 'tambah') {
            $nilaiBaru = $model->getAttributes();
        } elseif ($aksi === 'ubah') {
            $nilaiLama = array_intersect_key($model->getOriginal(), $model->getDirty());
            $nilaiBaru = $model->getDirty();
        } elseif ($aksi === 'hapus') {
            $nilaiLama = $model->getAttributes();
        }

        RiwayatPerubahan::create([
            'user_id' => Auth::id(),
            'tabel' => $model->getTable(),
            'kunci' => $kunci,
            'aksi' => $aksi,
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => $nilaiBaru,
        ]);
    }
}
