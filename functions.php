<?php

/**
 * StayCloud Theme Functions
 * Hướng 1: Embed SPA mode
 *
 * - Strip toàn bộ WP CSS/JS khi load staycloud-landing.php
 * - Tắt Gutenberg cho landing page
 * - Ẩn admin bar trên frontend
 * - Include SCF field registration
 *
 * @package StayCloud
 */

if (! defined('ABSPATH')) {
    exit;
}

/* ─────────────────────────────────────────
   1. Theme Setup
───────────────────────────────────────── */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
});

/* ─────────────────────────────────────────
   2. Tắt Gutenberg cho Landing Page template
───────────────────────────────────────── */
add_filter('use_block_editor_for_post', function ($use, $post) {
    if (get_page_template_slug($post->ID) === 'staycloud-landing.php') {
        return false;
    }
    return $use;
}, 10, 2);

/* ─────────────────────────────────────────
   3. Ẩn admin bar trên frontend
───────────────────────────────────────── */
add_filter('show_admin_bar', '__return_false');

/* ─────────────────────────────────────────
   4. Strip WP CSS/JS trên Landing Page
───────────────────────────────────────── */
add_action('template_redirect', function () {
    if (! is_page_template('staycloud-landing.php')) {
        return;
    }

    // Các script handle cần GIỮ LẠI (form plugins, performance plugins)
    // Thêm handle của plugin vào đây nếu cần
    $keep_roots = array(
        // 'contact-form-7', 'wpcf7',  // Contact Form 7
        // 'wpforms',                   // WPForms
        // 'fluentform',                // Fluent Forms
        // 'rocket-browser-checker',    // WP Rocket
    );

    // Resolve dependencies đệ quy cho kept handles
    $all_keep = array();
    foreach ($keep_roots as $handle) {
        $all_keep = array_merge($all_keep, sc_resolve_script_deps($handle));
    }
    $all_keep = array_unique($all_keep);

    // Dequeue tất cả scripts và styles đã đăng ký
    add_action('wp_enqueue_scripts', function () use ($all_keep) {
        global $wp_scripts, $wp_styles;

        foreach (array_keys((array) $wp_scripts->registered) as $handle) {
            if (! in_array($handle, $all_keep, true)) {
                wp_dequeue_script($handle);
                wp_deregister_script($handle);
            }
        }

        foreach (array_keys((array) $wp_styles->registered) as $handle) {
            wp_dequeue_style($handle);
            wp_deregister_style($handle);
        }
    }, 100);
});

/**
 * Resolve script dependencies đệ quy.
 *
 * @param  string $handle  Script handle cần resolve.
 * @param  array  $visited Danh sách đã xử lý (tránh vòng lặp).
 * @return array
 */
function sc_resolve_script_deps($handle, &$visited = array())
{
    if (in_array($handle, $visited, true)) {
        return $visited;
    }
    $visited[] = $handle;
    global $wp_scripts;
    $deps = isset($wp_scripts->registered[$handle]->deps)
        ? $wp_scripts->registered[$handle]->deps
        : array();
    foreach ($deps as $dep) {
        sc_resolve_script_deps($dep, $visited);
    }
    return $visited;
}

/* ─────────────────────────────────────────
   5. Register nav menus (cho các trang khác)
───────────────────────────────────────── */
add_action('after_setup_theme', function () {
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'staycloud'),
    ));
});

/* ─────────────────────────────────────────
   6. Cho phép upload SVG lên Media Library
───────────────────────────────────────── */
add_filter('upload_mimes', function ($mimes) {
    $mimes['svg']  = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
});

add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
    $filetype = wp_check_filetype($filename, $mimes);
    return [
        'ext'             => $filetype['ext'],
        'type'            => $filetype['type'],
        'proper_filename' => $data['proper_filename'],
    ];
}, 10, 4);

/* ─────────────────────────────────────────
   7. SCF Local JSON — save và load từ theme folder
───────────────────────────────────────── */
add_filter('acf/settings/save_json', function ($path) {
    return get_stylesheet_directory() . '/acf-json';
});
add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = get_stylesheet_directory() . '/acf-json';
    return $paths;
});

require_once get_theme_file_path('acf-staycloud-fields.php');

/* ─────────────────────────────────────────
   H2-8. Tắt Gutenberg cho tất cả SC templates
───────────────────────────────────────── */
add_filter('use_block_editor_for_post', function ($use, $post) {
    $sc_templates = array(
        'staycloud-landing.php',
        'page-home.php',
        'page-feature.php',
        'page-solution.php',
        'page-pricing.php',
        'page-contact.php',
    );
    if (in_array(get_page_template_slug($post->ID), $sc_templates, true)) {
        return false;
    }
    return $use;
}, 10, 2);

/* ─────────────────────────────────────────
   H2-9. Custom Post Type — Blog StayCloud
───────────────────────────────────────── */
add_action('init', function () {
    register_post_type('sc_blog', array(
        'labels'       => array(
            'name'          => 'Blog StayCloud',
            'singular_name' => 'Bài viết Blog',
            'add_new_item'  => 'Thêm bài viết mới',
            'edit_item'     => 'Sửa bài viết',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'blog'),
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-admin-post',
        'show_in_rest' => false,
    ));

    register_taxonomy('sc_blog_cat', 'sc_blog', array(
        'labels'       => array(
            'name'          => 'Chuyên mục Blog',
            'singular_name' => 'Chuyên mục',
        ),
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => array('slug' => 'blog/category'),
        'show_in_rest' => false,
    ));
});

