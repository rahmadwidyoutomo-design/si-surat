<?php

namespace Database\Seeders;

use App\Models\SuratCategory;
use App\Models\SuratTemplate;
use Illuminate\Database\Seeder;

class SuratTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            'SK-001' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Adalah benar warga Desa {nama_desa} yang terdaftar dalam data kependudukan di kantor kami.

Surat keterangan ini diberikan untuk keperluan: {isi_surat}',
                'penutup' => 'Demikian Surat Keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-002' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Berdasarkan permohonannya serta catatan kependudukan yang ada di kantor kami, nama tersebut benar berdomisili di alamat tersebut di atas.

Surat Keterangan ini diberikan untuk keperluan: {isi_surat}',
                'penutup' => 'Demikian Surat Keterangan Domisili ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-003' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Berdasarkan data yang ada di kantor kami, yang bersangkutan benar termasuk keluarga yang kurang mampu/tidak mampu.

Surat Keterangan ini diberikan untuk keperluan: {isi_surat}',
                'penutup' => 'Demikian Surat Keterangan Tidak Mampu ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-004' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Berdasarkan data yang ada, yang bersangkutan benar memiliki usaha dan berdomisili di wilayah Desa {nama_desa}.

Jenis Usaha / Keterangan: {isi_surat}',
                'penutup' => 'Demikian Surat Keterangan Usaha ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-005' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, memberikan pengantar kepada:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Untuk mengurus pembuatan Kartu Tanda Penduduk (KTP) di Kantor Kecamatan/Dinas Kependudukan dan Pencatatan Sipil.

Keterangan: {isi_surat}',
                'penutup' => 'Demikian Surat Pengantar ini dibuat untuk dapat diproses lebih lanjut.',
            ],

            'SK-006' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, memberikan pengantar kepada:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Untuk mengurus pembuatan/perubahan Kartu Keluarga (KK) di Kantor Kecamatan/Dinas Kependudukan dan Pencatatan Sipil.

Keterangan: {isi_surat}',
                'penutup' => 'Demikian Surat Pengantar ini dibuat untuk dapat diproses lebih lanjut.',
            ],

            'SK-007' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Berdasarkan data kependudukan dan pengakuan yang bersangkutan serta dikuatkan oleh saksi-saksi, bahwa yang bersangkutan sampai saat dikeluarkannya surat keterangan ini BELUM PERNAH MENIKAH.

Surat ini diberikan untuk keperluan: {isi_surat}',
                'penutup' => 'Demikian Surat Keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-008' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa telah lahir seorang anak:

    Nama Anak       : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Keterangan Kelahiran:
{isi_surat}',
                'penutup' => 'Demikian Surat Keterangan Kelahiran ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-009' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa telah meninggal dunia seseorang:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Keterangan Kematian:
{isi_surat}',
                'penutup' => 'Demikian Surat Keterangan Kematian ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-010' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat Asal     : {alamat_pemohon}

Bermaksud untuk pindah domisili dari Desa {nama_desa} ke alamat tujuan sebagai berikut:

Alamat Tujuan / Keterangan: {isi_surat}',
                'penutup' => 'Demikian Surat Pindah Domisili ini dibuat untuk dapat diproses lebih lanjut di tempat tujuan.',
            ],

            'SK-011' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, memberikan pengantar kepada:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Untuk mengurus persyaratan pernikahan di Kantor Urusan Agama (KUA) / Kantor Catatan Sipil.

Keterangan: {isi_surat}',
                'penutup' => 'Demikian Surat Pengantar Nikah ini dibuat untuk dapat diproses lebih lanjut.',
            ],

            'SK-012' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

{isi_surat}',
                'penutup' => 'Demikian surat ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-013' => [
                'body' => 'Dengan ini Ketua RT/RW Desa {nama_desa}, memberikan pengantar kepada:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Untuk keperluan: {isi_surat}',
                'penutup' => 'Demikian Surat Pengantar ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-014' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, memberikan izin kepada:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Untuk menyelenggarakan keramaian/acara dengan keterangan sebagai berikut:

{isi_surat}

Yang bersangkutan bertanggung jawab penuh atas keamanan dan ketertiban selama acara berlangsung.',
                'penutup' => 'Demikian Surat Izin Keramaian ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-015' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Telah kehilangan:
{isi_surat}

Surat keterangan ini dibuat berdasarkan laporan yang bersangkutan dan untuk keperluan pengurusan penggantian dokumen yang hilang.',
                'penutup' => 'Demikian Surat Keterangan Kehilangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-016' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Adalah benar ahli waris yang sah berdasarkan keterangan dan data yang ada di kantor kami.

Keterangan Ahli Waris:
{isi_surat}',
                'penutup' => 'Demikian Surat Keterangan Ahli Waris ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-017' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, mengajukan permohonan bantuan untuk:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Adapun permohonan bantuan yang dimaksud adalah sebagai berikut:
{isi_surat}',
                'penutup' => 'Demikian Surat Permohonan Bantuan ini dibuat dengan harapan dapat dikabulkan. Atas perhatian dan bantuannya kami ucapkan terima kasih.',
            ],

            'SK-018' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, memberikan rekomendasi kepada:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Bahwa yang bersangkutan adalah warga Desa {nama_desa} yang berkelakuan baik dan kami rekomendasikan untuk:

{isi_surat}',
                'penutup' => 'Demikian Surat Rekomendasi ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-019' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Adalah benar warga Desa {nama_desa} yang membutuhkan bantuan sosial dengan keterangan sebagai berikut:

{isi_surat}',
                'penutup' => 'Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagai persyaratan bantuan sosial.',
            ],

            'SK-020' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan dengan sebenarnya bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Berdasarkan data yang ada di kantor kami, yang bersangkutan memiliki penghasilan sebagai berikut:

{isi_surat}',
                'penutup' => 'Demikian Surat Keterangan Penghasilan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-021' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Adalah benar warga Desa {nama_desa} yang terdaftar sebagai penerima bantuan sosial dan telah divalidasi kebenarannya.

Keterangan Validasi:
{isi_surat}',
                'penutup' => 'Demikian Surat Validasi Bantuan Sosial ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
            ],

            'SK-022' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa kami menerima dan menyetujui pelaksanaan kegiatan dari:

    Nama/Instansi   : {nama_pemohon}
    NIK/NIM         : {nik_pemohon}
    Alamat          : {alamat_pemohon}

Untuk melaksanakan kegiatan di wilayah Desa {nama_desa} dengan keterangan sebagai berikut:

{isi_surat}',
                'penutup' => 'Demikian Surat Balasan ini dibuat untuk dapat dipergunakan sebagaimana mestinya. Kami siap membantu kelancaran kegiatan tersebut.',
            ],

            'SK-099' => [
                'body' => 'Dengan ini Kepala Desa {nama_desa}, menerangkan bahwa:

    Nama Lengkap    : {nama_pemohon}
    NIK             : {nik_pemohon}
    Alamat          : {alamat_pemohon}

{isi_surat}',
                'penutup' => 'Demikian surat ini dibuat untuk dapat dipergunakan sebagaimana mestinya.',
            ],
        ];

        foreach ($templates as $kode => $data) {
            $category = SuratCategory::where('kode', $kode)->first();
            if ($category) {
                SuratTemplate::updateOrCreate(
                    ['category_id' => $category->id],
                    [
                        'body_template' => $data['body'],
                        'penutup' => $data['penutup'],
                    ]
                );
            }
        }
    }
}
