<?php
/**
 * ACF Pro — Đăng ký tất cả field groups bằng PHP (Repeater fields)
 * Yêu cầu ACF Pro để dùng Repeater và Options Page.
 *
 * @package StayCloud
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'after_setup_theme', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    /* ═══════════════════════════════════════════════════════════════════
       GROUP 1 — Cài đặt chung — Options Page (WP Admin → SC Settings)
    ═══════════════════════════════════════════════════════════════════ */
    acf_add_local_field_group( array(
        'key'      => 'group_sc_global',
        'title'    => 'SC – Cài đặt chung',
        'location' => array( array( array(
            'param'    => 'options_page',
            'operator' => '==',
            'value'    => 'sc-settings',
        ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'label_placement' => 'top',
        'fields'          => array(

            array( 'key' => 'field_sc_g_tab_brand', 'label' => 'Thương hiệu', 'type' => 'tab', 'placement' => 'top' ),
            array( 'key' => 'field_sc_g_hotline',       'label' => 'Hotline hiển thị',   'name' => 'sc_hotline',       'type' => 'text',     'default_value' => '0919 601 909' ),
            array( 'key' => 'field_sc_g_hotline_href',  'label' => 'Hotline href (số)',   'name' => 'sc_hotline_href',  'type' => 'text',     'default_value' => '0919601909' ),
            array( 'key' => 'field_sc_g_email',         'label' => 'Email',               'name' => 'sc_email',         'type' => 'text',     'default_value' => 'support@staycloud.vn' ),
            array( 'key' => 'field_sc_g_address',       'label' => 'Địa chỉ',             'name' => 'sc_address',       'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_sc_g_zalo',          'label' => 'Zalo URL',            'name' => 'sc_zalo_url',      'type' => 'url',      'default_value' => 'https://zalo.me/0919601909' ),
            array( 'key' => 'field_sc_g_messenger',     'label' => 'Messenger URL',       'name' => 'sc_messenger_url', 'type' => 'url' ),
            array( 'key' => 'field_sc_g_mst',           'label' => 'Mã số thuế',          'name' => 'sc_mst',           'type' => 'text' ),
            array( 'key' => 'field_sc_g_copyright',     'label' => 'Năm copyright',       'name' => 'sc_copyright_year','type' => 'text',     'default_value' => '2025' ),

            array( 'key' => 'field_sc_g_tab_price', 'label' => 'Bảng giá (toàn cục)', 'type' => 'tab', 'placement' => 'top' ),
            array( 'key' => 'field_sc_g_price_basic',   'label' => 'Giá Cơ Bản',          'name' => 'sc_price_basic',   'type' => 'text', 'default_value' => '199.000' ),
            array( 'key' => 'field_sc_g_price_pro',     'label' => 'Giá Chuyên Nghiệp',   'name' => 'sc_price_pro',     'type' => 'text', 'default_value' => '399.000' ),
            array( 'key' => 'field_sc_g_price_premium', 'label' => 'Giá Cao Cấp',         'name' => 'sc_price_premium', 'type' => 'text', 'default_value' => '799.000' ),
        ),
    ) );

    /* ═══════════════════════════════════════════════════════════════════
       GROUP 2 — Trang Chủ (page-home.php)
    ═══════════════════════════════════════════════════════════════════ */
    acf_add_local_field_group( array(
        'key'      => 'group_sc_home',
        'title'    => 'Trang Chủ – Nội dung',
        'location' => array( array( array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-home.php',
        ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'label_placement' => 'top',
        'fields'          => array(

            array( 'key' => 'field_sc_home_tab_cta', 'label' => 'CTA', 'type' => 'tab', 'placement' => 'top' ),

            array( 'key' => 'field_sc_home_cta_title', 'label' => 'Tiêu đề CTA', 'name' => 'sc_home_cta_title', 'type' => 'text' ),

            array( 'key' => 'field_sc_home_tab_feats', 'label' => '6 Feature Cards', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_home_feat_cards',
                'label'      => '6 Feature Cards',
                'name'       => 'sc_home_feat_cards',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 6,
                'layout'     => 'block',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_hfc_title',   'label' => 'Tên tính năng', 'name' => 'title',   'type' => 'text' ),
                    array( 'key' => 'field_sc_hfc_desc',    'label' => 'Mô tả ngắn',    'name' => 'desc',    'type' => 'textarea', 'rows' => 2 ),
                    array( 'key' => 'field_sc_hfc_page_id', 'label' => 'Link trang',    'name' => 'page_id', 'type' => 'page_link', 'post_type' => array( 'page' ), 'allow_null' => 1 ),
                ),
            ),

            array( 'key' => 'field_sc_home_tab_sols', 'label' => '4 Solution Rows', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_home_sol_rows',
                'label'      => '4 Solution Rows',
                'name'       => 'sc_home_sol_rows',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 4,
                'layout'     => 'block',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_hsr_title',    'label' => 'Tiêu đề',      'name' => 'title',    'type' => 'text' ),
                    array( 'key' => 'field_sc_hsr_subtitle', 'label' => 'Mô tả',        'name' => 'subtitle', 'type' => 'textarea', 'rows' => 2 ),
                    array( 'key' => 'field_sc_hsr_image',    'label' => 'Ảnh minh họa', 'name' => 'image',    'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),
                    array( 'key' => 'field_sc_hsr_page_id',  'label' => 'Link trang',   'name' => 'page_id',  'type' => 'page_link', 'post_type' => array( 'page' ), 'allow_null' => 1 ),
                    array(
                        'key'        => 'field_sc_hsr_points',
                        'label'      => 'Danh sách điểm (tối đa 5)',
                        'name'       => 'points',
                        'type'       => 'repeater',
                        'min'        => 0,
                        'max'        => 5,
                        'layout'     => 'table',
                        'sub_fields' => array(
                            array( 'key' => 'field_sc_hsr_point', 'label' => 'Điểm nổi bật', 'name' => 'point', 'type' => 'text' ),
                        ),
                    ),
                ),
            ),
        ),
    ) );

    /* ═══════════════════════════════════════════════════════════════════
       GROUP 3 — Trang Tính Năng (page-feature.php)
    ═══════════════════════════════════════════════════════════════════ */
    acf_add_local_field_group( array(
        'key'      => 'group_sc_feature',
        'title'    => 'Tính năng – Nội dung',
        'location' => array( array( array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-feature.php',
        ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'label_placement' => 'top',
        'fields'          => array(

            array( 'key' => 'field_sc_feat_tab_hero', 'label' => 'Hero', 'type' => 'tab', 'placement' => 'top' ),

            array( 'key' => 'field_sc_feat_title',       'label' => 'Tiêu đề trang',  'name' => 'sc_feat_title',       'type' => 'text' ),
            array( 'key' => 'field_sc_feat_subtitle',    'label' => 'Mô tả ngắn',     'name' => 'sc_feat_subtitle',    'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_sc_feat_cta_text',    'label' => 'CTA sub-text',   'name' => 'sc_feat_cta_text',    'type' => 'text' ),
            array( 'key' => 'field_sc_feat_support_img', 'label' => 'Ảnh hỗ trợ',    'name' => 'sc_feat_support_img', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),

            array( 'key' => 'field_sc_feat_tab_pains', 'label' => '4 Bài Toán', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_feat_pains',
                'label'      => '4 Bài Toán',
                'name'       => 'sc_feat_pains',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 4,
                'layout'     => 'row',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_fp_pain_title',    'label' => 'Tiêu đề bài toán',    'name' => 'pain_title',    'type' => 'text' ),
                    array( 'key' => 'field_sc_fp_pain_desc',     'label' => 'Mô tả',               'name' => 'pain_desc',     'type' => 'textarea', 'rows' => 3 ),
                    array( 'key' => 'field_sc_fp_pain_solution', 'label' => 'Giải pháp StayCloud', 'name' => 'pain_solution', 'type' => 'textarea', 'rows' => 2 ),
                    array( 'key' => 'field_sc_fp_pain_image',    'label' => 'Ảnh minh họa',        'name' => 'pain_image',    'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),
                ),
            ),

            array( 'key' => 'field_sc_feat_tab_focuses', 'label' => '4 Điểm Nổi Bật', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_feat_focuses',
                'label'      => '4 Điểm Nổi Bật',
                'name'       => 'sc_feat_focuses',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 4,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_ff_focus_title', 'label' => 'Tiêu đề', 'name' => 'focus_title', 'type' => 'text' ),
                    array( 'key' => 'field_sc_ff_focus_desc',  'label' => 'Mô tả',   'name' => 'focus_desc',  'type' => 'textarea', 'rows' => 2 ),
                ),
            ),

            array( 'key' => 'field_sc_feat_tab_support', 'label' => 'Hỗ Trợ & Lợi Ích', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_feat_supports',
                'label'      => 'Điểm Hỗ Trợ',
                'name'       => 'sc_feat_supports',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 8,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_fs_support', 'label' => 'Điểm hỗ trợ', 'name' => 'support', 'type' => 'text' ),
                ),
            ),

            array(
                'key'        => 'field_sc_feat_benefits',
                'label'      => 'Lợi Ích',
                'name'       => 'sc_feat_benefits',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 8,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_fb_benefit', 'label' => 'Lợi ích', 'name' => 'benefit', 'type' => 'text' ),
                ),
            ),
        ),
    ) );

    /* ═══════════════════════════════════════════════════════════════════
       GROUP 4 — Trang Giải Pháp (page-solution.php)
    ═══════════════════════════════════════════════════════════════════ */
    acf_add_local_field_group( array(
        'key'      => 'group_sc_solution',
        'title'    => 'Giải Pháp – Nội dung',
        'location' => array( array( array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-solution.php',
        ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'label_placement' => 'top',
        'fields'          => array(

            array( 'key' => 'field_sc_sol_tab_hero', 'label' => 'Hero', 'type' => 'tab', 'placement' => 'top' ),

            array( 'key' => 'field_sc_sol_title',       'label' => 'Tiêu đề trang', 'name' => 'sc_sol_title',       'type' => 'text' ),
            array( 'key' => 'field_sc_sol_subtitle',    'label' => 'Mô tả ngắn',    'name' => 'sc_sol_subtitle',    'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_sc_sol_hero_img',    'label' => 'Ảnh hero',      'name' => 'sc_sol_hero_img',    'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),
            array( 'key' => 'field_sc_sol_cta_text',    'label' => 'CTA sub-text',  'name' => 'sc_sol_cta_text',    'type' => 'text' ),
            array( 'key' => 'field_sc_sol_support_img', 'label' => 'Ảnh hỗ trợ',   'name' => 'sc_sol_support_img', 'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),

            array( 'key' => 'field_sc_sol_tab_pains', 'label' => '4 Thách Thức', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_sol_pains',
                'label'      => '4 Thách Thức',
                'name'       => 'sc_sol_pains',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 4,
                'layout'     => 'row',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_sp_pain_title',    'label' => 'Tiêu đề',      'name' => 'pain_title',    'type' => 'text' ),
                    array( 'key' => 'field_sc_sp_pain_desc',     'label' => 'Mô tả',        'name' => 'pain_desc',     'type' => 'textarea', 'rows' => 3 ),
                    array( 'key' => 'field_sc_sp_pain_solution', 'label' => 'Giải pháp',    'name' => 'pain_solution', 'type' => 'textarea', 'rows' => 2 ),
                    array( 'key' => 'field_sc_sp_pain_image',    'label' => 'Ảnh minh họa', 'name' => 'pain_image',    'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),
                ),
            ),

            array( 'key' => 'field_sc_sol_tab_focuses', 'label' => '4 Điểm Nổi Bật', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_sol_focuses',
                'label'      => '4 Điểm Nổi Bật',
                'name'       => 'sc_sol_focuses',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 4,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_sfoc_title', 'label' => 'Tiêu đề', 'name' => 'focus_title', 'type' => 'text' ),
                    array( 'key' => 'field_sc_sfoc_desc',  'label' => 'Mô tả',   'name' => 'focus_desc',  'type' => 'textarea', 'rows' => 2 ),
                ),
            ),

            array( 'key' => 'field_sc_sol_tab_benefits', 'label' => 'Hỗ Trợ & Lợi Ích', 'type' => 'tab', 'placement' => 'top' ),

            array(
                'key'        => 'field_sc_sol_supports',
                'label'      => 'Điểm Hỗ Trợ',
                'name'       => 'sc_sol_supports',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 8,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_ss_support', 'label' => 'Điểm hỗ trợ', 'name' => 'support', 'type' => 'text' ),
                ),
            ),

            array(
                'key'        => 'field_sc_sol_benefits',
                'label'      => 'Lợi Ích',
                'name'       => 'sc_sol_benefits',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 8,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_sb_benefit', 'label' => 'Lợi ích', 'name' => 'benefit', 'type' => 'text' ),
                ),
            ),
        ),
    ) );

    /* ═══════════════════════════════════════════════════════════════════
       GROUP 5 — Bảng Giá (page-pricing.php)
    ═══════════════════════════════════════════════════════════════════ */
    acf_add_local_field_group( array(
        'key'      => 'group_sc_pricing',
        'title'    => 'Bảng Giá – Nội dung',
        'location' => array( array( array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-pricing.php',
        ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'label_placement' => 'top',
        'fields'          => array(

            array( 'key' => 'field_sc_pr_tab_hero', 'label' => 'Hero', 'type' => 'tab', 'placement' => 'top' ),
            array( 'key' => 'field_sc_pr_hero_title',    'label' => 'Tiêu đề Hero',    'name' => 'sc_pricing_hero_title',    'type' => 'text' ),
            array( 'key' => 'field_sc_pr_section_title', 'label' => 'Tiêu đề Section', 'name' => 'sc_pricing_section_title', 'type' => 'text' ),

            array( 'key' => 'field_sc_pr_tab_basic', 'label' => 'Gói Cơ Bản', 'type' => 'tab', 'placement' => 'top' ),
            array( 'key' => 'field_sc_pr_basic_name',  'label' => 'Tên gói',    'name' => 'sc_plan_basic_name',  'type' => 'text', 'default_value' => 'Gói Cơ Bản' ),
            array( 'key' => 'field_sc_pr_basic_price', 'label' => 'Giá/tháng', 'name' => 'sc_plan_basic_price', 'type' => 'text', 'default_value' => '199.000' ),
            array( 'key' => 'field_sc_pr_basic_rooms', 'label' => 'Số phòng',  'name' => 'sc_plan_basic_rooms', 'type' => 'text', 'default_value' => '15' ),
            array( 'key' => 'field_sc_pr_basic_desc',  'label' => 'Mô tả gói', 'name' => 'sc_plan_basic_desc',  'type' => 'textarea', 'rows' => 2 ),
            array(
                'key'        => 'field_sc_pr_basic_features',
                'label'      => 'Danh sách tính năng Cơ Bản',
                'name'       => 'sc_plan_basic_features',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 12,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_pb_text',    'label' => 'Tính năng', 'name' => 'text',    'type' => 'text' ),
                    array( 'key' => 'field_sc_pb_enabled', 'label' => 'Bật/Tắt',   'name' => 'enabled', 'type' => 'true_false', 'default_value' => 1 ),
                ),
            ),

            array( 'key' => 'field_sc_pr_tab_pro', 'label' => 'Gói Chuyên Nghiệp', 'type' => 'tab', 'placement' => 'top' ),
            array( 'key' => 'field_sc_pr_pro_name',  'label' => 'Tên gói',    'name' => 'sc_plan_pro_name',  'type' => 'text', 'default_value' => 'Gói Chuyên Nghiệp' ),
            array( 'key' => 'field_sc_pr_pro_price', 'label' => 'Giá/tháng', 'name' => 'sc_plan_pro_price', 'type' => 'text', 'default_value' => '399.000' ),
            array( 'key' => 'field_sc_pr_pro_rooms', 'label' => 'Số phòng',  'name' => 'sc_plan_pro_rooms', 'type' => 'text', 'default_value' => '60' ),
            array( 'key' => 'field_sc_pr_pro_desc',  'label' => 'Mô tả gói', 'name' => 'sc_plan_pro_desc',  'type' => 'textarea', 'rows' => 2 ),
            array(
                'key'        => 'field_sc_pr_pro_features',
                'label'      => 'Danh sách tính năng Chuyên Nghiệp',
                'name'       => 'sc_plan_pro_features',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 12,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_pp_text',    'label' => 'Tính năng', 'name' => 'text',    'type' => 'text' ),
                    array( 'key' => 'field_sc_pp_enabled', 'label' => 'Bật/Tắt',   'name' => 'enabled', 'type' => 'true_false', 'default_value' => 1 ),
                ),
            ),

            array( 'key' => 'field_sc_pr_tab_prem', 'label' => 'Gói Cao Cấp', 'type' => 'tab', 'placement' => 'top' ),
            array( 'key' => 'field_sc_pr_prem_name',  'label' => 'Tên gói',    'name' => 'sc_plan_prem_name',  'type' => 'text', 'default_value' => 'Gói Cao Cấp' ),
            array( 'key' => 'field_sc_pr_prem_price', 'label' => 'Giá/tháng', 'name' => 'sc_plan_prem_price', 'type' => 'text', 'default_value' => '799.000' ),
            array( 'key' => 'field_sc_pr_prem_desc',  'label' => 'Mô tả gói', 'name' => 'sc_plan_prem_desc',  'type' => 'textarea', 'rows' => 2 ),
            array(
                'key'        => 'field_sc_pr_prem_features',
                'label'      => 'Danh sách tính năng Cao Cấp',
                'name'       => 'sc_plan_prem_features',
                'type'       => 'repeater',
                'min'        => 0,
                'max'        => 12,
                'layout'     => 'table',
                'sub_fields' => array(
                    array( 'key' => 'field_sc_pre_text',    'label' => 'Tính năng', 'name' => 'text',    'type' => 'text' ),
                    array( 'key' => 'field_sc_pre_enabled', 'label' => 'Bật/Tắt',   'name' => 'enabled', 'type' => 'true_false', 'default_value' => 1 ),
                ),
            ),
        ),
    ) );

    /* ═══════════════════════════════════════════════════════════════════
       GROUP 6 — Blog (post_type: sc_blog)
    ═══════════════════════════════════════════════════════════════════ */
    acf_add_local_field_group( array(
        'key'      => 'group_sc_blog',
        'title'    => 'Blog – Nội dung',
        'location' => array( array( array(
            'param'    => 'post_type',
            'operator' => '==',
            'value'    => 'sc_blog',
        ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'label_placement' => 'top',
        'fields'          => array(
            array( 'key' => 'field_sc_blog_excerpt', 'label' => 'Mô tả tóm tắt',  'name' => 'sc_blog_excerpt', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_sc_blog_date',    'label' => 'Ngày đăng',       'name' => 'sc_blog_date',    'type' => 'text' ),
            array( 'key' => 'field_sc_blog_author',  'label' => 'Tác giả',         'name' => 'sc_blog_author',  'type' => 'text' ),
            array( 'key' => 'field_sc_blog_image',   'label' => 'Ảnh đại diện',    'name' => 'sc_blog_image',   'type' => 'image', 'return_format' => 'url', 'preview_size' => 'medium' ),
            array(
                'key'        => 'field_sc_blog_sections',
                'label'      => 'Nội dung theo section',
                'name'       => 'sc_blog_sections',
                'type'       => 'repeater',
                'instructions' => 'Mỗi row = 1 section: tiêu đề h2 + ảnh minh họa (tuỳ chọn) + nội dung. Nếu để trống, hệ thống dùng nội dung từ editor bên trên.',
                'button_label' => 'Thêm section',
                'layout'     => 'block',
                'sub_fields' => array(
                    array(
                        'key'          => 'field_sc_blog_sec_heading',
                        'label'        => 'Tiêu đề (H2)',
                        'name'         => 'sec_heading',
                        'type'         => 'text',
                        'instructions' => 'Tiêu đề của section này',
                    ),
                    array(
                        'key'            => 'field_sc_blog_sec_image',
                        'label'          => 'Ảnh minh họa (tuỳ chọn)',
                        'name'           => 'sec_image',
                        'type'           => 'image',
                        'return_format'  => 'url',
                        'preview_size'   => 'medium',
                        'instructions'   => 'Ảnh hiển thị phía trên tiêu đề section. Để trống nếu không cần.',
                    ),
                    array(
                        'key'          => 'field_sc_blog_sec_body',
                        'label'        => 'Nội dung section',
                        'name'         => 'sec_body',
                        'type'         => 'wysiwyg',
                        'tabs'         => 'all',
                        'toolbar'      => 'full',
                        'media_upload' => 1,
                    ),
                ),
            ),
        ),
    ) );

    /* ═══════════════════════════════════════════════════════════════════
       GROUP 7 — Liên Hệ (page-contact.php)
    ═══════════════════════════════════════════════════════════════════ */
    acf_add_local_field_group( array(
        'key'      => 'group_sc_contact',
        'title'    => 'Liên Hệ – Nội dung',
        'location' => array( array( array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'page-contact.php',
        ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'label_placement' => 'top',
        'fields'          => array(
            array( 'key' => 'field_sc_ct_title',       'label' => 'Tiêu đề trang',   'name' => 'sc_contact_title',       'type' => 'text' ),
            array( 'key' => 'field_sc_ct_form_title',  'label' => 'Tiêu đề form',    'name' => 'sc_contact_form_title',  'type' => 'text' ),
            array( 'key' => 'field_sc_ct_map_url',     'label' => 'Google Maps URL', 'name' => 'sc_contact_map_url',     'type' => 'url' ),
            array( 'key' => 'field_sc_ct_map_address', 'label' => 'Địa chỉ bản đồ', 'name' => 'sc_contact_map_address', 'type' => 'textarea', 'rows' => 2 ),
        ),
    ) );

} );
