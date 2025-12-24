<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lakip_model extends CI_Model
{

    public function get()
    {
        $array = array(
            "data"    => array(
                array(
                    "satker"   => "Direktorat Jenderal Pelayanan Kesehatan",
                    "lakip"    => array(
                        array(
                            "tahun"     => "2024 Upload 6 Febuari 2025",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Revisi RAP Yankes 2022-2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/PK Ditjen Yankes TA 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP Ditjen Yankes Tahun 2024.pdf"
                                ),
                                // array(
                                //     "nama_berkas"   => "RENCANA KERJA K/L",
                                //     "link_berkas"   => "lakip_files/Revisi RAP Yankes 2022-2024.pdf"
                                // ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/LK_Kantor_Pusat_Direktorat_Jenderal_Pelayanan_Kesehata - Periode 14 Audited.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2023 Akhir",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Revisi RAP Yankes 2022-2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/PK Yankes_2023 Revisi.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP Ditjen Yankes Tahun 2023_Final.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/DG-YAnkes JKN_Renja 2023_Akhir.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Laporan realisasi anggaran (face format baru) baes1  kode 02404 (2).pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2023 Semester 1",
                            "berkas"  => array(
                                // array(
                                //     "nama_berkas"   => "RENSTRA/RAP/RAK",
                                //     "link_berkas"   => "lakip_files/"
                                // ),
                                // array(
                                //     "nama_berkas"   => "PERJANJIAN KINERJA",
                                //     "link_berkas"   => "lakip_files/PK Yankes_2023 Revisi.pdf"
                                // ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP Ditjen Yankes Semester 1 Tahun 2023_opt.pdf"
                                ),
                                // array(
                                //     "nama_berkas"   => "RENCANA KERJA K/L",
                                //     "link_berkas"   => "lakip_files/DG-YAnkes JKN_Renja 2023_Akhir.pdf"
                                // ),
                                // array(
                                //     "nama_berkas"   => "ALOKASI & REALISASI",
                                //     "link_berkas"   => "lakip_files/Laporan realisasi anggaran (face format baru) baes1  kode 02404 (2).pdf"
                                // )
                            )
                        ),
                        array(
                            "tahun"     => "2022",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_rak_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_pk_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_lakip_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_renja_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_alokasi_realisasi_2022.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2021",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RA",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_rak_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_pk_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_lakip_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_renja_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2020",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_rak_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_pk_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_lakip_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_renja_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_jenderal_pelayanan_kesehatan_alokasi_realisasi_2020.pdf"
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Sekretariat Direktorat Jenderal Pelayanan Kesehatan",
                    "lakip"    => array(
                        array(
                            "tahun"     => "2024",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Renaksi Revisi Sesditjen Yankes 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/PK Set Ditjen Yankes TA 2024 fix.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/Lkj Setditjen Yankes 2024 ttd.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/Renja Ditjen Yankes 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Laporan realisasi anggaran24.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2023",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Revisi RAK Sesditjen Yankes 2020-2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LKJ Sesditjen Yankes 2023 ttd.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/Renja 2023 PKR.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Laporan realisasi anggaran.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2022",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_renstra_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_pk_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_lakip_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_renja_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2021",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_renstra_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_pk_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_lakip_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_renja_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2020",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_renstra_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_pk_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_lakip_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_renja_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/setditjen_yankes_alokasi_realisasi_2020.pdf"
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Pelayanan Kesehatan Rujukan",
                    "lakip"    => array(
                        array(
                            "tahun"     => "2024",
                            "berkas"  => array(
                                // array(
                                //     "nama_berkas"   => "RENSTRA/RAP/RAK",
                                //     "link_berkas"   => "lakip_files/RAK PKR Revisi 2.pdf"
                                // ),
                                // array(
                                //     "nama_berkas"   => "PERJANJIAN KINERJA",
                                //     "link_berkas"   => "lakip_files/PK Direktorat PKR 2023.pdf"
                                // ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP PKR 2024.pdf"
                                ),
                                // array(
                                //     "nama_berkas"   => "RENCANA KERJA K/L",
                                //     "link_berkas"   => "lakip_files/Renja 2023 PKR.pdf"
                                // ),
                                // array(
                                //     "nama_berkas"   => "ALOKASI & REALISASI",
                                //     "link_berkas"   => "lakip_files/alokasi dan realisasi 2023.pdf"
                                // )
                            )
                        ),
                        array(
                            "tahun"     => "2023",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/RAK PKR Revisi 2.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/PK Direktorat PKR 2023.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP PKR 2023.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/Renja 2023 PKR.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/alokasi dan realisasi 2023.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2022",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_rak_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_pk_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_lakip_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_renja_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_alokasi_realisasi_2022.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2021",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_rak_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_pk_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_lakip_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_renja_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2020",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_rak_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_pk_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_lakip_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_renja_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_rujukan_alokasi_realisasi_2020.pdf"
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Pelayanan Kesehatan Primer",
                    "lakip"    => array(
                        array(
                            "tahun"     => "2024",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/01_2_2025_REVISI 4-RAK DIT PKP.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/Revisi PK 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP Dit PKP Tahun 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/signed_RENJA KL 2024_krisna 1 maret 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Monitoring Realisasi 2024 per 31 Desember .pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2023",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Revisi_II_Rencana_aksi_dan_lokus.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/2. Perjanjian Kinerja Tahun 2023 Direktorat Yankes Primer.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/#4 LAKIP IKK Direktorat PKP TA 2023.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/signed_RENJA KL DIT. PKP 2023_rotated (1).pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Realisasi JKN per 31 Desember 2023.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2022",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Revisi_II_Rencana_aksi_dan_lokus.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/1. perjanjian kinerja pkp2022_bu Kulsum.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/01_11_2023_Kirim_Lakip_IKK_PKP_2022_Dit PKP.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/09_19_2022_RENJA_PKP_2022_001 (1).pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Alokasi dan Realisasi_PKP_2022.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2021",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_rak_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_pk_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_lakip_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_renja_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2020",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_rak_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_pk_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_lakip_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_renja_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_primer_alokasi_realisasi_2020.pdf"
                                )
                            )
                        )
                    )
                ),
                // array(
                //     "satker"   => "Direktorat Pelayanan Kesehatan Tradisional",
                //     "lakip"    => array(
                //         array(
                //             "tahun"     => "2020",
                //             "berkas"  => array(
                //                 array(
                //                     "nama_berkas"   => "RENSTRA/RAP/RAK",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_rak_2020.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "PERJANJIAN KINERJA",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_pk_2020.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "LAKIP",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_lakip_2020.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "RENJA K/L",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_renja_2020.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "ALOKASI & REALISASI",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_alokasi_realisasi_2020.pdf"
                //                 )
                //             )
                //         ),
                //         array(
                //             "tahun"     => "2021",
                //             "berkas"  => array(
                //                 array(
                //                     "nama_berkas"   => "RENSTRA/RAP/RAK",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_rak_2021.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "PERJANJIAN KINERJA",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_pk_2021.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "LAKIP",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_lakip_2021.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "RENJA K/L",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_renja_2021.pdf"
                //                 ),
                //                 array(
                //                     "nama_berkas"   => "ALOKASI & REALISASI",
                //                     "link_berkas"   => "lakip_files/direktorat_pelayanan_kesehatan_tradisional_alokasi_realisasi_2021.pdf"
                //                 )
                //             )
                //         )
                //     )
                // ),
                array(
                    "satker"   => "Direktorat Mutu Pelayanan Kesehatan",
                    "lakip"    => array(
                        array(
                            "tahun"     => "2024",
                            "berkas"  => array(
                                // array(
                                //     "nama_berkas"   => "RENSTRA/RAP/RAK",
                                //     "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_rak_2022.pdf"
                                // ),
                                // array(
                                //     "nama_berkas"   => "PERJANJIAN KINERJA",
                                //     "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_pk_2022.pdf"
                                // ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP DIT MPK 2024 _ Surat Pengantar.pdf"
                                ),
                                // array(
                                //     "nama_berkas"   => "RENCANA KERJA K/L",
                                //     "link_berkas"   => "lakip_files/LAKIP DIT MPK 2023_surat pengantar.pdf"
                                // ),
                                // array(
                                //     "nama_berkas"   => "ALOKASI & REALISASI",
                                //     "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_alokasi_realisasi_2021.pdf"
                                // )
                            )
                        ),
                        array(
                            "tahun"     => "2023",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP DIT MPK 2023_surat pengantar.pdf"
                                ),
                            )
                        ),
                        array(
                            "tahun"     => "2022",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_rak_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_pk_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_lakip_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_renja_2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2021",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_rak_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_pk_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_lakip_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_renja_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2020",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_rak_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_pk_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_lakip_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_renja_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_mutu_akreditasi_pelayanan_kesehatan_alokasi_realisasi_2020.pdf"
                                )
                            )
                        )

                    )
                ),
                array(
                    "satker"   => "Direktorat Fasilitas Pelayanan Kesehatan",
                    "lakip"    => array(
                        array(
                            "tahun"     => "2024",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/1. RAK _ Revisi Ke-2 RENCANA AKSI Dit. Fasyankes 2020 - 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/2. PK 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP DIT. FASYANKES TAHUN 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/renja.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/5. REALISASI JKN TAHUN 2024.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2023",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Revisi Ke-2 RENCANA AKSI Dit. Fasyankes 2020 - 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/PK Direktur Fasyankes _ 2023.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP DIREKTORAT FASILITAS PELAYANAN KESEHATAN _ 2023.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/Renja TA 2023.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Alokasi dan Realisasi fasyankes23.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2022",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/REVISI RENCANA AKSI Dit. Fasyankes 2020 - 2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/PK Direktur TA 2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP Dit. Fasyankes TA 2022.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/Rencana Kerja Fasyankes.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/Alokasi dan Realisasi fasyankes.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2021",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_rak_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_pk_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_lakip_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_renja_2021.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_alokasi_realisasi_2021.pdf"
                                )
                            )
                        ),
                        array(
                            "tahun"     => "2020",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_rak_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_pk_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_lakip_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "RENCANA KERJA K/L",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_renja_2020.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "ALOKASI & REALISASI",
                                    "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_alokasi_realisasi_2020.pdf"
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Tata Kelola Pelayanan Kesehatan",
                    "lakip"    => array(
                        array(
                            "tahun"     => "2024",
                            "berkas"  => array(
                                // array(
                                //     "nama_berkas"   => "RENSTRA/RAP/RAK",
                                //     "link_berkas"   => "lakip_files/RAK TKPK 2022-2024.pdf"
                                // ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/PK Dit. TKPK TA 2024.pdf"
                                )
                                // array(
                                //     "nama_berkas"   => "LAKIP",
                                //     "link_berkas"   => "lakip_files/LAKIP DIREKTORAT FASILITAS PELAYANAN KESEHATAN _ 2023.pdf"
                                // ),
                                // array(
                                //     "nama_berkas"   => "RENCANA KERJA K/L",
                                //     "link_berkas"   => "#"
                                // ),
                                // array(
                                //     "nama_berkas"   => "ALOKASI & REALISASI",
                                //     "link_berkas"   => "#"
                                // )
                            )
                        ),
                        array(
                            "tahun"     => "2023",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/RAK TKPK 2022-2024.pdf"
                                ),
                                // array(
                                //     "nama_berkas"   => "PERJANJIAN KINERJA",
                                //     "link_berkas"   => "#"
                                // ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP DIT TKPK TA 2023 (1).pdf"
                                )
                                // array(
                                //     "nama_berkas"   => "RENCANA KERJA K/L",
                                //     "link_berkas"   => "#"
                                // ),
                                // array(
                                //     "nama_berkas"   => "ALOKASI & REALISASI",
                                //     "link_berkas"   => "#"
                                // )
                            )
                        ),
                        // array(
                        //     "tahun"     => "2022",
                        //     "berkas"  => array(
                        //         array(
                        //             "nama_berkas"   => "RENSTRA/RAP/RAK",
                        //             "link_berkas"   => "lakip_files/REVISI RENCANA AKSI Dit. Fasyankes 2020 - 2024.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "PERJANJIAN KINERJA",
                        //             "link_berkas"   => "lakip_files/PK Direktur TA 2022.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "LAKIP",
                        //             "link_berkas"   => "lakip_files/LAKIP Dit. Fasyankes TA 2022.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "RENCANA KERJA K/L",
                        //             "link_berkas"   => "lakip_files/Rencana Kerja Fasyankes.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "ALOKASI & REALISASI",
                        //             "link_berkas"   => "lakip_files/Alokasi dan Realisasi fasyankes.pdf"
                        //         )
                        //     )
                        // ),
                        // array(
                        //     "tahun"     => "2021",
                        //     "berkas"  => array(
                        //         array(
                        //             "nama_berkas"   => "RENSTRA/RAP/RAK",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_rak_2021.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "PERJANJIAN KINERJA",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_pk_2021.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "LAKIP",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_lakip_2021.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "RENCANA KERJA K/L",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_renja_2021.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "ALOKASI & REALISASI",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_alokasi_realisasi_2021.pdf"
                        //         )
                        //     )
                        // ),
                        // array(
                        //     "tahun"     => "2020",
                        //     "berkas"  => array(
                        //         array(
                        //             "nama_berkas"   => "RENSTRA/RAP/RAK",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_rak_2020.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "PERJANJIAN KINERJA",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_pk_2020.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "LAKIP",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_lakip_2020.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "RENCANA KERJA K/L",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_renja_2020.pdf"
                        //         ),
                        //         array(
                        //             "nama_berkas"   => "ALOKASI & REALISASI",
                        //             "link_berkas"   => "lakip_files/direktorat_fasilitas_pelayanan_kesehatan_alokasi_realisasi_2020.pdf"
                        //         )
                        //     )
                        // )
                    )
                )
            )
        );
        return $array;
    }
}
