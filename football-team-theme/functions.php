<?php
/**
 * Football Team Theme Functions
 */

// Подключение стилей и скриптов
function football_team_enqueue_scripts() {
    wp_enqueue_style('football-team-style', get_stylesheet_uri());
    wp_enqueue_script('football-team-script', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'football_team_enqueue_scripts');

// Регистрация меню
function football_team_menus() {
    register_nav_menus(array(
        'primary' => 'Главное меню',
        'footer' => 'Меню в подвале'
    ));
}
add_action('init', 'football_team_menus');

// Регистрация кастомного типа постов "Футболист"
function register_player_post_type() {
    $labels = array(
        'name' => 'Футболисты',
        'singular_name' => 'Футболист',
        'add_new' => 'Добавить нового',
        'add_new_item' => 'Добавить нового футболиста',
        'edit_item' => 'Редактировать футболиста',
        'new_item' => 'Новый футболист',
        'view_item' => 'Просмотреть футболиста',
        'search_items' => 'Искать футболистов',
        'not_found' => 'Футболисты не найдены',
        'not_found_in_trash' => 'В корзине футболистов не найдено'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'publicly_queryable' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'player'),
        'capability_type' => 'post',
        'hierarchical' => false,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-groups',
        'show_in_rest' => true
    );

    register_post_type('player', $args);
}
add_action('init', 'register_player_post_type');

// Добавление кастомных полей для футболиста
function add_player_meta_boxes() {
    add_meta_box(
        'player_details',
        'Детали футболиста',
        'player_details_callback',
        'player',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_player_meta_boxes');

function player_details_callback($post) {
    wp_nonce_field('save_player_details', 'player_details_nonce');
    
    $first_name = get_post_meta($post->ID, '_player_first_name', true);
    $last_name = get_post_meta($post->ID, '_player_last_name', true);
    $career_start = get_post_meta($post->ID, '_player_career_start', true);
    $goals = get_post_meta($post->ID, '_player_goals', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="player_first_name">Имя:</label></th>';
    echo '<td><input type="text" id="player_first_name" name="player_first_name" value="' . esc_attr($first_name) . '" style="width:100%;" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="player_last_name">Фамилия:</label></th>';
    echo '<td><input type="text" id="player_last_name" name="player_last_name" value="' . esc_attr($last_name) . '" style="width:100%;" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="player_career_start">Год начала карьеры:</label></th>';
    echo '<td><input type="number" id="player_career_start" name="player_career_start" value="' . esc_attr($career_start) . '" style="width:100%;" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="player_goals">Количество голов за карьеру:</label></th>';
    echo '<td><input type="number" id="player_goals" name="player_goals" value="' . esc_attr($goals) . '" style="width:100%;" /></td>';
    echo '</tr>';
    echo '</table>';
}

function save_player_details($post_id) {
    if (!isset($_POST['player_details_nonce']) || !wp_verify_nonce($_POST['player_details_nonce'], 'save_player_details')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['player_first_name'])) {
        update_post_meta($post_id, '_player_first_name', sanitize_text_field($_POST['player_first_name']));
    }
    if (isset($_POST['player_last_name'])) {
        update_post_meta($post_id, '_player_last_name', sanitize_text_field($_POST['player_last_name']));
    }
    if (isset($_POST['player_career_start'])) {
        update_post_meta($post_id, '_player_career_start', sanitize_text_field($_POST['player_career_start']));
    }
    if (isset($_POST['player_goals'])) {
        update_post_meta($post_id, '_player_goals', sanitize_text_field($_POST['player_goals']));
    }
}
add_action('save_post', 'save_player_details');

// Поддержка миниатюр
add_theme_support('post-thumbnails');
set_post_thumbnail_size(300, 300, true);

// Добавление виджетов
function football_team_widgets_init() {
    register_sidebar(array(
        'name' => 'Боковая панель',
        'id' => 'sidebar-1',
        'description' => 'Виджеты для боковой панели',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'football_team_widgets_init');

// Функция для получения футболистов
function get_players($limit = -1) {
    $args = array(
        'post_type' => 'player',
        'posts_per_page' => $limit,
        'post_status' => 'publish'
    );
    return new WP_Query($args);
}

