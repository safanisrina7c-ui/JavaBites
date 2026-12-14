<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlamatJawaBaratSeeder extends Seeder
{
    public function run(): void
    {
        $restoran = [
            74 => ['CFC RSUD Al-Ihsan', 'Jl. Kiastramanggala No. 15, Baleendah, Kabupaten Bandung, Jawa Barat 40375'],
            75 => ['Cibiuk Resto Lembang', 'Jl. Raya Lembang No. 17, Gudangkahuripan, Lembang, Kabupaten Bandung Barat, Jawa Barat'],
            77 => ['Cibiuk Resto Cileungsi', 'Jl. Harvest City Boulevard, Cileungsi, Kabupaten Bogor, Jawa Barat'],
            78 => ['Cibiuk Resto Ciamis', 'Jl. Raya Sindangkasih No. 90, Ciamis, Jawa Barat'],
            79 => ['CFC Pasirhayam', 'Jl. Raya Cibeber No. 18, Sirnagalih, Cilaku, Kabupaten Cianjur, Jawa Barat 43285'],
            80 => ['CFC KM229', 'Jalan Tol Kanci-Pejagan, Jatirenggang, Pabuaran, Kabupaten Cirebon, Jawa Barat'],
            81 => ['Cibiuk Resto Garut', 'Jl. Otista No. 321, Tarogong, Kabupaten Garut, Jawa Barat'],
            83 => ['Cibiuk Resto Karawang', 'Jl. Raya Perumnas No. 1, Wadas, Telukjambe Timur, Kabupaten Karawang, Jawa Barat'],
            84 => ['Cibiuk Resto Kuningan', 'Jl. Raya Kuningan-Cirebon Km. 4, Cibentang, Kramatmulya, Kabupaten Kuningan, Jawa Barat'],
            85 => ['Cibiuk Resto Majalengka', 'Jl. KH. Abdul Halim No. 96, Munjul, Kabupaten Majalengka, Jawa Barat'],
            87 => ['SHSD Sambel Hejo Sambel Dadak Ciganea', 'Jl. Pemuda No. 32, Mekargalih, Jatiluhur, Kabupaten Purwakarta, Jawa Barat 41161'],
            90 => ['Cibiuk Resto Jatinangor', 'Jl. Raya Jatinangor No. 126, Cikeruh, Kabupaten Sumedang, Jawa Barat'],
            92 => ['Cibiuk Resto Bandung', 'Jl. Soekarno Hatta No. 508, Kota Bandung, Jawa Barat'],
            94 => ['Cibiuk Resto Bekasi', 'Jl. Pramuka Raya No. 7, Rawalumbu, Kota Bekasi, Jawa Barat'],
            97 => ['Restoran Sederhana Cirebon', 'Jl. Kartini No. 28, Kejaksan, Kota Cirebon, Jawa Barat 45122'],
            98 => ['Restoran Sederhana Depok', 'Jl. Margonda Raya No. 43, Pondok Cina, Beji, Kota Depok, Jawa Barat 16424'],
            100 => ['Warung Nasi Pawon Ambu', 'Jl. Dewi Sartika No. 16, Empangsari, Tawang, Kota Tasikmalaya, Jawa Barat 46113'],
        ];

        foreach ($restoran as $id => [$nama, $alamat]) {
            DB::table('restoran')->updateOrInsert(
                ['id_daerah' => $id],
                [
                    'nama_restoran' => $nama,
                    'alamat_lengkap' => $alamat,
                    'kecamatan' => null,
                    'kelurahan' => null,
                    'kode_pos' => null,
                    'no_telepon' => null,
                    'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($nama . ' ' . $alamat),
                ]
            );
        }

        $umkm = [
            77 => ['Mie Yamin Pangsit DS', 'Cimandala Permai Blok D No. 5, Kandang Roda, Kabupaten Bogor, Jawa Barat'],
            81 => ['Chocodot', 'Jl. Otista No. 2, Pasawahan, Tarogong Kaler, Kabupaten Garut, Jawa Barat 44151'],
            83 => ['SAYAPKU', 'Jl. Arief Rahman Hakim No. 109, Karawang Kulon, Kabupaten Karawang, Jawa Barat'],
            94 => ['Snack Jajanan Abdulloh', 'Jl. Swadaya 3 No. 22B, RT 02/RW 20, Harapan Jaya, Bekasi Utara, Kota Bekasi, Jawa Barat'],
            99 => ['Purimas 3 Cake & Bakery', 'Jl. RE Martadinata No. 46, Gunungparang, Cikole, Kota Sukabumi, Jawa Barat 43113'],
            100 => ['Lemona Cake and Bakery', 'Jl. Dr. Sukarjo, Tawangsari, Tawang, Kota Tasikmalaya, Jawa Barat 46134'],
        ];

        foreach ($umkm as $id => [$nama, $alamat]) {
            DB::table('umkm')->updateOrInsert(
                ['id_daerah' => $id],
                [
                    'nama_umkm' => $nama,
                    'alamat_lengkap' => $alamat,
                    'kecamatan' => null,
                    'kelurahan' => null,
                    'kode_pos' => null,
                    'no_telepon' => null,
                    'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($nama . ' ' . $alamat),
                ]
            );
        }
    }
}
