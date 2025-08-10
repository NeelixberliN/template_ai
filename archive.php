<?php
/**
 * Archive Template - MIT UNTERKATEGORIEN ALS BUTTONS
 * 
 * @package NeelixberliN
 */

get_header(); ?>

<main id="main" class="site-main" role="main">
    
    <?php neelixberlin_breadcrumbs(); ?>
    
    <div class="content-area">
        
        <?php if (have_posts()) : ?>
            
            <header class="archive-header">
                <?php
                $archive_title = get_the_archive_title();
                $archive_description = get_the_archive_description();
                ?>
                
                <h1 class="archive-title"><?php echo wp_kses_post($archive_title); ?></h1>
                
                <?php if ($archive_description) : ?>
                    <div class="archive-description">
                        <?php echo wp_kses_post($archive_description); ?>
                    </div>
                <?php endif; ?>
                
                <div class="archive-meta">
                    <?php
                    global $wp_query;
                    $total_posts = $wp_query->found_posts;
                    
                    if (is_category()) {
                        printf(
                            esc_html(_n('%d Beitrag in dieser Kategorie', '%d Beiträge in dieser Kategorie', $total_posts, 'neelixberlin')),
                            $total_posts
                        );
                    } elseif (is_tag()) {
                        printf(
                            esc_html(_n('%d Beitrag mit diesem Schlagwort', '%d Beiträge mit diesem Schlagwort', $total_posts, 'neelixberlin')),
                            $total_posts
                        );
                    } elseif (is_author()) {
                        printf(
                            esc_html(_n('%d Beitrag von diesem Autor', '%d Beiträge von diesem Autor', $total_posts, 'neelixberlin')),
                            $total_posts
                        );
                    } elseif (is_date()) {
                        printf(
                            esc_html(_n('%d Beitrag aus diesem Zeitraum', '%d Beiträge aus diesem Zeitraum', $total_posts, 'neelixberlin')),
                            $total_posts
                        );
                    } else {
                        printf(
                            esc_html(_n('%d Beitrag', '%d Beiträge', $total_posts, 'neelixberlin')),
                            $total_posts
                        );
                    }
                    ?>
                </div>
                
                <?php if (is_author()) : ?>
                    <div class="author-info-archive">
                        <div class="author-avatar">
                            <?php echo get_avatar(get_the_author_meta('ID'), 100); ?>
                        </div>
                        <div class="author-details">
                            <h2 class="author-name"><?php echo get_the_author(); ?></h2>
                            <?php if (get_the_author_meta('description')) : ?>
                                <p class="author-bio"><?php echo get_the_author_meta('description'); ?></p>
                            <?php endif; ?>
                            
                            <?php
                            // Social Links für Autor (falls verfügbar)
                            $author_website = get_the_author_meta('user_url');
                            if ($author_website) :
                            ?>
                                <div class="author-links">
                                    <a href="<?php echo esc_url($author_website); ?>" target="_blank" rel="noopener" class="author-website">
                                        <?php _e('🌐 Website besuchen', 'neelixberlin'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
            </header>
            
            <?php 
            // UNTERKATEGORIEN ALS BUTTONS ANZEIGEN (nur bei Kategorien)
            if (is_category()) :
                $current_category = get_queried_object();
                $child_categories = get_categories(array(
                    'parent' => $current_category->term_id,
                    'hide_empty' => true,
                    'orderby' => 'name',
                    'order' => 'ASC'
                ));
                
                if ($child_categories) :
                    // Prüfe ob es Alphabet-Kategorien sind (A, B, C, etc.)
                    $is_alphabet = true;
                    foreach ($child_categories as $cat) {
                        if (strlen($cat->name) > 3 || !ctype_alpha($cat->name)) {
                            $is_alphabet = false;
                            break;
                        }
                    }
                    $grid_class = $is_alphabet ? 'alphabet-subcategories' : '';
            ?>
                <div class="subcategories-section">
                    <h3 class="subcategories-title">
                        <?php 
                        if ($is_alphabet) {
                            _e('🔤 Alphabetische Übersicht', 'neelixberlin');
                        } else {
                            _e('📂 Unterkategorien', 'neelixberlin'); 
                        }
                        ?>
                    </h3>
                    <div class="subcategories-grid <?php echo esc_attr($grid_class); ?>">
                        <?php foreach ($child_categories as $child_cat) : ?>
                            <div class="subcategory-item">
                                <a href="<?php echo esc_url(get_category_link($child_cat->term_id)); ?>" class="subcategory-link">
                                    <span class="subcategory-name"><?php echo esc_html($child_cat->name); ?></span>
                                    <span class="subcategory-count">
                                        <span class="count-number"><?php echo $child_cat->count; ?></span>
                                        <span class="count-label">
                                            <?php echo _n('Beitrag', 'Beiträge', $child_cat->count, 'neelixberlin'); ?>
                                        </span>
                                    </span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="archive-divider">
                    <h3 class="posts-section-title">
                        <?php _e('📝 Alle Beiträge', 'neelixberlin'); ?>
                    </h3>
                </div>
            <?php 
                endif;
            endif; 
            ?>
            
            <div class="archive-posts">
                <div class="posts-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <article id="post-<?php the_ID(); ?>" <?php post_class('archive-post-item'); ?>>
                            
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="archive-post-thumbnail">
                                    <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                        <?php the_post_thumbnail('neelixberlin-medium', array(
                                            'alt' => the_title_attribute(array('echo' => false))
                                        )); ?>
                                    </a>
                                    
                                    <?php if (get_post_format()) : ?>
                                        <div class="post-format-indicator">
                                            <?php
                                            $format = get_post_format();
                                            $format_icons = array(
                                                'video' => '🎥',
                                                'audio' => '🎵',
                                                'gallery' => '🖼️',
                                                'image' => '📷',
                                                'quote' => '💬',
                                                'link' => '🔗',
                                                'status' => '💭',
                                                'aside' => '📝'
                                            );
                                            echo isset($format_icons[$format]) ? $format_icons[$format] : '📄';
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="archive-post-content">
                                
                                <header class="entry-header">
                                    <?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
                                    
                                    <div class="entry-meta">
                                        <span class="posted-on">
                                            <time class="entry-date published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                                <?php echo esc_html(get_the_date()); ?>
                                            </time>
                                        </span>
                                        
                                        <?php if (!is_author()) : ?>
                                            <span class="byline">
                                                <?php _e('von', 'neelixberlin'); ?>
                                                <span class="author vcard">
                                                    <a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                        <?php echo esc_html(get_the_author()); ?>
                                                    </a>
                                                </span>
                                            </span>
                                        <?php endif; ?>
                                        
                                        <?php if (has_category() && !is_category()) : ?>
                                            <span class="cat-links">
                                                <?php _e('in', 'neelixberlin'); ?>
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
                                    
                                    <?php if (has_tag()) : ?>
                                        <div class="archive-post-tags">
                                            <?php the_tags('<span class="tags-label">' . __('Tags:', 'neelixberlin') . '</span> ', ', ', ''); ?>
                                        </div>
                                    <?php endif; ?>
                                </footer>
                                
                            </div>
                            
                        </article>
                        
                    <?php endwhile; ?>
                </div>
            </div>
            
            <?php
            // Archive Navigation
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('&larr; Neuere Beiträge', 'neelixberlin'),
                'next_text' => __('Ältere Beiträge &rarr;', 'neelixberlin'),
                'screen_reader_text' => __('Beiträge Navigation', 'neelixberlin'),
            ));
            ?>
            
        <?php else : ?>
            
            <section class="no-results not-found">
                <header class="page-header">
                    <h1 class="page-title"><?php _e('Keine Beiträge gefunden', 'neelixberlin'); ?></h1>
                </header>
                
                <div class="page-content">
                    <?php if (is_category()) : ?>
                        <p><?php _e('In dieser Kategorie wurden noch keine Beiträge veröffentlicht.', 'neelixberlin'); ?></p>
                    <?php elseif (is_tag()) : ?>
                        <p><?php _e('Es wurden keine Beiträge mit diesem Schlagwort gefunden.', 'neelixberlin'); ?></p>
                    <?php elseif (is_author()) : ?>
                        <p><?php _e('Dieser Autor hat noch keine Beiträge veröffentlicht.', 'neelixberlin'); ?></p>
                    <?php elseif (is_date()) : ?>
                        <p><?php _e('In diesem Zeitraum wurden keine Beiträge veröffentlicht.', 'neelixberlin'); ?></p>
                    <?php else : ?>
                        <p><?php _e('Es sieht so aus, als könnten wir nicht finden, was Sie suchen. Vielleicht hilft eine Suche.', 'neelixberlin'); ?></p>
                        <?php get_search_form(); ?>
                    <?php endif; ?>
                    
                    <div class="archive-suggestions">
                        <h3><?php _e('Vorschläge:', 'neelixberlin'); ?></h3>
                        <ul>
                            <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Zur Startseite zurückkehren', 'neelixberlin'); ?></a></li>
                            <li><a href="javascript:history.back()"><?php _e('Zur vorherigen Seite zurück', 'neelixberlin'); ?></a></li>
                            <?php if (has_nav_menu('primary')) : ?>
                                <li><?php _e('Nutzen Sie die Navigation oben', 'neelixberlin'); ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </section>
            
        <?php endif; ?>
        
    </div>
    
</main>

<?php
get_sidebar();
get_footer();
?>