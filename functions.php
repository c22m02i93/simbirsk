<?php
/**
 * Simbirsk Diocese Child Theme Functions
 * Child theme for MPC Theme
 */

/* ================================================================
   ASSET ENQUEUE
   ================================================================ */

add_action('wp_enqueue_scripts', 'mpcth_child_enqueue_scripts');
function mpcth_child_enqueue_scripts() {
    // Styles
    wp_enqueue_style('bootstrap',       get_stylesheet_directory_uri() . '/bootstrap/css/bootstrap.min.css');
    wp_enqueue_style('slaider',         get_stylesheet_directory_uri() . '/sl/chiefslider.min.css');
    wp_enqueue_style('slick-css',       get_stylesheet_directory_uri() . '/kv/slick-1.8.1/slick.css');
    wp_enqueue_style('slick-theme-css', get_stylesheet_directory_uri() . '/kv/slick-1.8.1/slick-theme.css');
    wp_enqueue_style('true_stili',      get_stylesheet_directory_uri() . '/css/style.css', array(), '5');

    // Scripts
    wp_enqueue_script('slick-js',          get_stylesheet_directory_uri() . '/kv/slick-1.8.1/slick.min.js', array('jquery'), '1.8.1', true);
    wp_enqueue_script('bootstrap',         get_stylesheet_directory_uri() . '/bootstrap/js/bootstrap.min.js', array('jquery'), null, true);
    wp_enqueue_script('mpc-child-main-js', get_stylesheet_directory_uri() . '/js/main.js', array('jquery', 'mpc-theme-plugins-js'), '1.0', true);
}

// Force load Carousel Slider plugin scripts on all pages
add_filter('carousel_slider_load_scripts', '__return_true');

/* ================================================================
   THEME SUPPORT & IMAGE SIZES
   ================================================================ */

add_theme_support('post-thumbnails');

add_image_size('gallerythumb', 300, 200, true);
add_image_size('facethumb',    200, 250, true);
add_image_size('news',         300, 300, false);

/* ================================================================
   AUTO-UPDATE CONTROL
   ================================================================ */

add_filter('auto_update_plugin', '__return_false');
add_filter('auto_update_theme',  '__return_false');

if (!current_user_can('edit_users')) {
    add_filter('auto_update_core',               '__return_false');
    add_filter('pre_site_transient_update_core', '__return_null');
}

/* ================================================================
   MEDIA
   ================================================================ */

// Rename uploaded files with timestamp
add_filter('wp_handle_upload_prefilter', 'custom_upload_rename');
function custom_upload_rename($file) {
    $time      = current_time('Y_m_d_Hi');
    $filename  = pathinfo($file['name'], PATHINFO_FILENAME);
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $upload    = wp_upload_dir();

    $new_filename = $filename . '-' . $time . '.' . $extension;
    $file['name'] = wp_unique_filename($upload['path'], $new_filename);

    return $file;
}

// Reduce JPEG quality for smaller file sizes
add_filter('jpeg_quality', function () { return 60; });

// Allow SVG uploads
add_filter('upload_mimes', 'extra_mime_types');
function extra_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}

/* ================================================================
   PAGINATION
   ================================================================ */

if (!function_exists('pagination')) {
    function pagination() {
        global $q;
        $big = 999999999;

        $links = paginate_links(array(
            'base'               => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
            'format'             => '?paged=%#%',
            'current'            => max(1, get_query_var('paged')),
            'type'               => 'array',
            'prev_text'          => 'Назад',
            'next_text'          => 'Вперед',
            'total'              => $q->max_num_pages,
            'show_all'           => false,
            'end_size'           => 4,
            'mid_size'           => 1,
            'add_args'           => false,
            'add_fragment'       => '',
            'before_page_number' => '',
            'after_page_number'  => '',
        ));

        if (is_array($links)) {
            echo '<ul class="pagination">';
            foreach ($links as $link) {
                $class = (strpos($link, 'current') !== false) ? ' class="active"' : '';
                echo "<li{$class}>{$link}</li>";
            }
            echo '</ul>';
        }
    }
}

/* ================================================================
   POST META
   ================================================================ */

