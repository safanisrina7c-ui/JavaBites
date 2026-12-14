<?php

namespace Database\Seeders;

use App\Models\Daerah;
use App\Models\Provinsi;
use Illuminate\Database\Seeder;

class JavaProvinceDirectorySeeder extends Seeder
{
    private const REGIONS = [
        'Jawa Timur' => [
            'Kabupaten' => [
                'Bangkalan',
                'Banyuwangi',
                'Blitar',
                'Bojonegoro',
                'Bondowoso',
                'Gresik',
                'Jember',
                'Jombang',
                'Kediri',
                'Lamongan',
                'Lumajang',
                'Madiun',
                'Magetan',
                'Malang',
                'Mojokerto',
                'Nganjuk',
                'Ngawi',
                'Pacitan',
                'Pamekasan',
                'Pasuruan',
                'Ponorogo',
                'Probolinggo',
                'Sampang',
                'Sidoarjo',
                'Situbondo',
                'Sumenep',
                'Trenggalek',
                'Tuban',
                'Tulungagung',
            ],
            'Kota' => [
                'Batu',
                'Blitar',
                'Kediri',
                'Madiun',
                'Malang',
                'Mojokerto',
                'Pasuruan',
                'Probolinggo',
                'Surabaya',
            ],
        ],
        'Jawa Tengah' => [
            'Kabupaten' => [
                'Banjarnegara',
                'Banyumas',
                'Batang',
                'Blora',
                'Boyolali',
                'Brebes',
                'Cilacap',
                'Demak',
                'Grobogan',
                'Jepara',
                'Karanganyar',
                'Kebumen',
                'Kendal',
                'Klaten',
                'Kudus',
                'Magelang',
                'Pati',
                'Pekalongan',
                'Pemalang',
                'Purbalingga',
                'Purworejo',
                'Rembang',
                'Semarang',
                'Sragen',
                'Sukoharjo',
                'Tegal',
                'Temanggung',
                'Wonogiri',
                'Wonosobo',
            ],
            'Kota' => [
                'Magelang',
                'Pekalongan',
                'Salatiga',
                'Semarang',
                'Surakarta',
                'Tegal',
            ],
        ],
        'Jawa Barat' => [
            'Kabupaten' => [
                'Bandung',
                'Bandung Barat',
                'Bekasi',
                'Bogor',
                'Ciamis',
                'Cianjur',
                'Cirebon',
                'Garut',
                'Indramayu',
                'Karawang',
                'Kuningan',
                'Majalengka',
                'Pangandaran',
                'Purwakarta',
                'Subang',
                'Sukabumi',
                'Sumedang',
                'Tasikmalaya',
            ],
            'Kota' => [
                'Bandung',
                'Banjar',
                'Bekasi',
                'Bogor',
                'Cimahi',
                'Cirebon',
                'Depok',
                'Sukabumi',
                'Tasikmalaya',
            ],
        ],
    ];

    public function run(): void
    {
        foreach (self::REGIONS as $provinceName => $regionTypes) {
            $province = Provinsi::query()->firstOrCreate([
                'nama_provinsi' => $provinceName,
            ]);

            foreach ($regionTypes as $regionType => $regionNames) {
                foreach ($regionNames as $regionName) {
                    $regionAttributes = [
                        'id_provinsi' => $province->id_provinsi,
                        'nama_daerah' => $regionName,
                    ];
                    $region = Daerah::query()
                        ->where($regionAttributes)
                        ->where('jenis_daerah', $regionType)
                        ->first()
                        ?? Daerah::query()
                            ->where($regionAttributes)
                            ->whereNull('jenis_daerah')
                            ->first();

                    if ($region) {
                        $region->update(['jenis_daerah' => $regionType]);
                    } else {
                        Daerah::query()->create($regionAttributes + [
                            'jenis_daerah' => $regionType,
                        ]);
                    }
                }
            }
        }
    }
}
