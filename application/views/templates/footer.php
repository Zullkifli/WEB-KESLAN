<style>
  .footer {
    left: 0;
    bottom: 0;
    width: 100%;
    background-color: #1f2937;
  }

  .bg-green-600 {
    background-color: #61c3a2;
  }

  @media only screen and (max-width: 600px) {
    .hidden {
      display: none;
    }

    .logofooter {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
  }


  .btnInstagram {
    padding-top: 5px !important;
    padding-left: 8px !important;
    padding-right: 8px !important;
    padding-bottom: 5px !important;
    background-color: #C13584;
    color: white;
  }

  .btnFacebook {
    padding-top: 5px !important;
    padding-left: 8px !important;
    padding-right: 8px !important;
    padding-bottom: 5px !important;
    background-color: #4267B2;
    color: white;
  }

  .btnYoutube {
    padding-top: 5px !important;
    padding-left: 8px !important;
    padding-right: 8px !important;
    padding-bottom: 5px !important;
    background-color: #db4a39;
    color: white;
  }

  .btnTwitter {
    padding-top: 5px !important;
    padding-left: 8px !important;
    padding-right: 8px !important;
    padding-bottom: 5px !important;
    background-color: #1DA1F2;
    color: white;
  }

  .maskot {
        position: fixed;
        bottom: 30px;
        right: 20px;
        width: 100px; 
        height: auto;
        z-index: 1000; 
        /* animation: bounce 2s infinite; */
    }
    @keyframes shake {
      0% { transform: translate(1px, 1px) rotate(0deg); }
      10% { transform: translate(-1px, -2px) rotate(-1deg); }
      20% { transform: translate(-3px, 0px) rotate(1deg); }
      30% { transform: translate(3px, 2px) rotate(0deg); }
      40% { transform: translate(1px, -1px) rotate(1deg); }
      50% { transform: translate(-1px, 2px) rotate(-1deg); }
      60% { transform: translate(-3px, 1px) rotate(0deg); }
      70% { transform: translate(3px, 1px) rotate(-1deg); }
      80% { transform: translate(-1px, -1px) rotate(1deg); }
      90% { transform: translate(1px, 2px) rotate(0deg); }
      100% { transform: translate(1px, -2px) rotate(-1deg); }
    }

    .maskot:hover {
      animation: shake 2s; /* Durasi animasi 0.5 detik */
      animation-iteration-count: infinite; /* Animasi berulang terus-menerus */
    }

    .social-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px;
      margin-right: 5px;
      border-radius: 50%;
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      transition: all 0.3s ease;
      width: 40px;
      height: 40px;
    }

    .social-btn svg {
      width: 20px;
      height: 20px;
      fill: #000;
      transition: fill 0.3s ease;
    }

    .social-btn:hover {
      background-color: #61c3a2;
      border-color: #61c3a2;
    }

    .social-btn:hover svg {
      fill: #ffffff;
    }
</style>


<div class="footer">
<a href="https://keslan.kemkes.go.id/pusatbantuan">
    <img src="<?php echo base_url('img/maskot.png'); ?>" class="maskot" alt="Maskot" onclick="window.location.href='https://keslan.kemkes.go.id/pusatbantuan';">