function mpcth_add_meta2() {
    echo '<time datetime="' . get_the_date('c') . '"><i class="fa fa-calendar"></i> ' . get_the_time(get_option('date_format')) . '</time>';

    if (get_post_type() === 'mpc_portfolio') {
        $categories = get_the_term_list(get_the_ID(), 'mpc_portfolio_cat', '', ', ', '');
    } else {
        $categories = get_the_category_list(__(', ', 'mpcth'));
    }

    if ($categories) {
        echo '<span class="mpcth-categories"><span class="mpcth-static-text"> | </span>' . $categories . '</span>';
    }

    if (comments_open()) {
        echo '<span class="mpcth-comments"><a href="' . get_comments_link(get_the_ID()) . '" title="' . esc_attr(__('View post comments', 'mpcth')) . '" rel="comments">';
        comments_number(__('0 comments', 'mpcth'), __('1 comment', 'mpcth'), __('% comments', 'mpcth'));
        echo '</a></span>';
    }

    $video = get_field('video');
    if ($video) {
        echo '<a href="' . get_the_permalink() . '#video" class="video"><i class="fas fa-video"></i> Видео</a>';
    }
}

/* ================================================================
   SIDEBARS / WIDGETS
   ================================================================ */

add_action('widgets_init', 'my_widgets_init');
function my_widgets_init() {
    $default_args = array(
        'before_widget' => '<div class="block">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="block-title">',
        'after_title'   => '</h2>',
        'description'   => '',
    );

    $sidebars = array(
        array('name' => 'Дата',               'id' => 'data'),
        array('name' => 'Слайдер',            'id' => 'zs'),
        array('name' => 'Слайдер 2',          'id' => 'zs01'),
        array('name' => 'Слайдер 4',          'id' => 'zs04'),
        array('name' => 'Слайдер 5',          'id' => 'zs05'),
        array('name' => 'Слайдер 6',          'id' => 'zs06'),
        array('name' => 'Слайдер 7',          'id' => 'zs07'),
        array('name' => 'Слайдер 8',          'id' => 'zs08'),
        array('name' => 'Видео',              'id' => 'new6'),
        array('name' => 'Указы',              'id' => 'new7'),
        array('name' => 'Мониторинг',         'id' => 'new9'),
        array('name' => 'Календарь',          'id' => 'new10'),
        array('name' => 'Новости патриархии', 'id' => 'new11'),
        array('name' => 'Новости Патрихии',   'id' => 'new01'),
        array('name' => 'Патриарх',           'id' => 'new02'),
    );

    foreach ($sidebars as $sidebar) {
        register_sidebar(array_merge($default_args, $sidebar));
    }

    // Footer sidebars (no wrappers)
    $footer_args = array(
        'before_widget' => '',
        'after_widget'  => '',
        'before_title'  => '',
        'after_title'   => '',
        'description'   => '',
    );

    $footer_sidebars = array(
        array('name' => 'Footer 1',    'id' => 'footer1'),
        array('name' => 'Footer 2',    'id' => 'footer2'),
        array('name' => 'Footer 2-1',  'id' => 'footer21'),
        array('name' => 'Footer 2-01', 'id' => 'footer201'),
        array('name' => 'Footer 3',    'id' => 'footer3'),
    );

    foreach ($footer_sidebars as $sidebar) {
        register_sidebar(array_merge($footer_args, $sidebar));
    }
}

/* ================================================================
   CATEGORY ARCHIVE
   ================================================================ */

function raft_cat_archive($CATID) {
    global $wpdb;

    $posts_array = get_posts(array(
        'numberposts' => -1,
        'category'    => $CATID,
        'orderby'     => 'post_date',
        'order'       => 'DESC',
        'post_type'   => 'post',
        'post_status' => 'publish',
    ));

    if (empty($posts_array)) {
        return '';
    }

    $ids          = wp_list_pluck($posts_array, 'ID');
    $placeholders = implode(',', array_fill(0, count($ids), '%d'));

    // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    $sql = $wpdb->prepare(
        "SELECT YEAR(post_date) AS Y, MONTH(post_date) AS M, ID, post_date, post_title
         FROM {$wpdb->posts}
         WHERE ID IN ($placeholders)
         ORDER BY post_date DESC",
        $ids
    );

    $related_posts = $wpdb->get_results($sql);

    $PST = array();
    foreach ($related_posts as $post) {
        $PST[$post->Y][$post->M][] = array($post->post_title, $post->ID);
    }

    $MON = array(
        1  => 'Январь',   2  => 'Февраль', 3  => 'Март',
        4  => 'Апрель',   5  => 'Май',     6  => 'Июнь',
        7  => 'Июль',     8  => 'Август',  9  => 'Сентябрь',
        10 => 'Октябрь',  11 => 'Ноябрь',  12 => 'Декабрь',
    );

    $li = '';
    foreach ($PST as $YS => $PL) {
        foreach ($PL as $MN => $PM) {
            $result = '';
            foreach ($PM as $POS) {
                $url    = get_permalink($POS[1]);
                $text   = strip_tags($POS[0]);
                $dd     = get_the_time('d.m.Y', $POS[1]);
                $result .= "<div class='archnews'><div class='archnewsd'>{$dd}</div>\n";
                $result .= "<div class='archnewst'>| &nbsp; " . get_archives_link($url, $text, '') . "</div><div class='clear'></div></div>\n";
            }
            $li .= "<div class='archnewsdate'>{$MON[$MN]} {$YS}</div><div class='archnewslist'>{$result}</div><hr />";
        }
    }

    return $li;
}

