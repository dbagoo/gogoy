<?php
/**
 * Front Page Template - Landing Page
 */
get_header();
?>

<!-- Слайдер -->
<div class="slider-container">
    <div class="slider" id="mainSlider">
        <?php
        // Вывод слайдов из кастомного поля или стандартные
        $slides = array(
            array('img' => 'slide1.jpg', 'caption' => 'Современное оборудование'),
            array('img' => 'slide2.jpg', 'caption' => 'Энергичные групповые занятия'),
            array('img' => 'slide3.jpg', 'caption' => 'Йога для тела и души')
        );
        
        foreach ($slides as $slide) : ?>
            <div class="slide">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/<?php echo $slide['img']; ?>" alt="Слайд">
                <div class="slide-caption"><?php echo $slide['caption']; ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <button class="slider-btn prev" id="prevBtn">❮</button>
    <button class="slider-btn next" id="nextBtn">❯</button>
    <div class="slider-dots" id="sliderDots"></div>
</div>

<div class="container">
    <!-- Секция 2: Направления -->
    <h2>Преобрази своё тело с GO GOY</h2>
    
    <div class="card-grid">
        <?php
        // Вывод постов-тренировок (4 штуки на главной)
        $trainings = new WP_Query(array(
            'post_type' => 'trainings',
            'posts_per_page' => 4,
        ));
        
        if ($trainings->have_posts()) :
            while ($trainings->have_posts()) : $trainings->the_post();
                $price = get_post_meta(get_the_ID(), '_training_price', true);
                ?>
                <div class="card">
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php the_post_thumbnail_url('card-thumb'); ?>" class="card-img" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                    <div class="card-content">
                        <div class="card-title"><?php the_title(); ?></div>
                        <div class="card-price"><?php echo $price ? $price . ' ₽/мес' : 'Цена уточняется'; ?></div>
                        <div class="card-short"><?php echo wp_trim_words(get_the_excerpt(), 10); ?></div>
                    </div>
                    <div class="card-full">
                        <?php the_content(); ?>
                    </div>
                </div>
            <?php endwhile;
            wp_reset_postdata();
        endif; ?>
    </div>
    
    <!-- Кнопки перехода -->
    <div class="button-group">
        <a href="<?php echo get_post_type_archive_link('trainings'); ?>" class="btn">📋 ВСЕ ТРЕНИРОВКИ</a>
        <a href="<?php echo home_url('/prices'); ?>" class="btn">💰 ЦЕНЫ И АБОНЕМЕНТЫ</a>
    </div>
    
    <!-- Секция 3: Преимущества -->
    <h3>⭐ Почему выбирают GO GOY</h3>
    <div class="advantages-grid">
        <div class="advantage-card"><div class="advantage-icon">🏆</div><div class="advantage-text">Профессиональные тренеры</div></div>
        <div class="advantage-card"><div class="advantage-icon">⏰</div><div class="advantage-text">Работаем 7:00–23:00</div></div>
        <div class="advantage-card"><div class="advantage-icon">💧</div><div class="advantage-text">Фитнес-бар и СПА</div></div>
        <div class="advantage-card"><div class="advantage-icon">📍</div><div class="advantage-text">Удобное расположение</div></div>
        <div class="advantage-card"><div class="advantage-icon">🆓</div><div class="advantage-text">Пробное занятие бесплатно</div></div>
        <div class="advantage-card"><div class="advantage-icon">🧘</div><div class="advantage-text">Все виды тренировок</div></div>
    </div>
</div>

<?php get_footer(); ?>