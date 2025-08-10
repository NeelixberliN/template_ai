<?php
/**
 * 404 Error Page Template
 * 
 * @package NeelixberliN
 */

get_header(); ?>

<main id="main" class="site-main" role="main">
    
    <div class="content-area">
        
        <section class="error-404 not-found">
            
            <header class="page-header">
                <h1 class="page-title"><?php _e('404 - Seite nicht gefunden', 'neelixberlin'); ?></h1>
                <div class="error-icon">
                    <span style="font-size: 120px;">🔍</span>
                </div>
            </header>
            
            <div class="page-content">
                
                <div class="error-message">
                    <h2><?php _e('Ups! Die gesuchte Seite konnte nicht gefunden werden.', 'neelixberlin'); ?></h2>
                    <p><?php _e('Es sieht so aus, als wäre an dieser Stelle nichts zu finden. Vielleicht hilft Ihnen eine Suche weiter?', 'neelixberlin'); ?></p>
                </div>
                
                <div class="error-search">
                    <h3><?php _e('Versuchen Sie es mit einer Suche:', 'neelixberlin'); ?></h3>
                    <?php get_search_form(); ?>
                </div>
                
                <div class="error-suggestions">
                    <div class="suggestion-grid">
                        
                        <div class="suggestion-box">
                            <h4><?php _e('📝 Neueste Beiträge', 'neelixberlin'); ?></h4>
                            <ul class="recent-posts-404">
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
                                <?php 
                                    endforeach;
                                else :
                                ?>
                                    <li><?php _e('Keine Beiträge gefunden.', 'neelixberlin'); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        
                        <div class="suggestion-box">
                            <h4><?php _e('📂 Kategorien', 'neelixberlin'); ?></h4>
                            <ul class="categories-404">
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
                                            <span class="category-count">(<?php echo $category->count; ?>)</span>
                                        </a>
                                    </li>
                                <?php 
                                    endforeach;
                                else :
                                ?>
                                    <li><?php _e('Keine Kategorien gefunden.', 'neelixberlin'); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        
                        <div class="suggestion-box">
                            <h4><?php _e('🏷️ Beliebte Schlagwörter', 'neelixberlin'); ?></h4>
                            <div class="tags-404">
                                <?php
                                $tags = get_tags(array(
                                    'orderby' => 'count',
                                    'order'   => 'DESC',
                                    'number'  => 10
                                ));
                                
                                if ($tags) :
                                    foreach ($tags as $tag) :
                                ?>
                                    <a href="<?php echo get_tag_link($tag->term_id); ?>" rel="tag" class="tag-404">
                                        <?php echo esc_html($tag->name); ?>
                                        <span class="tag-count"><?php echo $tag->count; ?></span>
                                    </a>
                                <?php 
                                    endforeach;
                                else :
                                ?>
                                    <p><?php _e('Keine Schlagwörter gefunden.', 'neelixberlin'); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="suggestion-box">
                            <h4><?php _e('📄 Wichtige Seiten', 'neelixberlin'); ?></h4>
                            <ul class="pages-404">
                                <?php
                                $pages = get_pages(array(
                                    'sort_order' => 'asc',
                                    'sort_column' => 'menu_order',
                                    'number' => 6
                                ));
                                
                                if ($pages) :
                                    foreach ($pages as $page) :
                                ?>
                                    <li>
                                        <a href="<?php echo get_permalink($page->ID); ?>">
                                            <?php echo esc_html($page->post_title); ?>
                                        </a>
                                    </li>
                                <?php 
                                    endforeach;
                                else :
                                ?>
                                    <li><?php _e('Keine Seiten gefunden.', 'neelixberlin'); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        
                    </div>
                </div>
                
                <div class="error-actions">
                    <div class="action-buttons">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                            <?php _e('🏠 Zur Startseite', 'neelixberlin'); ?>
                        </a>
                        <a href="javascript:history.back()" class="btn btn-secondary">
                            <?php _e('⬅️ Zurück', 'neelixberlin'); ?>
                        </a>
                        <a href="<?php echo esc_url(wp_login_url()); ?>" class="btn btn-outline">
                            <?php _e('🔐 Anmelden', 'neelixberlin'); ?>
                        </a>
                    </div>
                </div>
                
                <?php if (current_user_can('manage_options')) : ?>
                    <div class="admin-info">
                        <h4><?php _e('ℹ️ Administrator-Hinweise', 'neelixberlin'); ?></h4>
                        <p><?php _e('Diese 404-Seite wird angezeigt, wenn eine Seite nicht gefunden wird. Sie können:', 'neelixberlin'); ?></p>
                        <ul>
                            <li><a href="<?php echo admin_url('edit.php?post_type=page'); ?>"><?php _e('Neue Seite erstellen', 'neelixberlin'); ?></a></li>
                            <li><a href="<?php echo admin_url('options-permalink.php'); ?>"><?php _e('Permalinks überprüfen', 'neelixberlin'); ?></a></li>
                            <li><a href="<?php echo admin_url('tools.php?page=redirection'); ?>"><?php _e('Weiterleitungen einrichten', 'neelixberlin'); ?></a></li>
                        </ul>
                    </div>
                <?php endif; ?>
                
            </div>
            
        </section>
        
    </div>
    