/* ================================================================
   GALLERY
   ================================================================ */

add_filter('post_gallery', 'my_post_gallery', 10, 2);
function my_post_gallery($output, $attr) {
    global $post;

    if (isset($attr['orderby'])) {
        $attr['orderby'] = sanitize_sql_orderby($attr['orderby']);
        if (!$attr['orderby']) {
            unset($attr['orderby']);
        }
    }

    $atts = shortcode_atts(array(
        'order'   => 'ASC',
        'orderby' => 'menu_order ID',
        'id'      => $post->ID,
        'include' => '',
    ), $attr);

    if (empty($atts['include'])) {
        return '';
    }

    if ($atts['order'] === 'RAND') {
        $atts['orderby'] = 'none';
    }

    $include      = preg_replace('/[^0-9,]+/', '', $atts['include']);
    $_attachments = get_posts(array(
        'include'        => $include,
        'post_status'    => 'inherit',
        'post_type'      => 'attachment',
        'post_mime_type' => 'image',
        'order'          => $atts['order'],
        'orderby'        => $atts['orderby'],
    ));

    $attachments = array();
    foreach ($_attachments as $val) {
        $attachments[$val->ID] = $val;
    }

    if (empty($attachments)) {
        return '';
    }

    $output = "<div class='clr'></div><div class=\"kvgallery\"><div class='row'>";
    $i      = 0;

    foreach ($attachments as $att_id => $attachment) {
        $img      = wp_get_attachment_image_src($att_id, 'gallerythumb');
        $imglarge = wp_get_attachment_image_src($att_id, 'full');
        $output  .= "<div class='col-sm-4'><a href='{$imglarge[0]}' rel='ral" . get_the_ID() . "' class='mpcth-lightbox mpcth-lightbox-type-image gallitem'><img src=\"{$img[0]}\" width=\"{$img[1]}\" height=\"{$img[2]}\" alt=\"\" /></a></div>";
        $i++;
        if ($i === 3) {
            $output .= "</div><div class='row'>";
            $i = 0;
        }
    }

    $output .= "</div></div><div class='clr'></div>";

    return $output;
}

/* ================================================================
   MENUS / SHORTCODES
   ================================================================ */

add_shortcode('currentsubmenu', 'currentsubmenu_shortcode');
function currentsubmenu_shortcode() {
    wp_nav_menu(array(
        'theme_location' => 'mpcth_menu',
        'sub_menu'       => true,
    ));
}

add_shortcode('submenuList', 'submenuList_func');
function submenuList_func($atts) {
    return wp_nav_menu(array(
        'theme_location' => 'mpcth_menu',
        'sub_menu'       => true,
        'echo'           => false,
        'menu_class'     => 'submenupage',
    ));
}

add_filter('wp_nav_menu_objects', 'my_wp_nav_menu_objects_sub_menu', 10, 2);
function my_wp_nav_menu_objects_sub_menu($sorted_menu_items, $args) {
    if (!isset($args->sub_menu)) {
        return $sorted_menu_items;
    }

    $root_id = 0;

    foreach ($sorted_menu_items as $menu_item) {
        if ($menu_item->current) {
            $root_id = ($menu_item->menu_item_parent) ? $menu_item->menu_item_parent : $menu_item->ID;
            break;
        }
    }

    if (!isset($args->direct_parent)) {
        $prev_root_id = $root_id;
        while ($prev_root_id != 0) {
            foreach ($sorted_menu_items as $menu_item) {
                if ($menu_item->ID == $prev_root_id) {
                    $prev_root_id = $menu_item->menu_item_parent;
                    if ($prev_root_id != 0) {
                        $root_id = $menu_item->menu_item_parent;
                    }
                    break;
                }
            }
        }
    }

    $menu_item_parents = array();
    foreach ($sorted_menu_items as $key => $item) {
        if ($item->ID == $root_id) {
            $menu_item_parents[] = $item->ID;
        }
        if (in_array($item->menu_item_parent, $menu_item_parents)) {
            $menu_item_parents[] = $item->ID;
        } elseif (!(isset($args->show_parent) && in_array($item->ID, $menu_item_parents))) {
            unset($sorted_menu_items[$key]);
        }
    }

    return $sorted_menu_items;
}

