<?php
/**
 * The template for displaying all pages - 100% Full-Width matching Local WP
 */

if (!defined('ABSPATH')) exit;

get_header();

// Disable wpautop to prevent rogue <p> and <br> tags from breaking CSS Grids and buttons
remove_filter('the_content', 'wpautop');

if (have_posts()) : while (have_posts()) : the_post();
    global $post, $wpdb;
    $content = get_the_content();
    $current_slug = $post->post_name;
    $parent_slug = $post->post_parent ? get_post_field('post_name', $post->post_parent) : '';

    // FAILSAFE: If content in DB lacks 'bk-page-wrapper' and 'elementor',
    // or is empty/truncated, automatically restore the full rich content from pages-data.json!
    $has_modern_markup = (strpos($content, 'bk-page-wrapper') !== false || strpos($content, 'elementor') !== false);
    $is_empty = empty(trim(strip_tags($content))) || strlen(trim($content)) < 100;

    $can_manual_sync = function_exists('ppb_can_manual_sync')
        ? ppb_can_manual_sync()
        : (is_user_logged_in() && current_user_can('manage_options') && !empty($_GET['ppb_sync_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['ppb_sync_nonce'])), 'ppb_sync_pages_action'));

    $req_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $req_slug = basename($req_path);
    $is_dosen = ($current_slug === 'dosen' || strpos($current_slug, 'dosen-') === 0 || $req_path === 'profil/dosen' || $req_path === 'dosen');
    $needs_dosen_refresh = ($is_dosen && (strpos($content, 'bk-dosen-card-name') === false || strpos($content, 'bk-dosen-dossier-data') !== false || strlen($content) < 1000 || ($can_manual_sync && isset($_GET['refresh_dosen']))));

    // Load pages-data.json for precise matching
    $json_file = get_template_directory() . '/pages-data.json';
    $target_page = null;
    if (file_exists($json_file)) {
        $pages_data = json_decode(file_get_contents($json_file), true);
        if (is_array($pages_data)) {
            // Priority 1: Match full path e.g. profil/struktur, profil/roadmap
            foreach ($pages_data as $p) {
                $p_full = !empty($p['parent_slug']) ? $p['parent_slug'] . '/' . $p['slug'] : $p['slug'];
                if ($p_full === $req_path) {
                    $target_page = $p;
                    break;
                }
            }
            // Priority 2: Match current_slug or req_slug
            if (!$target_page) {
                foreach ($pages_data as $p) {
                    $matches_slug = ($p['slug'] === $current_slug || $p['slug'] === $req_slug || ($is_dosen && $p['slug'] === 'dosen') || ($p['slug'] === 'struktur' && strpos($current_slug, 'struktur') !== false));
                    if ($matches_slug) {
                        if (!empty($parent_slug) && !empty($p['parent_slug']) && $p['parent_slug'] === $parent_slug) {
                            $target_page = $p;
                            break;
                        } elseif (empty($parent_slug) && empty($p['parent_slug'])) {
                            $target_page = $p;
                            break;
                        } elseif (!$target_page) {
                            $target_page = $p;
                        }
                    }
                }
            }
        }
    }

    $clean_target_content = $target_page ? str_replace(array('http://bk-fip.local/', 'https://bk-fip.local/'), '/', $target_page['content']) : '';
    $is_wfie_edited = !empty(get_post_meta($post->ID, '_wfie_custom_edited', true));
    $is_truncated = (!$is_wfie_edited && $target_page && strlen($content) < (strlen($clean_target_content) - 100));
    $is_corrupted = (!$is_wfie_edited && $target_page && $target_page['slug'] === 'struktur' && strpos($content, 'Bagan Kepemimpinan') === false);
    $is_roadmap_corrupted = (!$is_wfie_edited && $target_page && $target_page['slug'] === 'roadmap' && strpos($content, '3 Pilar Kepakaran') === false);
    $is_legacy_layout = (!$is_wfie_edited && $target_page && strpos($clean_target_content, 'bk-page-head') !== false && (strpos($content, 'bk-page-head') === false || strpos($content, 'bk-subnav-sticky-wrap') !== false));
    $force_refresh = (!$is_wfie_edited && (($can_manual_sync && (!empty($_GET['refresh_pages']) || !empty($_GET['sync_ppb_content']))) || get_option('ppb_content_synced_version', '') !== '21.7')) || ($can_manual_sync && !empty($_GET['force_reset_wfie']));

    if ((!$has_modern_markup && !$is_wfie_edited) || $is_empty || $needs_dosen_refresh || $is_truncated || $is_corrupted || $is_roadmap_corrupted || $is_legacy_layout || $force_refresh) {
        if ($target_page) {
            $content = $clean_target_content;
            // Instantly repair in database
            $wpdb->update(
                $wpdb->posts,
                array(
                    'post_content'      => $content,
                    'post_status'       => 'publish',
                    'post_modified'     => current_time('mysql'),
                    'post_modified_gmt' => current_time('mysql', 1)
                ),
                array('ID' => $post->ID)
            );
            clean_post_cache($post->ID);
        }
    }
    if ($is_dosen || strpos($content, 'bk-dosen-grid') !== false) {
        $GLOBALS['bk_has_dosen_roster'] = true;
    }
    ?>

    <main class="flex-grow w-full" style="width:100%;margin:0;padding:0;overflow-x:hidden;">
        <?php
        // Render full-width layout matching local WP 1:1
        if (strpos($content, 'bk-page-wrapper') !== false || strpos($content, 'bk-section') !== false || strpos($content, 'elementor') !== false) {
            echo apply_filters('the_content', $content);
        } else {
            // Full-width editorial fallback matching Scholaro design
            ?>
            <div class="bk-page-wrapper" style="width:100%;min-height:80vh;background:#FAF8F5;color:#1F2937;font-family:'Plus Jakarta Sans',sans-serif;line-height:1.6;margin:0;padding:0;">
                <!-- Hero Header Band -->
                <section style="position:relative;overflow:hidden;background:#0D3B22;color:#ffffff;padding:var(--bk-top-clearance, 36px) 0 45px;font-family:'Plus Jakarta Sans',sans-serif;width:100%;">
                    <div class="bk-container" style="position:relative;">
                        <div style="display:inline-flex;align-items:center;gap:7px;padding:5px 14px;border-radius:9999px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);color:#F5B82E;font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;margin-bottom:14px;">
                            <span>Jurusan PPB FIP UNM</span>
                        </div>
                        <h1 style="font-family:'Fraunces',Georgia,serif;font-size:clamp(28px, 4vw, 44px);color:#ffffff;margin:0;font-weight:600;line-height:1.2;">
                            <?php the_title(); ?>
                        </h1>
                    </div>
                </section>
                <!-- Body Content -->
                <section style="width:100%;padding:40px 0 60px;">
                    <div class="bk-container"><div style="background:#ffffff;border:1px solid #D4E3D8;border-radius:24px;padding:clamp(24px, 4vw, 44px);box-shadow:0 6px 24px rgba(0,0,0,0.04);font-size:15px;line-height:1.8;color:#374151;">
                        <?php echo apply_filters('the_content', $content); ?>
                    </div>
                </div></section>
            </div>
            <?php
        }
        ?>
    </main>
    <?php
endwhile; endif;

get_footer();
