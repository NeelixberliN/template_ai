<?php
/**
 * Search Results Template
 * 
 * @package NeelixberliN
 */

get_header(); ?>

<main id="main" class="site-main" role="main">
    
    <?php neelixberlin_breadcrumbs(); ?>
    
    <div class="content-area">
        
        <header class="page-header search-header">
            <?php if (have_posts()) : ?>
                <h1 class="page-title">
                    <?php
                    printf(
                        esc_html__('Suchergebnisse für: %s', 'neelixberlin'),
                        '<span class="search-query">' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
                <p class="search-results-count">
                    <?php
                    global $wp_query;
                    $total_results = $wp_query->found_posts;
                    printf(
                        esc_html(_n('%d Ergebnis gefunden', '%d Ergebnisse gefunden', $total_results, 'neelixberlin')),
                        $total_results
                    );
                    ?>
                </p>
            <?php else : ?>
                <h1 class="page-title">
                    <?php esc_html_e('Keine Ergebnisse gefunden', 'neelixberlin'); ?>
                </h1>
                <p class="search-no-results">
                    <?php
                    printf(
                        esc_html__('Für "%s" konnten keine Ergebnisse gefunden werden.', 'neelixberlin'),
                        '<span class="search-query">' . get_search_query() . '</span>'
                    );
                    ?>
                </p>
            <?php endif; ?>
            
            <!-- Neue Suche -->
            <div class="search-form-container">
                <h3><?php _e('Neue Suche starten:', 'neelixberlin'); ?></h3>
                <?php get_search_form(); ?>
            </div>
        </header>
        
        <?php if (have_posts()) : ?>
            
            <div class="search-results">
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('search-result-item'); ?>>
                        
                        <div class="search-result-content">
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="search-result-thumbnail">
                                    <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                        <?php the_post_thumbnail('neelixberlin-thumbnail', array(
                                            'alt' => the_title_attribute(array('echo' => false))
                                        )); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <div class="search-result-text">
                                
                                <header class="entry-header">
                                    <?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
                                    
                                    <div class="entry-meta">
                                        <span class="post-type">
                                            <?php 
                                            $post_type = get_post_type();
                                            $post_type_object = get_post_type_object($post_type);
                                            if ($post_type_object) {
                                                echo esc_html($post_type_object->labels->singular_name);
                                            }
                                            ?>
                                        </span>
                                        
                                        <span class="posted-on">
                                            <time class="entry-date published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                                <?php echo esc_html(get_the_date()); ?>
                                            </time>
                                        </span>
                                        
                                        <span class="byline">
                                            <?php _e('von', 'neelixberlin'); ?>
                                            <span class="author vcard">
                                                <a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                    <?php echo esc_html(get_the_author()); ?>
                                                </a>
                                            </span>
                                        </span>
                                        
                                        <?php if (has_category()) : ?>
                                            <span class="cat-links">
                                                <?php _e('in', 'neelixberlin'); ?>
                                                <?php the_category(', '); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </header>
                                
                                <div class="entry-summary">
                                    <?php 
                                    // Erweiterten Excerpt mit Suchbegriff-Highlighting
                                    $excerpt = get_the_excerpt();
                                    $search_query = get_search_query();
                                    
                                    if ($search_query && $excerpt) {
                                        $highlighted_excerpt = preg_replace(
                                            '/(' . preg_quote($search_query, '/') . ')/i',
                                            '<mark class="search-highlight">$1</mark>',
                                            $excerpt
                                        );
                                        echo wp_kses_post($highlighted_excerpt);
                                    } else {
                                        echo wp_kses_post($excerpt);
                                    }
                                    ?>
                                </div>
                                
                                <footer class="entry-footer">
                                    <a href="<?php the_permalink(); ?>" class="read-more-link">
                                        <?php _e('Weiterlesen', 'neelixberlin'); ?>
                                        <span class="screen-reader-text"><?php echo get_the_title(); ?></span>
                                    </a>
                                    
                                    <?php if (has_tag()) : ?>
                                        <div class="search-result-tags">
                                            <?php the_tags('<span class="tags-label">' . __('Tags:', 'neelixberlin') . '</span> ', ', ', ''); ?>
                                        </div>
                                    <?php endif; ?>
                                </footer>
                                
                            </div>
                            
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
            </div>
            
            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('&larr; Vorherige Ergebnisse', 'neelixberlin'),
                'next_text' => __('Weitere Ergebnisse &rarr;', 'neelixberlin'),
                'screen_reader_text' => __('Suchergebnisse Navigation', 'neelixberlin'),
            ));
            ?>
            
        <?php else : ?>
            
            <section class="no-results not-found">
                
                <div class="no-results-content">
                    
                    <div class="search-suggestions">
                        <h3><?php _e('💡 Suchtipps:', 'neelixberlin'); ?></h3>
                        <ul class="search-tips">
                            <li><?php _e('Überprüfen Sie die Rechtschreibung Ihrer Suchbegriffe', 'neelixberlin'); ?></li>
                            <li><?php _e('Verwenden Sie allgemeinere Suchbegriffe', 'neelixberlin'); ?></li>
                            <li><?php _e('Versuchen Sie verschiedene Synonyme', 'neelixberlin'); ?></li>
                            <li><?php _e('Reduzieren Sie die Anzahl der Suchwörter', 'neelixberlin'); ?></li>
                        </ul>
                    </div>
                    
                    <div class="alternative-content">
                        <div class="alternative-grid">
                            
                            <div class="alternative-box">
                                <h4><?php _e('📝 Neueste Beiträge', 'neelixberlin'); ?></h4>
                                <ul class="recent-posts-search">
                                    <?php
                                    $recent_posts = wp_get_recent_posts(array(
                                        'numberposts' => 5,
                                        'post_status' => 'publish'
                                    ));
                                    
                                    if ($recent_posts) :
                                        foreach ($recent_posts as $post) :
                                    ?>
                                        <li>
                                            <a href="<?php echo get_permalink($post['ID']); ?>">
                                                <?php echo esc_html($post['post_title']); ?>
                                            </a>
                                            <span class="post-date">
                                                <?php echo date_i18n(get_option('date_format'), strtotime($post['post_date'])); ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                    <?php else : ?>
                                        <li><?php _e('Keine Beiträge verfügbar.', 'neelixberlin'); ?></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            
                            <div class="alternative-box">
                                <h4><?php _e('📂 Beliebteste Kategorien', 'neelixberlin'); ?></h4>
                                <ul class="popular-categories">
                                    <?php
                                    $categories = get_categories(array(
                                        'orderby' => 'count',
                                        'order'   => 'DESC',
                                        'number'  => 6
                                    ));
                                    
                                    if ($categories) :
                                        foreach ($categories as $category) :
                                    ?>
                                        <li>
                                            <a href="<?php echo get_category_link($category->term_id); ?>">
                                                <?php echo esc_html($category->name); ?>
                                                <span class="cat-count">(<?php echo $category->count; ?>)</span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                    <?php else : ?>
                                        <li><?php _e('Keine Kategorien verfügbar.', 'neelixberlin'); ?></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            
                        </div>
                    </div>
                    
                    <div class="search-actions">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                            <?php _e('🏠 Zur Startseite', 'neelixberlin'); ?>
                        </a>
                        <a href="javascript:history.back()" class="btn btn-secondary">
                            <?php _e('⬅️ Zurück', 'neelixberlin'); ?>
                        </a>
                    </div>
                    
                </div>
                
            </section>
            
        <?php endif; ?>
        
    </div>
    
