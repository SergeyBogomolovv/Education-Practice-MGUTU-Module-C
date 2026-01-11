<?php get_header(); ?>

<!-- Slider Section -->
<section class="slider-container">
    <div class="slider" id="slider">
        <div class="slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/slide1.png');">
            <div class="slide-content">
                <h2>Добро пожаловать на наш сайт!</h2>
                <p>Профессиональная футбольная команда</p>
            </div>
        </div>
        <div class="slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/slide2.png');">
            <div class="slide-content">
                <h2>Новые победы ждут нас!</h2>
                <p>Следите за нашими матчами</p>
            </div>
        </div>
        <div class="slide" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/slide3.png');">
            <div class="slide-content">
                <h2>Лучшие игроки мира</h2>
                <p>Знакомьтесь с нашей командой</p>
            </div>
        </div>
    </div>
    <button class="slider-arrow prev" onclick="changeSlide(-1)">‹</button>
    <button class="slider-arrow next" onclick="changeSlide(1)">›</button>
    <div class="slider-controls">
        <span class="slider-dot active" onclick="currentSlide(1)"></span>
        <span class="slider-dot" onclick="currentSlide(2)"></span>
        <span class="slider-dot" onclick="currentSlide(3)"></span>
    </div>
</section>

<div class="container">
    <!-- Players Section -->
    <section class="players-section" id="players">
        <h2 class="section-title">Наши футболисты</h2>
        <div class="players-grid">
            <?php
            $players_query = get_players(6);
            if ($players_query->have_posts()) :
                while ($players_query->have_posts()) : $players_query->the_post();
                    $first_name = get_post_meta(get_the_ID(), '_player_first_name', true);
                    $last_name = get_post_meta(get_the_ID(), '_player_last_name', true);
                    $career_start = get_post_meta(get_the_ID(), '_player_career_start', true);
                    $goals = get_post_meta(get_the_ID(), '_player_goals', true);
                    $full_name = trim($first_name . ' ' . $last_name);
                    if (empty($full_name)) {
                        $full_name = get_the_title();
                    }
            ?>
                <div class="player-card">
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php echo esc_attr($full_name); ?>" class="player-image">
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/default-player.jpg" alt="<?php echo esc_attr($full_name); ?>" class="player-image">
                    <?php endif; ?>
                    <div class="player-info">
                        <h3 class="player-name"><?php echo esc_html($full_name); ?></h3>
                        <div class="player-stats">
                            <?php if ($career_start) : ?>
                                <p>Карьера с: <?php echo esc_html($career_start); ?> года</p>
                            <?php endif; ?>
                            <?php if ($goals) : ?>
                                <p>Голов за карьеру: <?php echo esc_html($goals); ?></p>
                            <?php endif; ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="btn-more">Подробнее</a>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <p>Футболисты пока не добавлены. Добавьте их через админ-панель WordPress.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <h2 class="section-title">Свяжитесь с нами</h2>
        <div class="contact-content">
            <div class="contact-info">
                <h3>Контактная информация</h3>
                <p><strong>Адрес:</strong> г. Москва, ул. Спортивная, д. 1</p>
                <p><strong>Телефон:</strong> +7 (495) 123-45-67</p>
                <p><strong>Email:</strong> info@footballteam.ru</p>
                <p><strong>Режим работы:</strong> Пн-Пт: 9:00 - 18:00</p>
            </div>
            <div class="contact-form">
                <h3>Форма обратной связи</h3>
                <form id="contact-form" method="post" action="">
                    <?php wp_nonce_field('contact_form', 'contact_nonce'); ?>
                    <input type="text" name="contact_name" placeholder="Ваше имя" required>
                    <input type="email" name="contact_email" placeholder="Ваш email" required>
                    <input type="text" name="contact_phone" placeholder="Ваш телефон">
                    <textarea name="contact_message" placeholder="Ваше сообщение" required></textarea>
                    <button type="submit">Отправить</button>
                </form>
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_nonce']) && wp_verify_nonce($_POST['contact_nonce'], 'contact_form')) {
                    $name = sanitize_text_field($_POST['contact_name']);
                    $email = sanitize_email($_POST['contact_email']);
                    $phone = sanitize_text_field($_POST['contact_phone']);
                    $message = sanitize_textarea_field($_POST['contact_message']);
                    
                    $to = get_option('admin_email');
                    $subject = 'Новое сообщение с сайта ' . get_bloginfo('name');
                    $body = "Имя: $name\nEmail: $email\nТелефон: $phone\n\nСообщение:\n$message";
                    $headers = array('Content-Type: text/plain; charset=UTF-8', 'From: ' . $email);
                    
                    if (wp_mail($to, $subject, $body, $headers)) {
                        echo '<p style="color: green;">Сообщение успешно отправлено!</p>';
                    } else {
                        echo '<p style="color: red;">Ошибка при отправке сообщения.</p>';
                    }
                }
                ?>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>

