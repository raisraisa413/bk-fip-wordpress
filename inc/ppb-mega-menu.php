<?php
/**
 * PPB MEGA MENU MODULE
 * Modul Pengelolaan Mega Menu Dinamis & Terintegrasi WP-Admin
 * Program Studi Bimbingan dan Konseling FIP UNM
 *
 * @package BK_FIP_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ========================================================================== */
/* 1. HELPER IKON INLINE SVG (INSTANT RENDERING TANPA MENUNGGU CDN / JS)      */
/* ========================================================================== */
if (!function_exists('ppb_get_menu_icon_svg')) {
    /**
     * Mengembalikan SVG icon string berdasarkan identifier icon
     */
    function ppb_get_menu_icon_svg($icon_name, $size = 18, $class = '', $style = '') {
        $icon_name = strtolower(trim((string)$icon_name));
        $s = (int)$size;
        $cls = esc_attr($class);
        $sty = esc_attr($style);
        $common_attrs = "width=\"{$s}\" height=\"{$s}\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"{$cls}\" style=\"{$sty}\"";

        switch ($icon_name) {
            case 'chevron-down':
                return "<svg {$common_attrs}><polyline points=\"6 9 12 15 18 9\"></polyline></svg>";
            case 'chevron-right':
                return "<svg {$common_attrs}><polyline points=\"9 18 15 12 9 6\"></polyline></svg>";
            case 'arrow-right':
                return "<svg {$common_attrs}><line x1=\"5\" y1=\"12\" x2=\"19\" y2=\"12\"></line><polyline points=\"12 5 19 12 12 19\"></polyline></svg>";
            case 'info':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"12\" y1=\"16\" x2=\"12\" y2=\"12\"></line><line x1=\"12\" y1=\"8\" x2=\"12.01\" y2=\"8\"></line></svg>";
            case 'history':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polyline points=\"12 6 12 12 14 14\"></polyline><path d=\"M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8\"></path><path d=\"M3 3v5h5\"></path></svg>";
            case 'target':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"></circle><circle cx=\"12\" cy=\"12\" r=\"6\"></circle><circle cx=\"12\" cy=\"12\" r=\"2\"></circle></svg>";
            case 'compass':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"></circle><polygon points=\"16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76\"></polygon></svg>";
            case 'sitemap':
            case 'network':
                return "<svg {$common_attrs}><rect x=\"9\" y=\"3\" width=\"6\" height=\"5\" rx=\"1\"></rect><rect x=\"2\" y=\"16\" width=\"6\" height=\"5\" rx=\"1\"></rect><rect x=\"16\" y=\"16\" width=\"6\" height=\"5\" rx=\"1\"></rect><path d=\"M12 8v4\"></path><path d=\"M5 16v-2a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v2\"></path></svg>";
            case 'users':
                return "<svg {$common_attrs}><path d=\"M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"9\" cy=\"7\" r=\"4\"></circle><path d=\"M23 21v-2a4 4 0 0 0-3-3.87\"></path><path d=\"M16 3.13a4 4 0 0 1 0 7.75\"></path></svg>";
            case 'user-check':
                return "<svg {$common_attrs}><path d=\"M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"8.5\" cy=\"7\" r=\"4\"></circle><polyline points=\"17 11 19 13 23 9\"></polyline></svg>";
            case 'user-plus':
                return "<svg {$common_attrs}><path d=\"M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2\"></path><circle cx=\"8.5\" cy=\"7\" r=\"4\"></circle><line x1=\"20\" y1=\"8\" x2=\"20\" y2=\"14\"></line><line x1=\"23\" y1=\"11\" x2=\"17\" y2=\"11\"></line></svg>";
            case 'book':
            case 'book-open':
            case 'library':
                return "<svg {$common_attrs}><path d=\"M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z\"></path><path d=\"M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z\"></path></svg>";
            case 'award':
            case 'trophy':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"8\" r=\"6\"></circle><path d=\"M15.477 12.89 17 22l-5-3-5 3 1.523-9.11\"></path></svg>";
            case 'medal':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"14\" r=\"6\"></circle><path d=\"M8.21 13.89 7 22l5-3 5 3-1.21-8.11\"></path><polyline points=\"7.5 4 12 10 16.5 4\"></polyline><line x1=\"12\" y1=\"2\" x2=\"12\" y2=\"10\"></line></svg>";
            case 'handshake':
            case 'heart-handshake':
                return "<svg {$common_attrs}><path d=\"m11 17 2 2a1 1 0 0 0 1.4 0l4.3-4.3a1 1 0 0 0 0-1.4l-2.6-2.6a1 1 0 0 0-1.4 0L13 12\"></path><path d=\"m13 7 1.4-1.4a1 1 0 0 1 1.4 0l2.6 2.6a1 1 0 0 1 0 1.4L17 11\"></path><path d=\"M2 12l5-5a2 2 0 0 1 2.8 0L12 9.2\"></path><path d=\"m7 17 2.2 2.2a2 2 0 0 0 2.8 0L14 17\"></path></svg>";
            case 'home':
            case 'building':
                return "<svg {$common_attrs}><rect x=\"4\" y=\"2\" width=\"16\" height=\"20\" rx=\"2\" ry=\"2\"></rect><path d=\"M9 22v-4h6v4\"></path><path d=\"M8 6h.01\"></path><path d=\"M16 6h.01\"></path><path d=\"M8 10h.01\"></path><path d=\"M16 10h.01\"></path><path d=\"M8 14h.01\"></path><path d=\"M16 14h.01\"></path></svg>";
            case 'map':
                return "<svg {$common_attrs}><polygon points=\"1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6\"></polygon><line x1=\"8\" y1=\"2\" x2=\"8\" y2=\"18\"></line><line x1=\"16\" y1=\"6\" x2=\"16\" y2=\"22\"></line></svg>";
            case 'file-text':
            case 'file':
                return "<svg {$common_attrs}><path d=\"M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><line x1=\"16\" y1=\"13\" x2=\"8\" y2=\"13\"></line><line x1=\"16\" y1=\"17\" x2=\"8\" y2=\"17\"></line><polyline points=\"10 9 9 9 8 9\"></polyline></svg>";
            case 'file-check':
                return "<svg {$common_attrs}><path d=\"M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><polyline points=\"9 15 11 17 15 13\"></polyline></svg>";
            case 'file-badge':
                return "<svg {$common_attrs}><path d=\"M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z\"></path><polyline points=\"14 2 14 8 20 8\"></polyline><circle cx=\"12\" cy=\"14\" r=\"3\"></circle></svg>";
            case 'graduation-cap':
            case 'graduation':
                return "<svg {$common_attrs}><path d=\"M22 10v6M2 10l10-5 10 5-10 5z\"></path><path d=\"M6 12v5c3 3 9 3 12 0v-5\"></path></svg>";
            case 'layers':
                return "<svg {$common_attrs}><polygon points=\"12 2 2 7 12 12 22 7 12 2\"></polygon><polyline points=\"2 17 12 22 22 17\"></polyline><polyline points=\"2 12 12 17 22 12\"></polyline></svg>";
            case 'calendar':
                return "<svg {$common_attrs}><rect x=\"3\" y=\"4\" width=\"18\" height=\"18\" rx=\"2\" ry=\"2\"></rect><line x1=\"16\" y1=\"2\" x2=\"16\" y2=\"6\"></line><line x1=\"8\" y1=\"2\" x2=\"8\" y2=\"6\"></line><line x1=\"3\" y1=\"10\" x2=\"21\" y2=\"10\"></line></svg>";
            case 'bar-chart-2':
            case 'bar-chart':
                return "<svg {$common_attrs}><line x1=\"18\" y1=\"20\" x2=\"18\" y2=\"10\"></line><line x1=\"12\" y1=\"20\" x2=\"12\" y2=\"4\"></line><line x1=\"6\" y1=\"20\" x2=\"6\" y2=\"14\"></line></svg>";
            case 'pie-chart':
                return "<svg {$common_attrs}><path d=\"M21.21 15.89A10 10 0 1 1 8 2.83\"></path><path d=\"M22 12A10 10 0 0 0 12 2v10z\"></path></svg>";
            case 'globe':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"></circle><line x1=\"2\" y1=\"12\" x2=\"22\" y2=\"12\"></line><path d=\"M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z\"></path></svg>";
            case 'spark':
            case 'sparkles':
                return "<svg {$common_attrs}><path d=\"m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3z\"></path></svg>";
            case 'share-2':
                return "<svg {$common_attrs}><circle cx=\"18\" cy=\"5\" r=\"3\"></circle><circle cx=\"6\" cy=\"12\" r=\"3\"></circle><circle cx=\"18\" cy=\"19\" r=\"3\"></circle><line x1=\"8.59\" y1=\"13.51\" x2=\"15.42\" y2=\"17.49\"></line><line x1=\"15.41\" y1=\"6.51\" x2=\"8.59\" y2=\"10.49\"></line></svg>";
            case 'flask-conical':
            case 'lab':
                return "<svg {$common_attrs}><path d=\"M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2\"></path><path d=\"M8.5 2h7\"></path><path d=\"M7 16h10\"></path></svg>";
            case 'activity':
                return "<svg {$common_attrs}><polyline points=\"22 12 18 12 15 21 9 3 6 12 2 12\"></polyline></svg>";
            case 'check-square':
                return "<svg {$common_attrs}><polyline points=\"9 11 12 14 22 4\"></polyline><path d=\"M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11\"></path></svg>";
            case 'external-link':
                return "<svg {$common_attrs}><path d=\"M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6\"></path><polyline points=\"15 3 21 3 21 9\"></polyline><line x1=\"10\" y1=\"14\" x2=\"21\" y2=\"3\"></line></svg>";
            case 'heart':
                return "<svg {$common_attrs}><path d=\"M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z\"></path></svg>";
            case 'microchip':
            case 'database':
                return "<svg {$common_attrs}><ellipse cx=\"12\" cy=\"5\" rx=\"9\" ry=\"3\"></ellipse><path d=\"M21 12c0 1.66-4 3-9 3s-9-1.34-9-3\"></path><path d=\"M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5\"></path></svg>";
            case 'search':
                return "<svg {$common_attrs}><circle cx=\"11\" cy=\"11\" r=\"8\"></circle><line x1=\"21\" y1=\"21\" x2=\"16.65\" y2=\"16.65\"></line></svg>";
            case 'mail':
                return "<svg {$common_attrs}><path d=\"M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z\"></path><polyline points=\"22,6 12,13 2,6\"></polyline></svg>";
            case 'shield':
            case 'shield-check':
                return "<svg {$common_attrs}><path d=\"M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z\"></path><polyline points=\"9 12 11 14 15 10\"></polyline></svg>";
            case 'life-buoy':
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"12\" r=\"10\"></circle><circle cx=\"12\" cy=\"12\" r=\"4\"></circle><line x1=\"4.93\" y1=\"4.93\" x2=\"9.17\" y2=\"9.17\"></line><line x1=\"14.83\" y1=\"14.83\" x2=\"19.07\" y2=\"19.07\"></line><line x1=\"14.83\" y1=\"9.17\" x2=\"19.07\" y2=\"4.93\"></line><line x1=\"14.83\" y1=\"9.17\" x2=\"19.07\" y2=\"4.93\"></line><line x1=\"4.93\" y1=\"19.07\" x2=\"9.17\" y2=\"14.83\"></line></svg>";
            case 'check-circle':
            case 'check':
                return "<svg {$common_attrs}><path d=\"M22 11.08V12a10 10 0 1 1-5.93-9.14\"></path><polyline points=\"22 4 12 14.01 9 11.01\"></polyline></svg>";
            case 'newspaper':
            case 'news':
                return "<svg {$common_attrs}><path d=\"M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2\"></path><path d=\"M18 14h-8\"></path><path d=\"M15 18h-5\"></path><path d=\"M10 6h8v4h-8V6Z\"></path></svg>";
            case 'download':
                return "<svg {$common_attrs}><path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"></path><polyline points=\"7 10 12 15 17 10\"></polyline><line x1=\"12\" y1=\"15\" x2=\"12\" y2=\"3\"></line></svg>";
            case 'folder':
                return "<svg {$common_attrs}><path d=\"M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z\"></path></svg>";
            case 'grid':
                return "<svg {$common_attrs}><rect x=\"3\" y=\"3\" width=\"7\" height=\"7\"></rect><rect x=\"14\" y=\"3\" width=\"7\" height=\"7\"></rect><rect x=\"14\" y=\"14\" width=\"7\" height=\"7\"></rect><rect x=\"3\" y=\"14\" width=\"7\" height=\"7\"></rect></svg>";
            default:
                return "<svg {$common_attrs}><circle cx=\"12\" cy=\"12\" r=\"3\"></circle></svg>";
        }
    }
}

