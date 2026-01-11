<?php
/**
 * Template Name: Матчи
 */
get_header(); ?>

<div class="container">
    <article style="background: white; padding: 3rem; margin: 2rem 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h1>Предстоящие матчи</h1>
        
        <?php
        $args = array(
            'post_type' => 'football_match',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'meta_key' => '_match_date',
            'orderby' => 'meta_value',
            'order' => 'ASC',
            'meta_query' => array(
                array(
                    'key' => '_match_date',
                    'value' => date('Y-m-d'),
                    'compare' => '>='
                )
            )
        );
        
        $matches = get_posts($args);
        
        if ($matches) :
            echo '<div style="margin-top: 2rem;">';
            foreach ($matches as $match) :
                $venue = get_post_meta($match->ID, '_match_venue', true);
                $price_min = get_post_meta($match->ID, '_match_price_min', true);
                $price_max = get_post_meta($match->ID, '_match_price_max', true);
                $match_date = get_post_meta($match->ID, '_match_date', true);
                $match_time = get_post_meta($match->ID, '_match_time', true);
                
                $date_formatted = '';
                if ($match_date) {
                    $date_obj = DateTime::createFromFormat('Y-m-d', $match_date);
                    if ($date_obj) {
                        $date_formatted = $date_obj->format('d.m.Y');
                    }
                }
                
                $price_text = '';
                if ($price_min && $price_max) {
                    $price_text = number_format($price_min, 0, ',', ' ') . ' - ' . number_format($price_max, 0, ',', ' ') . ' руб.';
                } elseif ($price_min) {
                    $price_text = 'от ' . number_format($price_min, 0, ',', ' ') . ' руб.';
                }
        ?>
                <div style="border: 2px solid #1e3c72; border-radius: 10px; padding: 1.5rem; margin-bottom: 1.5rem; background: #f9f9f9;">
                    <h2 style="color: #1e3c72; margin-bottom: 1rem;"><?php echo esc_html($match->post_title); ?></h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
                        <?php if ($date_formatted) : ?>
                            <div>
                                <strong>📅 Дата:</strong><br>
                                <?php echo esc_html($date_formatted); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($match_time) : ?>
                            <div>
                                <strong>🕐 Время:</strong><br>
                                <?php echo esc_html($match_time); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($venue) : ?>
                            <div>
                                <strong>📍 Место:</strong><br>
                                <?php echo esc_html($venue); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($price_text) : ?>
                            <div>
                                <strong>💰 Стоимость:</strong><br>
                                <?php echo esc_html($price_text); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
        <?php
            endforeach;
            echo '</div>';
        else :
        ?>
            <p style="margin-top: 2rem; font-size: 1.1rem;">Предстоящие матчи пока не добавлены. Добавьте их через админ-панель WordPress в разделе "Матчи".</p>
        <?php endif; ?>
    </article>
</div>

<?php get_footer(); ?>

