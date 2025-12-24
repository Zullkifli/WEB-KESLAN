<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lakipkeslan_model extends CI_Model
{

    public function get()
    {
        $array = array(
            "data"    => array(
                array(
                    "satker"   => "Direktorat Jenderal Kesehatan Lanjutan",
                    "lakipkeslan"    => array(
                        array(
                            "tahun"     => "Semester 1 Tahun 2025",
                            "berkas"  => array(
                                array(
                                    "nama_berkas"   => "RENSTRA/RAP/RAK",
                                    "link_berkas"   => "lakip_files/Revisi RAP Yankes 2022-2024.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "PERJANJIAN KINERJA",
                                    "link_berkas"   => "lakip_files/05 PK 2025 Dirjen Keslan.pdf"
                                ),
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/LAKIP Ditjen Keslan Semester 1 Tahun 2025-1.pdf"
                                ),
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
                    )
                ),
                array(
                    "satker"   => "Sekretariat Direktorat Jenderal Kesehatan Lanjutan",
                    "lakipkeslan" => array(
                        array(
                            "tahun"  => "2025",
                            "berkas" => array(
                                array(
                                    "nama_berkas" => "Tidak ada berkas",
                                    "link_berkas" => null
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Pelayanan Klinis",
                    "lakipkeslan" => array(
                        array(
                            "tahun"  => "2025",
                            "berkas" => array(
                                array(
                                    "nama_berkas" => "Tidak ada berkas",
                                    "link_berkas" => null
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Pengembangan Pelayanan Kesehatan Rujukan",
                    "lakipkeslan" => array(
                        array(
                            "tahun"  => "2025",
                            "berkas" => array(
                                array(
                                    "nama_berkas"   => "LAKIP",
                                    "link_berkas"   => "lakip_files/Dit PPKR.pdf"
                                ),
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Tata Kelola Pelayanan Kesehatan Rujukan",
                    "lakipkeslan" => array(
                        array(
                            "tahun"  => "2025",
                            "berkas" => array(
                                array(
                                    "nama_berkas" => "Tidak ada berkas",
                                    "link_berkas" => null
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Fasilitas Pelayanan Kesehatan Rujukan",
                    "lakipkeslan" => array(
                        array(
                            "tahun"  => "2025",
                            "berkas" => array(
                                array(
                                    "nama_berkas" => "Tidak ada berkas",
                                    "link_berkas" => null
                                )
                            )
                        )
                    )
                ),
                array(
                    "satker"   => "Direktorat Mutu Pelayanan Kesehatan Rujukan",
                    "lakipkeslan" => array(
                        array(
                            "tahun"  => "2025",
                            "berkas" => array(
                                array(
                                    "nama_berkas" => "Tidak ada berkas",
                                    "link_berkas" => null
                                )
                            )
                        )
                    )
                )
            )
        );
        return $array;
    }
}
