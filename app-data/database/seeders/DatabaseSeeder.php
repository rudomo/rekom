<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Desa;
use App\Models\Unit;
use App\Models\Unitattr;
use App\Models\Jabatan;
use App\Models\Sumberdana;
use App\Models\Template;
use App\Models\Master;
use App\Models\Bidang;
use App\Models\Syarat;
use App\Models\Pengajuan;
use App\Models\Operator;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */


    public function run(): void
    {
        $s = array(
            array('uuid' => Str::uuid(), 'nama' => 'Dana Desa', 'singkat' => 'DD', 'bg' => '#ff0080'),
            array('uuid' => Str::uuid(), 'nama' => 'Alokasi Dana Desa', 'singkat' => 'ADD', 'bg' => '#ff8040'),
            array('uuid' => Str::uuid(), 'nama' => 'Pendapatan Asli Desa', 'singkat' => 'PAD', 'bg' => '#008000'),
            array('uuid' => Str::uuid(), 'nama' => 'Penerimaan Bantuan Kabupaten/Provinsi', 'singkat' => 'PBK/PBP', 'bg' => '#808080'),
        );
        foreach ($s as $d) {
            Sumberdana::create($d);
        }

        $bidang = array(
            array('uuid' => Str::uuid(), 'nama' => 'Penyelenggaraan Pemerintahan Desa'),
            array('uuid' => Str::uuid(), 'nama' => 'Pelaksanaan Pembangunan Desa'),
            array('uuid' => Str::uuid(), 'nama' => 'Pembinaan Kemasyarakatan Desa'),
            array('uuid' => Str::uuid(), 'nama' => 'Pemberdayaan Masyarakat Desa'),
            array('uuid' => Str::uuid(), 'nama' => 'Penanggulangan Bencana, Keadaan Darurat dan Mendesak'),
        );
        foreach ($bidang as $i) {
            Bidang::create($i);
        }

        Master::create([
            'uuid' => Str::uuid(),
            'nama' => 'Template Surat Rekomendasi Format Lama',
            'file' => 'format_lama.docx',
            'url' => 'http://supergratifikasi.ponorogo.go.id/upload/format3.docx'
            // 'status' => '1',
        ]);

        Master::create([
            'uuid' => Str::uuid(),
            'nama' => 'Template Surat Rekomendasi Format Baru',
            'file' => 'format_lama.docx',
            'url' => 'http://supergratifikasi.ponorogo.go.id/upload/format4.docx'
            // 'status' => '1',
        ]);

        Master::create([
            'uuid' => '689b3796-0831-4869-a2ee-9cbfc58280b6',
            'nama' => 'Format surat rekomendasi F4',
            'file' => '689b3796-0831-4869-a2ee-9cbfc58280b6.docx',
            'url' => 'http://127.0.0.1:8000/d/file_1.docx'
            // 'status' => '1',
        ]);

        $syarat = array('Surat Permohonan Rekomendasi','Dokumen SPP Difinitif','Laporan Perkembangan Pelaksanaan Kegiatan dan Anggaran',
        'Dokumen Lampiran SPJ Pencairan');


        Template::create([
            'uuid' => '1bc0a135-53ed-432d-9708-5654a54a87d7',
            'nama' => 'Dana Desa',
            'sumberdana_id' => '1',
            'master_id' => '3',
            'file' => '1bc0a135-53ed-432d-9708-5654a54a87d7.docx',
            'url' => 'http://127.0.0.1:8000/d/1bc0a135-53ed-432d-9708-5654a54a87d7.docx',
            'paragrafatas' => 'Berdasarkan ketentuan Pasal 70 ayat (6) Peraturan Bupati Ponorogo Nomor 44 Tahun 2024 tentang Pengelolaan Keuangan Desa, bahwa dalam pengajuan SPP Definitif perlu rekomendasi persetujuan dari Camat. Dalam memberikan persetujuan dimaksud Camat memastikan pencairan yang diajukan telah memenuhi persyaratan yang dituangkan dalam rekomendasi Camat.
Sehubungan hal tersebut, setelah kami lakukan penelitian kelengkapan persyaratan pencairan SPP Definitif, sebagai berikut :',
            'paragrafbawah' => 'Hasil penelitian terhadap kelengkapan persyaratan sebagaimana tersebut di atas telah memenuhi persyaratan, maka permintaan pencairan SPP Definitif Nomor : ${nomor_spp} untuk Desa ${nama_desa} Kecamatan ${kec_nama} disetujui untuk dilakukan pencairan.
Demikian untuk menjadikan maklum dan digunakan sebagaimana mestinya.',
        ]);

        foreach ($syarat as $s) {
            Syarat::create(['template_id' => '1', 'nama' => $s]);
        }


        Template::create([
            'uuid' => 'ffdffcc5-3060-4184-934f-bb7a940d864f',
            'nama' => 'Alokasi Dana Desa',
            'sumberdana_id' => '2',
            'master_id' => '3',
            'file' => 'ffdffcc5-3060-4184-934f-bb7a940d864f.docx',
            'url' => 'http://127.0.0.1:8000/d/ffdffcc5-3060-4184-934f-bb7a940d864f.docx',
            'paragrafatas' => 'Berdasarkan ketentuan Pasal 70 ayat (6) Peraturan Bupati Ponorogo Nomor 44 Tahun 2024 tentang Pengelolaan Keuangan Desa, bahwa dalam pengajuan SPP Definitif perlu rekomendasi persetujuan dari Camat. Dalam memberikan persetujuan dimaksud Camat memastikan pencairan yang diajukan telah memenuhi persyaratan yang dituangkan dalam rekomendasi Camat.
Sehubungan hal tersebut, setelah kami lakukan penelitian kelengkapan persyaratan pencairan SPP Definitif, sebagai berikut :',
            'paragrafbawah' => 'Hasil penelitian terhadap kelengkapan persyaratan sebagaimana tersebut di atas telah memenuhi persyaratan, maka permintaan pencairan SPP Definitif Nomor : ${nomor_spp} untuk Desa ${nama_desa} Kecamatan ${kec_nama} disetujui untuk dilakukan pencairan.
Demikian untuk menjadikan maklum dan digunakan sebagaimana mestinya.',
        ]);

        foreach ($syarat as $s) {
            Syarat::create(['template_id' => '2', 'nama' => $s]);
        }

        Template::create([
            'uuid' => '38adda1f-6071-4c5c-9e89-faa830a68b9c',
            'nama' => 'Pendapatan Asli Desa',
            'sumberdana_id' => '3',
            'master_id' => '3',
            'file' => '38adda1f-6071-4c5c-9e89-faa830a68b9c.docx',
            'url' => 'http://127.0.0.1:8000/d/38adda1f-6071-4c5c-9e89-faa830a68b9c.docx',
            'paragrafatas' => 'Berdasarkan ketentuan Pasal 70 ayat (6) Peraturan Bupati Ponorogo Nomor 44 Tahun 2024 tentang Pengelolaan Keuangan Desa, bahwa dalam pengajuan SPP Definitif perlu rekomendasi persetujuan dari Camat. Dalam memberikan persetujuan dimaksud Camat memastikan pencairan yang diajukan telah memenuhi persyaratan yang dituangkan dalam rekomendasi Camat.
Sehubungan hal tersebut, setelah kami lakukan penelitian kelengkapan persyaratan pencairan SPP Definitif, sebagai berikut :',
            'paragrafbawah' => 'Hasil penelitian terhadap kelengkapan persyaratan sebagaimana tersebut di atas telah memenuhi persyaratan, maka permintaan pencairan SPP Definitif Nomor : ${nomor_spp} untuk Desa ${nama_desa} Kecamatan ${kec_nama} disetujui untuk dilakukan pencairan.
Demikian untuk menjadikan maklum dan digunakan sebagaimana mestinya.',
        ]);
        foreach ($syarat as $s) {
            Syarat::create(['template_id' => '3', 'nama' => $s]);
        }

        Template::create([
            'uuid' => '7849d041-5f34-4e73-9576-40d08defe64a',
            'nama' => 'Penerimaan Bantuan Kabupaten/Provinsi',
            'sumberdana_id' => '4',
            'master_id' => '3',
            'file' => '7849d041-5f34-4e73-9576-40d08defe64a.docx',
            'url' => 'http://127.0.0.1:8000/d/7849d041-5f34-4e73-9576-40d08defe64a.docx',
            'paragrafatas' => 'Berdasarkan ketentuan Pasal 70 ayat (6) Peraturan Bupati Ponorogo Nomor 44 Tahun 2024 tentang Pengelolaan Keuangan Desa, bahwa dalam pengajuan SPP Definitif perlu rekomendasi persetujuan dari Camat. Dalam memberikan persetujuan dimaksud Camat memastikan pencairan yang diajukan telah memenuhi persyaratan yang dituangkan dalam rekomendasi Camat.
Sehubungan hal tersebut, setelah kami lakukan penelitian kelengkapan persyaratan pencairan SPP Definitif, sebagai berikut :',
            'paragrafbawah' => 'Hasil penelitian terhadap kelengkapan persyaratan sebagaimana tersebut di atas telah memenuhi persyaratan, maka permintaan pencairan SPP Definitif Nomor : ${nomor_spp} untuk Desa ${nama_desa} Kecamatan ${kec_nama} disetujui untuk dilakukan pencairan.
Demikian untuk menjadikan maklum dan digunakan sebagaimana mestinya.',
        ]);
        foreach ($syarat as $s) {
            Syarat::create(['template_id' => '4', 'nama' => $s]);
        }

        // $id1 = 1;
        // $id2 = 4;
        // \App\Models\User::factory(10)->create();

        $id = 1;
        Unit::create([
            'id' => $id,
            'uuid' => Str::uuid(),
            'nama' => 'Babadan',
            'tipe' => 'kecamatan',
        ]);

        Unitattr::create([
            'unit_id' => $id,
            // 'uuid' => Str::uuid(),
            'email' => 'kecamatanbabadan@gmail.com',
            'alamat' => 'Jl. Raya Babadan No. 16',
            'kodepos' => '63491',
            'telp' => '0325-481718',
            'website' => 'babadan.ponorogo.go.id',
            'kepala' => 'Siti Hanifah, S.Stp, M.Si',
            'nip' => '197710031996122001',
            'pangkat' => 'Pembina Tingkat I / IVB',
            'kode' => '405.29.16',
        ]);


        User::factory()->create([
            'uuid' => Str::uuid(),
            'name' => 'Hartono Umum',
            'email' => 'adminkecamatan@gmail.com',
            'role' => 'admin-kecamatan',
            'unit_id' => $id,
            'jabatan' => 'Kepala Seksi Pelayanan Umum',
            'hp' => '082555444778',
            'status' => '1'
        ]);

        User::factory()->create([
            'uuid' => Str::uuid(),
            'name' => 'Susan Tapem',
            'email' => 'kecamatan@gmail.com',
            'role' => 'operator-kecamatan',
            'unit_id' => $id,
            'jabatan' => 'Kepala Seksi Tata Pemerintahan',
            'hp' => '083555888777',
            'status' => '1'
        ]);

        User::factory()->create([
            'uuid' => Str::uuid(),
            'name' => 'Cahyo Matahari, S.E., M.M.',
            'email' => 'camat@ponorogo.com',
            'role' => 'camat',
            'unit_id' => $id,
            'jabatan' => 'Camat',
            'hp' => '083555888777',
            'status' => '1'
        ]);

        // $id++;


        $hp = 89225447885;
        $count = 1;
        $photo = 1;

        $status = ['draft', 'dikirim', 'diperiksa', 'disetujui', 'selesai', 'ditolak'];

        $desa = array("Babadan", "Bareng", "Cekok", "Gupolo", "Japan", "Kadipaten", "Kertosari", "Lembah", "Ngunut", "Patihan Wetan", "Polorejo", "Pondok", "Purwosari", "Sukosari", "Trisono");
        foreach ($desa as $i => $d) {
            $unit = Unit::create([
                 'uuid' => Str::uuid(),
                 'nama' => $d,
                 'tipe' => 'desa',
             ]);

            $data = User::factory()->create([
                 'uuid' => Str::uuid(),
                 'name' => 'Admin desa '.$d,
                 'email' => 'admin'.$d.'@gmail.com',
                 'role' => 'admin-desa',
                 'unit_id' => $unit->id,
                 'jabatan' => 'Sekretaris Desa',
                 'hp' => '0'.$hp - rand(1000000000, 7000000000) - rand(1, 100000000),
                 'photo' => $photo.'.jpg',
                 'status' => '1'
             ]);
            $photo++;

            $x = rand(1, 8);
            while ($x > 0) {
                Pengajuan::create([
                    'uuid' => Str::uuid(),
                    'user_id' =>  $data->id,
                    'unit_id' => $data->unit_id,
                    'sumberdana_id' => rand(1, 2),
                    'bidang_id' => rand(2, 5),
                    'judul' => "Pencairan (".$count.") desa ". $d .' oleh '. $data->name,
                    'nomor' => rand(100, 500).'/SPP/'.rand(10, 99).'.'.rand(1000, 9000).'/2024',
                    'nilai' => rand(900000, 9000000),
                    'tahun_anggaran' => '2024',
                    'status' => $status[rand(4, 3)],
                    'file' => 'sample.pdf',
                    'created_at' => '2024-0'.rand(1, 4).'-0'.rand(1, 9).' 03:01:06',
                    'tahun' => '2024',
                ]);
                $count++;
                $x--;
            }

            $x = rand(1, 6);
            while ($x > 0) {
                Pengajuan::create([
                    'uuid' => Str::uuid(),
                    'user_id' =>  $data->id,
                    'unit_id' => $data->unit_id,
                    'sumberdana_id' => rand(1, 4),
                    'bidang_id' => rand(2, 5),
                    'judul' => "Pencairan (".$count.") desa ". $d .' oleh '. $data->name,
                    'nomor' => rand(100, 500).'/SPP/'.rand(10, 99).'.'.rand(1000, 9000).'/2024',
                    'nilai' => rand(900000, 9000000),
                    'tahun_anggaran' => '2024',
                    'status' => $status[rand(4, 3)],
                    'file' => 'sample.pdf',
                    'created_at' => '2024-0'.rand(1, 4).'-0'.rand(1, 9).' 03:01:06',
                    'tahun' => '2024',
                ]);
                $count++;
                $x--;
            }

            $x = rand(3, 10);
            while ($x > 0) {
                $s =  rand(1, 5);
                if ($s == 1) {
                    $notif = 'in';
                } else {
                    $notif = null;
                }
                Pengajuan::create([
                    'uuid' => Str::uuid(),
                    'user_id' =>  $data->id,
                    'unit_id' => $data->unit_id,
                    'sumberdana_id' => rand(1, 4),
                    'bidang_id' => rand(2, 5),
                    'judul' => "Pencairan (".$count.") desa ". $d .' oleh '. $data->name,
                    'nomor' => rand(100, 500).'/SPP/'.rand(10, 99).'.'.rand(1000, 9000).'/2024',
                    'nilai' => rand(900000, 90000000),
                    'tahun_anggaran' => '2024',
                    'status' =>  $status[$s],
                    'file' => 'sample.pdf',
                    'notif' => $notif,
                    'created_at' => '2024-0'.rand(5, 7).'-'.rand(10, 29).' 03:01:06',
                    'tahun' => '2024',
                ]);
                $count++;

                $x--;
            }

            $x = rand(3, 8);
            while ($x > 0) {
                Pengajuan::create([
                    'uuid' => Str::uuid(),
                    'user_id' =>  $data->id,
                    'unit_id' => $data->unit_id,
                    'sumberdana_id' => rand(1, 4),
                    'bidang_id' => rand(3, 4),
                    'judul' => "Pencairan (".$count.") desa ". $d .' oleh '. $data->name,
                    'nomor' => rand(100, 500).'/SPP/'.rand(10, 99).'.'.rand(1000, 9000).'/2025',
                    'nilai' => rand(900000, 90000000),
                    'tahun_anggaran' => '2025',
                    'status' => $status[rand(2, 4)],
                    'file' => 'sample.pdf',
                    'created_at' => '2025-0'.rand(1, 2).'-'.rand(1, 9).' 03:01:06',

                ]);
                $count++;

                $x--;
            }

            $x = rand(2, 6);
            while ($x > 0) {
                $s =  rand(0, 1);
                if ($s == 1) {
                    $notif = 'in';
                } else {
                    $notif = null;
                }
                Pengajuan::create([
                    'uuid' => Str::uuid(),
                    'user_id' =>  $data->id,
                    'unit_id' => $data->unit_id,
                    'sumberdana_id' => rand(1, 4),
                    'bidang_id' => rand(2, 5),
                    'judul' => "Pencairan (".$count.") desa ". $d .' oleh '. $data->name,
                    'nomor' => rand(100, 500).'/SPP/'.rand(10, 99).'.'.rand(1000, 9000).'/2025',
                    'nilai' => rand(900000, 90000000),
                    'tahun_anggaran' => '2025',
                    'status' =>  $status[$s],
                    'file' => 'sample.pdf',
                    'notif' => $notif,
                    'created_at' => '2025-02-'.rand(10, 25).' 03:01:06',
                ]);
                $count++;

                $x--;
            }
        }

        // $x = 0;
        // while ($x < 10) {
        //     $u = rand(3, 12);
        //     $n = $u - 1;
        //     Pengajuan::create([
        //         'uuid' => Str::uuid(),
        //         'user_id' => $u,
        //         'unit_id' => $n,
        //         'sumberdana_id' => rand(1, 4),
        //         'bidang_id' => rand(1, 5),
        //         'judul' => "Pembangunan jalan desa J ". $u .'-'. $n,
        //         'nomor' => rand(100, 500).'/SPP/'.rand(10, 99).'.'.rand(1000, 9000).'/2024',
        //         'nilai' => rand(900000, 90000000),
        //         'tahun_anggaran' => '2024',
        //         'status' => 'dikirim',
        //         'file' => 'sample.pdf',
        //         'created_at' => '2024-09-1'.rand(1, 9).' 12:01:06',
        //     ]);
        //     $x++;
        // }


        $jab1 = array("Camat", "Sekretaris Camat", "Kepala Seksi Tata Pemerintahan", "Kepala Seksi Pemberdayaan Masyarakat","Kepala Seksi Ketentraman dan Ketertiban Umum", "Kepala Seksi Kesejahteraan Masyarakat", "Kepala Seksi Pelayanan Umum");
        foreach ($jab1 as $j) {
            Jabatan::create([
                'uuid' => Str::uuid(),
                'nama' => $j,
                'tipe' => 'kecamatan'
            ]);
        }
        $jab = array("Kepala Desa","Sekretaris Desa","Kepala Urusan Tata Usaha dan Umum","Kepala Urusan Keuangan","Kepala Urusan Perencanaan","Kepala Urusan Tata Usaha, Umum dan Perencanaan","Kepala Seksi Pemerintahan","Kepala Seksi Kesejahteraan","Kepala Seksi Pelayanan","Kepala Seksi Kesejahteraan dan Pelayanan");
        foreach ($jab as $j) {
            Jabatan::create([
                'uuid' => Str::uuid(),
                'nama' => $j,
                'tipe' => 'desa'
            ]);
        }

        $s = 1;
        while ($s < 5) {
            Operator::create([
                'uuid' => Str::uuid(),
                'user_id' => '1',
                'sumberdana_id' => $s,
            ]);
            $s++;
        }

    }
}
