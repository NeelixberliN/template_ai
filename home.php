<?php
/**
 * Home Template für NeelixberliN Theme
 * Zeigt die Startseite mit Featured Post, Kategorien und 9 Artikeln an
 */

get_header(); ?>

<main id="primary" class="site-main">
    
    <?php if (!is_paged()) : // Nur auf der ersten Seite anzeigen ?>
        
        <?php 
        // Featured Post Hero
        neelixberlin_featured_post_hero(); 
        ?>
        
        <?php 
        // Kategorien-Navigation
        neelixberlin_categories_navigation(); 
        ?>
        
        <?php 
        // Website-Statistiken
        neelixberlin_site_stats(); 
        ?>
        
    <?php endif; ?>
    
    <div class="content-area">
        
        <?php if (!is_paged()) : ?>
        <div class="archive-divider">
            <h2 class="posts-section-title">
                <?php _e('📰 Neueste Artikel', 'neelixberlin'); ?>
            </h2>
        </div>
        <?php endif; ?>
        
        <?php if (have_posts()) : ?>
            
            <div class="posts-container">
                <?php
                while (have_posts()) :
                    the_post();
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>
                        
                        <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                <?php the_post_thumbnail('neelixberlin-thumbnail', array(
                                    'alt' => the_title_attribute(array('echo' => false)),
                                    'loading' => 'lazy'
                                )); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                        
                        <header class="entry-header">
                            <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>'); ?>
                            
                            <div class="entry-meta">
                                <time class="entry-date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                    <?php echo get_the_date(); ?>
                                </time>
                                
                                <?php if (get_comments_number() > 0) : ?>
                                <span class="comments-count">
                                    <?php 
                                    printf(_n('%d Kommentar', '%d Kommentare', get_comments_number(), 'neelixberlin'), 
                                           get_comments_number()); 
                                    ?>
                                </span>
                                <?php endif; ?>
                                
                                <?php
                                $categories = get_the_category();
                                if (!empty($categories)) :
                                ?>
                                <span class="entry-categories">
                                    <?php foreach ($categories as $category) : ?>
                                        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" 
                                           class="category-link">
                                            <?php echo esc_html($category->name); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </header>
                        
                        <div class="entry-summary">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <footer class="entry-footer">
                            <a href="<?php the_permalink(); ?>" class="read-more-link">
                                <?php _e('Weiterlesen →', 'neelixberlin'); ?>
                            </a>
                            
                            <?php
                            // Zeige ein paar Tags als kleine Buttons
                            $tags = get_the_tags();
                            if ($tags && count($tags) > 0) :
                                $limited_tags = array_slice($tags, 0, 3); // Nur 3 Tags anzeigen
                            ?>
                            <div class="post-preview-tags">
                                <?php foreach ($limited_tags as $tag) : ?>
                                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" 
                                       rel="tag" class="preview-tag">
                                        <?php echo esc_html($tag->name); ?>
                                    </a>
                                <?php endforeach; ?>
                                
                                <?php if (count($tags) > 3) : ?>
                                    <span class="more-tags">+<?php echo count($tags) - 3; ?></span>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </footer>
                        
                    </article>
                    
                <?php endwhile; ?>
            </div>
            
            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => '← ' . __('Vorherige', 'neelixberlin'),
                'next_text' => __('Nächste', 'neelixberlin') . ' →',
                'class'     => 'pagination'
            ));
            ?>
            
        <?php else : ?>
            
            <div class="no-posts-found">
                <h2><?php _e('Keine Artikel gefunden', 'neelixberlin'); ?></h2>
                <p><?php _e('Es konnten keine Artikel gefunden werden. Versuche es später noch einmal.', 'neelixberlin'); ?></p>
            </div>
            
        <?php endif; ?>
        
    </div>
    
    <?php if (!is_paged()) : // Nur auf der ersten Seite ?>
        
        <?php 
        // Beliebte Artikel
        neelixberlin_popular_posts(); 
        ?>
        
        <?php 
        // Newsletter-Anmeldung
        neelixberlin_newsletter_signup(); 
        ?>
        
    <?php endif; ?>
    
</main>

<?php
get_sidebar();
get_footer();
?>
