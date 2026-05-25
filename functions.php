<?php
$load_files = array(
	__DIR__ . '/itf/itf-functions.php',
	__DIR__ . '/theme-lib/theme-custom-post.php',
	__DIR__ . '/theme-lib/theme-settings-page.php',
	__DIR__ . '/theme-lib/theme-hook.php',
	__DIR__ . '/theme-lib/theme-shortcode.php',
	__DIR__ . '/theme-lib/theme-util.php'
);

if ( file_exists( __DIR__ . '/acf/acf.php' ) ) {
	array_unshift( $load_files, __DIR__ . '/acf/acf.php' );
}

require_once __DIR__ . '/iwf/iwf-loader.php';
IWF_Loader::init( $load_files );

register_sidebar( array(
	'name'          => 'サイドバー',
	'id'            => 'sidebar',
	'description'   => '',
	'class'         => '',
	'before_widget' => '<section id="%1$s" class="widget %2$s">',
	'after_widget'  => "</div></section>\n",
	'before_title'  => '<h2 class="widgettitle">',
	'after_title'   => "</h2>\n<div class='widget-body'>",
) );

register_nav_menus( array(
	'global' => 'グローバルメニュー',
	'footer' => 'フッターメニュー',
) );

//不要なタグの出力停止
remove_action('wp_head', 'wp_generator'); // WordPressのバージョン
remove_action('wp_head', 'wp_shortlink_wp_head'); // 短縮URLのlink
remove_action('wp_head', 'wlwmanifest_link');// ブログエディターのマニフェストファイル
remove_action('wp_head', 'rsd_link');// 外部から編集するためのAPI
remove_action('wp_head', 'feed_links_extra', 3);// フィードへのリンク
remove_action('wp_head', 'print_emoji_detection_script', 7);// 絵文字に関するJavaScript
remove_action('wp_head', 'rel_canonical');// カノニカル
remove_action('wp_print_styles', 'print_emoji_styles');// 絵文字に関するCSS
remove_action('admin_print_scripts', 'print_emoji_detection_script');// 絵文字に関するJavaScript
remove_action('admin_print_styles', 'print_emoji_styles');// 絵文字に関するCSS



// 画像劣化防止
add_filter( 'jpeg_quality', function( $arg ){ return 100; } );

// アーカイブに"年"を表示
	function add_nen_year_archives( $link_html ) {
		$regex = array (
			"/ title='([\d]{4})'/" => " title='$1年'",
			"/ ([\d]{4}) /"        => " $1年 ",
			"/>([\d]{4})<\/a>/"    => ">$1年</a>"
		);
	$link_html = preg_replace( array_keys( $regex ), $regex, $link_html );
	return $link_html;
	}
	add_filter( 'get_archives_link', 'add_nen_year_archives' );

// 記事数をaタグに含める
	//アーカイブ数表示
	add_filter( 'get_archives_link', 'my_archives_link' );
	function my_archives_link( $output ) {
	$output = preg_replace('/<\/a>\s*(&nbsp;)\((\d+)\)/',' ($2)</a>',$output);
	return $output;
	}
	//カテゴリー数表示
	add_filter( 'wp_list_categories', 'my_list_categories');
	function my_list_categories( $output ) {    
	$output = preg_replace('/<\/a>\s*\((\d+)\)/',' ($1)</a>',$output);
	return $output;
	}

//theme
function theme_setup() {
  add_theme_support('html5', ['comment-list', 'comment-form', 'search-form', 'gallery', 'caption']); //HTML5のタグで出力
}
add_action('after_setup_theme', 'theme_setup');


//wp-block-library,global-styles-inline-css読み込み停止
function remove_unuse_css() {
  wp_dequeue_style('wp-block-library');
  wp_dequeue_style('global-styles');
  }
add_action( 'wp_enqueue_scripts', 'remove_unuse_css' ,9999);

// プラグイン自動更新通知メール停止
add_filter( 'auto_plugin_update_send_email', '__return_false' );

// テーマ自動更新通知メール停止
add_filter( 'auto_theme_update_send_email', '__return_false' );


