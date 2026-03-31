<?php
/**
 * Archive Template - Страница тренировок с пагинацией
 */
get_header();
?>

<div class="container">
    <h2>📋 Наши тренировки</h2>
    
    <!-- Сортировка по категориям -->
    <div class="category-filter">
        <a href="<?php echo get_post_type_archive_link('trainings'); ?>" class="filter-btn <?php echo !is_tax() ? 'active' : ''; ?>">Все</a>
        <?php
        $categories = get_terms(array(
            'taxonomy' => 'training_category',
            'hide_empty' => true,
        ));
        
        foreach ($categories as $cat) : ?>
            <a href="<?php echo get_term_link($cat); ?>" class="filter-btn <?php echo is_tax('training_category', $cat->slug) ? 'active' : ''; ?>">
                <?php echo $cat->name; ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <!-- Список постов -->
    <div class="card-grid">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); 
                $price = get_post_meta(get_the_ID(), '_training_price', true);
                ?>
                <div class="card">
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php the_post_thumbnail_url('card-thumb'); ?>" class="card-img" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                    <div class="card-content">
                        <div class="card-title"><?php the_title(); ?></div>
                        <div class="card-price"><?php echo $price ? $price . ' ₽/мес' : 'Цена уточняется'; ?></div>
                        <div class="card-short"><?php echo wp_trim_words(get_the_excerpt(), 8); ?></div>
                    </div>
                    <div class="card-full">
                        <?php the_content(); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <p>Тренировки не найдены</p>
        <?php endif; ?>
    </div>
    
    <!-- Пагинация -->
    <?php gogoy_pagination(); ?>
</div>

<?php get_footer(); ?>