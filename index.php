<?php
/**
 * Main Template
 * @package Tourism Explorer
 */
get_header(); ?>

<main>
    <section class="hero">
        <h2><?php bloginfo('name'); ?></h2>
        <p><?php bloginfo('description'); ?></p>
        <a href="<?php echo home_url('/destinations'); ?>" class="btn">Explore Now</a>
    </section>
    
    <section class="destinations-section">
        <h2 style="text-align: center; margin-bottom: 40px; color: #333;">
            <?php _e('Featured Destinations', 'tourism-explorer'); ?>
        </h2>
        
        <div class="destinations-grid">
            <?php
                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                        ?>
                        <div class="destination-card">
                            <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail();
                                }
                            ?>
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                            <p><a href="<?php the_permalink(); ?>" class="btn">Learn More</a></p>
                        </div>
                        <?php
                    }
                }
            ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