/* ========================================================================== */
/* 1b. CANONICAL URL RESOLVER & EXACT LEAF ACTIVE CHECKER                     */
/* ========================================================================== */
if (!function_exists('ppb_resolve_canonical_item_url')) {
    /**
     * Resolves and corrects generic or stale placeholder URLs (such as '#' or
     * root '/profil/') saved in WP-Admin menus into their true permalinks.
     */
    function ppb_resolve_canonical_item_url($url, $title = '') {
        $clean = trim((string)$url);
        if (empty($clean)) return $clean;
        
        $parsed = parse_url($clean);
        $path = trim($parsed['path'] ?? '', '/');
        $home_path = trim(parse_url(home_url(), PHP_URL_PATH) ?? '', '/');
        if (!empty($home_path) && strpos($path, $home_path) === 0) {
            $path = trim(substr($path, strlen($home_path)), '/');
        }
        $path = trim(str_replace('yamato/', '', $path), '/');

        // Only repair if the URL is generic 'profil', '#', or empty, while title specifies a distinct subpage
        if ($path === 'profil' || $path === '#' || empty($path)) {
            $t = strtolower(trim((string)$title));
            if (strpos($t, 'ringkasan') !== false) {
                return home_url('/profil/');
            }
            if (strpos($t, 'sejarah') !== false) {
                return home_url('/profil/sejarah/');
            }
            if (strpos($t, 'visi') !== false && strpos($t, 'keilmuan') !== false) {
                return home_url('/profil/visi-keilmuan/');
            }
            if (strpos($t, 'visi') !== false) {
                return home_url('/profil/visi-misi/');
            }
            if (strpos($t, 'struktur') !== false) {
                return home_url('/profil/struktur/');
            }
            if (strpos($t, 'buku') !== false && strpos($t, 'dosen') !== false) {
                return home_url('/profil/buku-dosen/');
            }
            if (strpos($t, 'kepakaran') !== false || strpos($t, 'sinta') !== false) {
                return home_url('/profil/kepakaran-dosen/');
            }
            if (strpos($t, 'dosen') !== false || strpos($t, 'pengajar') !== false) {
                return home_url('/profil/dosen/');
            }
            if (strpos($t, 'kerjasama') !== false || strpos($t, 'tridharma') !== false) {
                return home_url('/profil/kerjasama-tridharma/');
            }
            if (strpos($t, 'sarana') !== false || strpos($t, 'prasarana') !== false) {
                return home_url('/profil/sarana-prasarana/');
            }
            if (strpos($t, 'roadmap') !== false) {
                return home_url('/profil/roadmap/');
            }
            if (strpos($t, 'dokumen') !== false || strpos($t, 'regulasi') !== false) {
                return home_url('/profil/dokumen/');
            }
            if (strpos($t, 'sertifikat') !== false) {
                return home_url('/akreditasi/sertifikat/');
            }
            if (strpos($t, 'upm') !== false) {
                return home_url('/akreditasi/upm/');
            }
            if (strpos($t, 'kriteria') !== false || strpos($t, 'akreditasi') !== false) {
                return home_url('/akreditasi/');
            }
        }
        return $url;
    }
}

if (!function_exists('ppb_is_leaf_item_active')) {
    /**
     * Determines whether a specific mega menu leaf link is active.
     * Enforces strict singular matching for section summary hubs so that
     * on '/profil/' only 'Ringkasan Profil' is active, and other sub-items
     * (Sejarah, Visi-Misi, Dosen, etc.) are strictly kept clean/white.
     *
     * @param array  $link Link array containing 'url', 'title', etc.
     * @param string $current_path Normalized request path
     * @param bool   $is_home Whether current request is homepage
     * @param bool   $matched_already Reference flag to ensure only 1 active link per dropdown
     * @return bool
     */
    function ppb_is_leaf_item_active($link, $current_path, $is_home, &$matched_already = false) {
        if ($is_home || empty($current_path)) {
            return false;
        }

        $raw_url = !empty($link['url']) ? trim((string)$link['url']) : '';
        if (empty($raw_url) || $raw_url === '#' || strpos($raw_url, '#') === 0) {
            return false;
        }

        $parsed = parse_url($raw_url);
        $m_frag = $parsed['fragment'] ?? '';
        if (!empty($m_frag)) {
            return false;
        }

        $m_path = $parsed['path'] ?? '';
        $home_path = parse_url(home_url(), PHP_URL_PATH) ?? '';
        if (!empty($home_path) && strpos($m_path, $home_path) === 0) {
            $m_path = substr($m_path, strlen($home_path));
        }
        if (strpos($m_path, '/yamato/') === 0) {
            $m_path = substr($m_path, 7);
        } elseif ($m_path === '/yamato') {
            $m_path = '/';
        }
        $m_path = trim($m_path, '/');

        if (empty($m_path) || $m_path === 'beranda') {
            return false;
        }

        $title = !empty($link['title']) ? trim((string)$link['title']) : '';
        $title_lower = strtolower($title);
        $is_summary_title = (strpos($title_lower, 'ringkasan') !== false || strpos($title_lower, 'ikhtisar') !== false);

        // 1. SECTION HUB MATCHING (e.g. current path is 'profil', 'akademik', etc.)
        if ($current_path === 'profil') {
            if ($m_path === 'profil' && ($is_summary_title || !$matched_already) && strpos($title_lower, 'sejarah') === false && strpos($title_lower, 'visi') === false && strpos($title_lower, 'struktur') === false && strpos($title_lower, 'dosen') === false && strpos($title_lower, 'sarana') === false && strpos($title_lower, 'roadmap') === false && strpos($title_lower, 'dokumen') === false && strpos($title_lower, 'kerjasama') === false) {
                if (!$matched_already) {
                    $matched_already = true;
                    return true;
                }
            }
            return false;
        }

        if ($current_path === 'akademik') {
            if ($m_path === 'akademik' && ($is_summary_title || !$matched_already)) {
                if (!$matched_already) {
                    $matched_already = true;
                    return true;
                }
            }
            return false;
        }

        if ($current_path === 'kemahasiswaan') {
            if ($m_path === 'kemahasiswaan' && ($is_summary_title || !$matched_already)) {
                if (!$matched_already) {
                    $matched_already = true;
                    return true;
                }
            }
            return false;
        }

        if ($current_path === 'laboratorium' || $current_path === 'lab-bk') {
            if (in_array($m_path, ['laboratorium', 'lab-bk']) && ($is_summary_title || !$matched_already)) {
                if (!$matched_already) {
                    $matched_already = true;
                    return true;
                }
            }
            return false;
        }

        if ($current_path === 'layanan') {
            if ($m_path === 'layanan' && ($is_summary_title || !$matched_already)) {
                if (!$matched_already) {
                    $matched_already = true;
                    return true;
                }
            }
            return false;
        }

        // 2. SUBPAGE MATCHING (e.g. current path is 'profil/sejarah', 'sejarah', 'dosen', etc.)
        // Summary links ('Ringkasan Profil', 'Ringkasan Akademik', etc.) are NEVER active on subpages!
        if ($is_summary_title || in_array($m_path, ['profil', 'akademik', 'kemahasiswaan', 'layanan', 'laboratorium', 'lab-bk'])) {
            return false;
        }

        // Exact match
        if ($m_path === $current_path) {
            $matched_already = true;
            return true;
        }

        // Hierarchical alias match: e.g. m_path is 'profil/dosen' and current_path is 'dosen' (or vice-versa)
        if ($m_path === 'profil/' . $current_path || $current_path === 'profil/' . $m_path) {
            $matched_already = true;
            return true;
        }
        if ($m_path === 'akademik/' . $current_path || $current_path === 'akademik/' . $m_path) {
            $matched_already = true;
            return true;
        }
        if ($m_path === 'kemahasiswaan/' . $current_path || $current_path === 'kemahasiswaan/' . $m_path) {
            $matched_already = true;
            return true;
        }
        if ($m_path === 'akreditasi/' . $current_path || $current_path === 'akreditasi/' . $m_path) {
            $matched_already = true;
            return true;
        }

        // Blog / warta matching
        if ($m_path === 'berita') {
            if (strpos($current_path, 'berita/') === 0 || (function_exists('is_singular') && is_singular('post')) || (function_exists('is_category') && is_category())) {
                $matched_already = true;
                return true;
            }
        }

        // Pagination
        if (strpos($current_path, $m_path . '/page/') === 0) {
            $matched_already = true;
            return true;
        }

        return false;
    }
}