</main>

<style>
/* 404 Seite Styles */
.error-404 {
    text-align: center;
    padding: 40px 20px;
}

.error-404 .page-header {
    margin-bottom: 50px;
}

.error-404 .page-title {
    font-size: clamp(32px, 6vw, 48px);
    margin-bottom: 20px;
    background: linear-gradient(135deg, #ff6b6b, #ee5a52);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.error-icon {
    margin: 20px 0;
    opacity: 0.7;
}

.error-message {
    max-width: 600px;
    margin: 0 auto 40px auto;
}

.error-message h2 {
    font-size: 24px;
    color: #2d3748;
    margin-bottom: 15px;
}

.error-message p {
    color: #718096;
    font-size: 16px;
    line-height: 1.6;
}

.error-search {
    max-width: 500px;
    margin: 0 auto 50px auto;
    background: rgba(255, 255, 255, 0.8);
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
}

.error-search h3 {
    margin-bottom: 20px;
    color: #2d3748;
    font-size: 18px;
}

.error-suggestions {
    margin-bottom: 50px;
}

.suggestion-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    max-width: 1000px;
    margin: 0 auto;
}

.suggestion-box {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.3);
    text-align: left;
    transition: all 0.3s ease;
}

.suggestion-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
}

.suggestion-box h4 {
    margin-bottom: 20px;
    color: #2d3748;
    font-size: 16px;
    border-bottom: 2px solid rgba(79, 172, 254, 0.1);
    padding-bottom: 10px;
}

.recent-posts-404,
.categories-404,
.pages-404 {
    list-style: none;
    margin: 0;
    padding: 0;
}

.recent-posts-404 li,
.categories-404 li,
.pages-404 li {
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(79, 172, 254, 0.05);
}

.recent-posts-404 li:last-child,
.categories-404 li:last-child,
.pages-404 li:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.recent-posts-404 a,
.categories-404 a,
.pages-404 a {
    color: #2d3748;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
    display: block;
}

.recent-posts-404 a:hover,
.categories-404 a:hover,
.pages-404 a:hover {
    color: #4facfe;
}

.post-date,
.category-count {
    display: block;
    font-size: 12px;
    color: #718096;
    margin-top: 4px;
}

.category-count {
    display: inline;
    margin-left: 5px;
}

.tags-404 {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.tag-404 {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    text-decoration: none;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.tag-404:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 15px rgba(79, 172, 254, 0.3);
}

.tag-404 .tag-count {
    background: rgba(255, 255, 255, 0.9);
    color: #2d3748;
    padding: 1px 6px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 700;
    margin-left: 6px;
    min-width: 16px;
    text-align: center;
}

.error-actions {
    margin-bottom: 40px;
}

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 15px 25px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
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

.btn-outline {
    background: transparent;
    color: #4facfe;
    border: 2px solid #4facfe;
}

.btn-outline:hover {
    background: #4facfe;
    color: white;
    transform: translateY(-3px);
}

.admin-info {
    max-width: 600px;
    margin: 0 auto;
    background: rgba(255, 235, 59, 0.1);
    border: 1px solid rgba(255, 193, 7, 0.3);
    border-radius: 12px;
    padding: 25px;
    text-align: left;
}

.admin-info h4 {
    margin-bottom: 15px;
    color: #f57c00;
}

.admin-info ul {
    margin: 15px 0 0 20px;
    color: #2d3748;
}

.admin-info a {
    color: #4facfe;
    text-decoration: none;
    font-weight: 600;
}

.admin-info a:hover {
    color: #ff6b6b;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .error-404 {
        padding: 30px 15px;
    }
    
    .suggestion-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .suggestion-box {
        padding: 20px;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 250px;
        text-align: center;
    }
    
    .error-search {
        padding: 20px;
        margin-bottom: 40px;
    }
    
    .tags-404 {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .error-icon span {
        font-size: 80px !important;
    }
    
    .suggestion-box {
        padding: 15px;
    }
    
    .tag-404 {
        width: 100%;
        justify-content: space-between;
        margin: 3px 0;
    }
    
    .admin-info {
        padding: 20px;
        text-align: center;
    }
    
    .admin-info ul {
        text-align: left;
        margin-left: 15px;
    }
}

/* Animation für 404 Icon */
@keyframes bounce {
    0%, 20%, 60%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    80% {
        transform: translateY(-5px);
    }
}

.error-icon span {
    display: inline-block;
    animation: bounce 2s infinite;
}

/* Hover-Effekt für Suggestion Boxes */
.suggestion-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #4facfe, #00f2fe, #ff6b6b, #feca57);
    border-radius: 16px 16px 0 0;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.suggestion-box {
    position: relative;
}

.suggestion-box:hover::before {
    opacity: 1;
}
</style>

<?php
get_sidebar();
get_footer();
?>