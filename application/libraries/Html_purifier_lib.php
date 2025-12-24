<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Html_purifier_lib {

    protected $ci;
    protected $purifier;

    public function __construct()
    {
        $this->ci =& get_instance();
        require_once APPPATH . 'third_party/htmlpurifier/HTMLPurifier.auto.php';

        $config = HTMLPurifier_Config::createDefault();

        // masukkan tag html yang diizinkan
        $config->set('HTML.Allowed', 'p,b,i,em,strong,a[href|title],ul,ol,li,br,img[src|alt|width|height|title],h1,h2,h3,h4,h5,h6');
        $config->set('URI.Base', base_url()); // Penting untuk URL relatif

        // Jika Anda ingin mengaktifkan cache (disarankan untuk produksi)
        // Pastikan direktori ini writable oleh web server
        // $config->set('Cache.SerializerPath', APPPATH . 'cache/htmlpurifier');
        // if (!is_dir(APPPATH . 'cache/htmlpurifier')) {
        //     mkdir(APPPATH . 'cache/htmlpurifier', 0777, TRUE);
        // }


        $this->purifier = new HTMLPurifier($config);
    }

    /**
     * Membersihkan string HTML dari kode berbahaya
     *
     * @param string $dirty_html HTML yang akan dibersihkan
     * @return string HTML yang sudah bersih
     */
    public function purify($dirty_html)
    {
        return $this->purifier->purify($dirty_html);
    }

    /**
     * Mengatur konfigurasi HTML Purifier secara dinamis
     *
     * @param HTMLPurifier_Config $config Objek konfigurasi HTMLPurifier
     */
    public function set_config(HTMLPurifier_Config $config)
    {
        $this->purifier = new HTMLPurifier($config);
    }

    /**
     * Mengembalikan objek konfigurasi HTMLPurifier untuk kustomisasi lebih lanjut
     *
     * @return HTMLPurifier_Config
     */
    public function get_config()
    {
        return $this->purifier->config;
    }
}