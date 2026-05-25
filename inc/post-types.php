<?php
/**
 * 商品券加盟店 カスタム投稿タイプ
 */

function my_register_shouhinken_shop_post_type() {

    $labels = array(
        'name'               => '商品券加盟店',
        'singular_name'      => '商品券加盟店',
        'menu_name'          => '商品券加盟店',
        'name_admin_bar'     => '商品券加盟店',
        'add_new'            => '新規追加',
        'add_new_item'       => '加盟店を追加',
        'new_item'           => '新規加盟店',
        'edit_item'          => '加盟店を編集',
        'view_item'          => '加盟店を表示',
        'all_items'          => '加盟店一覧',
        'search_items'       => '加盟店を検索',
        'not_found'          => '加盟店が見つかりません',
        'not_found_in_trash' => 'ゴミ箱に加盟店はありません',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => false,
        'rewrite'            => false,
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-store',
        'supports'           => array('title'),
        'show_in_rest'       => false,
    );

    register_post_type('shouhinken_shop', $args);
}
add_action('init', 'my_register_shouhinken_shop_post_type');


?>