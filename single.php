<?php
/**
 * Single Post Template
 * 
 * @package NeelixberliN
 */

get_header(); ?>

<main id="main" class="site-main" role="main">
    
    <?php neelixberlin_breadcrumbs(); ?>
    
    <?php while (have_posts()) : the_post(); ?>
        
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
            
            <div class="content-area">
                
                <header class="entry-header">
                    <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                    
                    <div class="entry-meta">
                        <span class="posted-on">
                            <time class="entry-date published" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date()); ?>
                            </time>
                            <?php
                            $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
                            if (get_the_time('U') !== get_the_modified_time('U')) {
                                $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
                            }
                            $time_string = sprintf($time_string,
                                esc_attr(get_the_date('c')),
                                esc_html(get_the_date()),
                                esc_attr(get_the_modified_date('c')),
                                esc_html(get_the_modified_date())
                            );
                            ?>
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
                        
                        <?php if (comments_open() || get_comments_number()) : ?>
                            <span class="comments-link">
                                <?php comments_popup_link(
                                    __('Kommentar hinterlassen', 'neelixberlin'),
                                    __('1 Kommentar', 'neelixberlin'),
                                    __('% Kommentare', 'neelixberlin')
                                ); ?>
                            </span>
                        <?php endif; ?>
                        
                        <?php edit_post_link(__('Bearbeiten', 'neelixberlin'), '<span class="edit-link">', '</span>'); ?>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('neelixberlin-featured', array(
                            'alt' => the_title_attribute(array('echo' => false))
                        )); ?>
                    </div>
                <?php endif; ?>
                
                <div class="entry-content">
                    <?php
                    the_content(sprintf(
                        wp_kses(
                            __('Weiterlesen<span class="screen-reader-text"> "%s"</span>', 'neelixberlin'),
                            array('span' => array('class' => array()))
                        ),
                        get_the_title()
                    ));
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Seiten:', 'neelixberlin'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
                
                <footer class="entry-footer">
                    
                    <?php
                    // Tags anzeigen
                    neelixberlin_post_tags();
                    ?>
                    
                    <?php
                    // Social Share Buttons werden automatisch durch functions.php hinzugefügt
                    ?>
                    
                </footer>
                
            </div>
            
        </article>
        
        <?php
        // Author Bio
        if (is_single() && get_the_author_meta('description')) :
        ?>
            <div class="author-info">
                <div class="author-avatar">
                    <?php echo get_avatar(get_the_author_meta('user_email'), 80); ?>
                </div>
                <div class="author-description">
                    <h3 class="author-title">
                        <?php printf(__('Über %s', 'neelixberlin'), get_the_author()); ?>
                    </h3>
                    <p class="author-bio">
                        <?php the_author_meta('description'); ?>
                    </p>
                    <div class="author-link">
                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" rel="author">
                            <?php printf(__('Alle Beiträge von %s ansehen', 'neelixberlin'), get_the_author()); ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php
        // Post Navigation
        the_post_navigation(array(
            'prev_text' => '<span class="nav-subtitle">' . __('Vorheriger Beitrag:', 'neelixberlin') . '</span> <span class="nav-title">%title</span>',
            'next_text' => '<span class="nav-subtitle">' . __('Nächster Beitrag:', 'neelixberlin') . '</span> <span class="nav-title">%title</span>',
        ));
        ?>
        
        <?php
        // Related Posts
        $related_posts = get_posts(array(
            'category__in'   => wp_get_post_categories(get_the_ID()),
            'numberposts'    => 3,
            'post__not_in'   => array(get_the_ID()),
            'orderby'        => 'rand',
        ));
        
        if ($related_posts) :
        ?>
            <div class="related-posts">
                <h3><?php _e('Ähnliche Beiträge', 'neelixberlin'); ?></h3>
                <div class="related-posts-grid">
                    <?php foreach ($related_posts as $post) : setup_postdata($post); ?>
                        <article class="related-post">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="related-post-thumbnail">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('neelixberlin-thumbnail'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="related-post-content">
                                <h4 class="related-post-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h4>
                                <div class="related-post-meta">
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                        <?php echo esc_html(get_the_date()); ?>
                                    </time>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; wp_reset_postdata(); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php
        // Kommentare laden
        if (comments_open() || get_comments_number()) :
            comments_template();
        endif;
        ?>
        
    <?php endwhile; ?>
    
</main>

<?php
get_sidebar();
get_footer();
?>