/* ========================================================================== */
/* 2. DATASET LENGKAP STRUKTUR DEFAULT MEGA MENU 4 PILAR BK FIP UNM           */
/* ========================================================================== */
if (!function_exists('ppb_get_mega_menu_default_spotlights')) {
    /**
     * Default kartu spotlight samping pada 3 pilar mega menu (Profil, Akademik, Layanan).
     */
    function ppb_get_mega_menu_default_spotlights() {
        return [
            'profil' => [
                'badge'       => 'LAMDIK UNGGUL',
                'title'       => 'Akreditasi S1, S2 & S3',
                'description' => 'Tata kelola Jurusan PPB serta kelengkapan eviden 9 Kriteria LAMDIK terstruktur untuk jenjang S1, S2, dan S3.',
                'action_text' => 'Portal Akreditasi',
                'url'         => home_url('/akreditasi/'),
            ],
            'akademik' => [
                'badge'       => 'KURIKULUM OBE 2025',
                'title'       => 'Kurikulum S1, S2 & S3',
                'description' => 'Jelajahi struktur mata kuliah, RPS 16 pertemuan, SAP, dan pedoman akademik khusus jenjang S1, S2, dan S3.',
                'action_text' => 'Struktur Kurikulum',
                'url'         => home_url('/akademik/kurikulum/?jenjang=s1'),
            ],
            'layanan' => [
                'badge'       => 'LAB BK & SIPADU',
                'title'       => 'Portal Layanan Terpadu',
                'description' => 'Akses peminjaman alat tes Lab BK Gunungsari, persuratan S1–S3 & Jurusan, serta layanan SIPADU daring.',
                'action_text' => 'Buka Persuratan & SIPADU',
                'url'         => home_url('/layanan/persuratan/'),
            ],
        ];
    }
}

if (!function_exists('ppb_get_mega_menu_spotlights')) {
    /**
     * Mengambil konfigurasi kartu spotlight mega menu dari opsi `bk_mega_menu_spotlights`
     * (dengan fallback ke default).
     */
    function ppb_get_mega_menu_spotlights() {
        $defaults = ppb_get_mega_menu_default_spotlights();
        $saved = get_option('bk_mega_menu_spotlights', []);
        if (!is_array($saved)) {
            return $defaults;
        }
        $out = [];
        foreach ($defaults as $key => $def) {
            if (!empty($saved[$key]) && is_array($saved[$key])) {
                $merged = array_merge($def, array_filter($saved[$key], 'strlen'));
                if (!empty($merged['url']) && strpos($merged['url'], '/') === 0) {
                    $merged['url'] = home_url($merged['url']);
                }
                $out[$key] = $merged;
            } else {
                $out[$key] = $def;
            }
        }
        return $out;
    }
}

if (!function_exists('ppb_get_default_mega_menu_data')) {
    /**
     * Mengembalikan struktur navigasi 4 Pilar Editorial Calm BK FIP UNM:
     * 1. Beranda (tautan langsung)
     * 2. Profil & Mutu (3 kolom — payung Jurusan PPB & Akreditasi S1/S2/S3)
     * 3. Akademik (3 kolom — pemisahan Kurikulum S1/S2/S3 & Perkuliahan)
     * 4. Layanan & Warta (3 kolom — Persuratan, Lab BK, SIPADU & Warta)
     */
    function ppb_get_default_mega_menu_data() {
        $spotlights = ppb_get_mega_menu_spotlights();
        $sipadu_url = get_option('bk_sipadu_url', 'https://bk-connect-fipunm.vercel.app/sipadu');

        return [
            // 1. BERANDA (Tautan Langsung)
            [
                'key'         => 'beranda',
                'title'       => 'Beranda',
                'url'         => home_url('/'),
                'is_mega'     => false,
                'mega_cols'   => 0,
                'icon'        => 'home',
                'badge'       => '',
                'subtitle'    => 'Halaman utama Jurusan PPB FIP UNM (S1 · S2 · S3)',
                'align'       => 'left',
                'sections'    => [],
            ],

            // 2. PROFIL & MUTU (Mega Menu 3 Kolom + Spotlight LAMDIK Unggul)
            [
                'key'         => 'profil',
                'title'       => 'Profil & Mutu',
                'url'         => home_url('/profil/'),
                'is_mega'     => true,
                'mega_cols'   => 3,
                'icon'        => 'building',
                'badge'       => 'Jurusan PPB',
                'subtitle'    => 'Payung Jurusan PPB, direktori dosen, akreditasi S1/S2/S3 & kemitraan',
                'align'       => 'left',
                'spotlight'   => $spotlights['profil'],
                'sections'    => [
                    [
                        'heading' => 'Payung Jurusan & SDM',
                        'icon'    => 'compass',
                        'items'   => [
                            ['title' => "Visi Keilmuan & CARA'DE", 'url' => home_url('/profil/visi-keilmuan/'), 'subtitle' => 'Visi Jurusan PPB, diversitas & kewirausahaan', 'icon' => 'compass', 'badge' => ''],
                            ['title' => 'Sejarah & Struktur Jurusan', 'url' => home_url('/profil/sejarah/'), 'subtitle' => 'Rekam jejak 1969, Pimpinan Jurusan & Prodi S1–S3', 'icon' => 'history', 'badge' => ''],
                            ['title' => 'Direktori Dosen PPB', 'url' => home_url('/profil/dosen/'), 'subtitle' => 'Dosen S1, S2 & S3, Guru Besar, SINTA & buku ajar', 'icon' => 'users', 'badge' => 'S1–S3'],
                        ],
                    ],
                    [
                        'heading' => 'Akreditasi & Mutu',
                        'icon'    => 'award',
                        'items'   => [
                            ['title' => 'Akreditasi LAMDIK (S1, S2 & S3)', 'url' => home_url('/akreditasi/'), 'subtitle' => 'LED 3.0, DKPS 3.0 & Link Drive Asesor per Prodi', 'icon' => 'award', 'badge' => 'IAPSK 3.0'],
                            ['title' => 'Sertifikat & SK Akreditasi', 'url' => home_url('/akreditasi/sertifikat/'), 'subtitle' => 'SK Unggul S1, S2 & Baik Sekali S3 resmi LAMDIK', 'icon' => 'file-badge', 'badge' => 'S1–S3'],
                            ['title' => 'UPM / GPM & Dokumen Mutu', 'url' => home_url('/akreditasi/upm/'), 'subtitle' => 'Renstra Jurusan, Renop, PPEPP & Audit Mutu', 'icon' => 'shield', 'badge' => 'Jurusan'],
                        ],
                    ],
                    [
                        'heading' => 'Kemitraan & Sarana',
                        'icon'    => 'globe',
                        'items'   => [
                            ['title' => 'Kerjasama Tridharma', 'url' => home_url('/profil/kerjasama-tridharma/'), 'subtitle' => '35+ sekolah mitra, ABKIN, UPSI & PMI', 'icon' => 'globe', 'badge' => ''],
                            ['title' => 'Sarana Pembelajaran', 'url' => home_url('/profil/sarana-prasarana/'), 'subtitle' => 'Smart Classroom & Lab Mikrokonseling', 'icon' => 'building', 'badge' => ''],
                        ],
                    ],
                ],
            ],

            // 3. AKADEMIK (Mega Menu 3 Kolom + Spotlight Kurikulum OBE 2025)
            [
                'key'         => 'akademik',
                'title'       => 'Akademik',
                'url'         => home_url('/akademik/'),
                'is_mega'     => true,
                'mega_cols'   => 3,
                'icon'        => 'graduation-cap',
                'badge'       => 'OBE 2025',
                'subtitle'    => 'Kurikulum S1, S2 & S3, RPS/SAP, jadwal ujian, riset PNBP & jurnal BK',
                'align'       => 'left',
                'spotlight'   => $spotlights['akademik'],
                'sections'    => [
                    [
                        'heading' => 'Kurikulum Per Jenjang',
                        'icon'    => 'layers',
                        'items'   => [
                            ['title' => 'Kurikulum S1 BK (Sarjana)', 'url' => home_url('/akademik/kurikulum/?jenjang=s1'), 'subtitle' => '144 SKS, OBE 2025, RPS, SDGs & MBKM', 'icon' => 'layers', 'badge' => 'OBE 2025'],
                            ['title' => 'Kurikulum S2 BK (Magister)', 'url' => home_url('/akademik/kurikulum/?jenjang=s2'), 'subtitle' => 'Riset terapan, supervisi klinis & RPS S2', 'icon' => 'graduation', 'badge' => 'S2'],
                            ['title' => 'Kurikulum S3 BK (Doktoral)', 'url' => home_url('/akademik/kurikulum/?jenjang=s3'), 'subtitle' => 'Disertasi, novelty indigenos & RPS S3', 'icon' => 'graduation', 'badge' => 'S3'],
                        ],
                    ],
                    [
                        'heading' => 'Perkuliahan & Penilaian',
                        'icon'    => 'calendar',
                        'items'   => [
                            ['title' => 'Jadwal Seminar & Ujian', 'url' => home_url('/akademik/jadwal-ujian/'), 'subtitle' => 'Proposal, hasil, skripsi S1, tesis S2 & disertasi S3', 'icon' => 'calendar', 'badge' => 'S1–S3'],
                            ['title' => 'Pedoman Penilaian & Rubrik', 'url' => home_url('/akademik/panduan/'), 'subtitle' => 'Pedoman tugas akhir, rubrik OBE & buku panduan per jenjang', 'icon' => 'file', 'badge' => ''],
                        ],
                    ],
                    [
                        'heading' => 'Riset & Publikasi Ilmiah',
                        'icon'    => 'book',
                        'items'   => [
                            ['title' => 'Riset PNBP & Pengabdian', 'url' => home_url('/mis-pnbp/'), 'subtitle' => '32 hibah riset, PkM, SINTA 2 & SINTA 4', 'icon' => 'microchip', 'badge' => ''],
                            ['title' => 'Jurnal Ilmiah Prodi BK', 'url' => home_url('/jurnal-bk/'), 'subtitle' => 'JKBK, Terindeks SINTA 2 & SINTA 4', 'icon' => 'book', 'badge' => 'Jurnal'],
                        ],
                    ],
                ],
            ],

            // 4. LAYANAN & WARTA (Mega Menu 3 Kolom + Spotlight Lab BK & SIPADU)
            [
                'key'         => 'layanan',
                'title'       => 'Layanan & Warta',
                'url'         => home_url('/layanan/'),
                'is_mega'     => true,
                'mega_cols'   => 3,
                'icon'        => 'life-buoy',
                'badge'       => 'Terpadu',
                'subtitle'    => 'Persuratan & SOP per jenjang, Lab BK, SIPADU daring, advokasi & warta',
                'align'       => 'left',
                'spotlight'   => $spotlights['layanan'],
                'sections'    => [
                    [
                        'heading' => 'Layanan & Lab BK',
                        'icon'    => 'mail',
                        'items'   => [
                            ['title' => 'Persuratan & SOP Layanan', 'url' => home_url('/layanan/persuratan/'), 'subtitle' => 'Template F-01..F-06 S1/S2/S3 & alur SOP resmi', 'icon' => 'mail', 'badge' => ''],
                            ['title' => 'Laboratorium BK & Alat Tes', 'url' => home_url('/laboratorium/'), 'subtitle' => '4 bilik one-way mirror, IST/CFIT & studio', 'icon' => 'lab', 'badge' => ''],
                            ['title' => 'E-Library & Modul PDF', 'url' => home_url('/e-library/'), 'subtitle' => 'Arsip modul kuliah & pedoman tugas akhir', 'icon' => 'folder', 'badge' => 'Digital'],
                            ['title' => '7 Jurus BK: Canvas RPL', 'url' => home_url('/layanan/7jurusbk/'), 'subtitle' => 'Desain layanan BK, ARKA & ekspor RPL/LKPD PDF', 'icon' => 'compass', 'badge' => 'Baru'],
                        ],
                    ],
                    [
                        'heading' => 'Portal, Advokasi & Mutu',
                        'icon'    => 'globe',
                        'items'   => [
                            ['title' => 'Portal SIPADU Daring ↗', 'url' => $sipadu_url, 'subtitle' => 'Pengajuan surat, SK bimbingan & layanan daring', 'icon' => 'globe', 'badge' => 'SIPADU ↗', 'target' => '_blank'],
                            ['title' => 'Perlindungan & Konseling Krisis', 'url' => home_url('/layanan/perlindungan-mahasiswa/'), 'subtitle' => 'Kode etik ABKIN, peer support & Satgas PPKS', 'icon' => 'shield', 'badge' => ''],
                            ['title' => 'Survei Kepuasan Layanan GPM', 'url' => home_url('/survei/'), 'subtitle' => 'Evaluasi mutu dosen, tendik & layanan per prodi', 'icon' => 'check', 'badge' => ''],
                        ],
                    ],
                    [
                        'heading' => 'Warta & Prestasi',
                        'icon'    => 'news',
                        'items'   => [
                            ['title' => 'Berita & Pengumuman Resmi', 'url' => home_url('/berita/'), 'subtitle' => 'Kabar tridharma & informasi gelombang sidang', 'icon' => 'news', 'badge' => ''],
                            ['title' => 'Prestasi & Karya Inovasi BK', 'url' => home_url('/kemahasiswaan/prestasi/'), 'subtitle' => 'Medali nasional/ASEAN, karya mahasiswa & tracer S1–S3', 'icon' => 'award', 'badge' => ''],
                        ],
                    ],
                ],
            ],
        ];
    }
}