</main>

<style>
/* Search Results Styles */
.search-header {
    text-align: center;
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid rgba(79, 172, 254, 0.1);
}

.search-header .page-title {
    font-size: clamp(24px, 4vw, 36px);
    margin-bottom: 15px;
    background: linear-gradient(135deg, #4facfe, #ff6b6b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.search-query {
    background: rgba(79, 172, 254, 0.1);
    padding: 4px 12px;
    border-radius: 8px;
    font-weight: 700;
    color: #4facfe;
}

.search-results-count {
    color: #718096;
    font-size: 16px;
    margin-bottom: 20px;
}

.search-no-results {
    color: #718096;
    font-size: 18px;
    margin-bottom: 30px;
}

.search-form-container {
    max-width: 500px;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.8);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
}

.search-form-container h3 {
    margin-bottom: 15px;
    color: #2d3748;
    font-size: 16px;
}

.search-results {
    display: grid;
    gap: 30px;
    margin-bottom: 40px;
}

.search-result-item {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
}

.search-result-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12);
}

.search-result-content {
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

.search-result-thumbnail {
    flex-shrink: 0;
    width: 150px;
}

.search-result-thumbnail img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
}

.search-result-text {
    flex: 1;
}

.search-result-item .entry-title {
    margin-bottom: 10px;
    font-size: 20px;
}