/* ================================================================
   WIDGET TITLE HTML SUPPORT
   ================================================================ */

add_filter('widget_title', 'accept_html_widget_title');
function accept_html_widget_title($mytitle) {
    $mytitle = str_replace('[link',   '<a',   $mytitle);
    $mytitle = str_replace('[/link]', '</a>', $mytitle);
    $mytitle = str_replace(']',       '>',    $mytitle);
    return $mytitle;
}

/* ================================================================
   ADMIN ENHANCEMENTS
   ================================================================ */

// Category search filter in post editor
add_action('admin_print_scripts', 'my_admin_term_filter', 99);
function my_admin_term_filter() {
    $screen = get_current_screen();
    if ('post' !== $screen->base) return;
    ?>
    <script>
        jQuery(document).ready(function ($) {
            var $categoryDivs = $('.categorydiv');
            $categoryDivs.prepend('<input type="search" class="fc-search-field" placeholder="фильтр..." style="width:100%" />');
            $categoryDivs.on('keyup search', '.fc-search-field', function (event) {
                var searchTerm = event.target.value,
                    $listItems = $(this).parent().find('.categorychecklist li');
                if ($.trim(searchTerm)) {
                    $listItems.hide().filter(function () {
                        return $(this).text().toLowerCase().indexOf(searchTerm.toLowerCase()) !== -1;
                    }).show();
                } else {
                    $listItems.show();
                }
            });
        });
    </script>
    <?php
}

// Expand category list height and hide tabs
add_action('admin_print_footer_scripts', 'hide_tax_metabox_tabs_admin_styles', 99);
function hide_tax_metabox_tabs_admin_styles() {
    $cs = get_current_screen();
    if ($cs->base !== 'post' || empty($cs->post_type)) return;
    ?>
    <style>
        .postbox div.tabs-panel { max-height: 1200px; border: 0; }
        .category-tabs { display: none; }
    </style>
    <?php
}

// Show update notifications only for active plugins
add_filter('transient_update_plugins', 'update_active_plugins');
function update_active_plugins($value = '') {
    if (!isset($value->response) || !count($value->response)) {
        return $value;
    }

    $active_plugins = get_option('active_plugins');
    if ($active_plugins) {
        foreach ($value->response as $plugin_idx => $plugin_item) {
            if (!in_array($plugin_idx, $active_plugins)) {
                unset($value->response[$plugin_idx]);
            }
        }
    } else {
        $value->response = array();
    }

    return $value;
}

/* ================================================================
   EDITOR & LOGIN STYLES
   ================================================================ */

add_action('current_screen', 'my_theme_add_editor_styles');
function my_theme_add_editor_styles() {
    add_editor_style('editor-styles.css');
}

add_action('login_head', 'my_loginCSS');
function my_loginCSS() {
    echo '<link rel="stylesheet" type="text/css" href="' . esc_url(get_stylesheet_directory_uri() . '/wp-login.css') . '"/>';
}

/* ================================================================
   PERFORMANCE
   ================================================================ */

if (extension_loaded('zlib') && ini_get('output_handler') !== 'ob_gzhandler') {
    add_action('wp', function () {
        @ob_end_clean();
        @ini_set('zlib.output_compression', 'on');
    });
}

/* ================================================================
   UTILITY FUNCTIONS
   ================================================================ */

function do_excerpt($string, $word_limit) {
    $words = explode(' ', $string, $word_limit + 1);
    if (count($words) > $word_limit) {
        array_pop($words);
    }
    echo implode(' ', $words) . ' ...';
}

