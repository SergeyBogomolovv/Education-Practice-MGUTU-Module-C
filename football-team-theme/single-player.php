<?php get_header(); ?>

<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <article class="player-single">
            <div class="player-single-content">
                <div>
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title(); ?>" class="player-single-image">
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/default-player.jpg" alt="<?php the_title(); ?>" class="player-single-image">
                    <?php endif; ?>
                </div>
                <div class="player-single-info">
                    <h1><?php the_title(); ?></h1>
                    
                    <?php
                    $first_name = get_post_meta(get_the_ID(), '_player_first_name', true);
                    $last_name = get_post_meta(get_the_ID(), '_player_last_name', true);
                    $career_start = get_post_meta(get_the_ID(), '_player_career_start', true);
                    $goals = get_post_meta(get_the_ID(), '_player_goals', true);
                    ?>
                    
                    <?php if ($first_name || $last_name) : ?>
                        <div class="player-field">
                            <label>Полное имя:</label>
                            <div class="value"><?php echo esc_html(trim($first_name . ' ' . $last_name)); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($first_name) : ?>
                        <div class="player-field">
                            <label>Имя:</label>
                            <div class="value"><?php echo esc_html($first_name); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($last_name) : ?>
                        <div class="player-field">
                            <label>Фамилия:</label>
                            <div class="value"><?php echo esc_html($last_name); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($career_start) : ?>
                        <div class="player-field">
                            <label>Год начала карьеры:</label>
                            <div class="value"><?php echo esc_html($career_start); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($goals) : ?>
                        <div class="player-field">
                            <label>Количество голов за карьеру:</label>
                            <div class="value"><?php echo esc_html($goals); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (get_the_content()) : ?>
                        <div class="player-field">
                            <label>Описание:</label>
                            <div class="value"><?php the_content(); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo home_url('/#players'); ?>" class="btn-more" style="margin-top: 2rem; display: inline-block;">← Вернуться к списку</a>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>