/* ========================================================================== */
/* 3. PEMBUAT STRUKTUR TREE NAVIGASI DINAMIS DARI WP-ADMIN                    */
/* ========================================================================== */
if (!function_exists('ppb_get_nav_tree')) {
    /**
     * Membaca menu WordPress yang aktif atau jatuh tempo ke default mega menu
     */
    function ppb_get_nav_tree($current_path = '', $is_home = false) {
        $tree = [];
        $has_custom_menu = false;

        // 1. Cek apakah ada menu yang dipasang di lokasi 'primary-menu' (dan sudah disinkronkan ke v4 Editorial Calm)
        if (has_nav_menu('primary-menu') && get_option('ppb_mega_menu_autoseeded_v6', '') === 'yes') {
            $locations = get_nav_menu_locations();
            if (!empty($locations['primary-menu'])) {
                $menu_items = wp_get_nav_menu_items($locations['primary-menu']);
                if (!empty($menu_items) && is_array($menu_items)) {
                    $has_custom_menu = true;
                    $items_by_id = [];
                    $children_map = [];

                    // Simpan mapping dan sanitasi URL
                    foreach ($menu_items as $item) {
                        $raw_url = !empty($item->url) ? $item->url : '#';
                        $canonical_url = function_exists('ppb_resolve_canonical_item_url') ? ppb_resolve_canonical_item_url($raw_url, $item->title) : $raw_url;
                        $filtered_url = function_exists('ppb_filter_yamato_url') ? ppb_filter_yamato_url($canonical_url) : $canonical_url;
                        $is_active = function_exists('ppb_is_leaf_item_active') ? ppb_is_leaf_item_active(['url' => $filtered_url, 'title' => $item->title], $current_path, $is_home) : ppb_nav_is_active($filtered_url, $current_path, $is_home, false);

                        // Ambil custom postmeta jika ada
                        $badge    = get_post_meta($item->ID, '_ppb_menu_badge', true) ?: (!empty($item->attr_title) ? $item->attr_title : '');
                        $subtitle = get_post_meta($item->ID, '_ppb_menu_subtitle', true) ?: (!empty($item->description) ? $item->description : '');
                        $icon     = get_post_meta($item->ID, '_ppb_menu_icon', true) ?: '';
                        $cols     = get_post_meta($item->ID, '_ppb_menu_mega_cols', true) ?: 3;
                        $is_mega_meta = get_post_meta($item->ID, '_ppb_menu_is_mega', true);

                        $node = [
                            'id'          => $item->ID,
                            'title'       => $item->title,
                            'url'         => $filtered_url,
                            'target'      => !empty($item->target) ? $item->target : '_self',
                            'badge'       => $badge,
                            'subtitle'    => $subtitle,
                            'icon'        => $icon,
                            'mega_cols'   => (int)$cols ?: 3,
                            'is_mega'     => ($is_mega_meta !== '') ? (bool)$is_mega_meta : null, // null = auto
                            'is_active'   => $is_active,
                            'classes'     => !empty($item->classes) ? (array)$item->classes : [],
                            'children'    => [],
                        ];

                        $items_by_id[$item->ID] = $node;
                        $parent_id = (int)$item->menu_item_parent;
                        $children_map[$parent_id][] = $item->ID;
                    }

                    // Susun hierarki: Level 0 (Top-level)
                    if (!empty($children_map[0])) {
                        foreach ($children_map[0] as $top_id) {
                            $top_item = $items_by_id[$top_id];
                            $level1_ids = !empty($children_map[$top_id]) ? $children_map[$top_id] : [];

                            if (empty($level1_ids)) {
                                // Item tunggal tanpa submenu
                                $top_item['is_mega'] = false;
                                $top_item['sections'] = [];
                                $tree[] = $top_item;
                                continue;
                            }

                            // Ada anak Level 1: Periksa apakah ada anak Level 2 (Kolom Terkelompok)
                            $has_level2 = false;
                            foreach ($level1_ids as $c_id) {
                                if (!empty($children_map[$c_id])) {
                                    $has_level2 = true;
                                    break;
                                }
                            }

                            $sections = [];
                            $parent_any_child_active = false;

                            if ($has_level2) {
                                // POLA 3-LEVEL: Level 1 = Heading Kolom, Level 2 = Link Item
                                foreach ($level1_ids as $col_id) {
                                    $col_item = $items_by_id[$col_id];
                                    $col_sub_ids = !empty($children_map[$col_id]) ? $children_map[$col_id] : [];
                                    $items_in_col = [];

                                    $col_leaf_matched = false;
                                    foreach ($col_sub_ids as $sub_id) {
                                        $sub_item = $items_by_id[$sub_id];
                                        if (function_exists('ppb_resolve_canonical_item_url')) {
                                            $sub_item['url'] = ppb_resolve_canonical_item_url($sub_item['url'], $sub_item['title']);
                                        }
                                        if (function_exists('ppb_is_leaf_item_active')) {
                                            $sub_item['is_active'] = ppb_is_leaf_item_active($sub_item, $current_path, $is_home, $col_leaf_matched);
                                        }
                                        if ($sub_item['is_active']) {
                                            $parent_any_child_active = true;
                                        }
                                        $items_in_col[] = $sub_item;
                                    }

                                    // Jika kolom itu sendiri punya link aktif
                                    if ($col_item['is_active']) {
                                        $parent_any_child_active = true;
                                    }

                                    $sections[] = [
                                        'heading' => $col_item['title'],
                                        'icon'    => $col_item['icon'] ?: 'layers',
                                        'url'     => ($col_item['url'] !== '#' && strpos($col_item['url'], 'http') === 0) ? $col_item['url'] : '',
                                        'items'   => $items_in_col,
                                    ];
                                }
                            } else {
                                // POLA 2-LEVEL: Semua Level 1 adalah Link langsung.
                                // Kelompokkan otomatis ke dalam 2 atau 3 kolom seimbang agar menjadi Mega Menu rapi!
                                $all_items = [];
                                foreach ($level1_ids as $l1_id) {
                                    $l1_item = $items_by_id[$l1_id];
                                    if ($l1_item['is_active']) {
                                        $parent_any_child_active = true;
                                    }
                                    $all_items[] = $l1_item;
                                }

                                $total = count($all_items);
                                if ($total <= 4) {
                                    $sections[] = [
                                        'heading' => 'Menu & Tautan',
                                        'icon'    => 'grid',
                                        'items'   => $all_items,
                                    ];
                                } elseif ($total <= 8) {
                                    $chunks = array_chunk($all_items, ceil($total / 2));
                                    $sections[] = ['heading' => 'Bagian 1', 'icon' => 'grid', 'items' => $chunks[0] ?? []];
                                    $sections[] = ['heading' => 'Bagian 2', 'icon' => 'grid', 'items' => $chunks[1] ?? []];
                                } else {
                                    $chunks = array_chunk($all_items, ceil($total / 3));
                                    $sections[] = ['heading' => 'Bagian 1', 'icon' => 'grid', 'items' => $chunks[0] ?? []];
                                    $sections[] = ['heading' => 'Bagian 2', 'icon' => 'grid', 'items' => $chunks[1] ?? []];
                                    $sections[] = ['heading' => 'Bagian 3', 'icon' => 'grid', 'items' => $chunks[2] ?? []];
                                }
                            }

                            if (!$is_home && $parent_any_child_active) {
                                $top_item['is_active'] = true;
                            } else {
                                $top_item['is_active'] = ppb_nav_is_active($top_item['url'], $current_path, $is_home, true);
                            }

                            $top_item['is_mega'] = true;
                            $top_item['mega_cols'] = max(1, min(4, count($sections)));
                            $top_item['sections'] = $sections;
                            if (empty($top_item['spotlight']) && function_exists('ppb_get_mega_menu_spotlights')) {
                                $spots = ppb_get_mega_menu_spotlights();
                                $tl = strtolower($top_item['title']);
                                if (strpos($tl, 'profil') !== false) $top_item['spotlight'] = $spots['profil'];
                                elseif (strpos($tl, 'akademik') !== false) $top_item['spotlight'] = $spots['akademik'];
                                else $top_item['spotlight'] = $spots['layanan'];
                            }
                            $tree[] = $top_item;
                        }
                    }
                }
            }
        }

        // 2. Jika tidak ada menu dinamis WP atau kosong, gunakan DEFAULT MEGA MENU
        if (!$has_custom_menu || empty($tree)) {
            $default_data = ppb_get_default_mega_menu_data();
            $tree = [];

            foreach ($default_data as $top) {
                $top_active = ppb_nav_is_active($top['url'], $current_path, $is_home, true);
                $any_child_active = false;

                if (!empty($top['sections'])) {
                    $def_leaf_matched = false;
                    foreach ($top['sections'] as &$sec) {
                        foreach ($sec['items'] as &$it) {
                            if (function_exists('ppb_resolve_canonical_item_url')) {
                                $it['url'] = ppb_resolve_canonical_item_url($it['url'], $it['title'] ?? '');
                            }
                            if (function_exists('ppb_is_leaf_item_active')) {
                                $it['is_active'] = ppb_is_leaf_item_active($it, $current_path, $is_home, $def_leaf_matched);
                            } else {
                                $it['is_active'] = ppb_nav_is_active($it['url'], $current_path, $is_home, false);
                            }
                            if ($it['is_active']) {
                                $any_child_active = true;
                            }
                        }
                        unset($it);
                    }
                    unset($sec);
                }

                if (!$is_home && $any_child_active) {
                    $top_active = true;
                }

                $top['is_active'] = $top_active;
                $tree[] = $top;
            }
        }

        return $tree;
    }
}

