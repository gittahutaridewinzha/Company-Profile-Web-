<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class ProvinsiKotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data = [
            'Aceh' => ['Banda Aceh', 'Lhokseumawe', 'Langsa', 'Sabang', 'Subulussalam'],
            'Sumatera Utara' => ['Medan', 'Binjai', 'Pematangsiantar', 'Sibolga', 'Tebing Tinggi'],
            'Sumatera Barat' => ['Padang', 'Bukittinggi', 'Payakumbuh', 'Padang Panjang', 'Solok'],
            'Riau' => ['Pekanbaru', 'Dumai'],
            'Jawa Barat' => ['Bandung', 'Bekasi', 'Bogor', 'Depok', 'Cimahi', 'Cirebon', 'Sukabumi', 'Tasikmalaya'],
            'DKI Jakarta' => ['Jakarta Selatan', 'Jakarta Timur', 'Jakarta Barat', 'Jakarta Utara', 'Jakarta Pusat'],
            'Jawa Tengah' => ['Semarang', 'Surakarta', 'Magelang', 'Salatiga', 'Tegal', 'Pekalongan'],
            'DI Yogyakarta' => ['Yogyakarta'],
            'Jawa Timur' => ['Surabaya', 'Malang', 'Kediri', 'Madiun', 'Blitar', 'Pasuruan', 'Probolinggo'],
            'Bali' => ['Denpasar'],
            // Tambahkan provinsi dan kota lain sesuai kebutuhan...
        ];

        foreach ($data as $namaProvinsi => $kotaList) {
            $provinsiId = DB::table('provinsi')->insertGetId([
                'nama_provinsi' => $namaProvinsi,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($kotaList as $namaKota) {
                DB::table('kota')->insert([
                    'nama_kota' => $namaKota,
                    'provinsi_id' => $provinsiId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
