<?php
/**
 * Index Template
 * 
 * @package NeelixberliN
 */

get_header(); ?>
<?php
/**
 * Startseiten Hero-Slider
 * Diesen Code in index.php NACH get_header() und VOR <main> einfügen
 */

// Nur auf der Startseite anzeigen
if (is_home() && is_front_page()) :
    
    // Hole die beliebtesten/neuesten Beiträge
    $hero_posts = new WP_Query(array(
        'posts_per_page' => 5,
        'post_status' => 'publish',
        'meta_key' => 'post_views_count', // Falls ein View-Counter Plugin vorhanden
        'orderby' => 'meta_value_num date',
        'order' => 'DESC',
        'no_found_rows' => true,
    ));
    
    // Fallback: Neueste Beiträge wenn keine Views verfügbar
    if (!$hero_posts->have_posts()) {
        $hero_posts = new WP_Query(array(
            'posts_per_page' => 5,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
            'no_found_rows' => true,
        ));
    }
    
    if ($hero_posts->have_posts()) :
?>

<section class="hero-slider-section">
    <div class="hero-slider-container">
        
        <!-- Hero Slider -->
        <div class="hero-slider" id="heroSlider">
            <?php 
            $slide_index = 0;
            while ($hero_posts->have_posts()) : 
                $hero_posts->the_post(); 
                $slide_index++;
            ?>
                <div class="hero-slide <?php echo $slide_index === 1 ? 'active' : ''; ?>" data-slide="<?php echo $slide_index; ?>">
                    
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="hero-slide-background">
                            <?php the_post_thumbnail('full', array(
                                'alt' => the_title_attribute(array('echo' => false)),
                                'loading' => 'eager'
                            )); ?>
                            <div class="hero-slide-overlay"></div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="hero-slide-content">
                        <div class="hero-slide-inner">
                            
                            <div class="hero-slide-meta">
                                <?php if (has_category()) : ?>
                                    <span class="hero-category">
                                        <?php the_category(' • '); ?>
                                    </span>
                                <?php endif; ?>
                                <span class="hero-date">
                                    <?php echo get_the_date(); ?>
                                </span>
                            </div>
                            
                            <h2 class="hero-slide-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            
                            <div class="hero-slide-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                            </div>
                            
                            <div class="hero-slide-actions">
                                <a href="<?php the_permalink(); ?>" class="hero-read-more">
                                    <?php _e('Artikel lesen', 'neelixberlin'); ?>
                                    <span class="hero-arrow">→</span>
                                </a>
                                
                                <?php if (has_tag()) : ?>
                                    <div class="hero-tags">
                                        <?php the_tags('', ' ', ''); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                        </div>
                    </div>
                    
                </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Slider Controls -->
        <div class="hero-slider-controls">
            
            <!-- Dots Navigation -->
            <div class="hero-dots">
                <?php for ($i = 1; $i <= $slide_index; $i++) : ?>
                    <button class="hero-dot <?php echo $i === 1 ? 'active' : ''; ?>" 
                            data-slide="<?php echo $i; ?>"
                            aria-label="<?php printf(__('Slide %d', 'neelixberlin'), $i); ?>">
                    </button>
                <?php endfor; ?>
            </div>
            
            <!-- Arrow Navigation -->
            <div class="hero-arrows">
                <button class="hero-arrow-btn hero-prev" aria-label="<?php _e('Vorheriger Slide', 'neelixberlin'); ?>">
                    <span>‹</span>
                </button>
                <button class="hero-arrow-btn hero-next" aria-label="<?php _e('Nächster Slide', 'neelixberlin'); ?>">
                    <span>›</span>
                </button>
            </div>
            
        </div>
        
        <!-- Hero Info Bar -->
        <div class="hero-info-bar">
            <div class="hero-info-content">
                <h3 class="hero-info-title">
                    <?php _e('🌟 Beliebteste Artikel', 'neelixberlin'); ?>
                </h3>
                <p class="hero-info-subtitle">
                    <?php _e('Entdecken Sie unsere meistgelesenen Beiträge zu digitaler Suchtberatung', 'neelixberlin'); ?>
                </p>
            </div>
            
            <!-- Quick Stats -->
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-number"><?php echo wp_count_posts()->publish; ?></span>
                    <span class="hero-stat-label"><?php _e('Artikel', 'neelixberlin'); ?></span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-number"><?php echo count(get_categories()); ?></span>
                    <span class="hero-stat-label"><?php _e('Kategorien', 'neelixberlin'); ?></span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-number">24/7</span>
                    <span class="hero-stat-label"><?php _e('Verfügbar', 'neelixberlin'); ?></span>
                </div>
            </div>
        </div>
        
    </div>
</section>

<!-- Hero Slider CSS -->
<style>
/* =================================== */
/* HERO SLIDER STYLING */
/* =================================== */

.hero-slider-section {
    position: relative;
    margin-bottom: 40px;
    overflow: hidden;
}

