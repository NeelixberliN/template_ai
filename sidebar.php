<?php
/**
 * Sidebar Template
 * 
 * @package NeelixberliN
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="sidebar widget-area" role="complementary">
    
    <div class="sidebar-inner">
        
        <?php dynamic_sidebar('sidebar-1'); ?>
        
        <?php if (!dynamic_sidebar('sidebar-1')) : ?>
            
            <!-- Fallback Widgets wenn keine Widgets gesetzt sind -->
            <div class="widget widget_search">
                <h3 class="widget-title"><?php _e('Suche', 'neelixberlin'); ?></h3>
                <?php get_search_form(); ?>
            </div>
            
            <div class="widget widget_recent_entries">
                <h3 class="widget-title"><?php _e('Aktuelle Beiträge', 'neelixberlin'); ?></h3>
                <ul>
                    <?php
                    $recent_posts = wp_get_recent_posts(array(
                        'numberposts' => 5,
                        'post_status' => 'publish'
                    ));
                    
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
                </ul>
            </div>
            
            <div class="widget widget_categories">
                <h3 class="widget-title"><?php _e('Kategorien', 'neelixberlin'); ?></h3>
                <ul>
                    <?php wp_list_categories(array(
                        'orderby'    => 'count',
                        'order'      => 'DESC',
                        'show_count' => 1,
                        'title_li'   => '',
                        'number'     => 10,
                    )); ?>
                </ul>
            </div>
            
            <div class="widget widget_tag_cloud">
                <h3 class="widget-title"><?php _e('Schlagwörter', 'neelixberlin'); ?></h3>
                <div class="tagcloud">
                    <?php wp_tag_cloud(array(
                        'smallest' => 12,
                        'largest'  => 18,
                        'unit'     => 'px',
                        'number'   => 20,
                        'format'   => 'flat',
                        'separator' => ' ',
                        'orderby'  => 'count',
                        'order'    => 'DESC',
                    )); ?>
                </div>
            </div>
            
            <div class="widget widget_archive">
                <h3 class="widget-title"><?php _e('Archive', 'neelixberlin'); ?></h3>
                <ul>
                    <?php wp_get_archives(array(
                        'type'            => 'monthly',
                        'limit'           => 12,
                        'format'          => 'html',
                        'before'          => '',
                        'after'           => '',
                        'show_post_count' => true,
                        'echo'            => 1,
                        'order'           => 'DESC',
                    )); ?>
                </ul>
            </div>
            
            <?php if (current_user_can('manage_options')) : ?>
                <div class="widget widget_text">
                    <h3 class="widget-title"><?php _e('Widgets konfigurieren', 'neelixberlin'); ?></h3>
                    <div class="textwidget">
                        <p>
                            <?php printf(
                                __('Sie können diese Standard-Widgets durch eigene ersetzen. Gehen Sie zu %s um Widgets hinzuzufügen.', 'neelixberlin'),
                                '<a href="' . esc_url(admin_url('widgets.php')) . '">' . __('Design > Widgets', 'neelixberlin') . '</a>'
                            ); ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
            
        <?php endif; ?>
        
    </div>
    
</aside>