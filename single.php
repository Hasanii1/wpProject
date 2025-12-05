<?php
/**
 * Single Post Template
 * @package Tourism Explorer
 */
get_header(); ?>

<main>
    <div style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
        <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    ?>
                    <article>
                        <h1><?php the_title(); ?></h1>
                        <p style="color: #999; margin-bottom: 20px;">
                            <?php _e('Posted on', 'tourism-explorer'); ?> <?php echo get_the_date(); ?>
                            <?php _e('by', 'tourism-explorer'); ?> <?php the_author(); ?>
                        </p>
                        
                        <?php
                            if (has_post_thumbnail()) {
                                echo '<div style="margin-bottom: 30px;">';
                                the_post_thumbnail('full', array('style' => 'width: 100%; height: auto; border-radius: 10px;'));
                                echo '</div>';
                            }
                        ?>
                        
                        <div style="background: white; padding: 30px; border-radius: 10px; line-height: 1.8;">
                            <?php the_content(); ?>
                        </div>
                    </article>
                    <?php
                }
            }
        ?>
    </div>
</main>

<?php get_footer(); ?>