.hero-slider-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.hero-slider {
    position: relative;
    height: 500px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}

.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    opacity: 0;
    visibility: hidden;
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    transform: translateX(30px);
}

.hero-slide.active {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
}

.hero-slide-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
}

.hero-slide-background img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.hero-slide.active .hero-slide-background img {
    transform: scale(1.05);
}

.hero-slide-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, 
        rgba(79, 172, 254, 0.8) 0%, 
        rgba(0, 242, 254, 0.7) 25%, 
        rgba(255, 107, 107, 0.6) 75%, 
        rgba(254, 202, 87, 0.8) 100%);
    backdrop-filter: blur(2px);
}

.hero-slide-content {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

.hero-slide-inner {
    max-width: 600px;
    text-align: center;
    color: white;
    padding: 40px;
}

.hero-slide-meta {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hero-category a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    background: rgba(255, 255, 255, 0.2);
    padding: 4px 12px;
    border-radius: 12px;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.hero-category a:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-1px);
}

.hero-date {
    color: rgba(255, 255, 255, 0.8);
}

.hero-slide-title {
    font-size: clamp(28px, 5vw, 42px);
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 20px;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.hero-slide-title a {
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.hero-slide-title a:hover {
    text-shadow: 0 6px 30px rgba(255, 255, 255, 0.3);
}

.hero-slide-excerpt {
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 30px;
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.hero-slide-actions {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
}

.hero-read-more {
    background: rgba(255, 255, 255, 0.95);
    color: #2d3748;
    padding: 15px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 16px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.hero-read-more:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    background: white;
}

.hero-arrow {
    transition: transform 0.3s ease;
}

.hero-read-more:hover .hero-arrow {
    transform: translateX(5px);
}

.hero-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: center;
}

.hero-tags a {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.hero-tags a:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-1px);
}

/* Slider Controls */
.hero-slider-controls {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 20px;
    z-index: 3;
}

.hero-dots {
    display: flex;
    gap: 8px;
}

.hero-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.hero-dot.active,
.hero-dot:hover {
    background: white;
    transform: scale(1.2);
}

.hero-arrows {
    display: flex;
    gap: 10px;
}

.hero-arrow-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    font-size: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-arrow-btn:hover {
    background: rgba(255, 255, 255, 0.9);
    color: #2d3748;
    transform: scale(1.1);
}

/* Hero Info Bar */
.hero-info-bar {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    border-radius: 15px;
    padding: 20px 30px;
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.hero-info-title {
    margin: 0 0 5px 0;
    color: #2d3748;
    font-size: 18px;
    background: linear-gradient(135deg, #4facfe, #ff6b6b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-info-subtitle {
    margin: 0;
    color: #718096;
    font-size: 14px;
}

.hero-stats {
    display: flex;
    gap: 30px;
}

.hero-stat {
    text-align: center;
}

.hero-stat-number {
    display: block;
    font-size: 24px;
    font-weight: 800;
    color: #2d3748;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-stat-label {
    display: block;
    font-size: 12px;
    color: #718096;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .hero-slider {
        height: 400px;
        border-radius: 15px;
    }
    
    .hero-slide-inner {
        padding: 20px;
    }
    
    .hero-slide-title {
        font-size: clamp(22px, 6vw, 28px);
    }
    
    .hero-slide-excerpt {
        font-size: 16px;
    }
    
    .hero-info-bar {
        flex-direction: column;
        gap: 15px;
        text-align: center;
        padding: 20px;
    }
    
    .hero-stats {
        gap: 20px;
    }
    
    .hero-slider-controls {
        bottom: 15px;
    }
    
    .hero-arrows {
        display: none;
    }
}

@media (max-width: 480px) {
    .hero-slider-container {
        padding: 0 15px;
    }
    
    .hero-slider {
        height: 350px;
    }
    
    .hero-slide-meta {
        flex-direction: column;
        gap: 8px;
    }
    
    .hero-stats {
        gap: 15px;
    }
    
    .hero-stat-number {
        font-size: 20px;
    }
}
</style>

<!-- Hero Slider JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('heroSlider');
    if (!slider) return;
    
    const slides = slider.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const prevBtn = document.querySelector('.hero-prev');
    const nextBtn = document.querySelector('.hero-next');
    
    let currentSlide = 0;
    let autoplayInterval;
    
    function showSlide(index) {
        // Hide all slides
        slides.forEach(slide => {
            slide.classList.remove('active');
        });
        
        // Hide all dots
        dots.forEach(dot => {
            dot.classList.remove('active');
        });
        
        // Show current slide and dot
        if (slides[index]) {
            slides[index].classList.add('active');
        }
        if (dots[index]) {
            dots[index].classList.add('active');
        }
        
        currentSlide = index;
    }
    
    function nextSlide() {
        const next = (currentSlide + 1) % slides.length;
        showSlide(next);
    }
    
    function prevSlide() {
        const prev = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prev);
    }
    
    function startAutoplay() {
        autoplayInterval = setInterval(nextSlide, 5000); // 5 seconds
    }
    
    function stopAutoplay() {
        clearInterval(autoplayInterval);
    }
    
    // Event Listeners
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            nextSlide();
            stopAutoplay();
            setTimeout(startAutoplay, 10000); // Restart after 10s
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            prevSlide();
            stopAutoplay();
            setTimeout(startAutoplay, 10000);
        });
    }
    
    // Dot navigation
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            stopAutoplay();
            setTimeout(startAutoplay, 10000);
        });
    });
    
    // Pause on hover
    slider.addEventListener('mouseenter', stopAutoplay);
    slider.addEventListener('mouseleave', startAutoplay);
    
    // Touch/Swipe support
    let touchStartX = 0;
    let touchEndX = 0;
    
    slider.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        stopAutoplay();
    });
    
    slider.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        
        if (touchStartX - touchEndX > 50) {
            nextSlide();
        } else if (touchEndX - touchStartX > 50) {
            prevSlide();
        }
        
        setTimeout(startAutoplay, 5000);
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') nextSlide();
        if (e.key === 'ArrowLeft') prevSlide();
    });
    
    // Start autoplay
    startAutoplay();
    
    console.log('Hero Slider initialized with', slides.length, 'slides');
});
</script>

