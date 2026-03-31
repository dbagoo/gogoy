<?php
/**
 * Page Template
 */
get_header();
?>

<div class="container">
    <?php while (have_posts()) : the_post(); ?>
        <h2><?php the_title(); ?></h2>
        <div class="page-content">
            <?php the_content(); ?>
        </div>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>