</a>
  <div class="container pt-5 pb-5">
    <div class="row">

      <div class="col-md-5 ">
        <div class="logofooter">
          <img style="background-size; width:240px;" src="https://keslan.kemkes.go.id/img/logo putih.png" />
        </div>

        <div style="color: white; display: flex;" class="mt-3">
          <i style="width:20px; height:20px; display: flex;" class="mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
            </svg>
          </i>
          Jl. HR. Rasuna Said Blok X-5 Kav. 4 - 9, Kuningan, RT.1/RW.2, Kuningan, Kuningan Tim., Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12950
        </div>

        <div style="color: white; display: flex;" class="mt-3">
          <i style="width:20px; height:20px; display: flex;" class="mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
              <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
            </svg>
          </i>
          humas.keslan@kemkes.go.id
          humas.keslan@gmail.com
        </div>

        <!--<div style="color: white; display: flex;" class="mt-3">
          <i style="width:20px; height:20px; display: flex;" class="mr-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
            </svg>
          </i>
          021-5222432
        </div>-->
        </h5>

        <!-- <div class=" mt-3">
          <a href="https://www.youtube.com/channel/UCj_NnsqEVURJycqjWzVpRSA" class="btn btnYoutube" target="_blank"><i class="fa fa-youtube fa-lg" aria-hidden="true"></i></a>
          <a href="https://id-id.facebook.com/ditjen.yankes" class="btn btnFacebook" target="_blank"><i class="fa fa-facebook fa-lg" aria-hidden="true"></i></a>
          <a href="https://twitter.com/ditjenyankes" class="btn btnTwitter" target="_blank"><i class="fa fa-twitter fa-lg" aria-hidden="true"></i></a>
        </div> -->
        <div class="mt-3">
          <a href="https://www.youtube.com/channel/UCj_NnsqEVURJycqjWzVpRSA" class="social-btn" target="_blank" aria-label="YouTube">
            <!-- YouTube -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path d="M21.8 8s-.2-1.5-.8-2.1c-.8-.8-1.6-.8-2-0.9C16.3 5 12 5 12 5s-4.3 0-7 .1c-.4 0-1.2.1-2 .9C2.4 6.5 2.2 8 2.2 8S2 9.6 2 11.1v1.8C2 14.4 2.2 16 2.2 16s.2 1.5.8 2.1c.8.8 1.8.8 2.3.9 1.7.1 6.7.1 6.7.1s4.3 0 7-.1c.4 0 1.2-.1 2-.9.6-.6.8-2.1.8-2.1s.2-1.6.2-3.1v-1.8C22 9.6 21.8 8 21.8 8zM9.8 14.7V9.3l5 2.7-5 2.7z"/>
            </svg>
          </a>

          <a href="https://id-id.facebook.com/ditjen.yankes" class="social-btn" target="_blank" aria-label="Facebook">
            <!-- Facebook -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path d="M22 12a10 10 0 1 0-11.6 9.9v-7H8v-3h2.4V9.5c0-2.4 1.4-3.8 3.5-3.8 1 0 2 .1 2 .1v2.3h-1.1c-1.1 0-1.4.7-1.4 1.3V12H16l-.4 3h-2.8v7A10 10 0 0 0 22 12"/>
            </svg>
          </a>

          <a href="https://twitter.com/ditjenyankes" class="social-btn" target="_blank" aria-label="X (Twitter)">
            <!-- X / Twitter -->
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
              <path d="M18.244 2H21l-6.43 7.36L21 22h-5.975l-4.676-6.515L5.123 22H2.36l6.86-7.84L2.36 2h6.094l4.228 6.02L18.244 2zM17.2 20.3l1.5-1.67L7.17 4.3H5.54l11.66 16z"/>
            </svg>
          </a>
        </div>

      </div>

      <div class="col-md-5 hidden">
        <h4 class="font-bold" style="color: white;">Satuan Kerja</h4>
        <ul class="text-sm">
          <li class="mt-2 text-gray-300 hover:text-white min-w-max"><a style="color: white;font-size: 14px" href="<?php echo base_url('profil/satker/Sekretariat Direktorat Jenderal Kesehatan Lanjutan') ?>">Sekretariat Direktorat Jenderal Kesehatan Lanjutan</a></li>
          <li class="mt-2 text-gray-300 hover:text-white min-w-max"><a style="color: white;font-size: 14px" href="<?php echo base_url('profil/satker/Direktorat Pelayanan Klinis') ?>">Direktorat Pelayanan Klinis</a></li>
          <li class="mt-2 text-gray-300 hover:text-white min-w-max"><a style="color: white;font-size: 14px" href="<?php echo base_url('profil/satker/Direktorat Pengembangan Pelayanan Kesehatan Rujukan') ?>">Direktorat Pengembangan Pelayanan Kesehatan Rujukan</a></li>
          <li class="mt-2 text-gray-300 hover:text-white min-w-max"><a style="color: white;font-size: 14px" href="<?php echo base_url('profil/satker/Direktorat Tata Kelola Pelayanan Kesehatan Rujukan') ?>">Direktorat Tata Kelola Pelayanan Kesehatan Rujukan</a></li>
          <li class="mt-2 text-gray-300 hover:text-white min-w-max"><a style="color: white;font-size: 14px" href="<?php echo base_url('profil/satker/Direktorat Fasilitas Pelayanan Kesehatan Rujukan') ?>">Direktorat Fasilitas Pelayanan Kesehatan Rujukan</a></li>
          <li class="mt-2 text-gray-300 hover:text-white min-w-max"><a style="color: white;font-size: 14px" href="<?php echo base_url('profil/satker/Direktorat Mutu Pelayanan Kesehatan Rujukan') ?>">Direktorat Mutu Pelayanan Kesehatan Rujukan</a></li>
          <li class="mt-2 text-gray-300 hover:text-white min-w-max"><a style="color: white;font-size: 14px" href="<?php echo base_url('upt') ?>">Unit Pelaksana Tugas Pelayanan Kesehatan</a></li>
        </ul>
      </div>

      <div class="col-md-2 hidden">
        <h4 class="font-bold" style="color: white;">Link Cepat</h4>
        <ul class="text-sm">
          <li class="text-gray-300 hover:text-white"><a style="color: white;font-size: 16px" href="https://keslan.kemkes.go.id/">Beranda</a></li>
          <li class="mt-2 text-gray-300 hover:text-white"><a style="color: white;font-size: 14px" href="#">Kebijakan</a></li>
          <li class="mt-2 text-gray-300 hover:text-white"><a style="color: white;font-size: 14px" href="https://keslan.kemkes.go.id/pusatbantuan">FAQ</a></li>
          <li class="mt-2 text-gray-300 hover:text-white"><a style="color: white;font-size: 14px" href="https://keslan.kemkes.go.id/sitemap">Peta Situs</a></li>
          <li class="mt-2 text-gray-300 hover:text-white"><a style="color: white;font-size: 14px" href="https://keslan.kemkes.go.id/contact">Hubungi Kami</a></li>
        </ul>
      </div>

    </div>
  </div>
  <div class="px-5 lg:px-40 text-center w-full bg-green-600 text-white text-xs py-2" style="color: white; font-size: 13px">
    <i class="fa fa-copyright" aria-hidden="true"></i> 2011-2025 Direktorat Jenderal Kesehatan Lanjutan - Kementerian Kesehatan Republik Indonesia
  </div>
</div>
</div>
</div>
<!-- <script src="https://website-widgets.pages.dev/dist/sienna.min.js" defer></script> -->
 <script src="https://cdn.jsdelivr.net/npm/sienna-accessibility@latest/dist/sienna-accessibility.umd.js" defer></script>