<?php
/**
 * Page Template
 * 
 * @package NeelixberliN
 */

get_header(); ?>

<main id="main" class="site-main" role="main">
    
    <?php neelixberlin_breadcrumbs(); ?>
    
    <?php while (have_posts()) : the_post(); ?>
        
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
            
            <div class="content-area">
                
                <header class="entry-header">
    
    <?php if (has_post_thumbnail()) : ?>
        <div class="page-thumbnail">
            <?php the_post_thumbnail('neelixberlin-featured', array(
                'alt' => the_title_attribute(array('echo' => false))
            )); ?>
        </div>
    <?php endif; ?>
</header>
                
                <div class="entry-content">
                    <?php
                    the_content();
                    
                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Seiten:', 'neelixberlin'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
                
                <footer class="entry-footer">
                    <?php edit_post_link(__('Seite bearbeiten', 'neelixberlin'), '<span class="edit-link">', '</span>'); ?>
                </footer>
                
            </div>
            
        </article>
        
        <?php
        // Kommentare laden (falls für Seiten aktiviert)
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