.search-result-item .entry-title a {
    color: #2d3748;
    text-decoration: none;
    transition: color 0.3s ease;
}

.search-result-item .entry-title a:hover {
    color: #4facfe;
}

.search-result-item .entry-meta {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 13px;
    color: #718096;
    flex-wrap: wrap;
}

.search-result-item .entry-meta span {
    position: relative;
}

.search-result-item .entry-meta span:not(:last-child)::after {
    content: '•';
    margin-left: 15px;
    color: rgba(113, 128, 150, 0.5);
}

.post-type {
    background: rgba(79, 172, 254, 0.1);
    color: #4facfe;
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 11px;
    text-transform: uppercase;
}

.search-result-item .entry-meta a {
    color: #4facfe;
    text-decoration: none;
}

.search-result-item .entry-meta a:hover {
    color: #ff6b6b;
}

.search-result-item .entry-summary {
    color: #2d3748;
    line-height: 1.6;
    margin-bottom: 15px;
}

.search-highlight {
    background: linear-gradient(135deg, #feca57, #ff9ff3);
    color: #2d3748;
    padding: 1px 4px;
    border-radius: 3px;
    font-weight: 600;
}

.search-result-item .entry-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.search-result-tags {
    font-size: 12px;
    color: #718096;
}

.search-result-tags .tags-label {
    font-weight: 600;
    margin-right: 5px;
}

.search-result-tags a {
    color: #4facfe;
    text-decoration: none;
    transition: color 0.3s ease;
}

.search-result-tags a:hover {
    color: #ff6b6b;
}

/* No Results Styles */
.no-results-content {
    text-align: center;
    padding: 40px 20px;
}

.search-suggestions {
    max-width: 600px;
    margin: 0 auto 40px auto;
    background: rgba(255, 243, 224, 0.8);
    border: 1px solid rgba(255, 193, 7, 0.3);
    border-radius: 12px;
    padding: 25px;
}

.search-suggestions h3 {
    margin-bottom: 15px;
    color: #f57c00;
}

.search-tips {
    list-style: none;
    margin: 0;
    padding: 0;
    text-align: left;
}

.search-tips li {
    margin-bottom: 8px;
    color: #2d3748;
    position: relative;
    padding-left: 20px;
}

.alternative-content {
    margin-bottom: 40px;
}

.alternative-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    max-width: 800px;
    margin: 0 auto;
}

.alternative-box {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    text-align: left;
}

.alternative-box h4 {
    margin-bottom: 15px;
    color: #2d3748;
    border-bottom: 2px solid rgba(79, 172, 254, 0.1);
    padding-bottom: 8px;
}

.recent-posts-search,
.popular-categories {
    list-style: none;
    margin: 0;
    padding: 0;
}

.recent-posts-search li,
.popular-categories li {
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(79, 172, 254, 0.05);
}

.recent-posts-search li:last-child,
.popular-categories li:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.recent-posts-search a,
.popular-categories a {
    color: #2d3748;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
    display: block;
}

