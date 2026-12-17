<footer id="footer" class="footer bg-overlay">
    <div class="footer-main">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 footer-widget footer-about">
                    <h3 class="widget-title">Tentang Desa Mancagar</h3>
                    <img class="footer-logo" src="{{ asset('site-assets/footer.png') }}" alt="Desa Mancagar" style="width:144px; height:auto;" />
                    <p class="sidesa-footer-desc">
                        Portal resmi Pemerintah Desa Mancagar untuk keterbukaan informasi, pengenalan potensi lokal, UMKM, serta layanan publik berbasis digital.
                    </p>
                    <p class="sidesa-footer-address">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <span>Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan, Jawa Barat</span>
                    </p>
                </div>

                <div class="col-lg-2 col-md-6 footer-widget">
                    <h3 class="widget-title">Jelajah Publik</h3>
                    <ul class="list-arrow">
                        <li><a href="/visimisi">Visi &amp; Misi Desa</a></li>
                        <li><a href="{{ route('aparatur') }}">Aparatur Desa</a></li>
                        <li><a href="{{ route('potensi_desa') }}">Potensi Desa</a></li>
                        <li><a href="{{ route('produk.index') }}">Katalog UMKM</a></li>
                        <li><a href="{{ route('galery_main') }}">Galeri Kegiatan</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 footer-widget">
                    <h3 class="widget-title">Layanan &amp; Informasi</h3>
                    <ul class="list-arrow">
                        <li><a href="{{ route('surat') }}">Surat Keterangan (SKTM, SKU, Domisili)</a></li>
                        <li><a href="{{ route('penduduk') }}">Infografis Kependudukan</a></li>
                        <li><a href="{{ route('berita_main') }}">Berita &amp; Pengumuman</a></li>
                        <li><a href="{{ route('elearning.index') }}">E-Learning Masyarakat</a></li>
                        <li><a href="/panduan">Panduan Layanan</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 footer-widget">
                    <h3 class="widget-title">Jam Pelayanan</h3>
                    <div class="working-hours sidesa-footer-hours">
                        <p class="sidesa-footer-hours-note">Pelayanan tatap muka di Kantor Pemerintah Desa Mancagar dibuka setiap hari kerja.</p>
                        <div class="sidesa-hours-row">
                            <span>Senin - Jumat</span>
                            <strong>08.00 - 15.00 WIB</strong>
                        </div>
                        <div class="sidesa-hours-row">
                            <span>Sabtu, Minggu &amp; Libur</span>
                            <strong>Tutup</strong>
                        </div>
                        <div class="sidesa-hours-row sidesa-hours-row--online">
                            <span>Portal &amp; Chatbot</span>
                            <strong>Online 24 Jam</strong>
                        </div>
                        <a href="/kontak" class="sidesa-footer-contact-link">
                            <i class="fa fa-envelope-o" aria-hidden="true"></i> Hubungi Kantor Desa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="text-center">
                    <div class="copyright-info">
                        &copy; {{ date('Y') }} Pemerintah Desa Mancagar, Kec. Lebakwangi, Kab. Kuningan. Seluruh hak cipta dilindungi.
                    </div>
                </div>
            </div>

            <div id="back-to-top" data-spy="affix" data-offset-top="10" class="back-to-top affix">
                <button type="button" class="btn btn-primary" title="Kembali ke Atas" aria-label="Kembali ke Atas">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="12" y1="19" x2="12" y2="5"></line>
                        <polyline points="5 12 12 5 19 12"></polyline>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</footer>
