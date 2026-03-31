<?php
/**
 * GO GOY Theme Functions
 */

// Подключение стилей и скриптов
function gogoy_enqueue_scripts() {
    // Основной CSS
    wp_enqueue_style('gogoy-main-style', get_stylesheet_uri());
    wp_enqueue_style('gogoy-custom-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    
    // Подключение JavaScript
    wp_enqueue_script('gogoy-main-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'gogoy_enqueue_scripts');

// Регистрация меню
function gogoy_register_menus() {
    register_nav_menus(array(
        'primary' => __('Главное меню', 'gogoy'),
    ));
}
add_action('after_setup_theme', 'gogoy_register_menus');

// Поддержка логотипа
add_theme_support('custom-logo', array(
    'height' => 80,
    'width' => 200,
    'flex-height' => true,
    'flex-width' => true,
));

// Поддержка миниатюр постов
add_theme_support('post-thumbnails');
add_image_size('card-thumb', 300, 200, true);
add_image_size('slider-thumb', 800, 450, true);

// Регистрация типа записей "Тренировки"
function gogoy_register_post_type() {
    $labels = array(
        'name' => 'Тренировки',
        'singular_name' => 'Тренировка',
        'add_new' => 'Добавить тренировку',
        'add_new_item' => 'Добавить новую тренировку',
        'edit_item' => 'Редактировать тренировку',
        'all_items' => 'Все тренировки',
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'trainings'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-universal-access-alt',
    );
    
    register_post_type('trainings', $args);
}
add_action('init', 'gogoy_register_post_type');

// Регистрация таксономии "Категории тренировок"
function gogoy_register_taxonomy() {
    $labels = array(
        'name' => 'Категории тренировок',
        'singular_name' => 'Категория',
    );
    
    $args = array(
        'labels' => $labels,
        'public' => true,
        'hierarchical' => true,
        'rewrite' => array('slug' => 'training-category'),
    );
    
    register_taxonomy('training_category', 'trainings', $args);
}
add_action('init', 'gogoy_register_taxonomy');

// Добавление произвольных полей для цены
function gogoy_add_meta_boxes() {
    add_meta_box(
        'training_price',
        'Цена тренировки',
        'gogoy_price_meta_box_callback',
        'trainings',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'gogoy_add_meta_boxes');

function gogoy_price_meta_box_callback($post) {
    $price = get_post_meta($post->ID, '_training_price', true);
    ?>
    <label for="training_price">Цена (руб/мес):</label>
    <input type="text" id="training_price" name="training_price" value="<?php echo esc_attr($price); ?>" style="width: 100%;">
    <?php
}

function gogoy_save_meta_box_data($post_id) {
    if (array_key_exists('training_price', $_POST)) {
        update_post_meta($post_id, '_training_price', sanitize_text_field($_POST['training_price']));
    }
}
add_action('save_post', 'gogoy_save_meta_box_data');

// Создание виджетов для footer
function gogoy_widgets_init() {
    register_sidebar(array(
        'name' => 'Footer контакты',
        'id' => 'footer_contacts',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
    ));
    
    register_sidebar(array(
        'name' => 'Footer соцсети',
        'id' => 'footer_social',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
    ));
}
add_action('widgets_init', 'gogoy_widgets_init');

// Пагинация
function gogoy_pagination() {
    global $wp_query;
    $big = 999999999;
    
    $pages = paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $wp_query->max_num_pages,
        'prev_text' => '« Назад',
        'next_text' => 'Вперед »',
        'type' => 'array',
    ));
    
    if (is_array($pages)) {
        echo '<div class="pagination">';
        foreach ($pages as $page) {
            echo $page;
        }
        echo '</div>';
    }
}
?>