//パンくずリスト
function breadcrumb() {
  // wpオブジェクト取得
  $wp_obj = get_queried_object();
  // パンくずのどのページでも変わらない部分を出力
  echo
    '<div id="breadcrumb">'.
      '<ul itemscope itemtype="https://schema.org/BreadcrumbList">'.
        '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'.
          '<a itemprop="item" href="' . home_url() . '">'.
            '<span itemprop="name">ホーム</span>'.
          '</a>' .
          '<meta itemprop="position" content="1">'.
        '</li>';

// 固定ページ（page-○○.php）
  if(is_page()) {
    global $post;
    $postId = $post->ID;
    $parentPostArry = array_reverse(get_post_ancestors($post)); 
    function is_subpage() {
     global $post;
     if ( is_page() && $post->post_parent ) {
      return $post->post_parent;
     } else {
      return false;
     }
    }
    if(is_subpage()) {
     foreach($parentPostArry as $index => $parentsPostId) {
      echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'; 
      echo '<a href="'.get_permalink($parentsPostId).'" itemprop="item"><span itemprop="name">'.get_the_title($parentsPostId).'</span></a>';
      echo '<meta itemprop="position" content="'.($index + 2).'" /></li>';
      $parentPages = $index + 1;
     }
     echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
     echo '<span itemprop="name">'.get_the_title($postId).'</span>';
     echo '<meta itemprop="position" content="'.($parentPages + 2).'" />';
    } else {
     echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
     echo '<a href="'.get_the_permalink().'" itemprop="item"><span itemprop="name">'.single_post_title('',false).'</span></a>';
     echo '<meta itemprop="position" content="2" /></li>';
    }
   } 


  // カスタム投稿 TOPページ（archive-○○.php）
  if(is_post_type_archive()){
    echo
      '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'.
        '<a itemprop="item" href="' . home_url($wp_obj->name) . '">'.
          '<span itemprop="name">' . $wp_obj->label . '</span>'.
        '</a>' .
        '<meta itemprop="position" content="2">'.
      '</li>';
  }
// 年別アーカイブ
if(is_year()) {
  $post_slug = get_post_type();
  $post_year = get_the_time('Y');
  
  echo
  '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'.
    '<span itemprop="name">' . $post_year . '年のお知らせ一覧</span>'.
  '<meta itemprop="position" content="3">'.
'</li>';
}
// カスタム投稿 タクソノミー一覧ページ（taxonomy-○○.php）
if(is_tax()){
  $post_slug = get_post_type();
  $post_label = get_post_type_object($post_slug)->label;
  echo
    '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'.
      '<a itemprop="item" href="' . home_url($post_slug) . '">'.
        '<span itemprop="name">' . $post_label . '</span>'.
      '</a>' .
      '<meta itemprop="position" content="2">'.
    '</li>'.
    '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'.
      '<a itemprop="item" href="' . home_url($post_slug . '/' . $wp_obj->slug) . '">'.
        '<span itemprop="name">' . $wp_obj->name . '一覧</span>'.
      '</a>' .
      '<meta itemprop="position" content="3">'.
    '</li>';
}
// カスタム投稿 singleページ
if(is_singular() && !is_page()){
  $post_slug = get_post_type();
  $post_label = get_post_type_object($post_slug)->label;
  $post_id = $wp_obj->ID;
  $post_title = $wp_obj->post_title;
  echo
    '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'.
      '<a itemprop="item" href="' . home_url($post_slug) . '">'.
        '<span itemprop="name">' . $post_label . '</span>'.
      '</a>' .
      '<meta itemprop="position" content="2">'.
    '</li>'.
    '<li itemscope itemprop="itemListElement" itemtype="http://schema.org/ListItem">'.
        '<span itemprop="name">' . $post_title . '</span>'.
      '<meta itemprop="position" content="3">'.
    '</li>';
}
// 404（404.php）
if(is_404()){
  echo
    '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">'.
      '<a itemprop="item" href="' . home_url($_SERVER["REQUEST_URI"]) . '">'.
        '<span itemprop="name">404 Not Found</span>' .
      '</a>' .
      '<meta itemprop="position" content="2">'.
    '</li>';
}
// パンくずのどのページでも変わらない部分を出力
echo
  '</ul>'.
'</div>';
}



//コメント無効
add_filter('comments_open', '__return_false');