/* ─────────────────────────────────────────
   H2-10. Flush rewrite khi activate theme
───────────────────────────────────────── */
add_action('after_switch_theme', function () {
    flush_rewrite_rules();
});

/* ─────────────────────────────────────────
   H2-11. Asset stripping mở rộng cho H2 templates
───────────────────────────────────────── */
add_action('template_redirect', function () {
    $sc_templates = array(
        'page-home.php',
        'page-feature.php',
        'page-solution.php',
        'page-pricing.php',
        'page-contact.php',
    );
    $current   = get_page_template_slug();
    $is_sc_cpt = (is_post_type_archive('sc_blog') || is_singular('sc_blog'));

    if (! in_array($current, $sc_templates, true) && ! $is_sc_cpt) {
        return;
    }

    add_action('wp_enqueue_scripts', function () {
        global $wp_scripts, $wp_styles;
        foreach (array_keys((array) $wp_scripts->registered) as $h) {
            wp_dequeue_script($h);
            wp_deregister_script($h);
        }
        foreach (array_keys((array) $wp_styles->registered) as $h) {
            wp_dequeue_style($h);
            wp_deregister_style($h);
        }
    }, 100);
});

/* ─────────────────────────────────────────
   H2-12. Helper functions
───────────────────────────────────────── */
if (! function_exists('sc_f')) {
    function sc_f($key, $default = '', $post_id = null)
    {
        if (! function_exists('get_field')) return $default;
        $val = get_field($key, $post_id);
        return ($val !== null && $val !== '' && $val !== false) ? $val : $default;
    }
}

if (! function_exists('sc_opt')) {
    function sc_opt($key, $default = '')
    {
        if (! function_exists('get_field')) return $default;
        // 1. Options Page (SCF Pro)
        $val = get_field($key, 'option');
        if ($val !== null && $val !== '' && $val !== false) return $val;
        // 2. Front page (H1 group — SCF Free fallback)
        $front_id = get_option('page_on_front');
        if ($front_id) {
            $val = get_field($key, $front_id);
            if ($val !== null && $val !== '' && $val !== false) return $val;
        }
        return $default;
    }
}

if (! function_exists('sc_page_url')) {
    function sc_page_url($slug)
    {
        $page = get_page_by_path($slug);
        return $page ? get_permalink($page->ID) : home_url('/' . $slug . '/');
    }
}

if (! function_exists('sc_logo_url')) {
    function sc_logo_url()
    {
        $id = get_theme_mod('custom_logo');
        return $id ? (string) wp_get_attachment_image_url($id, 'full') : '';
    }
}

/* ─────────────────────────────────────────
   ACF Pro — Options Page
   Chỉ chạy khi ACF Pro active; ACF Free bỏ qua
───────────────────────────────────────── */
add_action('acf/init', function () {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page(array(
            'page_title' => 'StayCloud – Cài đặt chung',
            'menu_title' => 'SC Settings',
            'menu_slug'  => 'sc-settings',
            'capability' => 'manage_options',
            'redirect'   => false,
            'icon_url'   => 'dashicons-admin-site-alt3',
            'position'   => 2,
        ));
    }
});

/* ─────────────────────────────────────────
   H2-13. AJAX handler — Contact Form
───────────────────────────────────────── */
add_action('wp_ajax_sc_contact_form',        'sc_handle_contact_form');
add_action('wp_ajax_nopriv_sc_contact_form', 'sc_handle_contact_form');

function sc_handle_contact_form()
{
    if (
        ! isset($_POST['sc_contact_nonce']) ||
        ! wp_verify_nonce($_POST['sc_contact_nonce'], 'sc_contact_submit')
    ) {
        wp_send_json_error('Phiên làm việc hết hạn. Vui lòng tải lại trang.');
    }

    $name    = sanitize_text_field($_POST['sc_name']    ?? '');
    $phone   = sanitize_text_field($_POST['sc_phone']   ?? '');
    $email   = sanitize_email($_POST['sc_email']   ?? '');
    $message = sanitize_textarea_field($_POST['sc_message'] ?? '');

    if (! $name || ! $phone || ! $email || ! $message) {
        wp_send_json_error('Vui lòng điền đầy đủ thông tin.');
    }
    if (! is_email($email)) {
        wp_send_json_error('Email không hợp lệ.');
    }

    $to      = sc_opt('sc_email', get_option('admin_email'));
    $subject = '[StayCloud] Liên hệ mới từ ' . $name;
    $body    = "Họ tên: $name\nĐiện thoại: $phone\nEmail: $email\n\nLời nhắn:\n$message";
    $headers = array('Content-Type: text/plain; charset=UTF-8');

    wp_mail($to, $subject, $body, $headers);

    wp_send_json_success('Gửi thành công.');
}
