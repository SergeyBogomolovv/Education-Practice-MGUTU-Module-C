<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    <?php bloginfo('name'); ?>
                </a>
                <nav class="main-navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'nav-menu',
                        'fallback_cb' => 'default_menu'
                    ));
                    
                    function default_menu() {
                        echo '<ul>';
                        echo '<li><a href="' . home_url('/') . '">Главная</a></li>';
                        echo '<li><a href="' . home_url('/#players') . '">Футболисты</a></li>';
                        echo '<li><a href="' . home_url('/about') . '">О команде</a></li>';
                        echo '<li><a href="' . home_url('/matches') . '">Матчи</a></li>';
                        echo '<li><a href="' . home_url('/history') . '">История</a></li>';
                        echo '<li><a href="' . home_url('/#contact') . '">Контакты</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </nav>
            </div>
        </div>
    </header>

