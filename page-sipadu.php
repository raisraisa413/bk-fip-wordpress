<?php
/**
 * Template Name: SI-PADU-BK — Pendaftaran Ujian
 * Description: Template halaman resmi SI-PADU-BK Prodi BK FIP UNM
 *              (Pendaftaran Ujian Proposal & Ujian Hasil, Lacak Status, Revisi & Cetak Bukti)
 *              terintegrasi dengan modul includes/ppb-sipadu.php di bk-connect-core.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('DONOTCACHEPAGE')) {
    define('DONOTCACHEPAGE', true);
}

get_header();
?>

<div class="bk-page-wrapper" style="width:100%;min-height:100vh;background-color:var(--bg-canvas, #FAF8F5);font-family:var(--font-sans, 'Plus Jakarta Sans', sans-serif);color:var(--ink, #111827);">

    <!-- =================================================================== -->
    <!-- 1. HERO HEADER: SI-PADU-BK PRODI BK FIP UNM                         -->
    <!-- =================================================================== -->
    <header class="bk-page-head">
        <div class="bk-container">
            <nav class="bk-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo esc_url(home_url('/layanan/')); ?>">Layanan &amp; Lab BK</a>
                <span aria-hidden="true">/</span>
                <span>SI-PADU-BK</span>
            </nav>
            <h1>SI-PADU-BK &mdash; Pendaftaran Ujian</h1>
            <p class="bk-page-lead">
                Sistem Pendataan Terpadu Prodi Bimbingan dan Konseling FIP UNM untuk pendaftaran <strong>Ujian Proposal</strong> dan <strong>Ujian Hasil</strong>. Seluruh berkas tersimpan langsung ke Google Drive jurusan secara aman dan dapat dilacak dengan kode tracking.
            </p>
        </div>
    </header>

    <!-- =================================================================== -->
    <!-- 2. MAIN WORKSPACE: DELEGATED TO ppb_render_sipadu_portal_shortcode  -->
    <!-- =================================================================== -->
    <section class="bk-band">
        <div class="bk-container">
            <?php
            if (function_exists('ppb_render_sipadu_portal_shortcode')) {
                echo ppb_render_sipadu_portal_shortcode(['hero' => '0']);
            } elseif (shortcode_exists('ppb_sipadu_portal')) {
                echo do_shortcode('[ppb_sipadu_portal hero="0"]');
            } else {
                ?>
                <div class="bk-empty">
                    <h2 style="font-family:var(--font-display, 'Fraunces', Georgia, serif);margin:0 0 8px;">Modul SI-PADU-BK Belum Aktif</h2>
                    <p style="margin:0;">Mohon aktifkan plugin <strong>BK Connect Suite &amp; PPB Engine (bk-connect-core)</strong> agar formulir pendaftaran Ujian Proposal dan Ujian Hasil dapat ditampilkan.</p>
                </div>
                <?php
            }
            ?>
        </div>
    </section>

</div>

<?php get_footer(); ?>