<?php
    endif;
    wp_reset_postdata();
endif;
?>
<main id="main" class="site-main" role="main">
    
    <?php neelixberlin_breadcrumbs(); ?>
    
    <div class="content-area">
        
        <?php if (have_posts()) : ?>
            
            <?php if (is_home() && !is_front_page()) : ?>
                <header class="page-header">
                    <h1 class="page-title"><?php single_post_title(); ?></h1>
                </header>
            <?php endif; ?>
            
            <div class="posts-container">
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>
                        
                        <header class="entry-header">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="post-thumbnail">
                                    <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                        <?php the_post_thumbnail('neelixberlin-featured', array(
                                            'alt' => the_title_attribute(array('echo' => false))
                                        )); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
                            
                            <div class="entry-meta">
                                <span class="byline">
                                    <span class="author vcard">
                                        <a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                            <?php echo esc_html(get_the_author()); ?>
                                        </a>
                                    </span>
                                </span>
                                
                                <?php if (has_category()) : ?>
                                    <span class="cat-links">
                                        <?php the_category(', '); ?>
                                    </span>
                                <?php endif; ?>
                                
                                <?php if (comments_open() || get_comments_number()) : ?>
                                    <span class="comments-link">
                                        <?php comments_popup_link(
                                            __('Kommentar hinterlassen', 'neelixberlin'),
                                            __('1 Kommentar', 'neelixberlin'),
                                            __('% Kommentare', 'neelixberlin')
                                        ); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </header>
                        
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <footer class="entry-footer">
                            <a href="<?php the_permalink(); ?>" class="read-more-link">
                                <?php _e('Weiterlesen', 'neelixberlin'); ?>
                                <span class="screen-reader-text"><?php echo get_the_title(); ?></span>
                            </a>
                        </footer>
                        
                    </article>
                    
                <?php endwhile; ?>
            </div>
            
            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('&larr; Vorherige', 'neelixberlin'),
                'next_text' => __('Nächste &rarr;', 'neelixberlin'),
                'screen_reader_text' => __('Posts Navigation', 'neelixberlin'),
            ));
            ?>
            
        <?php else : ?>
            
            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title"><?php _e('Nichts gefunden', 'neelixberlin'); ?></h1>
                </header>
                
                <div class="page-content">
                    <?php if (is_home() && current_user_can('publish_posts')) : ?>
                        <p>
                            <?php printf(
                                wp_kses(
                                    __('Bereit für Ihren ersten Beitrag? <a href="%1$s">Legen Sie los</a>.', 'neelixberlin'),
                                    array('a' => array('href' => array()))
                                ),
                                esc_url(admin_url('post-new.php'))
                            ); ?>
                        </p>
                    <?php elseif (is_search()) : ?>
                        <p><?php _e('Leider konnte nichts zu Ihren Suchbegriffen gefunden werden. Versuchen Sie es mit anderen Begriffen.', 'neelixberlin'); ?></p>
                        <?php get_search_form(); ?>
                    <?php else : ?>
                        <p><?php _e('Es sieht so aus, als könnten wir nicht finden, was Sie suchen. Vielleicht hilft eine Suche.', 'neelixberlin'); ?></p>
                        <?php get_search_form(); ?>
                    <?php endif; ?>
                </div>
            </section>
            
        <?php endif; ?>
        
    </div>
    
    <?php get_sidebar(); ?>
    
</main>

<?php get_footer(); ?> class="posted-on">
                                    <time class="entry-date published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo esc_html(get_the_date()); ?>
                                    </time>
                                </span>
                                
                                <span