/* ========================================================================== */
/* 4. CUSTOM FIELDS DI EDITOR MENU WORDPRESS (Appearance > Menus)             */
/* ========================================================================== */
add_action('wp_nav_menu_item_custom_fields', 'ppb_add_mega_menu_nav_fields', 10, 4);
if (!function_exists('ppb_add_mega_menu_nav_fields')) {
    function ppb_add_mega_menu_nav_fields($item_id, $item, $depth, $args) {
        $badge    = get_post_meta($item_id, '_ppb_menu_badge', true);
        $subtitle = get_post_meta($item_id, '_ppb_menu_subtitle', true);
        $icon     = get_post_meta($item_id, '_ppb_menu_icon', true);
        $cols     = get_post_meta($item_id, '_ppb_menu_mega_cols', true) ?: '3';
        ?>
        <div class="ppb-mega-field-wrap" style="background:#f8fafc;border:1px dashed #cbd5e1;border-radius:8px;padding:12px;margin:10px 0 12px;box-sizing:border-box;">
            <div style="display:flex;align-items:center;gap:6px;font-size:11px;font-weight:700;color:#0D3B22;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.04em;">
                <span>✨ Opsi Mega Menu PPB FIP</span>
            </div>

            <!-- Teks Badge -->
            <p class="description description-wide" style="margin:4px 0 8px;">
                <label for="edit-menu-item-badge-<?php echo esc_attr($item_id); ?>" style="font-size:12px;font-weight:600;color:#334155;">
                    Teks Badge / Label Highlight (Opsional):<br />
                    <input type="text" id="edit-menu-item-badge-<?php echo esc_attr($item_id); ?>" 
                           class="widefat code edit-menu-item-badge" 
                           name="ppb_menu_badge[<?php echo esc_attr($item_id); ?>]" 
                           value="<?php echo esc_attr($badge); ?>" 
                           placeholder="Contoh: OBE 2025, Unggul, Baru, 25 Dosen" 
                           style="margin-top:2px;border-radius:6px;" />
                </label>
            </p>

            <!-- Deskripsi Subtitle -->
            <p class="description description-wide" style="margin:4px 0 8px;">
                <label for="edit-menu-item-subtitle-<?php echo esc_attr($item_id); ?>" style="font-size:12px;font-weight:600;color:#334155;">
                    Deskripsi Ringkas / Subtitle di Bawah Judul Link:<br />
                    <input type="text" id="edit-menu-item-subtitle-<?php echo esc_attr($item_id); ?>" 
                           class="widefat edit-menu-item-subtitle" 
                           name="ppb_menu_subtitle[<?php echo esc_attr($item_id); ?>]" 
                           value="<?php echo esc_attr($subtitle); ?>" 
                           placeholder="Contoh: Struktur mata kuliah & SKS" 
                           style="margin-top:2px;border-radius:6px;" />
                </label>
            </p>

            <!-- Pilihan Ikon -->
            <p class="description description-wide" style="margin:4px 0 8px;">
                <label for="edit-menu-item-icon-<?php echo esc_attr($item_id); ?>" style="font-size:12px;font-weight:600;color:#334155;">
                    Nama Ikon (Opsional):<br />
                    <select id="edit-menu-item-icon-<?php echo esc_attr($item_id); ?>" 
                            name="ppb_menu_icon[<?php echo esc_attr($item_id); ?>]" 
                            class="widefat" 
                            style="margin-top:2px;border-radius:6px;">
                        <option value="" <?php selected($icon, ''); ?>>-- Tanpa Ikon Khusus (Otomatis) --</option>
                        <option value="building" <?php selected($icon, 'building'); ?>>🏛️ Profil / Gedung (building)</option>
                        <option value="users" <?php selected($icon, 'users'); ?>>👥 Dosen / Pengajar (users)</option>
                        <option value="book" <?php selected($icon, 'book'); ?>>📖 Buku / Karya Dosen (book)</option>
                        <option value="graduation-cap" <?php selected($icon, 'graduation-cap'); ?>>🎓 Akademik & Kurikulum (graduation-cap)</option>
                        <option value="file-text" <?php selected($icon, 'file-text'); ?>>📄 RPS & Dokumen Silabus (file-text)</option>
                        <option value="award" <?php selected($icon, 'award'); ?>>🏆 Akreditasi & Prestasi (award)</option>
                        <option value="trophy" <?php selected($icon, 'trophy'); ?>>🥇 Prestasi Mahasiswa (trophy)</option>
                        <option value="flask-conical" <?php selected($icon, 'flask-conical'); ?>>🧪 Laboratorium & Alat Tes (flask-conical)</option>
                        <option value="microchip" <?php selected($icon, 'microchip'); ?>>🔬 Riset & MIS PNBP (microchip)</option>
                        <option value="database" <?php selected($icon, 'database'); ?>>🗄️ Database & Sistem (database)</option>
                        <option value="life-buoy" <?php selected($icon, 'life-buoy'); ?>>🛟 Layanan & Bantuan (life-buoy)</option>
                        <option value="shield" <?php selected($icon, 'shield'); ?>>🛡️ Perlindungan Mahasiswa / Satgas (shield)</option>
                        <option value="newspaper" <?php selected($icon, 'newspaper'); ?>>📰 Berita & Warta (newspaper)</option>
                        <option value="external-link" <?php selected($icon, 'external-link'); ?>>↗️ Tautan Portal Luar (external-link)</option>
                    </select>
                </label>
            </p>

            <?php if ($depth === 0) : ?>
            <!-- Jumlah Kolom (Hanya untuk Menu Induk Level 0) -->
            <p class="description description-wide" style="margin:4px 0 4px;">
                <label for="edit-menu-item-mega-cols-<?php echo esc_attr($item_id); ?>" style="font-size:12px;font-weight:600;color:#334155;">
                    Tata Letak Kolom Mega Menu (Item Induk):<br />
                    <select id="edit-menu-item-mega-cols-<?php echo esc_attr($item_id); ?>" 
                            name="ppb_menu_mega_cols[<?php echo esc_attr($item_id); ?>]" 
                            class="widefat" 
                            style="margin-top:2px;border-radius:6px;">
                        <option value="3" <?php selected($cols, '3'); ?>>3 Kolom (Disarankan untuk Profil / Menu Banyak)</option>
                        <option value="2" <?php selected($cols, '2'); ?>>2 Kolom (Sedang - Akademik / Kemahasiswaan / Layanan)</option>
                        <option value="4" <?php selected($cols, '4'); ?>>4 Kolom (Lebar Penuh)</option>
                        <option value="1" <?php selected($cols, '1'); ?>>1 Kolom (Dropdown Tradisional Vertikal)</option>
                    </select>
                </label>
            </p>
            <?php endif; ?>
        </div>
        <?php
    }
}

