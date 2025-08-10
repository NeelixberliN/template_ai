<?php
/**
 * Template part for displaying posts
 *
 * @package NeelixberliN
 * @version 4.2.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>
    
    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php the_post_thumbnail('neelixberlin-medium', array('alt' => the_title_attribute(array('echo' => false)))); ?>
            </a>
        </div>
    <?php endif; ?>

    <div class="post-content">
        <header class="entry-header">
            <?php
            if (is_singular()) :
                the_title('<h1 class="entry-title">', '</h1>');
            else :
                the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>');
            endif;
            ?>

            <div class="entry-meta">
                <span class="posted-on">
                    <time class="entry-date published updated" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                        <?php echo esc_html(get_the_date()); ?>
                    </time>
                </span>
                <span class="byline">
                    von <span class="author vcard">
                        <a class="url fn n" href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                            <?php echo esc_html(get_the_author()); ?>
                        </a>
                    </span>
                </span>
            </div><!-- .entry-meta -->
        </header><!-- .entry-header -->

        <div class="entry-summary">
            <?php the_excerpt(); ?>
        </div><!-- .entry-summary -->

        <footer class="entry-footer">
            <a href="<?php the_permalink(); ?>" class="read-more-link">
                <?php _e('Weiterlesen', 'neelixberlin'); ?>
                <span class="screen-reader-text"><?php echo get_the_title(); ?></span>
            </a>
        </footer><!-- .entry-footer -->
    </div><!-- .post-content -->

</article><!-- #post-## -->

