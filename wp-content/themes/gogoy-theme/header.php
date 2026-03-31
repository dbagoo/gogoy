<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body <?php body_class(); ?>>
    <!-- Шапка сайта -->
    <div class="header">
        <div class="header-container">
            <div class="logo-area">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <h1>💪 GO GOY</h1>
                <?php endif; ?>
                <p class="mission">Делаем спорт доступным для каждого</p>
            </div>
        </div>
    </div>

    <!-- Навигация -->
    <div class="navbar">
        <div class="nav-container">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'nav-menu',
                'fallback_cb' => false,
                'walker' => new Walker_Nav_Menu_Dropdown()
            ));
            ?>
        </div>
    </div>