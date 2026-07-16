<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            // Pendirian PT
            [
                'name' => 'PENDIRIAN PT',
                'category' => 'Pendirian PT',
                'original_price' => 6350000,
                'selling_price' => 4980000,
                'description' => 'Paket lengkap pendirian PT dengan semua dokumen legal dan sertifikat',
                'features' => [
                    'AKA • SK KEMENKUMHAM • NIB • SERTIFIKAT STANDAR* • SPPL • PERNYATAAN K3L • NPWP • SKT',
                    'BONUS REKENING BANK • BONUS STEMPEL PERUSAHAAN • BONUS PLATFORM PEMBAYARAN & INVOICE DIGITAL • BONUS 80+ TEMPLATE LEGAL • BONUS LOGAM MULIA'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'PENDIRIAN PT + VO',
                'category' => 'Pendirian PT',
                'original_price' => 8850000,
                'selling_price' => 6980000,
                'description' => 'Pendirian PT dengan Virtual Office dan benefit lengkap',
                'features' => [
                    'AKA • SK KEMENKUMHAM • NIB • SERTIFIKAT STANDAR* • SPPL • PERNYATAAN K3L • NPWP • SKT • VIRTUAL OFFICE',
                    'BONUS REKENING BANK • BONUS STEMPEL PERUSAHAAN • BONUS LOGO • BONUS PLATFORM PEMBAYARAN & INVOICE DIGITAL • BONUS 80+ TEMPLATE LEGAL • BONUS LOGAM MULIA • BONUS ROAD MAP DIGITALISASI BISNIS 3 BULAN'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'PENDIRIAN PT + WEBSITE',
                'category' => 'Pendirian PT',
                'original_price' => 9350000,
                'selling_price' => 7850000,
                'description' => 'Pendirian PT dengan Website dan Company Profile',
                'features' => [
                    'AKA • SK KEMENKUMHAM • NIB • SERTIFIKAT STANDAR • SPPL • PERNYATAAN K3L • NPWP • SKT • WEBSITE • COMPANY PROFILE',
                    'BONUS REKENING BANK • BONUS STEMPEL PERUSAHAAN • BONUS LOGO • BONUS COMPANY PROFILE • BONUS PLATFORM PEMBAYARAN & INVOICE DIGITAL • BONUS 80+ TEMPLATE LEGAL • BONUS LOGAM MULIA • BONUS ROAD MAP DIGITALISASI BISNIS 3 BULAN'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'PENDIRIAN PT + AKUNTANSI',
                'category' => 'Pendirian PT',
                'original_price' => 13980000,
                'selling_price' => 13980000,
                'description' => 'Pendirian PT dengan pengelolaan pajak dan akuntansi 1 tahun',
                'features' => [
                    'AKA • SK KEMENKUMHAM • NIB • SERTIFIKAT STANDAR • SPPL • PERNYATAAN K3L • NPWP • SKT • PENGELOLAAN PAJAK BULANAN SELAMA 1 TAHUN • REVIEW LAPORAN KEUANGAN 1 TAHUN • TAX PLANING 1 TAHUN • PELAPORAN SPT TAHUNAN BADAN',
                    'BONUS REKENING BANK • BONUS STEMPEL PERUSAHAAN • BONUS LOGO • BONUS MESIN EDC • BONUS COMPANY PROFILE • BONUS PLATFORM PEMBAYARAN & INVOICE DIGITAL • BONUS 80+ TEMPLATE LEGAL • BONUS LOGAM MULIA • BONUS ROAD MAP DIGITALISASI BISNIS 3 BULAN'
                ],
                'is_active' => true,
            ],

            // Pendirian CV
            [
                'name' => 'PENDIRIAN CV',
                'category' => 'Pendirian CV',
                'original_price' => 4350000,
                'selling_price' => 3980000,
                'description' => 'Paket pendirian CV dengan dokumen lengkap',
                'features' => [
                    'AKA • SK KEMENKUMHAM • NIB • SERTIFIKAT STANDAR • SPPL • PERNYATAAN K3L • NPWP • SKT',
                    'BONUS REKENING BANK • BONUS STEMPEL PERUSAHAAN • BONUS 80+ TEMPLATE LEGAL • BONUS LOGAM MULIA'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'PENDIRIAN CV + VO',
                'category' => 'Pendirian CV',
                'original_price' => 7350000,
                'selling_price' => 5980000,
                'description' => 'Pendirian CV dengan Virtual Office',
                'features' => [
                    'AKA • SK KEMENKUMHAM • NIB • SERTIFIKAT STANDAR • SPPL • PERNYATAAN K3L • NPWP • SKT • VIRTUAL OFFICE',
                    'BONUS REKENING BANK • BONUS STEMPEL PERUSAHAAN • BONUS LOGO • BONUS PLATFORM PEMBAYARAN & INVOICE DIGITAL • BONUS 80+ TEMPLATE LEGAL • BONUS ROAD MAP DIGITALISASI BISNIS 3 BULAN'
                ],
                'is_active' => true,
            ],

            // PT Perorangan
            [
                'name' => 'PT PERORANGAN',
                'category' => 'PT Perorangan',
                'original_price' => 2500000,
                'selling_price' => 1980000,
                'description' => 'Pendirian PT Perorangan dengan benefit lengkap',
                'features' => [
                    'CEK & PESAN NAMA • SERTIFIKAT PENDIRIAN • SURAT PERNYATAAN PENDIRIAN • NPWP • FREE NIB',
                    'BONUS REKENING BANK • BONUS STEMPEL PERUSAHAAN'
                ],
                'is_active' => true,
            ],

            // NIB Induk Berusaha
            [
                'name' => 'NIB INDUK BERUSAHA',
                'category' => 'Izin & Sertifikat',
                'original_price' => 1500000,
                'selling_price' => 1500000,
                'description' => 'Nomor Induk Berusaha untuk kebutuhan izin usaha',
                'features' => [
                    'SERTIFIKAT STANDAR • SPPL • PERNYATAAN K3L • AKUN OSS'
                ],
                'is_active' => true,
            ],

            // Merek, Hak Cipta & Paten
            [
                'name' => 'CEK & ANALISA MEREK',
                'category' => 'Merek & HKI',
                'original_price' => 250000,
                'selling_price' => 250000,
                'description' => 'Cek dan analisa ketersediaan merek',
                'features' => [
                    'CEK KETERSEDIAAN MEREK • ANALISA KEMUNGKINAN PENDAFTARAN'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'PENDAFTARAN MEREK, HAK CIPTA, PATEN',
                'category' => 'Merek & HKI',
                'original_price' => 3200000,
                'selling_price' => 3200000,
                'description' => 'Layanan lengkap pendaftaran merek, hak cipta, dan paten',
                'features' => [
                    'PENGECEKAN NAMA MEREK • FORM PERMOHONAN PENDAFTARAN MEREK • SURAT PERNYATAAN PERMOHONAN MEREK • SERTIFIKAT MEREK* • MONITORING MEREK',
                    'FREE ANALISA MEREK'
                ],
                'is_active' => true,
            ],

            // Virtual Office
            [
                'name' => 'VIRTUAL OFFICE',
                'category' => 'Virtual Office',
                'original_price' => 2500000,
                'selling_price' => 2500000,
                'description' => 'Alamat domisili virtual untuk kebutuhan usaha',
                'features' => [
                    'ALAMAT DOMISILI • SURAT DOMISILI & SEWA • DOKUMEN HANDLING (RECEPTION)'
                ],
                'is_active' => true,
            ],

            // Perubahan & Layanan Tambahan
            [
                'name' => 'PERUBAHAN AKTA PT/CV & VO',
                'category' => 'Layanan Tambahan',
                'original_price' => 1500000,
                'selling_price' => 1500000,
                'description' => 'Layanan perubahan akta dan virtual office',
                'features' => [
                    'SPPKP • SERTIFIKAT ELEKTRONIK (E-FAKTUR)'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'PERUBAHAN BADAN USAHA / SUSUNAN PENGURUS',
                'category' => 'Layanan Tambahan',
                'original_price' => 4000000,
                'selling_price' => 4000000,
                'description' => 'Layanan perubahan struktur badan usaha',
                'features' => [
                    'AKTA PERUBAHAN • SK KEMENKUMHAM PERUBAHAN'
                ],
                'is_active' => true,
            ],

            // Jasa Pengelolaan Pajak
            [
                'name' => 'JASA PENGELOLAAN PAJAK & KEUANGAN',
                'category' => 'Konsultasi & Jasa',
                'original_price' => 9890000,
                'selling_price' => 9890000,
                'description' => 'Jasa pengelolaan pajak dan keuangan perusahaan selama 1 tahun',
                'features' => [
                    'PENGELOLAAN PAJAK 1 TAHUN • PELAPORAN PAJAK 1 TAHUN'
                ],
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}
