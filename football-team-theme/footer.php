    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>О команде</h3>
                    <p>Профессиональная футбольная команда с богатой историей и выдающимися игроками.</p>
                </div>
                <div class="footer-section">
                    <h3>Навигация</h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'container' => false,
                        'menu_class' => 'footer-menu',
                        'fallback_cb' => 'default_footer_menu'
                    ));
                    
                    function default_footer_menu() {
                        echo '<ul>';
                        echo '<li><a href="' . home_url('/') . '">Главная</a></li>';
                        echo '<li><a href="' . home_url('/about') . '">О команде</a></li>';
                        echo '<li><a href="' . home_url('/matches') . '">Матчи</a></li>';
                        echo '<li><a href="' . home_url('/history') . '">История</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </div>
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p>Адрес: г. Москва, ул. Спортивная, д. 1</p>
                    <p>Телефон: +7 (495) 123-45-67</p>
                    <p>Email: info@footballteam.ru</p>
                </div>
                <div class="footer-section">
                    <h3>Социальные сети</h3>
                    <div class="social-links">
                        <a href="#" title="ВКонтакте">VK</a>
                        <a href="#" title="Telegram">TG</a>
                        <a href="#" title="Instagram">IG</a>
                        <a href="#" title="YouTube">YT</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Все права защищены.</p>
            </div>
        </div>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>

