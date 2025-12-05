<?php
/**
 * Page Template
 * @package Tourism Explorer
 */
get_header(); ?>

<main>
    <div style="max-width: 900px; margin: 40px auto; padding: 0 20px;">
        <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    ?>
                    <article>
                        <h1><?php the_title(); ?></h1>
                        
                        <?php
                            if (has_post_thumbnail()) {
                                echo '<div style="margin: 30px 0;">';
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