.recent-posts-search a:hover,
.popular-categories a:hover {
    color: #4facfe;
}

.post-date,
.cat-count {
    display: block;
    font-size: 11px;
    color: #718096;
    margin-top: 3px;
    font-weight: 400;
}

.cat-count {
    display: inline;
    margin-left: 5px;
}

.search-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    box-shadow: 0 4px 15px rgba(79, 172, 254, 0.2);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(79, 172, 254, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #ff6b6b, #ee5a52);
    color: white;
    box-shadow: 0 4px 15px rgba(255, 107, 107, 0.2);
}

.btn-secondary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4);
}

/* Pagination Styles */
.pagination {
    display: flex;
    justify-content: center;
    margin: 40px 0;
}

.pagination .page-numbers {
    display: inline-block;
    padding: 12px 16px;
    margin: 0 4px;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(79, 172, 254, 0.2);
    border-radius: 8px;
    color: #2d3748;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.pagination .page-numbers:hover,
.pagination .page-numbers.current {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    transform: translateY(-2px);
    border-color: transparent;
}

.pagination .page-numbers.dots {
    background: transparent;
    border: none;
    color: #718096;
}

.pagination .page-numbers.dots:hover {
    background: transparent;
    transform: none;
    color: #718096;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .search-result-content {
        flex-direction: column;
        gap: 15px;
    }
    
    .search-result-thumbnail {
        width: 100%;
        align-self: center;
    }
    
    .search-result-thumbnail img {
        height: 150px;
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
        display: block;
    }
    
    .search-result-item .entry-meta {
        flex-direction: column;
        gap: 5px;
        align-items: flex-start;
    }
    
    .search-result-item .entry-meta span::after {
        display: none;
    }
    
    .search-result-item .entry-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .alternative-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .search-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 250px;
        text-align: center;
    }
    
    .search-form-container {
        padding: 20px;
    }
    
    .search-suggestions {
        padding: 20px;
    }
    
    .alternative-box {
        padding: 20px;
    }
    
    .pagination {
        flex-wrap: wrap;
        gap: 5px;
    }
    
    .pagination .page-numbers {
        padding: 10px 12px;
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .search-header {
        padding: 20px 15px;
    }
    
    .search-result-item {
        padding: 20px;
    }
    
    .search-result-item .entry-title {
        font-size: 18px;
    }
    
    .search-suggestions {
        padding: 15px;
    }
    
    .alternative-box {
        padding: 15px;
    }
    
    .search-tips li {
        font-size: 14px;
        margin-bottom: 6px;
    }
    
    .btn {
        padding: 15px 20px;
        font-size: 16px;
    }
}

/* Animation für Search Results */
.search-result-item {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.6s ease-out forwards;
}

.search-result-item:nth-child(1) { animation-delay: 0.1s; }
.search-result-item:nth-child(2) { animation-delay: 0.2s; }
.search-result-item:nth-child(3) { animation-delay: 0.3s; }
.search-result-item:nth-child(4) { animation-delay: 0.4s; }
.search-result-item:nth-child(5) { animation-delay: 0.5s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Search Form Styling */
.search-form {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-field {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid rgba(79, 172, 254, 0.2);
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.9);
    font-size: 16px;
    transition: all 0.3s ease;
}

.search-field:focus {
    border-color: #4facfe;
    box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.15);
    outline: none;
    background: white;
}

.search-submit {
    padding: 12px 20px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.search-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
}

/* High Contrast Mode */
@media (prefers-contrast: high) {
    .search-highlight {
        background: #ffff00 !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
    }
    
    .search-result-item {
        border: 2px solid #000000 !important;
    }
}

/* Reduced Motion */
@media (prefers-reduced-motion: reduce) {
    .search-result-item {
        animation: none !important;
        opacity: 1 !important;
        transform: none !important;
    }
    
    .search-result-item:hover {
        transform: none !important;
    }
    
    .btn:hover {
        transform: none !important;
    }
}
</style>

<?php
get_sidebar();
get_footer();
?>