// Simpan Custom Meta Nav Menu
add_action('wp_update_nav_menu_item', 'ppb_save_mega_menu_nav_fields', 10, 3);
if (!function_exists('ppb_save_mega_menu_nav_fields')) {
    function ppb_save_mega_menu_nav_fields($menu_id, $menu_item_db_id, $args) {
        if (!current_user_can('edit_theme_options')) {
            return;
        }

        if (isset($_POST['ppb_menu_badge'][$menu_item_db_id])) {
            $badge = sanitize_text_field(wp_unslash($_POST['ppb_menu_badge'][$menu_item_db_id]));
            update_post_meta($menu_item_db_id, '_ppb_menu_badge', $badge);
        }

        if (isset($_POST['ppb_menu_subtitle'][$menu_item_db_id])) {
            $subtitle = sanitize_text_field(wp_unslash($_POST['ppb_menu_subtitle'][$menu_item_db_id]));
            update_post_meta($menu_item_db_id, '_ppb_menu_subtitle', $subtitle);
        }

        if (isset($_POST['ppb_menu_icon'][$menu_item_db_id])) {
            $icon = sanitize_text_field(wp_unslash($_POST['ppb_menu_icon'][$menu_item_db_id]));
            update_post_meta($menu_item_db_id, '_ppb_menu_icon', $icon);
        }

        if (isset($_POST['ppb_menu_mega_cols'][$menu_item_db_id])) {
            $cols = (int)$_POST['ppb_menu_mega_cols'][$menu_item_db_id];
            update_post_meta($menu_item_db_id, '_ppb_menu_mega_cols', $cols);
        }
    }
}

