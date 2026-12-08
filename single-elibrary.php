<?php
/**
 * Template: Single E-Library Collection Detail
 * Description: Halaman detail khusus untuk setiap koleksi E-Library (/e-library/{slug}/)
 *              mencakup pembaca artikel, pemutar video pembelajaran 16:9, pratinjau dokumen,
 *              rating bintang, tombol suka, bookmark, sitasi APA 7th, dan diskusi komentar interaktif.
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$item      = isset($GLOBALS['current_elibrary_item']) && is_array($GLOBALS['current_elibrary_item']) ? $GLOBALS['current_elibrary_item'] : null;
$not_found = isset($GLOBALS['current_elibrary_not_found']) ? (string) $GLOBALS['current_elibrary_not_found'] : '';

if (!empty($item) && function_exists('ppb_render_elibrary_single_html')) {
    echo ppb_render_elibrary_single_html($item);
} else {
    ?>
    <div class="bk-page-wrapper" style="width:100%;min-height:70vh;background-color:var(--canvas, #FAF8F5);font-family:var(--font-sans, 'Plus Jakarta Sans', sans-serif);color:var(--ink, #142219);">
        <header class="bk-page-head">
            <div class="bk-container">
                <div class="bk-crumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                    <span>/</span>
                    <a href="<?php echo esc_url(home_url('/e-library/')); ?>">E-Library BK</a>
                    <span>/</span>
                    <span>Tidak Ditemukan</span>
                </div>
                <h1>Koleksi E-Library Tidak Ditemukan</h1>
                <p class="bk-page-lead">Maaf, koleksi yang Anda cari mungkin telah dipindahkan, masih berstatus draft, atau tautan tidak valid.</p>
            </div>
        </header>

        <section class="bk-band">
            <div class="bk-container">
                <div class="bk-empty" style="max-width:680px;margin:0 auto;">
                    <?php if ($not_found !== '') : ?>
                        <p style="margin:0 0 12px;">Kode atau slug <code><?php echo esc_html($not_found); ?></code> tidak ditemukan pada katalog E-Library Prodi BK FIP UNM.</p>
                    <?php else : ?>
                        <p style="margin:0 0 12px;">Koleksi tidak tersedia saat ini.</p>
                    <?php endif; ?>
                    <a href="<?php echo esc_url(home_url('/e-library/')); ?>" class="bk-btn bk-btn-primary">← Kembali ke Katalog E-Library</a>
                </div>
            </div>
        </section>
    </div>
    <?php
}

get_footer();
