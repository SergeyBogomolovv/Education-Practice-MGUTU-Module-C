<?php
/**
 * Plugin Name: Football Matches Notification
 * Plugin URI: https://example.com
 * Description: Плагин для отображения случайных уведомлений о предстоящих матчах поверх контента
 * Version: 1.0
 * Author: Your Name
 * Text Domain: football-matches
 */

// Запрет прямого доступа
if (!defined('ABSPATH')) {
    exit;
}

// Регистрация кастомного типа постов "Матч"
function fm_register_match_post_type() {
    $labels = array(
        'name' => 'Матчи',
        'singular_name' => 'Матч',
        'add_new' => 'Добавить матч',
        'add_new_item' => 'Добавить новый матч',
        'edit_item' => 'Редактировать матч',
        'new_item' => 'Новый матч',
        'view_item' => 'Просмотреть матч',
        'search_items' => 'Искать матчи',
        'not_found' => 'Матчи не найдены',
        'not_found_in_trash' => 'В корзине матчей не найдено'
    );

    $args = array(
        'labels' => $labels,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'hierarchical' => false,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-calendar-alt',
        'show_in_rest' => true
    );

    register_post_type('football_match', $args);
}
add_action('init', 'fm_register_match_post_type');

// Добавление метабоксов для полей матча
function fm_add_match_meta_boxes() {
    add_meta_box(
        'match_details',
        'Детали матча',
        'fm_match_details_callback',
        'football_match',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fm_add_match_meta_boxes');

function fm_match_details_callback($post) {
    wp_nonce_field('save_match_details', 'match_details_nonce');
    
    $venue = get_post_meta($post->ID, '_match_venue', true);
    $price_min = get_post_meta($post->ID, '_match_price_min', true);
    $price_max = get_post_meta($post->ID, '_match_price_max', true);
    $match_date = get_post_meta($post->ID, '_match_date', true);
    $match_time = get_post_meta($post->ID, '_match_time', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="match_venue">Место проведения:</label></th>';
    echo '<td><input type="text" id="match_venue" name="match_venue" value="' . esc_attr($venue) . '" style="width:100%;" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="match_price_min">Минимальная стоимость билета:</label></th>';
    echo '<td><input type="number" id="match_price_min" name="match_price_min" value="' . esc_attr($price_min) . '" style="width:100%;" step="0.01" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="match_price_max">Максимальная стоимость билета:</label></th>';
    echo '<td><input type="number" id="match_price_max" name="match_price_max" value="' . esc_attr($price_max) . '" style="width:100%;" step="0.01" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="match_date">Дата матча:</label></th>';
    echo '<td><input type="date" id="match_date" name="match_date" value="' . esc_attr($match_date) . '" style="width:100%;" /></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="match_time">Время матча:</label></th>';
    echo '<td><input type="time" id="match_time" name="match_time" value="' . esc_attr($match_time) . '" style="width:100%;" /></td>';
    echo '</tr>';
    echo '</table>';
}

function fm_save_match_details($post_id) {
    if (!isset($_POST['match_details_nonce']) || !wp_verify_nonce($_POST['match_details_nonce'], 'save_match_details')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['match_venue'])) {
        update_post_meta($post_id, '_match_venue', sanitize_text_field($_POST['match_venue']));
    }
    if (isset($_POST['match_price_min'])) {
        update_post_meta($post_id, '_match_price_min', sanitize_text_field($_POST['match_price_min']));
    }
    if (isset($_POST['match_price_max'])) {
        update_post_meta($post_id, '_match_price_max', sanitize_text_field($_POST['match_price_max']));
    }
    if (isset($_POST['match_date'])) {
        update_post_meta($post_id, '_match_date', sanitize_text_field($_POST['match_date']));
    }
    if (isset($_POST['match_time'])) {
        update_post_meta($post_id, '_match_time', sanitize_text_field($_POST['match_time']));
    }
}
add_action('save_post', 'fm_save_match_details');

// Получение случайного матча
function fm_get_random_match() {
    $args = array(
        'post_type' => 'football_match',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => '_match_date',
                'value' => date('Y-m-d'),
                'compare' => '>='
            )
        )
    );
    
    $matches = get_posts($args);
    
    if (empty($matches)) {
        return null;
    }
    
    $random_match = $matches[array_rand($matches)];
    
    return array(
        'title' => $random_match->post_title,
        'venue' => get_post_meta($random_match->ID, '_match_venue', true),
        'price_min' => get_post_meta($random_match->ID, '_match_price_min', true),
        'price_max' => get_post_meta($random_match->ID, '_match_price_max', true),
        'date' => get_post_meta($random_match->ID, '_match_date', true),
        'time' => get_post_meta($random_match->ID, '_match_time', true)
    );
}

// Вывод уведомления о матче
function fm_display_match_notification() {
    $match = fm_get_random_match();
    
    if (!$match) {
        return;
    }
    
    // Форматирование даты
    $date_formatted = '';
    if ($match['date']) {
        $date_obj = DateTime::createFromFormat('Y-m-d', $match['date']);
        if ($date_obj) {
            $date_formatted = $date_obj->format('d.m.Y');
        }
    }
    
    // Форматирование цены
    $price_text = '';
    if ($match['price_min'] && $match['price_max']) {
        $price_text = number_format($match['price_min'], 0, ',', ' ') . ' - ' . number_format($match['price_max'], 0, ',', ' ') . ' руб.';
    } elseif ($match['price_min']) {
        $price_text = 'от ' . number_format($match['price_min'], 0, ',', ' ') . ' руб.';
    }
    
    ?>
    <div class="match-notification" id="match-notification">
        <button class="close-btn" onclick="document.getElementById('match-notification').style.display='none'">×</button>
        <h3>⚽ Предстоящий матч</h3>
        <div class="match-info"><strong><?php echo esc_html($match['title']); ?></strong></div>
        <?php if ($match['venue']) : ?>
            <div class="match-info">📍 Место: <?php echo esc_html($match['venue']); ?></div>
        <?php endif; ?>
        <?php if ($date_formatted) : ?>
            <div class="match-info">📅 Дата: <?php echo esc_html($date_formatted); ?></div>
        <?php endif; ?>
        <?php if ($match['time']) : ?>
            <div class="match-info">🕐 Время: <?php echo esc_html($match['time']); ?></div>
        <?php endif; ?>
        <?php if ($price_text) : ?>
            <div class="match-info">💰 Билеты: <?php echo esc_html($price_text); ?></div>
        <?php endif; ?>
    </div>
    <script>
        // Автоматическое скрытие через 10 секунд
        setTimeout(function() {
            var notification = document.getElementById('match-notification');
            if (notification) {
                notification.style.animation = 'slideOut 0.5s ease';
                setTimeout(function() {
                    notification.style.display = 'none';
                }, 500);
            }
        }, 10000);
    </script>
    <style>
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    </style>
    <?php
}
add_action('wp_footer', 'fm_display_match_notification');

// Добавление стилей плагина
function fm_enqueue_styles() {
    // Стили уже включены в тему, но можно добавить дополнительные
}
add_action('wp_enqueue_scripts', 'fm_enqueue_styles');

