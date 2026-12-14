<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelengkapJawaBaratSeeder extends Seeder
{
    public function run(): void
    {
        $restoran = [
            [
                'id_daerah' => 76,
                'nama_restoran' => 'Kampung Kecil Cikarang',
                'alamat_lengkap' => 'Jl. Raya Cikarang-Sukatani, Jl. Kp. Kandang No. 190, Sukaraya, Karangbahagia, Kabupaten Bekasi, Jawa Barat 17530',
                'kecamatan' => 'Karangbahagia',
                'no_telepon' => '08111770793',
            ],
            [
                'id_daerah' => 82,
                'nama_restoran' => 'Mie Gacoan Indramayu',
                'alamat_lengkap' => 'Jl. DI Panjaitan No. 63, Karanganyar, Kecamatan Indramayu, Kabupaten Indramayu, Jawa Barat 45213',
                'kecamatan' => 'Indramayu',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 86,
                'nama_restoran' => 'RM Karya Bahari Pangandaran',
                'alamat_lengkap' => 'Jl. Pasar Ikan, Pangandaran, Kecamatan Pangandaran, Kabupaten Pangandaran, Jawa Barat 46396',
                'kecamatan' => 'Pangandaran',
                'no_telepon' => '0265639780',
            ],
            [
                'id_daerah' => 88,
                'nama_restoran' => 'Waroeng Sambal Bakar Subang',
                'alamat_lengkap' => 'Jl. Otto Iskandardinata No. 48, Karanganyar, Kecamatan Subang, Kabupaten Subang, Jawa Barat 41211',
                'kecamatan' => 'Subang',
                'no_telepon' => '081398897488',
            ],
            [
                'id_daerah' => 89,
                'nama_restoran' => 'Kampoeng Ikan Resto Sukabumi',
                'alamat_lengkap' => 'Jl. Baru Sukaraja No. 21, Pasirhalang, Kecamatan Sukaraja, Kabupaten Sukabumi, Jawa Barat 43166',
                'kecamatan' => 'Sukaraja',
                'no_telepon' => '02666229469',
            ],
            [
                'id_daerah' => 91,
                'nama_restoran' => 'Rumah Makan Cagar Sunda',
                'alamat_lengkap' => 'Jl. Raya Singaparna No. 284, Kecamatan Singaparna, Kabupaten Tasikmalaya, Jawa Barat',
                'kecamatan' => 'Singaparna',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 93,
                'nama_restoran' => 'Dapoer Cemal Cemil Jiemas',
                'alamat_lengkap' => 'Jl. Dr. Sudarsono No. 39, Mekarsari, Cimenyan I, Kota Banjar, Jawa Barat 46321',
                'kecamatan' => 'Banjar',
                'no_telepon' => '087725115758',
            ],
            [
                'id_daerah' => 95,
                'nama_restoran' => 'Gurih 7 Bogor',
                'alamat_lengkap' => 'Jl. Raya Pajajaran No. 102, Bantarjati, Kecamatan Bogor Utara, Kota Bogor, Jawa Barat 16153',
                'kecamatan' => 'Bogor Utara',
                'no_telepon' => '02518317889',
            ],
            [
                'id_daerah' => 96,
                'nama_restoran' => 'Dadar Beredar Cimahi',
                'alamat_lengkap' => 'Jl. Jend. H. Amir Machmud No. 401, Cigugur Tengah, Kecamatan Cimahi Tengah, Kota Cimahi, Jawa Barat 40522',
                'kecamatan' => 'Cimahi Tengah',
                'no_telepon' => '085143009939',
            ],
            [
                'id_daerah' => 99,
                'nama_restoran' => 'Wizzmie Toserba Selamat Sukabumi',
                'alamat_lengkap' => 'Jl. R. E. Martadinata No. 67-515, Kebonjati, Kecamatan Cikole, Kota Sukabumi, Jawa Barat 43113',
                'kecamatan' => 'Cikole',
                'no_telepon' => null,
            ],
        ];

        foreach ($restoran as $data) {
            $id = $data['id_daerah'];
            unset($data['id_daerah']);

            DB::table('restoran')->updateOrInsert(
                ['id_daerah' => $id],
                $data
            );
        }

        $umkm = [
            [
                'id_daerah' => 74,
                'nama_umkm' => 'Orchidea Dessert',
                'alamat_lengkap' => 'Akinata 21C, Ciparay Hilir, Cangkuang Kulon, Kecamatan Dayeuhkolot, Kabupaten Bandung, Jawa Barat 40239',
                'kecamatan' => 'Dayeuhkolot',
                'no_telepon' => '082216902617',
            ],
            [
                'id_daerah' => 75,
                'nama_umkm' => 'Bolesca Foodindo',
                'alamat_lengkap' => 'Jl. Kolonel Masturi No. 14, Kabupaten Bandung Barat, Jawa Barat',
                'kecamatan' => null,
                'no_telepon' => '0222789958',
            ],
            [
                'id_daerah' => 76,
                'nama_umkm' => 'Dapur Kak May',
                'alamat_lengkap' => 'Jl. Citarum No. 154, Simpangan, Kecamatan Cikarang Utara, Kabupaten Bekasi, Jawa Barat 17530',
                'kecamatan' => 'Cikarang Utara',
                'no_telepon' => '085883738681',
            ],
            [
                'id_daerah' => 78,
                'nama_umkm' => 'Sentra Oleh-Oleh Cikoneng',
                'alamat_lengkap' => 'Jalan Nasional Cikoneng, Kecamatan Cikoneng, Kabupaten Ciamis, Jawa Barat',
                'kecamatan' => 'Cikoneng',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 79,
                'nama_umkm' => 'Tauco Cap Meong',
                'alamat_lengkap' => 'Jl. HOS Cokro Aminoto No. 160, Solokpandan, Kecamatan Cianjur, Kabupaten Cianjur, Jawa Barat',
                'kecamatan' => 'Cianjur',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 80,
                'nama_umkm' => 'Empal Gentong AMARTA',
                'alamat_lengkap' => 'Jl. Raya Kedawung No. 37, Battembat, Kecamatan Tengah Tani, Kabupaten Cirebon, Jawa Barat 45174',
                'kecamatan' => 'Tengah Tani',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 82,
                'nama_umkm' => 'Khay Family',
                'alamat_lengkap' => 'Blok Jamban Selatan, Desa Kertamulya, RT 05/RW 02, Kecamatan Bongas, Kabupaten Indramayu, Jawa Barat',
                'kecamatan' => 'Bongas',
                'no_telepon' => '6285794385748',
            ],
            [
                'id_daerah' => 84,
                'nama_umkm' => 'Pusat Oleh-Oleh Bu Sepuh',
                'alamat_lengkap' => 'Jl. Raya Bojong No. 144-146, Cilimus, Kabupaten Kuningan, Jawa Barat',
                'kecamatan' => 'Cilimus',
                'no_telepon' => '0232614228',
            ],
            [
                'id_daerah' => 85,
                'nama_umkm' => 'Pusat Oleh-Oleh Khas Bunderan Munjul',
                'alamat_lengkap' => 'Kawasan Bunderan Bola Dunia Munjul, Kabupaten Majalengka, Jawa Barat',
                'kecamatan' => 'Munjul',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 86,
                'nama_umkm' => 'Usaha Makanan Ringan Ade Tolib',
                'alamat_lengkap' => 'Dusun Sindangpari, RT 03/RW 06, Desa Banjarharja, Kecamatan Kalipucang, Kabupaten Pangandaran, Jawa Barat',
                'kecamatan' => 'Kalipucang',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 87,
                'nama_umkm' => 'Sasate',
                'alamat_lengkap' => 'Kampung Panday, RT 02/RW 01, Desa Sawah Kulon, Kecamatan Pasawahan, Kabupaten Purwakarta, Jawa Barat',
                'kecamatan' => 'Pasawahan',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 88,
                'nama_umkm' => 'Ubi Bakar Cilembu',
                'alamat_lengkap' => 'Assyifa Green Garden Blok A4 No. 3, Desa Tambakmekar, Kecamatan Jalancagak, Kabupaten Subang, Jawa Barat',
                'kecamatan' => 'Jalancagak',
                'no_telepon' => '083838074477',
            ],
            [
                'id_daerah' => 89,
                'nama_umkm' => 'Kedai Reumbay',
                'alamat_lengkap' => 'Jalan Raya Cibodas, Desa Cisarua, RT 02/RW 09, Kecamatan Nagrak, Kabupaten Sukabumi, Jawa Barat',
                'kecamatan' => 'Nagrak',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 90,
                'nama_umkm' => 'Opak Nia',
                'alamat_lengkap' => 'Jalan Raya Conggeang, Desa Conggeang Wetan, Kabupaten Sumedang, Jawa Barat',
                'kecamatan' => 'Conggeang',
                'no_telepon' => '08159048271',
            ],
            [
                'id_daerah' => 91,
                'nama_umkm' => 'Supernova Inti Synergy',
                'alamat_lengkap' => 'Linggajati, Kecamatan Sukaratu, Kabupaten Tasikmalaya, Jawa Barat',
                'kecamatan' => 'Sukaratu',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 92,
                'nama_umkm' => 'Dimsum Inmons',
                'alamat_lengkap' => 'Gang Sartika No. 38, Jalan Asep Berlian, Cicadas, Kota Bandung, Jawa Barat',
                'kecamatan' => 'Cicadas',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 93,
                'nama_umkm' => 'Reginda Jamur Crispy',
                'alamat_lengkap' => 'Jalan Mandjalikin, Dusun Sukanegara, RT 02/RW 01, Desa Waringinsari, Kecamatan Langensari, Kota Banjar, Jawa Barat',
                'kecamatan' => 'Langensari',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 95,
                'nama_umkm' => 'Ummi Foodcourt Bogor',
                'alamat_lengkap' => 'Jl. Artzimar III No. 15, RT 02/RW 09, Tegal Gundil, Kecamatan Bogor Utara, Kota Bogor, Jawa Barat 16152',
                'kecamatan' => 'Bogor Utara',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 96,
                'nama_umkm' => 'Cimol Bojot AA',
                'alamat_lengkap' => 'Jl. Unjani, Cibeber, Kecamatan Cimahi Selatan, Kota Cimahi, Jawa Barat 40531',
                'kecamatan' => 'Cimahi Selatan',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 97,
                'nama_umkm' => 'Oleh Oleh Cirebon Rengginang Kidal',
                'alamat_lengkap' => 'Jl. Kapten Samadikun, Gang Samadikun I, Kesenden, Kecamatan Kejaksan, Kota Cirebon, Jawa Barat 45121',
                'kecamatan' => 'Kejaksan',
                'no_telepon' => null,
            ],
            [
                'id_daerah' => 98,
                'nama_umkm' => 'Dapur Ellasarah',
                'alamat_lengkap' => 'Jl. Kampung Tipar Tengah No. 80, RT 01/RW 10, Kota Depok, Jawa Barat',
                'kecamatan' => null,
                'no_telepon' => null,
            ],
        ];

        foreach ($umkm as $data) {
            $id = $data['id_daerah'];
            unset($data['id_daerah']);

            DB::table('umkm')->updateOrInsert(
                ['id_daerah' => $id],
                $data
            );
        }
    }
}