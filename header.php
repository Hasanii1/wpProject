<?php
/**
 * Header Template
 * @package Tourism Explorer
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <header>
        <div class="header-container">
            <div class="logo">
                <h1><a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a></h1>
            </div>
            <nav>
                <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'fallback_cb' => 'wp_page_menu',
                        'container' => false
                    ));
                ?>
            </nav>
        </div>
    </header>