function getPostViews($postID) {
    $count = get_post_meta($postID, 'post_views_count', true);
    if ($count === '') {
        add_post_meta($postID, 'post_views_count', '0', true);
        return '0 просмотров';
    }
    return $count . ' просмотров';
}

function setPostViews($postID) {
    $count = get_post_meta($postID, 'post_views_count', true);
    if ($count === '') {
        add_post_meta($postID, 'post_views_count', '0', true);
    } else {
        update_post_meta($postID, 'post_views_count', (int) $count + 1);
    }
}

/* ================================================================
   CUSTOM POST TYPE: CHURCH SERVICE SCHEDULE
   ================================================================ */

add_action('init', 'my_custom_init');
function my_custom_init() {
    register_post_type('book', array(
        'labels' => array(
            'name'               => 'Расписание богослужений',
            'singular_name'      => 'Богослужение',
            'add_new'            => 'Добавить новую службу',
            'add_new_item'       => 'Добавить новую службу',
            'edit_item'          => 'Редактировать службу',
            'new_item'           => 'Новая служба',
            'view_item'          => 'Посмотреть службы',
            'search_items'       => 'Найти службу',
            'not_found'          => 'Служб не найдено',
            'not_found_in_trash' => 'В корзине богослужений не найдено',
            'menu_name'          => 'Расписание богослужений',
        ),
        'public'             => false,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => true,
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 1,
        'menu_icon'          => 'dashicons-menu-alt3',
        'supports'           => array('title'),
    ));
}

add_filter('post_updated_messages', 'book_updated_messages');
function book_updated_messages($messages) {
    global $post;
    $permalink = esc_url(get_permalink($post->ID));

    $messages['book'] = array(
        0  => '',
        1  => sprintf('Богослужение обновлено. <a href="%s">Посмотреть запись</a>', $permalink),
        2  => 'Произвольное поле обновлено.',
        3  => 'Произвольное поле удалено.',
        4  => 'Запись Богослужения обновлена.',
        5  => isset($_GET['revision']) ? sprintf('Запись восстановлена из ревизии %s', wp_post_revision_title((int) $_GET['revision'], false)) : false,
        6  => sprintf('Запись Богослужения опубликована. <a href="%s">Перейти к записи</a>', $permalink),
        7  => 'Запись Богослужения сохранена.',
        8  => sprintf('Запись сохранена. <a target="_blank" href="%s">Предпросмотр</a>', esc_url(add_query_arg('preview', 'true', get_permalink($post->ID)))),
        9  => sprintf(
            'Запись запланирована на: <strong>%1$s</strong>. <a target="_blank" href="%2$s">Предпросмотр</a>',
            date_i18n(__('M j, Y @ G:i'), strtotime($post->post_date)),
            $permalink
        ),
        10 => sprintf('Черновик обновлён. <a target="_blank" href="%s">Предпросмотр</a>', esc_url(add_query_arg('preview', 'true', get_permalink($post->ID)))),
    );

    return $messages;
}

/* ================================================================
   ADMIN COLUMNS: CHURCH SERVICE SCHEDULE
   ================================================================ */

add_filter('manage_book_posts_columns', 'add_views_column', 4);
function add_views_column($columns) {
    $out = array();
    $i   = 0;
    foreach ($columns as $col => $name) {
        if (++$i === 3) {
            $out['mesto_provedeniya'] = 'Храм';
        }
        $out[$col] = $name;
    }
    return $out;
}

add_action('manage_book_posts_custom_column', 'fill_views_column', 5, 2);
function fill_views_column($colname, $post_id) {
    if ($colname === 'mesto_provedeniya') {
        echo esc_html(get_post_meta($post_id, 'mesto_provedeniya', true));
    }
}

add_action('admin_head', 'add_views_column_css');
function add_views_column_css() {
    if (get_current_screen()->base === 'edit') {
        echo '<style>.column-mesto_provedeniya{width:15%;}</style>';
    }
}

add_filter('manage_edit-book_sortable_columns', 'add_views_sortable_column');
function add_views_sortable_column($sortable_columns) {
    $sortable_columns['mesto_provedeniya'] = 'mesto_provedeniya';
    return $sortable_columns;
}

add_filter('pre_get_posts', 'add_column_views_request');
function add_column_views_request($query) {
    if (!is_admin() || !$query->is_main_query()) return;
    if ($query->get('orderby') !== 'mesto_provedeniya') return;

    $query->set('meta_key', 'mesto_provedeniya');
    $query->set('orderby', 'meta_value');
}
