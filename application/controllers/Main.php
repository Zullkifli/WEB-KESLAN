<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Main extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Infografis_model');
        $this->load->model('Berita_model');
        $this->load->model('App_model');
        $this->load->model('Unduhan_model');
        $this->load->model('Video_model');
        $this->load->model('Kalender_model');
        $this->load->model('Kunjungan_model');
        $this->load->model('Foto_model');
        $this->load->model('Artikel_model');
        $this->load->helper(array('url', 'download', 'text'));
        $this->load->helper('tgl_indo_helper');
        $this->load->library('html_purifier_lib');
    }

    public function index()
    {
        $this->Kunjungan_model->hits();
        $data['infografis'] = $this->Infografis_model->select(5, 0);
        foreach ( $data['infografis']  as $x) {
            $x['nama'] = htmlspecialchars($x['nama'], ENT_QUOTES, 'UTF-8');
            $x['url_infografis'] = htmlspecialchars($x['url_infografis'], ENT_QUOTES, 'UTF-8');
        }

        // $berita = 
        $data['berita'] = $this->Berita_model->select(6, 0);
        foreach ($data['berita']  as $a) {
            $a['judul_berita'] = htmlspecialchars($a['judul_berita'], ENT_QUOTES, 'UTF-8');
            $a['isi_berita'] = $this->html_purifier_lib->purify($a['isi_berita']);
            // $artikel_bersih[] = $a;
        }
        $data['apps'] = $this->App_model->select(10, 0);
        foreach ($data['apps']  as $b) {
            $b['nama_singkat_app'] = htmlspecialchars($b['nama_singkat_app'], ENT_QUOTES, 'UTF-8');
            $b['narasi_singkat'] = $this->html_purifier_lib->purify($b['narasi_singkat']);
            $b['url_app'] = htmlspecialchars($b['url_app'], ENT_QUOTES, 'UTF-8');
            $b['url_image'] = htmlspecialchars($b['url_image'], ENT_QUOTES, 'UTF-8');
        }
        // var_dump($data['apps']);
        $data['unduhan'] = $this->Unduhan_model->select(3, 0);
        foreach ($data['unduhan'] as $c) {
            $c['nama_unduhan'] = htmlspecialchars($c['nama_unduhan'], ENT_QUOTES, 'UTF-8');
            $c['isi_unduhan'] = $this->html_purifier_lib->purify($c['isi_unduhan']);
        }
        $data['video'] = $this->Video_model->select(4, 0);
        foreach (  $data['video']  as $d) {
            $d['nama_video'] = htmlspecialchars($d['nama_video'], ENT_QUOTES, 'UTF-8');
            $d['isi_video'] = $this->html_purifier_lib->purify($d['isi_video']);
            $d['url_video'] = htmlspecialchars($d['url_video'], ENT_QUOTES, 'UTF-8');
        } 
        // $data['foto'] = $this->Foto_model->select(3, 0);
        $data['foto'] = $this->Foto_model->select(3, 0, [2,3]);
        foreach ( $data['foto']  as $e) {
            $e['nama_foto'] = htmlspecialchars($e['nama_foto'], ENT_QUOTES, 'UTF-8');
            $e['isi_foto'] = $this->html_purifier_lib->purify($e['isi_foto']);
        }
        $data['kalender'] = $this->Kalender_model->select(3, 0);
        foreach ($data['kalender']  as $f) {
            $f['title'] = htmlspecialchars($f['title'], ENT_QUOTES, 'UTF-8');
            $f['isi_kegiatan'] = $this->html_purifier_lib->purify($f['isi_kegiatan']);
        }
        $data['infoSertaMerta'] = $this->Unduhan_model->selectInformasiSertaMertaForHomepage();
        foreach ($data['infoSertaMerta'] as $g) {
            $g['nama'] = htmlspecialchars($g['nama'], ENT_QUOTES, 'UTF-8');
            $g['slug'] = htmlspecialchars($g['slug'], ENT_QUOTES, 'UTF-8');
            $g['isi'] = htmlspecialchars($g['isi'], ENT_QUOTES, 'UTF-8');
            $g['url_image'] = htmlspecialchars($g['url_image'], ENT_QUOTES, 'UTF-8');
            $g['url_unduhan'] = $this->html_purifier_lib->purify($g['url_unduhan']);
        }
        $data['upt'] = $this->db->get('upt')->result();
        foreach ($data['upt'] as $h) {
            $h->logo = htmlspecialchars($h->logo, ENT_QUOTES, 'UTF-8');
            $h->nama_satker = htmlspecialchars($h->nama_satker, ENT_QUOTES, 'UTF-8');
            $h->web = htmlspecialchars($h->web, ENT_QUOTES, 'UTF-8');
        }
        
        // Code aman dari serangan XSS
        $data['artikel'] = $this->bersihkan_artikel($this->Artikel_model->selectpublish(4, 0));
        
        $this->output->set_header(
                "Content-Security-Policy: " .
                "default-src 'self'; " .
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://code.jquery.com https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://stackpath.bootstrapcdn.com https://maxcdn.bootstrapcdn.com https://website-widgets.pages.dev; " .
                "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.datatables.net https://cdn.jsdelivr.net https://stackpath.bootstrapcdn.com https://maxcdn.bootstrapcdn.com; " .
                "font-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com https://maxcdn.bootstrapcdn.com https://cdnjs.cloudflare.com; " .
                "img-src 'self' data: https://keslan.kemkes.go.id; " .
                "frame-src https://www.youtube.com; " .
                "connect-src 'self';"
            );

        $this->render_page('beranda', $data);
    }

    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['judul_artikel'] = htmlspecialchars($a['judul_artikel'], ENT_QUOTES, 'UTF-8');
            $a['isi_artikel'] = $this->html_purifier_lib->purify($a['isi_artikel']);
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }

    public function read($id_berita)
    {
        $detail = $this->Berita_model->select_filter_by_id_berita($id_berita);
    
        $data['detailberita'] = $detail;
            $detail->judul_berita = htmlspecialchars($detail->judul_berita, ENT_QUOTES, 'UTF-8');
            $detail->isi_berita = $this->html_purifier_lib->purify($detail->isi_berita);
            $detail->penulis = htmlspecialchars($detail->penulis, ENT_QUOTES, 'UTF-8');
          
            $this->Berita_model->hits($id_berita);
            $data['berita'] = $this->Berita_model->select(6, 0);
            foreach ($data['berita']  as $a) {
                $a['judul_berita'] = htmlspecialchars($a['judul_berita'], ENT_QUOTES, 'UTF-8');
                $a['isi_berita'] = $this->html_purifier_lib->purify($a['isi_berita']);
                $artikel_bersih[] = $a;
            }

        $this->render_page('berita_tunggal', $data);
    }


    public function view_unduhan($id_unduhan)
    {
        $data['detailunduhan'] = $this->Unduhan_model->select_filter_by_id_unduhan($id_unduhan);
        $this->Unduhan_model->hits($id_unduhan);
        $data['unduhan'] = $this->Unduhan_model->select(5, 0);
        $this->render_page('unduhan_tunggal', $data);
    }

    public function unduh($file, $id_unduhan)
    {
        // $this->Kunjungan_model->hits();
        $this->Unduhan_model->unduh($id_unduhan);
        force_download('unduhan/' . $file, NULL);
    }

    public function view_video($id_video)
    {
        // $this->Kunjungan_model->hits();
        $data['detailvideo'] = $this->Video_model->select_filter_by_id_video($id_video);
        
            $data['detailvideo']->nama_video = htmlspecialchars($data['detailvideo']->nama_video, ENT_QUOTES, 'UTF-8');
            $data['detailvideo']->isi_video = $this->html_purifier_lib->purify($data['detailvideo']->isi_video);
            $data['detailvideo']->url_video = htmlspecialchars($data['detailvideo']->url_video, ENT_QUOTES, 'UTF-8');
   
        $this->Video_model->hits($id_video);
        $data['video'] = $this->Video_model->select(6, 0);
        foreach (  $data['video']  as $d) {
            $d['nama_video'] = htmlspecialchars($d['nama_video'], ENT_QUOTES, 'UTF-8');
            $d['isi_video'] = $this->html_purifier_lib->purify($d['isi_video']);
            $d['url_video'] = htmlspecialchars($d['url_video'], ENT_QUOTES, 'UTF-8');
        }
        $this->render_page('video_tunggal', $data);
    }
    
    public function view_foto($id_foto)
    {
        // $this->Kunjungan_model->hits();
        $data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
        // foreach ( $data['detailfoto']  as $f) {
            $data['detailfoto'] ['nama_foto'] = htmlspecialchars($data['detailfoto'] ['nama_foto'], ENT_QUOTES, 'UTF-8');
            $data['detailfoto'] ['isi_foto'] = $this->html_purifier_lib->purify($data['detailfoto'] ['isi_foto']);
            $data['detailfoto'] ['url_image'][0] = htmlspecialchars($data['detailfoto'] ['url_image'][0], ENT_QUOTES, 'UTF-8');
            
        // }
        // var_dump(  $data['detailfoto'] );
        $this->Foto_model->hits($id_foto);
        $data['foto'] = $this->Foto_model->select(6, 0);
        foreach ( $data['foto']  as $e) {
            $e['nama_foto'] = htmlspecialchars($e['nama_foto'], ENT_QUOTES, 'UTF-8');
            $e['isi_foto'] = $this->html_purifier_lib->purify($e['isi_foto']);
        }
        $this->render_page('foto_tunggal', $data);
    }

    public function view_artikel($id_artikel)
    {
        // Catat log
        // $this->Kunjungan_model->hits();
        $this->Artikel_model->hits($id_artikel);

        // Code tidak aman XSS
        // $data['detailartikel'] = $this->Artikel_model->select_filter_by_id_artikel($id_artikel);

        // Code aman dari serangan XSS
        $data['detailartikel'] = $this->bersihkan_artikel($this->Artikel_model->select_filter_by_id_artikel($id_artikel));

        // Code tidak aman XSS
        // $data['artikel'] = $this->Artikel_model->selecttunggal(6, 0, $id_artikel);

        // Code aman XSS
        $data['artikel'] = $this->bersihkan_artikel($this->Artikel_model->selecttunggal(6, 0, $id_artikel));
        
        // Tampilkan halaman
        $this->render_page('artikel_tunggal', $data);
    }
}
