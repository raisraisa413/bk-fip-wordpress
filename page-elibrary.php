<?php
/**
 * Template Name: E-Library & Repositori Modul
 * Description: Template halaman Perpustakaan Digital Interaktif Prodi BK FIP UNM
 *              (Artikel, Modul Pembelajaran, Pedoman, Asesmen, Video Pembelajaran & Media)
 *              terintegrasi dengan modul ppb-elibrary.php di bk-connect-core.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="bk-page-wrapper" style="width:100%;min-height:100vh;background-color:var(--canvas, #FAF8F5);font-family:var(--font-sans, 'Plus Jakarta Sans', sans-serif);color:var(--ink, #142219);">

    <!-- =================================================================== -->
    <!-- 1. HERO HEADER: E-LIBRARY & REPOSITORI DIGITAL PRODI BK             -->
    <!-- =================================================================== -->
    <header class="bk-page-head">
        <div class="bk-container">
            <div class="bk-crumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                <span>/</span>
                <a href="<?php echo esc_url(home_url('/layanan/')); ?>">Layanan &amp; Lab BK</a>
                <span>/</span>
                <span>E-Library &amp; Repositori Digital</span>
            </div>
            <h1>E-Library &amp; Repositori Digital Prodi BK</h1>
            <p class="bk-page-lead">
                Akses terbuka artikel edukatif, modul praktikum laboratorium, pedoman akademik PPL &amp; tugas akhir, instrumen asesmen psikologis, video pembelajaran, dan media referensi sivitas akademika Jurusan PPB / Prodi BK FIP UNM — lengkap dengan ruang diskusi interaktif.
            </p>
        </div>
    </header>

    <!-- =================================================================== -->
    <!-- 2. MAIN WORKSPACE: DELEGATED TO ppb_render_elibrary_workspace_html() -->
    <!-- =================================================================== -->
    <section class="bk-band">
        <div class="bk-container">
            <?php
            if (function_exists('ppb_render_elibrary_workspace_html')) {
                echo ppb_render_elibrary_workspace_html(true);
            } else {
                ?>
                <div class="bk-empty">
                    <h2 class="bk-fd" style="margin:0 0 8px;">Modul E-Library Belum Aktif</h2>
                    <p style="margin:0;">Mohon aktifkan plugin <strong>BK Connect Suite &amp; PPB Engine (bk-connect-core)</strong> agar katalog E-Library, video pembelajaran, dan kolom diskusi interaktif dapat ditampilkan.</p>
                </div>
                <?php
            }
            ?>
        </div>
    </section>

</div>

<?php get_footer(); ?>