/* ========================================================================== */
/* 5. PEMBUAT / SINKRONISASI 1-KLIK MENU UTAMA STANDAR KE DATABASE WORDPRESS   */
/* ========================================================================== */
if (!function_exists('ppb_sync_default_mega_menu_to_wp')) {
    /**
     * Membuat struktur menu lengkap di tabel WordPress dan memasangnya ke 'primary-menu'
     */
    function ppb_sync_default_mega_menu_to_wp() {
        if (!current_user_can('manage_options')) {
            return false;
        }

        $menu_name = 'Menu Utama BK FIP (Mega Menu)';
        $menu_obj = wp_get_nav_menu_object($menu_name);

        if (!$menu_obj) {
            $menu_id = wp_create_nav_menu($menu_name);
            if (is_wp_error($menu_id)) {
                return false;
            }
        } else {
            $menu_id = $menu_obj->term_id;
            // Hapus item lama dalam menu ini agar sinkron bersih
            $old_items = wp_get_nav_menu_items($menu_id);
            if (!empty($old_items)) {
                foreach ($old_items as $oi) {
                    wp_delete_post($oi->ID, true);
                }
            }
        }

        $default_data = ppb_get_default_mega_menu_data();
        $order = 1;

        foreach ($default_data as $top) {
            // Buat Item Level 0 (Top-Level)
            $top_id = wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'   => $top['title'],
                'menu-item-url'     => $top['url'],
                'menu-item-status'  => 'publish',
                'menu-item-position'=> $order++,
            ]);

            if ($top_id && !is_wp_error($top_id)) {
                if (!empty($top['badge'])) update_post_meta($top_id, '_ppb_menu_badge', $top['badge']);
                if (!empty($top['subtitle'])) update_post_meta($top_id, '_ppb_menu_subtitle', $top['subtitle']);
                if (!empty($top['icon'])) update_post_meta($top_id, '_ppb_menu_icon', $top['icon']);
                if (!empty($top['mega_cols'])) update_post_meta($top_id, '_ppb_menu_mega_cols', $top['mega_cols']);

                // Jika memiliki sections (Kolom)
                if (!empty($top['sections'])) {
                    foreach ($top['sections'] as $sec) {
                        // Level 1: Kolom Heading
                        $col_id = wp_update_nav_menu_item($menu_id, 0, [
                            'menu-item-title'    => $sec['heading'],
                            'menu-item-url'      => '#',
                            'menu-item-parent-id'=> $top_id,
                            'menu-item-status'   => 'publish',
                            'menu-item-position' => $order++,
                        ]);

                        if ($col_id && !is_wp_error($col_id)) {
                            if (!empty($sec['icon'])) update_post_meta($col_id, '_ppb_menu_icon', $sec['icon']);

                            // Level 2: Link di dalam Kolom
                            if (!empty($sec['items'])) {
                                foreach ($sec['items'] as $child) {
                                    $child_id = wp_update_nav_menu_item($menu_id, 0, [
                                        'menu-item-title'    => $child['title'],
                                        'menu-item-url'      => $child['url'],
                                        'menu-item-target'   => !empty($child['target']) ? $child['target'] : '_self',
                                        'menu-item-parent-id'=> $col_id,
                                        'menu-item-status'   => 'publish',
                                        'menu-item-position' => $order++,
                                    ]);

                                    if ($child_id && !is_wp_error($child_id)) {
                                        if (!empty($child['badge'])) update_post_meta($child_id, '_ppb_menu_badge', $child['badge']);
                                        if (!empty($child['subtitle'])) update_post_meta($child_id, '_ppb_menu_subtitle', $child['subtitle']);
                                        if (!empty($child['icon'])) update_post_meta($child_id, '_ppb_menu_icon', $child['icon']);
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // Tetapkan menu ini ke lokasi tema 'primary-menu'
        $locations = get_theme_mod('nav_menu_locations') ?: [];
        $locations['primary-menu'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);

        return $menu_id;
    }
}

// Handler Aksi Sinkronisasi Admin POST
add_action('admin_post_ppb_sync_mega_menu', function() {
    check_admin_referer('ppb_sync_mega_menu_nonce');
    if (!current_user_can('manage_options')) {
        wp_die('Akses ditolak.');
    }

    $menu_id = ppb_sync_default_mega_menu_to_wp();
    if ($menu_id) {
        update_option('ppb_mega_menu_autoseeded_v6', 'yes', false);
        wp_safe_redirect(admin_url('nav-menus.php?action=edit&menu=' . $menu_id . '&ppb_synced=1'));
    } else {
        wp_safe_redirect(admin_url('nav-menus.php?ppb_sync_failed=1'));
    }
    exit;
});

// Handler Aksi Simpan / Reset Kartu Spotlight Mega Menu
add_action('admin_post_ppb_save_mega_spotlights', function() {
    check_admin_referer('ppb_save_mega_spotlights_nonce');
    if (!current_user_can('manage_options')) {
        wp_die('Akses ditolak.');
    }
    if (!empty($_POST['ppb_reset_mega_spotlights'])) {
        delete_option('bk_mega_menu_spotlights');
        wp_safe_redirect(admin_url('admin.php?page=ppb-mega-menu-manager&ppb_spot_saved=reset'));
        exit;
    }
    $defaults = ppb_get_mega_menu_default_spotlights();
    $clean = [];
    $raw = isset($_POST['ppb_spot']) && is_array($_POST['ppb_spot']) ? wp_unslash($_POST['ppb_spot']) : [];
    foreach ($defaults as $k => $def) {
        $in = isset($raw[$k]) && is_array($raw[$k]) ? $raw[$k] : [];
        $url_val = trim((string)($in['url'] ?? $def['url']));
        $clean[$k] = [
            'badge'       => sanitize_text_field($in['badge'] ?? $def['badge']),
            'title'       => sanitize_text_field($in['title'] ?? $def['title']),
            'description' => sanitize_textarea_field($in['description'] ?? $def['description']),
            'action_text' => sanitize_text_field($in['action_text'] ?? $def['action_text']),
            'url'         => function_exists('bk_sanitize_asset_or_url') ? bk_sanitize_asset_or_url($url_val) : esc_url_raw($url_val),
        ];
    }
    update_option('bk_mega_menu_spotlights', $clean, false);
    wp_safe_redirect(admin_url('admin.php?page=ppb-mega-menu-manager&ppb_spot_saved=1'));
    exit;
});

// Handler Aksi Bersihkan Menu Demo / Tidak Terpakai Admin POST
add_action('admin_post_ppb_cleanup_unused_menus', function() {
    check_admin_referer('ppb_cleanup_unused_menus_nonce');
    if (!current_user_can('manage_options')) {
        wp_die('Akses ditolak.');
    }

    $locations = get_nav_menu_locations();
    $active_menu_ids = array_filter(array_values((array)$locations));

    $all_menus = wp_get_nav_menus();
    $deleted_count = 0;

    if (!empty($all_menus) && is_array($all_menus)) {
        foreach ($all_menus as $menu) {
            // Jangan hapus menu yang sedang ditugaskan di lokasi (misal 'primary-menu' atau 'footer-menu')
            // dan jangan hapus menu bernama 'Menu Utama'
            if (in_array((int)$menu->term_id, $active_menu_ids, true) || strtolower(trim($menu->name)) === 'menu utama') {
                continue;
            }

            $res = wp_delete_nav_menu($menu->term_id);
            if ($res && !is_wp_error($res)) {
                $deleted_count++;
            }
        }
    }

    wp_safe_redirect(admin_url('themes.php?page=ppb-mega-menu-manager&ppb_cleaned=' . $deleted_count));
    exit;
});

/* ========================================================================== */
/* 6. HALAMAN ADMIN PENGELOLAAN MEGA MENU (PORTAL PPB FIP & TAMPILAN)         */
/* ========================================================================== */
add_action('admin_menu', function() {
    // 1. Tambah Submenu di Portal PPB FIP jika ada
    add_submenu_page(
        'ppb-portal-hub',
        'Kelola Navigasi & Mega Menu Navbar',
        '🧭 Kelola Mega Menu',
        'manage_options',
        'ppb-mega-menu-manager',
        'ppb_render_mega_menu_admin_page'
    );

    // 2. Tambah di Menu Tampilan (Appearance > Mega Menu)
    add_theme_page(
        'Mega Menu Navbar',
        'Mega Menu Navbar',
        'manage_options',
        'ppb-mega-menu-manager',
        'ppb_render_mega_menu_admin_page'
    );
}, 25);

if (!function_exists('ppb_render_mega_menu_admin_page')) {
    function ppb_render_mega_menu_admin_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        $locations = get_nav_menu_locations();
        $assigned_id = !empty($locations['primary-menu']) ? $locations['primary-menu'] : 0;
        $assigned_menu = $assigned_id ? wp_get_nav_menu_object($assigned_id) : null;
        $total_items = $assigned_id ? count((array)wp_get_nav_menu_items($assigned_id)) : 0;
        ?>
        <div class="wrap" style="max-width:1160px;margin:20px auto;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Oxygen,Ubuntu,sans-serif;">
            
            <?php if (isset($_GET['ppb_synced'])) : ?>
                <div class="notice notice-success is-dismissible" style="border-left-color:#0D3B22;padding:12px 16px;">
                    <p style="font-size:14px;font-weight:700;color:#0D3B22;margin:0;">
                        ✅ Berhasil! Struktur Mega Menu 4 Pilar Editorial Calm BK FIP telah dibuat dan dihubungkan ke lokasi 'Menu Utama (Navbar)'.
                    </p>
                    <p style="font-size:13px;color:#334155;margin:4px 0 0;">
                        Anda dapat langsung mengatur urutan, mengubah judul label, atau menambahkan tautan baru di bawah ini.
                    </p>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['ppb_cleaned'])) : ?>
                <div class="notice notice-success is-dismissible" style="border-left-color:#10b981;padding:12px 16px;">
                    <p style="font-size:14px;font-weight:700;color:#065f46;margin:0;">
                        🧹 Berhasil membersihkan <?php echo (int)$_GET['ppb_cleaned']; ?> menu demo lama yang tidak digunakan!
                    </p>
                    <p style="font-size:13px;color:#334155;margin:4px 0 0;">
                        Daftar menu di WP-Admin sekarang bersih dan hanya menyisakan menu yang aktif digunakan untuk portal BK FIP.
                    </p>
                </div>
            <?php endif; ?>

            <!-- Header Card -->
            <div style="background:linear-gradient(135deg, #0D3B22 0%, #185333 100%);color:#ffffff;padding:30px 32px;border-radius:18px;margin-bottom:24px;box-shadow:0 10px 25px rgba(13,59,34,0.18);position:relative;overflow:hidden;">
                <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(245,184,46,0.18);border:1px solid rgba(245,184,46,0.4);color:#F5B82E;padding:4px 14px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;margin-bottom:12px;">
                    <span>🧭 Navigasi Modern PPB FIP UNM</span>
                </div>
                <h1 style="font-size:26px;font-weight:800;color:#ffffff;margin:0 0 8px;line-height:1.2;">
                    Pusat Pengelolaan Mega Menu Navbar
                </h1>
                <p style="font-size:14px;color:rgba(255,255,255,0.85);margin:0;max-width:760px;line-height:1.6;">
                    Navbar website telah mendukung tata letak <strong>Mega Menu Multi-Kolom</strong> dengan ikon, subtitle, badge sorotan (seperti <em>OBE 2025</em>, <em>LAMDIK Unggul</em>, <em>25 Dosen</em>), dan kartu spotlight aksi cepat. Semua tautan dapat dikelola secara fleksibel dari WP-Admin!
                </p>
            </div>

            <!-- Status & Action Grid -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));gap:20px;margin-bottom:28px;">
                
                <!-- Status Lokasi Menu -->
                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                    <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:#64748b;margin-bottom:8px;">
                        Status Lokasi Menu Navbar
                    </div>
                    <?php if ($assigned_menu) : ?>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                            <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#10b981;"></span>
                            <strong style="font-size:17px;color:#0D3B22;"><?php echo esc_html($assigned_menu->name); ?></strong>
                        </div>
                        <p style="font-size:13px;color:#64748b;margin:0 0 16px;line-height:1.5;">
                            Menu sedang <strong>Aktif</strong> dengan total <strong><?php echo esc_html($total_items); ?> item tautan</strong>. Perubahan yang Anda simpan di Menu Editor akan langsung tayang seketika.
                        </p>
                        <a href="<?php echo esc_url(admin_url('nav-menus.php?action=edit&menu=' . (int)$assigned_id)); ?>" class="button button-primary button-hero" style="background:#0D3B22;border-color:#0D3B22;box-shadow:none;text-shadow:none;font-weight:700;border-radius:8px;">
                            ⚙️ Buka Editor Menu (Drag & Drop)
                        </a>
                    <?php else : ?>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                            <span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#f59e0b;"></span>
                            <strong style="font-size:17px;color:#92400e;">Mode Fallback Standar Aktif</strong>
                        </div>
                        <p style="font-size:13px;color:#64748b;margin:0 0 16px;line-height:1.5;">
                            Belum ada menu kustom yang ditautkan ke lokasi <em>Menu Utama (Navbar)</em>. Website saat ini otomatis menggunakan struktur mega menu 4 pilar bawaan tema.
                        </p>
                    <?php endif; ?>
                </div>

                <!-- 1-Click Sync Card -->
                <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                    <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:#64748b;margin-bottom:8px;">
                        Sinkronisasi Cepat (1-Klik)
                    </div>
                    <strong style="display:block;font-size:17px;color:#0f172a;margin-bottom:10px;">
                        Buat / Reset Struktur Menu Mega Menu
                    </strong>
                    <p style="font-size:13px;color:#64748b;margin:0 0 16px;line-height:1.5;">
                        Ingin mengedit menu tapi belum ada di WP-Admin? Klik tombol di bawah untuk membuat seluruh 4 pilar navigasi utama (Beranda, Profil & Mutu, Akademik, Layanan & Warta), kolom submenu, ikon, dan badge secara otomatis ke database WordPress!
                    </p>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('Apakah Anda yakin ingin menyinkronkan seluruh menu standar ke Menu Utama WordPress? Item menu pada Menu Utama BK FIP akan disesuaikan.');">
                        <?php wp_nonce_field('ppb_sync_mega_menu_nonce'); ?>
                        <input type="hidden" name="action" value="ppb_sync_mega_menu" />
                        <button type="submit" class="button button-secondary button-hero" style="background:#F5B82E;border-color:#e5a925;color:#0D3B22;font-weight:800;border-radius:8px;">
                            ⚡ Buat / Sinkronkan Menu Standar ke WP-Admin
                        </button>
                    </form>
                </div>

                <!-- 1-Click Cleanup Card -->
                <div style="background:#ffffff;border:1px solid #fecaca;border-radius:14px;padding:22px;box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                    <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:#dc2626;margin-bottom:8px;">
                        Pembersih Menu Demo (1-Klik)
                    </div>
                    <strong style="display:block;font-size:17px;color:#0f172a;margin-bottom:10px;">
                        Hapus Menu Sampah / Tidak Digunakan
                    </strong>
                    <p style="font-size:13px;color:#64748b;margin:0 0 16px;line-height:1.5;">
                        Ada menu lama seperti <em>Finance Menu</em>, <em>International Taxation Menu</em>, atau menu template lama? Bersihkan semua menu yang tidak aktif hanya dengan satu kali klik.
                    </p>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua menu lama yang TIDAK terpakai? Menu aktif (Menu Utama) akan tetap aman.');">
                        <?php wp_nonce_field('ppb_cleanup_unused_menus_nonce'); ?>
                        <input type="hidden" name="action" value="ppb_cleanup_unused_menus" />
                        <button type="submit" class="button button-secondary" style="background:#fee2e2;border-color:#fca5a5;color:#991b1b;font-weight:700;border-radius:8px;padding:8px 16px;">
                            🗑️ Bersihkan Semua Menu Tak Terpakai
                        </button>
                    </form>
                </div>

            </div>

            <?php if (isset($_GET['ppb_spot_saved'])) : ?>
                <div class="notice notice-success is-dismissible" style="border-left-color:#0D3B22;padding:12px 16px;margin-bottom:20px;">
                    <p style="font-size:14px;font-weight:700;color:#0D3B22;margin:0;">
                        <?php echo $_GET['ppb_spot_saved'] === 'reset' ? '🔄 Kartu Spotlight Mega Menu dikembalikan ke nilai bawaan.' : '✅ Kartu Spotlight Mega Menu berhasil disimpan!'; ?>
                    </p>
                </div>
            <?php endif; ?>

            <!-- Editor Kartu Spotlight Samping Mega Menu (3 Pilar) -->
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;padding:26px;box-shadow:0 2px 8px rgba(0,0,0,0.03);margin-bottom:28px;">
                <h3 style="font-size:18px;font-weight:800;color:#0D3B22;margin:0 0 6px;">
                    🌟 Kartu Spotlight di Dalam Panel Mega Menu (3 Pilar Dropdown)
                </h3>
                <p style="font-size:13px;color:#64748b;margin:0 0 18px;">
                    Setiap panel dropdown (<em>Profil &amp; Mutu</em>, <em>Akademik</em>, <em>Layanan &amp; Warta</em>) menampilkan kartu sorotan hijau-emas di sisi kanan. Ubah teks &amp; tautannya di bawah ini.
                </p>
                <?php $curr_spots = ppb_get_mega_menu_spotlights(); $spot_labels = ['profil' => 'Pilar 2 · Profil & Mutu', 'akademik' => 'Pilar 3 · Akademik', 'layanan' => 'Pilar 4 · Layanan & Warta']; ?>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('ppb_save_mega_spotlights_nonce'); ?>
                    <input type="hidden" name="action" value="ppb_save_mega_spotlights" />
                    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(290px, 1fr));gap:16px;margin-bottom:16px;">
                        <?php foreach ($spot_labels as $sk => $slabel) : $sp = $curr_spots[$sk]; ?>
                            <div style="background:#FAF8F5;border:1px solid #D4E3D8;border-radius:12px;padding:16px;">
                                <div style="font-size:12px;font-weight:800;color:#0D3B22;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:10px;"><?php echo esc_html($slabel); ?></div>
                                <label style="display:block;font-size:11.5px;font-weight:600;color:#334155;margin-bottom:4px;">Badge Atas</label>
                                <input type="text" name="ppb_spot[<?php echo esc_attr($sk); ?>][badge]" value="<?php echo esc_attr($sp['badge']); ?>" style="width:100%;margin-bottom:8px;" />
                                <label style="display:block;font-size:11.5px;font-weight:600;color:#334155;margin-bottom:4px;">Judul Kartu</label>
                                <input type="text" name="ppb_spot[<?php echo esc_attr($sk); ?>][title]" value="<?php echo esc_attr($sp['title']); ?>" style="width:100%;margin-bottom:8px;font-weight:700;" />
                                <label style="display:block;font-size:11.5px;font-weight:600;color:#334155;margin-bottom:4px;">Deskripsi Ringkas</label>
                                <textarea name="ppb_spot[<?php echo esc_attr($sk); ?>][description]" rows="3" style="width:100%;margin-bottom:8px;"><?php echo esc_textarea($sp['description']); ?></textarea>
                                <label style="display:block;font-size:11.5px;font-weight:600;color:#334155;margin-bottom:4px;">Teks Tombol CTA</label>
                                <input type="text" name="ppb_spot[<?php echo esc_attr($sk); ?>][action_text]" value="<?php echo esc_attr($sp['action_text']); ?>" style="width:100%;margin-bottom:8px;" />
                                <label style="display:block;font-size:11.5px;font-weight:600;color:#334155;margin-bottom:4px;">URL Tujuan</label>
                                <input type="text" name="ppb_spot[<?php echo esc_attr($sk); ?>][url]" value="<?php echo esc_attr($sp['url']); ?>" style="width:100%;" />
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="button button-primary" style="background:#0D3B22;border-color:#0D3B22;font-weight:700;border-radius:8px;padding:4px 18px;">💾 Simpan Kartu Spotlight Mega Menu</button>
                    <button type="submit" name="ppb_reset_mega_spotlights" value="1" class="button" onclick="return confirm('Kembalikan ke-3 kartu spotlight mega menu ke nilai bawaan?');" style="margin-left:8px;">Reset ke Default</button>
                </form>
            </div>

            <!-- Petunjuk Pengaturan Mega Menu -->
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;padding:26px;box-shadow:0 2px 8px rgba(0,0,0,0.03);margin-bottom:28px;">
                <h3 style="font-size:18px;font-weight:800;color:#0D3B22;margin:0 0 16px;display:flex;align-items:center;gap:8px;">
                    💡 Cara Mengatur Struktur Mega Menu di WP-Admin
                </h3>
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:16px;">
                    <div style="background:#FAF8F5;border:1px solid #E8F0EA;border-radius:10px;padding:16px;">
                        <span style="font-size:12px;font-weight:800;color:#0D3B22;background:#E8F0EA;padding:2px 8px;border-radius:4px;">Langkah 1: Menu Induk</span>
                        <h4 style="margin:10px 0 6px;font-size:14px;color:#0f172a;">Item Baris Teratas (Level 0)</h4>
                        <p style="margin:0;font-size:12.5px;color:#475569;line-height:1.5;">
                            Item yang berada di posisi paling kiri (tanpa indentasi) akan menjadi tombol utama di navbar atas (seperti <em>Profil</em>, <em>Akademik</em>, <em>Layanan</em>).
                        </p>
                    </div>

                    <div style="background:#FAF8F5;border:1px solid #E8F0EA;border-radius:10px;padding:16px;">
                        <span style="font-size:12px;font-weight:800;color:#0D3B22;background:#E8F0EA;padding:2px 8px;border-radius:4px;">Langkah 2: Kolom Submenu</span>
                        <h4 style="margin:10px 0 6px;font-size:14px;color:#0f172a;">Kolom Heading (Level 1)</h4>
                        <p style="margin:0;font-size:12.5px;color:#475569;line-height:1.5;">
                            Geser item satu tingkat ke kanan di bawah menu induk. Jika item ini memiliki anak lagi di bawahnya, ia otomatis menjadi <strong>Judul Kolom</strong> dalam Mega Menu.
                        </p>
                    </div>

                    <div style="background:#FAF8F5;border:1px solid #E8F0EA;border-radius:10px;padding:16px;">
                        <span style="font-size:12px;font-weight:800;color:#0D3B22;background:#E8F0EA;padding:2px 8px;border-radius:4px;">Langkah 3: Tautan Link</span>
                        <h4 style="margin:10px 0 6px;font-size:14px;color:#0f172a;">Link Item (Level 2)</h4>
                        <p style="margin:0;font-size:12.5px;color:#475569;line-height:1.5;">
                            Geser item dua tingkat ke kanan. Item ini akan menjadi tautan link yang tersusun rapi di dalam kolom lengkap dengan subtitle dan badge sorotan.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pratinjau Daftar Menu Standar -->
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;padding:26px;box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                <h3 style="font-size:18px;font-weight:800;color:#0D3B22;margin:0 0 16px;">
                    📋 Pratinjau Struktur Menu Standar Jurusan PPB FIP
                </h3>
                <table class="widefat striped" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">
                    <thead>
                        <tr style="background:#FAF8F5;">
                            <th style="font-weight:700;color:#0D3B22;width:200px;">Menu Utama</th>
                            <th style="font-weight:700;color:#0D3B22;width:120px;">Tipe</th>
                            <th style="font-weight:700;color:#0D3B22;">Kolom &amp; Tautan Submenu</th>
                            <th style="font-weight:700;color:#0D3B22;width:120px;">Badge Khusus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $preview_data = ppb_get_default_mega_menu_data();
                        foreach ($preview_data as $m) : 
                        ?>
                            <tr>
                                <td>
                                    <strong style="color:#0D3B22;font-size:14px;"><?php echo esc_html($m['title']); ?></strong>
                                    <?php if (!empty($m['subtitle'])) : ?>
                                        <div style="font-size:11.5px;color:#64748b;"><?php echo esc_html($m['subtitle']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($m['is_mega'])) : ?>
                                        <span style="display:inline-block;background:#E8F0EA;color:#0D3B22;font-weight:700;font-size:11px;padding:2px 8px;border-radius:4px;">Mega Menu (<?php echo esc_html($m['mega_cols'] ?? 2); ?> Kolom)</span>
                                    <?php else : ?>
                                        <span style="display:inline-block;background:#f1f5f9;color:#475569;font-weight:600;font-size:11px;padding:2px 8px;border-radius:4px;">Tautan Langsung</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($m['sections'])) : ?>
                                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:8px;">
                                            <?php foreach ($m['sections'] as $sec) : ?>
                                                <div style="background:#FAF8F5;border:1px solid #E8F0EA;border-radius:6px;padding:8px;">
                                                    <div style="font-size:11px;font-weight:700;color:#185333;text-transform:uppercase;margin-bottom:4px;">
                                                        📁 <?php echo esc_html($sec['heading']); ?>
                                                    </div>
                                                    <ul style="margin:0;padding-left:14px;font-size:12px;color:#334155;">
                                                        <?php foreach ($sec['items'] as $item) : ?>
                                                            <li>
                                                                <?php echo esc_html($item['title']); ?>
                                                                <?php if (!empty($item['badge'])) : ?>
                                                                    <span style="background:rgba(245,184,46,0.2);color:#92400e;font-size:9.5px;padding:1px 4px;border-radius:3px;font-weight:700;"><?php echo esc_html($item['badge']); ?></span>
                                                                <?php endif; ?>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else : ?>
                                        <span style="font-size:12px;color:#64748b;">(Tautan langsung ke <?php echo esc_html($m['url']); ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($m['badge'])) : ?>
                                        <span style="background:#F5B82E;color:#0D3B22;font-size:11px;font-weight:800;padding:2px 8px;border-radius:12px;">
                                            <?php echo esc_html($m['badge']); ?>
                                        </span>
                                    <?php else : ?>
                                        <span style="color:#94a3b8;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
        <?php
    }
}