/*  管理画面表示設定 */
function remove_menus()
{
  /* ダッシュボード表示オプション*/
  remove_action('welcome_panel', 'wp_welcome_panel'); // ようこそ
  remove_meta_box('dashboard_right_now', 'dashboard', 'normal'); // 概要
  //remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' ); // サイトヘルスステータス
  remove_meta_box('dashboard_activity', 'dashboard', 'normal'); // アクティビティ
  remove_meta_box('dashboard_quick_press', 'dashboard', 'side'); // クイックドラフト
  remove_meta_box('dashboard_primary', 'dashboard', 'side'); // イベントとニュース

  /* メインナビゲーション */
  remove_menu_page('edit-comments.php'); // コメント
  /*  サブメニュー */
  remove_submenu_page('edit.php', 'edit-tags.php?taxonomy=post_tag'); // タグ
  //remove_submenu_page( 'tools.php', 'import.php' ); // インポート
  //remove_submenu_page( 'tools.php', 'export.php' ); // エクスポート
  remove_submenu_page('tools.php', 'export-personal-data.php'); // 個人データのエクスポート
  remove_submenu_page('tools.php', 'erase-personal-data.php'); // 個人データの消去
  //remove_submenu_page( 'options-general.php', 'options-discussion.php' ); // ディスカッション
  remove_submenu_page('options-general.php', 'privacy.php'); // プライバシー
  /*  管理者以外 */
  if (!current_user_can('administrator')) {
    remove_action('admin_notices', 'update_nag', 3); //WordPress本体の更新通知
    remove_submenu_page('index.php', 'update-core.php'); // dashboard_更新
    remove_menu_page('themes.php'); // 外観
    remove_menu_page('tools.php'); // ツール
    /* プラグイン */
    remove_menu_page('sb-instagram-feed'); // Instagramfeed
  }
}
add_action('admin_menu', 'remove_menus', 999);



/* ツールバー */
function remove_admin_bar_menus($wp_admin_bar)
{
  $wp_admin_bar->remove_menu('wp-logo'); // WordPressロゴ
  $wp_admin_bar->remove_menu('about'); // WordPressロゴ / WordPressについて
  $wp_admin_bar->remove_menu('wporg'); // WordPressロゴ / WordPress.org
  $wp_admin_bar->remove_menu('documentation'); // WordPressロゴ / ドキュメンテーション
  $wp_admin_bar->remove_menu('support-forums'); // WordPressロゴ / サポートフォーラム
  $wp_admin_bar->remove_menu('feedback'); // WordPressロゴ / フィードバック
  $wp_admin_bar->remove_menu('comments'); // コメント
  $wp_admin_bar->remove_menu('new-content'); // 新規
  $wp_admin_bar->remove_menu('new-post'); // 新規投稿
  $wp_admin_bar->remove_menu('new-media'); // 新規メディア
  $wp_admin_bar->remove_menu('new-page'); // 新規固定ページ
  $wp_admin_bar->remove_menu('new-user'); // 新規ユーザー
  $wp_admin_bar->remove_menu('search');       // 検索
  $wp_admin_bar->remove_menu('menu-toggle'); // メニュー
  $wp_admin_bar->remove_menu('archive'); // 投稿一覧を表示

  //右上のヘルプを非表示
  add_filter('contextual_help', function ($old_help, $id, $screen) {
    $screen->remove_help_tabs();
    $screen->set_help_sidebar('');
    return false;
  }, 999, 3);

  //管理者以外
  if (!current_user_can('administrator')) {
    $wp_admin_bar->remove_menu('updates'); // 更新
    $wp_admin_bar->remove_menu('edit'); //〜を編集
    $wp_admin_bar->remove_menu('view'); //〜を表示
    //プラグイン
    $wp_admin_bar->remove_menu('query-monitor');

  }
}
add_action('admin_bar_menu', 'remove_admin_bar_menus', 999);



function my_remove_post_support()
{
  remove_post_type_support('post', 'author'); // 投稿者
  remove_post_type_support('post', 'thumbnail'); // アイキャッチ画像
  remove_post_type_support('post', 'excerpt'); // 抜粋
  remove_post_type_support('post', 'trackbacks'); // トラックバック
  remove_post_type_support('post', 'comments'); // ディスカッション
  remove_post_type_support('post', 'revisions'); // リビジョン
  unregister_taxonomy_for_object_type('category', 'post'); // カテゴリ


}
add_action('init', 'my_remove_post_support');


function my_admin_style() { //simole seo pack 非表示
  echo '<style>
  #ssp_metabox {
    display:none;
    }
  </style>'.PHP_EOL;
}
add_action('admin_print_styles', 'my_admin_style');


function shouhinken_include_files() {
    require_once get_template_directory() . '/inc/post-types.php';
    require_once get_template_directory() . '/inc/meta-boxes.php';
    require_once get_template_directory() . '/inc/enqueue.php';
}
add_action('after_setup_theme', 'shouhinken_include_files');


?>