/* ========================================================================== */
/* 7. ADMIN NOTICE DI HALAMAN TAMPILAN > MENU (Appearance > Menus)            */
/* ========================================================================== */
add_action('admin_notices', function() {
    $screen = get_current_screen();
    if ($screen && $screen->id === 'nav-menus') {
        $locations = get_nav_menu_locations();
        $assigned_id = !empty($locations['primary-menu']) ? $locations['primary-menu'] : 0;
        ?>
        <div class="notice notice-info" style="border-left-color:#0D3B22;padding:12px 16px;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <div>
                    <strong style="color:#0D3B22;font-size:13.5px;">🧭 Dukungan Mega Menu PPB FIP UNM Aktif</strong>
                    <p style="margin:3px 0 0;font-size:12.5px;color:#475569;">
                        Susun item Level 1 sebagai Judul Kolom dan Level 2 sebagai Link di dalamnya. Anda juga dapat menambahkan <strong>Teks Badge</strong> dan <strong>Subtitle</strong> di setiap kartu menu di bawah.
                        <?php if (!$assigned_id) : ?>
                            <br /><span style="color:#d97706;font-weight:600;">⚠️ Lokasi 'Menu Utama (Navbar)' belum dipilih. Silakan buat atau sinkronkan menu standar.</span>
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:inline-block;" onsubmit="return confirm('Buat atau perbarui Menu Utama BK FIP dengan struktur 4 pilar standar sekarang?');">
                        <?php wp_nonce_field('ppb_sync_mega_menu_nonce'); ?>
                        <input type="hidden" name="action" value="ppb_sync_mega_menu" />
                        <button type="submit" class="button" style="background:#0D3B22;color:#ffffff;border-color:#0D3B22;font-weight:700;">
                            ⚡ Sinkronkan Menu Standar Mega Menu
                        </button>
                    </form>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=ppb-mega-menu-manager')); ?>" class="button" style="margin-left:6px;">
                        Bantuan &amp; Panduan
                    </a>
                </div>
            </div>
        </div>
        <?php
    }
});

/* ========================================================================== */
/* 8. AUTO-SEED MEGA MENU ON FIRST ADMIN VISIT (IF NO MENU ASSIGNED YET)      */
/* ========================================================================== */
add_action('admin_init', function() {
    if (!current_user_can('manage_options')) {
        return;
    }
    if (get_option('ppb_mega_menu_autoseeded_v6') !== 'yes') {
        ppb_sync_default_mega_menu_to_wp();
        update_option('ppb_mega_menu_autoseeded_v6', 'yes', false);
    }
});
