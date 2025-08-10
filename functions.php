<?php
/**
 * NeelixberliN Theme Functions
 * Enhanced for 2025 - Performance, Security & AI Integration
 * Version: 2025.1
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function neelixberlin_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style'
    ));
    add_theme_support('custom-logo');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    
    // Custom image sizes
    add_image_size('hero-image', 1920, 1080, true);
    add_image_size('card-image', 400, 300, true);
    add_image_size('thumbnail-webp', 150, 150, true);
}
add_action('after_setup_theme', 'neelixberlin_setup');

// Enqueue scripts and styles with performance optimization
function neelixberlin_scripts() {
    $theme_version = '2025.1.0';
    
    // Critical CSS inline (above the fold)
    $critical_css = get_template_directory() . '/assets/css/critical.css';
    if (file_exists($critical_css)) {
        $critical_styles = file_get_contents($critical_css);
        wp_add_inline_style('wp-block-library', $critical_styles);
    }
    
    // Main stylesheet (non-critical, load async)
    wp_enqueue_style('neelixberlin-style', get_stylesheet_uri(), array(), $theme_version);
    
    // Enhanced navigation JavaScript
    wp_enqueue_script(
        'neelixberlin-navigation',
        get_template_directory_uri() . '/assets/js/enhanced-navigation.js',
        array(),
        $theme_version,
        true
    );
    
    // Localize script for AJAX
    wp_localize_script('neelixberlin-navigation', 'neelixAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('neelix_nonce'),
        'crisis_api_url' => home_url('/api/crisis/'),
        'gemini_api_url' => home_url('/api/gemini-chat/'),
        'emergency_contacts' => array(
            array(
                'name' => 'Telefonseelsorge',
                'phone' => '0800 111 0 111',
                'type' => 'crisis'
            ),
            array(
                'name' => 'Sucht & Drogen Hotline',
                'phone' => '01805 313 031',
                'type' => 'addiction'
            ),
            array(
                'name' => 'Notarzt',
                'phone' => '112',
                'type' => 'emergency'
            )
        )
    ));
    
    // Remove jQuery migrate (performance)
    wp_deregister_script('jquery');
    wp_register_script('jquery', includes_url('/js/jquery/jquery.min.js'), false, null, true);
    wp_enqueue_script('jquery');
    
    // Preload critical resources
    add_action('wp_head', function() {
        echo '<link rel="preload" href="' . get_template_directory_uri() . '/assets/fonts/inter-var.woff2" as="font" type="font/woff2" crossorigin>';
        echo '<link rel="preload" href="' . get_template_directory_uri() . '/assets/js/enhanced-navigation.js" as="script">';
        echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">';
        echo '<link rel="dns-prefetch" href="//www.google-analytics.com">';
    });
}
add_action('wp_enqueue_scripts', 'neelixberlin_scripts');

// Remove unnecessary scripts and styles
function neelixberlin_remove_bloat() {
    // Remove emoji scripts (performance)
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    
    // Remove block library CSS (we have our own)
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-block-style');
    
    // Remove unnecessary generator tags
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Remove REST API links (security)
    remove_action('wp_head', 'rest_output_link_wp_head');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
}
add_action('init', 'neelixberlin_remove_bloat');

// Enhanced security headers
function neelixberlin_security_headers() {
    if (!is_admin()) {
        // Content Security Policy
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.google-analytics.com https://www.googletagmanager.com https://apis.google.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self' https:; frame-src 'self' https://www.youtube.com;");
        
        // Security headers
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(self), microphone=(), camera=(), payment=(), usb=()');
        
        // Remove server signature
        header_remove('X-Powered-By');
        header_remove('Server');
    }
}
add_action('send_headers', 'neelixberlin_security_headers');

// Progressive Web App support
function neelixberlin_pwa_meta() {
    echo '<meta name="theme-color" content="#667eea">';
    echo '<meta name="apple-mobile-web-app-capable" content="yes">';
    echo '<meta name="apple-mobile-web-app-status-bar-style" content="default">';
    echo '<meta name="apple-mobile-web-app-title" content="NeelixberliN">';
    echo '<link rel="manifest" href="' . home_url('/manifest.json') . '">';
    echo '<link rel="apple-touch-icon" href="' . get_template_directory_uri() . '/assets/icons/icon-192x192.png">';
    
    // Service Worker registration
    if (!is_admin()) {
        echo "<script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js')
                    .then(function(registration) {
                        console.log('SW registered: ', registration);
                    })
                    .catch(function(registrationError) {
                        console.log('SW registration failed: ', registrationError);
                    });
            });
        }
        </script>";
    }
}
add_action('wp_head', 'neelixberlin_pwa_meta');

// Advanced image optimization
function neelixberlin_responsive_images($html, $post_id, $size) {
    if (strpos($html, 'srcset') === false) {
        $image_src = wp_get_attachment_image_src($post_id, $size);
        if ($image_src) {
            $srcset = wp_get_attachment_image_srcset($post_id, $size);
            $sizes = wp_get_attachment_image_sizes($post_id, $size);
            
            if ($srcset && $sizes) {
                $html = str_replace('<img', '<img srcset="' . esc_attr($srcset) . '" sizes="' . esc_attr($sizes) . '"', $html);
            }
        }
    }
    
    // Add lazy loading
    if (strpos($html, 'loading=') === false) {
        $html = str_replace('<img', '<img loading="lazy"', $html);
    }
    
    return $html;
}
add_filter('wp_get_attachment_image', 'neelixberlin_responsive_images', 10, 3);

// WebP image support
function neelixberlin_webp_upload_mimes($existing_mimes) {
    $existing_mimes['webp'] = 'image/webp';
    $existing_mimes['avif'] = 'image/avif';
    return $existing_mimes;
}
add_filter('mime_types', 'neelixberlin_webp_upload_mimes');

// Crisis Detection AJAX Handler
function handle_crisis_detection() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'neelix_nonce')) {
        wp_die('Security check failed');
    }
    
    $text = sanitize_textarea_field($_POST['text']);
    $context = sanitize_text_field($_POST['context']);
    
    // Simple crisis detection algorithm
    $crisis_keywords = array(
        'suizid' => 10,
        'selbstmord' => 10,
        'umbringen' => 9,
        'sterben wollen' => 9,
        'nicht mehr leben' => 8,
        'suchtdruck' => 6,
        'verzweifelt' => 6,
        'hoffnungslos' => 7,
        'kann nicht mehr' => 6
    );
    
    $crisis_level = 0;
    $detected_keywords = array();
    
    foreach ($crisis_keywords as $keyword => $weight) {
        if (stripos($text, $keyword) !== false) {
            $crisis_level += $weight;
            $detected_keywords[] = $keyword;
        }
    }
    
    $crisis_level = min(10, $crisis_level);
    
    $response = array(
        'crisis_level' => $crisis_level,
        'detected_keywords' => $detected_keywords,
        'emergency_contacts' => array(
            array(
                'name' => 'Telefonseelsorge',
                'phone' => '0800 111 0 111',
                'available' => '24/7'
            ),
            array(
                'name' => 'Sucht & Drogen Hotline', 
                'phone' => '01805 313 031',
                'available' => '24/7'
            )
        )
    );
    
    wp_send_json_success($response);
}
add_action('wp_ajax_crisis_detection', 'handle_crisis_detection');
add_action('wp_ajax_nopriv_crisis_detection', 'handle_crisis_detection');

// Gemini AI Chat Handler
function handle_gemini_chat() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'neelix_nonce')) {
        wp_die('Security check failed');
    }
    
    $message = sanitize_textarea_field($_POST['message']);
    $api_key = get_option('neelix_gemini_api_key');
    
    if (empty($api_key)) {
        wp_send_json_error('API not configured');
        return;
    }
    
    // Rate limiting
    $user_ip = $_SERVER['REMOTE_ADDR'];
    $rate_limit_key = 'gemini_rate_' . md5($user_ip);
    $current_requests = get_transient($rate_limit_key) ?: 0;
    
    if ($current_requests >= 10) { // 10 requests per hour
        wp_send_json_error('Rate limit exceeded');
        return;
    }
    
    set_transient($rate_limit_key, $current_requests + 1, HOUR_IN_SECONDS);
    
    // Gemini API call
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-pro-latest:generateContent?key=' . $api_key;
    
    $payload = array(
        'contents' => array(
            array(
                'parts' => array(
                    array('text' => 'Du bist ein empathischer Suchtberater. Antworte hilfreich auf Deutsch: ' . $message)
                )
            )
        ),
        'generationConfig' => array(
            'temperature' => 0.7,
            'maxOutputTokens' => 500
        )
    );
    
    $response = wp_remote_post($url, array(
        'headers' => array('Content-Type' => 'application/json'),
        'body' => json_encode($payload),
        'timeout' => 30
    ));
    
    if (is_wp_error($response)) {
        wp_send_json_error('API call failed');
        return;
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
        wp_send_json_success(array(
            'message' => $data['candidates'][0]['content']['parts'][0]['text'],
            'timestamp' => current_time('mysql')
        ));
    } else {
        wp_send_json_error('Invalid API response');
    }
}
add_action('wp_ajax_gemini_chat', 'handle_gemini_chat');
add_action('wp_ajax_nopriv_gemini_chat', 'handle_gemini_chat');

// Performance monitoring
function neelixberlin_performance_monitor() {
    if (current_user_can('manage_options')) {
        $execution_time = timer_stop(0, 3);
        $memory_usage = memory_get_peak_usage(true) / 1024 / 1024;
        $query_count = get_num_queries();
        
        echo '<!-- Performance: ' . $execution_time . 's, ' . round($memory_usage, 2) . 'MB, ' . $query_count . ' queries -->';
    }
}
add_action('wp_footer', 'neelixberlin_performance_monitor');

// Database optimization
function neelixberlin_cleanup_database() {
    global $wpdb;
    
    // Clean up revisions older than 30 days
    $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_type = 'revision' AND post_date < DATE_SUB(NOW(), INTERVAL 30 DAY)");
    
    // Clean up spam comments
    $wpdb->query("DELETE FROM {$wpdb->comments} WHERE comment_approved = 'spam'");
    
    // Clean up transients
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' AND option_value < UNIX_TIMESTAMP()");
}
// Schedule weekly database cleanup
if (!wp_next_scheduled('neelixberlin_weekly_cleanup')) {
    wp_schedule_event(time(), 'weekly', 'neelixberlin_weekly_cleanup');
}
add_action('neelixberlin_weekly_cleanup', 'neelixberlin_cleanup_database');

// Admin dashboard enhancements
function neelixberlin_admin_dashboard() {
    wp_add_dashboard_widget(
        'neelix_performance',
        'NeelixberliN Performance',
        'neelixberlin_performance_widget'
    );
    
    wp_add_dashboard_widget(
        'neelix_crisis_stats',
        'Crisis Detection Stats',
        'neelixberlin_crisis_widget'
    );
}
add_action('wp_dashboard_setup', 'neelixberlin_admin_dashboard');

function neelixberlin_performance_widget() {
    $performance_data = get_option('neelix_performance_data', array());
    echo '<div class="activity-block">';
    echo '<h3>Core Web Vitals</h3>';
    echo '<p>LCP: ' . ($performance_data['lcp'] ?? 'Measuring...') . '</p>';
    echo '<p>FID: ' . ($performance_data['fid'] ?? 'Measuring...') . '</p>';
    echo '<p>CLS: ' . ($performance_data['cls'] ?? 'Measuring...') . '</p>';
    echo '<a href="' . admin_url('admin.php?page=neelix-performance') . '" class="button">View Details</a>';
    echo '</div>';
}

function neelixberlin_crisis_widget() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'neelix_crisis_logs';
    
    $today_count = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$table_name} WHERE DATE(created_at) = %s",
        current_time('Y-m-d')
    ));
    
    $week_count = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$table_name} WHERE created_at >= %s",
        date('Y-m-d', strtotime('-7 days'))
    ));
    
    echo '<div class="activity-block">';
    echo '<h3>Crisis Interventions</h3>';
    echo '<p>Today: ' . intval($today_count) . '</p>';
    echo '<p>This Week: ' . intval($week_count) . '</p>';
    echo '<a href="' . admin_url('admin.php?page=neelix-crisis') . '" class="button">View Logs</a>';
    echo '</div>';
}

// Custom admin pages
function neelixberlin_admin_pages() {
    add_options_page(
        'NeelixberliN Performance',
        'Performance',
        'manage_options',
        'neelix-performance',
        'neelixberlin_performance_page'
    );
    
    add_management_page(
        'Crisis Detection Logs',
        'Crisis Logs',
        'manage_options',
        'neelix-crisis',
        'neelixberlin_crisis_page'
    );
    
    add_options_page(
        'NeelixberliN AI Settings',
        'AI Settings',
        'manage_options',
        'neelix-ai',
        'neelixberlin_ai_settings_page'
    );
}
add_action('admin_menu', 'neelixberlin_admin_pages');

function neelixberlin_ai_settings_page() {
    if (isset($_POST['submit'])) {
        update_option('neelix_gemini_api_key', sanitize_text_field($_POST['gemini_api_key']));
        update_option('neelix_openai_api_key', sanitize_text_field($_POST['openai_api_key']));
        echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
    }
    
    $gemini_key = get_option('neelix_gemini_api_key', '');
    $openai_key = get_option('neelix_openai_api_key', '');
    
    echo '<div class="wrap">';
    echo '<h1>AI Settings</h1>';
    echo '<form method="post">';
    echo '<table class="form-table">';
    echo '<tr><th>Gemini API Key</th><td><input type="password" name="gemini_api_key" value="' . esc_attr($gemini_key) . '" class="regular-text" /></td></tr>';
    echo '<tr><th>OpenAI API Key</th><td><input type="password" name="openai_api_key" value="' . esc_attr($openai_key) . '" class="regular-text" /></td></tr>';
    echo '</table>';
    submit_button();
    echo '</form>';
    echo '</div>';
}

// Crisis logging table creation
function neelixberlin_create_crisis_table() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'neelix_crisis_logs';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_ip varchar(45) NOT NULL,
        crisis_level int(2) NOT NULL,
        detected_keywords text,
        user_agent text,
        page_url varchar(255),
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        INDEX crisis_level_idx (crisis_level),
        INDEX created_at_idx (created_at)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'neelixberlin_create_crisis_table');

// SEO optimizations
function neelixberlin_seo_meta() {
    if (is_front_page()) {
        echo '<meta name="description" content="NeelixberliN - Professionelle digitale Suchtberatung mit KI-Unterstützung. Anonyme Krisenhilfe 24/7. Kostenlose Beratung bei Suchtproblemen.">';
        echo '<meta name="keywords" content="Suchtberatung, Krisenhilfe, Anonyme Beratung, Digitale Gesundheit, KI Beratung">';
    }
    
    // Open Graph tags
    echo '<meta property="og:site_name" content="NeelixberliN">';
    echo '<meta property="og:type" content="website">';
    echo '<meta property="og:image" content="' . get_template_directory_uri() . '/assets/images/og-image.jpg">';
    
    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">';
    echo '<meta name="twitter:site" content="@neelixberlin">';
    
    // Schema.org markup
    if (is_front_page()) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'MedicalWebPage',
            'name' => 'NeelixberliN - Digitale Suchtberatung',
            'description' => 'Professionelle digitale Suchtberatung mit KI-Unterstützung',
            'url' => home_url(),
            'medicalAudience' => array(
                '@type' => 'MedicalAudience',
                'audienceType' => 'Patient'
            ),
            'about' => array(
                '@type' => 'MedicalCondition',
                'name' => 'Substance Use Disorder'
            )
        );
        
        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'neelixberlin_seo_meta');

// Custom post types for enhanced content
function neelixberlin_custom_post_types() {
    // Crisis Resources Post Type
    register_post_type('crisis_resource', array(
        'labels' => array(
            'name' => 'Crisis Resources',
            'singular_name' => 'Crisis Resource'
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon' => 'dashicons-sos',
        'rewrite' => array('slug' => 'crisis-resources')
    ));
    
    // Substance Information Post Type  
    register_post_type('substance_info', array(
        'labels' => array(
            'name' => 'Substance Information',
            'singular_name' => 'Substance Info'
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon' => 'dashicons-warning',
        'rewrite' => array('slug' => 'substances')
    ));
}
add_action('init', 'neelixberlin_custom_post_types');

// Emergency contact widget
class NeelixBerlin_Emergency_Widget extends WP_Widget {
    function __construct() {
        parent::__construct(
            'neelix_emergency',
            'Emergency Contacts',
            array('description' => 'Display emergency contact numbers')
        );
    }
    
    function widget($args, $instance) {
        echo $args['before_widget'];
        echo '<div class="emergency-contacts">';
        echo '<h3>Sofortige Hilfe</h3>';
        echo '<div class="contact-item">';
        echo '<strong>Telefonseelsorge</strong><br>';
        echo '<a href="tel:08001110111">0800 111 0 111</a><br>';
        echo '<small>24/7 kostenlos</small>';
        echo '</div>';
        echo '<div class="contact-item">';
        echo '<strong>Sucht & Drogen Hotline</strong><br>';
        echo '<a href="tel:01805313031">01805 313 031</a><br>';
        echo '<small>24/7 verfügbar</small>';
        echo '</div>';
        echo '</div>';
        echo $args['after_widget'];
    }
}

function neelixberlin_register_widgets() {
    register_widget('NeelixBerlin_Emergency_Widget');
}
add_action('widgets_init', 'neelixberlin_register_widgets');

// GDPR compliance helpers
function neelixberlin_gdpr_compliance() {
    // Cookie consent banner
    if (!isset($_COOKIE['neelix_consent'])) {
        add_action('wp_footer', function() {
            echo '<div id="cookie-banner" style="position:fixed;bottom:0;left:0;right:0;background:#2c3e50;color:white;padding:1rem;z-index:9999;">';
            echo '<p>Diese Website verwendet Cookies für Funktionalität und Analyse. <a href="/datenschutz/" style="color:#67eea;">Datenschutzerklärung</a></p>';
            echo '<button onclick="acceptCookies()" style="background:#667eea;color:white;border:none;padding:0.5rem 1rem;border-radius:4px;margin-left:1rem;">Akzeptieren</button>';
            echo '</div>';
            echo '<script>function acceptCookies(){document.getElementById("cookie-banner").style.display="none";document.cookie="neelix_consent=true;path=/;max-age=31536000";}</script>';
        });
    }
}
add_action('wp_head', 'neelixberlin_gdpr_compliance');

// Performance: Disable WordPress features we don't need
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
remove_action('wp_head', 'wp_shortlink_wp_head');

// Disable XML-RPC (security)
add_filter('xmlrpc_enabled', '__return_false');

// Limit login attempts (basic security)
function neelixberlin_limit_login_attempts() {
    $attempts = get_transient('login_attempts_' . $_SERVER['REMOTE_ADDR']);
    if ($attempts >= 5) {
        wp_die('Too many login attempts. Please try again later.');
    }
}
add_action('wp_login_failed', function() {
    $attempts = get_transient('login_attempts_' . $_SERVER['REMOTE_ADDR']) ?: 0;
    set_transient('login_attempts_' . $_SERVER['REMOTE_ADDR'], $attempts + 1, 3600);
});

// Reset attempts on successful login
add_action('wp_login', function() {
    delete_transient('login_attempts_' . $_SERVER['REMOTE_ADDR']);
});

// Enable WebP upload support in media library
function neelixberlin_enable_webp_display($result, $path) {
    if ($result === false) {
        $displayable_image_types = array(IMAGETYPE_WEBP);
        $info = @getimagesize($path);
        
        if (empty($info)) {
            $result = false;
        } elseif (!in_array($info[2], $displayable_image_types)) {
            $result = false;
        } else {
            $result = true;
        }
    }
    
    return $result;
}
add_filter('file_is_displayable_image', 'neelixberlin_enable_webp_display', 10, 2);

// Critical CSS for above-the-fold content
function neelixberlin_critical_css() {
    if (is_front_page()) {
        echo '<style id="critical-css">';
        echo 'body{font-family:system-ui,sans-serif;margin:0;background:linear-gradient(135deg,#667eea,#764ba2);min-height:100vh}';
        echo '.header-container{position:fixed;top:0;width:100%;background:rgba(255,255,255,0.95);backdrop-filter:blur(20px);z-index:1000}';
        echo '.hero-section{padding-top:100px;min-height:60vh;display:flex;align-items:center;justify-content:center;text-align:center}';
        echo '.hero-content h1{font-size:clamp(2rem,5vw,4rem);color:white;margin-bottom:1rem}';
        echo '</style>';
    }
}
add_action('wp_head', 'neelixberlin_critical_css', 1);

// Performance: Remove query strings from static resources
function neelixberlin_remove_query_strings($src) {
    $output = preg_split("/(&ver|\?ver)/", $src);
    return $output[0];
}
add_filter('script_loader_src', 'neelixberlin_remove_query_strings');
add_filter('style_loader_src', 'neelixberlin_remove_query_strings');

// Minify HTML output (production only)
function neelixberlin_minify_html($buffer) {
    if (!is_admin() && !is_feed() && !is_robots() && !is_trackback()) {
        $buffer = preg_replace('/<!--(.|\s)*?-->/', '', $buffer);
        $buffer = preg_replace('/\s+/', ' ', $buffer);
        $buffer = str_replace('> <', '><', $buffer);
    }
    return $buffer;
}
if (!WP_DEBUG) {
    add_action('wp_loaded', function() {
        ob_start('neelixberlin_minify_html');
    });
}

// Async loading for non-critical CSS
function neelixberlin_async_styles() {
    ?>
    <script>
    // Load non-critical CSS asynchronously
    function loadCSS(href) {
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = href;
        document.head.appendChild(link);
    }
    
    // Load after page load
    window.addEventListener('load', function() {
        loadCSS('<?php echo get_template_directory_uri(); ?>/assets/css/non-critical.css');
    });
    </script>
    <?php
}
add_action('wp_head', 'neelixberlin_async_styles', 20);

// Enhanced error logging for development
function neelixberlin_enhanced_logging($message, $level = 'info') {
    if (WP_DEBUG) {
        $log_entry = date('Y-m-d H:i:s') . " [$level] $message" . PHP_EOL;
        error_log($log_entry, 3, WP_CONTENT_DIR . '/debug-neelix.log');
    }
}

// Cache busting for critical assets
function neelixberlin_cache_buster() {
    $version = get_option('neelix_asset_version', time());
    return $version;
}

// Update asset version when theme is updated
function neelixberlin_update_asset_version() {
    update_option('neelix_asset_version', time());
}
add_action('after_switch_theme', 'neelixberlin_update_asset_version');

// Structured data for medical content
function neelixberlin_medical_structured_data() {
    if (is_singular('substance_info') || is_singular('crisis_resource')) {
        global $post;
        
        $structured_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'MedicalWebPage',
            'name' => get_the_title(),
            'description' => get_the_excerpt(),
            'url' => get_permalink(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'author' => array(
                '@type' => 'Organization',
                'name' => 'NeelixberliN'
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => 'NeelixberliN',
                'logo' => array(
                    '@type' => 'ImageObject',
                    'url' => get_template_directory_uri() . '/assets/images/logo.png'
                )
            )
        );
        
        if (is_singular('substance_info')) {
            $structured_data['@type'] = 'MedicalEntity';
            $structured_data['mainEntity'] = array(
                '@type' => 'Drug',
                'name' => get_the_title()
            );
        }
        
        echo '<script type="application/ld+json">' . json_encode($structured_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }
}
add_action('wp_head', 'neelixberlin_medical_structured_data');

// Enhanced breadcrumbs with Schema markup
function neelixberlin_breadcrumbs() {
    if (is_front_page()) return;
    
    $breadcrumbs = array();
    $breadcrumbs[] = array('name' => 'Home', 'url' => home_url('/'));
    
    if (is_category() || is_single()) {
        $category = get_the_category();
        if ($category) {
            $breadcrumbs[] = array(
                'name' => $category[0]->name,
                'url' => get_category_link($category[0]->term_id)
            );
        }
    }
    
    if (is_single()) {
        $breadcrumbs[] = array('name' => get_the_title(), 'url' => get_permalink());
    }
    
    // Schema markup
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array()
    );
    
    foreach ($breadcrumbs as $index => $crumb) {
        $schema['itemListElement'][] = array(
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $crumb['name'],
            'item' => $crumb['url']
        );
    }
    
    echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    
    // HTML breadcrumbs
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    foreach ($breadcrumbs as $index => $crumb) {
        if ($index > 0) echo ' › ';
        if ($index === count($breadcrumbs) - 1) {
            echo '<span>' . esc_html($crumb['name']) . '</span>';
        } else {
            echo '<a href="' . esc_url($crumb['url']) . '">' . esc_html($crumb['name']) . '</a>';
        }
    }
    echo '</nav>';
}

// Custom dashboard for crisis management
function neelixberlin_crisis_dashboard_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'neelix_crisis_logs';
    
    // Get statistics
    $total_crises = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name}");
    $high_level_crises = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name} WHERE crisis_level >= 7");
    $today_crises = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$table_name} WHERE DATE(created_at) = %s",
        current_time('Y-m-d')
    ));
    
    echo '<div class="wrap">';
    echo '<h1>Crisis Detection Dashboard</h1>';
    
    echo '<div class="dashboard-widgets-wrap">';
    echo '<div class="metabox-holder">';
    
    // Statistics boxes
    echo '<div class="postbox" style="width: 30%; float: left; margin-right: 3%;">';
    echo '<h3>Total Crisis Detections</h3>';
    echo '<div class="inside"><h2 style="font-size: 3em; margin: 0; color: #e74c3c;">' . $total_crises . '</h2></div>';
    echo '</div>';
    
    echo '<div class="postbox" style="width: 30%; float: left; margin-right: 3%;">';
    echo '<h3>High-Level Crises (7+)</h3>';
    echo '<div class="inside"><h2 style="font-size: 3em; margin: 0; color: #c0392b;">' . $high_level_crises . '</h2></div>';
    echo '</div>';
    
    echo '<div class="postbox" style="width: 30%; float: left;">';
    echo '<h3>Today\'s Crises</h3>';
    echo '<div class="inside"><h2 style="font-size: 3em; margin: 0; color: #f39c12;">' . $today_crises . '</h2></div>';
    echo '</div>';
    
    echo '<div style="clear: both;"></div>';
    
    // Recent high-level crises
    $recent_crises = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$table_name} WHERE crisis_level >= 7 ORDER BY created_at DESC LIMIT 10"
    ));
    
    echo '<div class="postbox">';
    echo '<h3>Recent High-Level Crisis Detections</h3>';
    echo '<div class="inside">';
    
    if ($recent_crises) {
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr><th>Date/Time</th><th>Crisis Level</th><th>Keywords</th><th>IP Hash</th></tr></thead>';
        echo '<tbody>';
        
        foreach ($recent_crises as $crisis) {
            echo '<tr>';
            echo '<td>' . esc_html($crisis->created_at) . '</td>';
            echo '<td><span style="background: #e74c3c; color: white; padding: 3px 8px; border-radius: 3px;">' . esc_html($crisis->crisis_level) . '</span></td>';
            echo '<td>' . esc_html($crisis->detected_keywords) . '</td>';
            echo '<td>' . esc_html(substr(md5($crisis->user_ip), 0, 8)) . '</td>';
            echo '</tr>';
        }
        
        echo '</tbody></table>';
    } else {
        echo '<p>No high-level crises detected recently.</p>';
    }
    
    echo '</div></div>';
    echo '</div></div></div>';
}

// Admin notices for important updates
function neelixberlin_admin_notices() {
    if (current_user_can('manage_options')) {
        // Check if API keys are configured
        $gemini_key = get_option('neelix_gemini_api_key');
        $openai_key = get_option('neelix_openai_api_key');
        
        if (empty($gemini_key) && empty($openai_key)) {
            echo '<div class="notice notice-warning is-dismissible">';
            echo '<p><strong>NeelixberliN:</strong> AI features are not configured. ';
            echo '<a href="' . admin_url('admin.php?page=neelix-ai') . '">Configure API keys</a> to enable AI chat functionality.</p>';
            echo '</div>';
        }
        
        // Performance warning
        $performance_data = get_option('neelix_performance_data', array());
        if (isset($performance_data['lcp']) && $performance_data['lcp'] > 2.5) {
            echo '<div class="notice notice-error is-dismissible">';
            echo '<p><strong>Performance Alert:</strong> LCP is ' . $performance_data['lcp'] . 's (should be < 2.5s). ';
            echo '<a href="' . admin_url('admin.php?page=neelix-performance') . '">Check performance settings</a>.</p>';
            echo '</div>';
        }
    }
}
add_action('admin_notices', 'neelixberlin_admin_notices');

// Automatic database optimization
function neelixberlin_auto_optimize() {
    global $wpdb;
    
    // Optimize database tables
    $tables = $wpdb->get_results('SHOW TABLES', ARRAY_N);
    foreach ($tables as $table) {
        $wpdb->query("OPTIMIZE TABLE {$table[0]}");
    }
    
    neelixberlin_enhanced_logging('Database optimization completed', 'info');
}

// Schedule auto-optimization weekly
if (!wp_next_scheduled('neelixberlin_auto_optimize')) {
    wp_schedule_event(time(), 'weekly', 'neelixberlin_auto_optimize');
}
add_action('neelixberlin_auto_optimize', 'neelixberlin_auto_optimize');

// Crisis intervention logging
function log_crisis_intervention($crisis_level, $keywords, $intervention_type) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'neelix_crisis_logs';
    
    $wpdb->insert(
        $table_name,
        array(
            'user_ip' => $_SERVER['REMOTE_ADDR'],
            'crisis_level' => $crisis_level,
            'detected_keywords' => implode(', ', $keywords),
            'intervention_type' => $intervention_type,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'page_url' => $_SERVER['REQUEST_URI'],
            'created_at' => current_time('mysql')
        ),
        array('%s', '%d', '%s', '%s', '%s', '%s', '%s')
    );
}

// Emergency contact shortcode
function neelixberlin_emergency_contacts_shortcode($atts) {
    $atts = shortcode_atts(array(
        'style' => 'default'
    ), $atts);
    
    ob_start();
    ?>
    <div class="emergency-contacts-widget">
        <h3>🚨 Sofortige Hilfe</h3>
        <div class="contact-grid">
            <div class="contact-card">
                <h4>Telefonseelsorge</h4>
                <a href="tel:08001110111" class="phone-number">0800 111 0 111</a>
                <p>24/7 kostenlos & anonym</p>
            </div>
            <div class="contact-card">
                <h4>Sucht & Drogen Hotline</h4>
                <a href="tel:01805313031" class="phone-number">01805 313 031</a>
                <p>24/7 Suchtberatung</p>
            </div>
            <div class="contact-card">
                <h4>Notarzt</h4>
                <a href="tel:112" class="phone-number">112</a>
                <p>Bei Lebensgefahr</p>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('emergency_contacts', 'neelixberlin_emergency_contacts_shortcode');

// Crisis chat shortcode
function neelixberlin_crisis_chat_shortcode($atts) {
    wp_enqueue_script('neelixberlin-chat', get_template_directory_uri() . '/assets/js/crisis-chat.js', array('jquery'), '1.0', true);
    
    ob_start();
    ?>
    <div id="crisis-chat-container">
        <div id="chat-messages"></div>
        <div id="chat-input-area">
            <input type="text" id="chat-input" placeholder="Wie kann ich dir helfen?" />
            <button id="send-message">Senden</button>
        </div>
        <div id="crisis-level-indicator" style="display: none;">
            <span id="crisis-level-text"></span>
            <div id="emergency-actions"></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('crisis_chat', 'neelixberlin_crisis_chat_shortcode');

// Performance monitoring and Core Web Vitals tracking
function neelixberlin_track_performance() {
    if (!is_admin()) {
        ?>
        <script>
        // Core Web Vitals tracking
        function sendToAnalytics(metric) {
            // Send to your analytics
            if (typeof gtag !== 'undefined') {
                gtag('event', metric.name, {
                    event_category: 'Web Vitals',
                    event_label: metric.id,
                    value: Math.round(metric.name === 'CLS' ? metric.value * 1000 : metric.value),
                    non_interaction: true,
                });
            }
            
            // Send to WordPress
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: new URLSearchParams({
                    action: 'track_performance',
                    metric: metric.name,
                    value: metric.value,
                    nonce: '<?php echo wp_create_nonce('performance_nonce'); ?>'
                })
            });
        }
        
        // Import Web Vitals library
        if ('web-vital' in window) {
            getCLS(sendToAnalytics);
            getFID(sendToAnalytics);
            getFCP(sendToAnalytics);
            getLCP(sendToAnalytics);
            getTTFB(sendToAnalytics);
        }
        </script>
        <?php
    }
}
add_action('wp_footer', 'neelixberlin_track_performance');

// AJAX handler for performance tracking
function handle_performance_tracking() {
    if (!wp_verify_nonce($_POST['nonce'], 'performance_nonce')) {
        wp_die('Security check failed');
    }
    
    $metric = sanitize_text_field($_POST['metric']);
    $value = floatval($_POST['value']);
    
    $performance_data = get_option('neelix_performance_data', array());
    $performance_data[$metric] = $value;
    update_option('neelix_performance_data', $performance_data);
    
    wp_send_json_success();
}
add_action('wp_ajax_track_performance', 'handle_performance_tracking');
add_action('wp_ajax_nopriv_track_performance', 'handle_performance_tracking');

// Custom 404 page with crisis resources
function neelixberlin_custom_404() {
    if (is_404()) {
        status_header(404);
        get_header();
        ?>
        <div class="error-404-container">
            <h1>Seite nicht gefunden</h1>
            <p>Die gesuchte Seite existiert nicht. Falls Sie Hilfe brauchen:</p>
            <?php echo do_shortcode('[emergency_contacts]'); ?>
            <a href="<?php echo home_url(); ?>" class="btn btn-primary">Zur Startseite</a>
        </div>
        <?php
        get_footer();
        exit;
    }
}
add_action('template_redirect', 'neelixberlin_custom_404');

// Cleanup on theme deactivation
function neelixberlin_cleanup() {
    // Remove scheduled events
    wp_clear_scheduled_hook('neelixberlin_weekly_cleanup');
    wp_clear_scheduled_hook('neelixberlin_auto_optimize');
    
    // Clear performance data
    delete_option('neelix_performance_data');
    delete_option('neelix_asset_version');
}
register_deactivation_hook(__FILE__, 'neelixberlin_cleanup');

// Development helper functions
if (WP_DEBUG) {
    function neelix_debug($data, $label = 'DEBUG') {
        error_log("[$label] " . print_r($data, true));
    }
    
    function neelix_timer_start($name) {
        global $neelix_timers;
        $neelix_timers[$name] = microtime(true);
    }
    
    function neelix_timer_end($name) {
        global $neelix_timers;
        if (isset($neelix_timers[$name])) {
            $elapsed = microtime(true) - $neelix_timers[$name];
            error_log("Timer [$name]: " . number_format($elapsed * 1000, 2) . "ms");
        }
    }
}

// Final initialization
function neelixberlin_init() {
    // Flush rewrite rules if needed
    if (get_option('neelix_flush_rewrite_rules')) {
        flush_rewrite_rules();
        delete_option('neelix_flush_rewrite_rules');
    }
    
    // Initialize crisis table if not exists
    global $wpdb;
    $table_name = $wpdb->prefix . 'neelix_crisis_logs';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        neelixberlin_create_crisis_table();
    }
    
    neelixberlin_enhanced_logging('NeelixberliN theme initialized successfully', 'info');
}
add_action('init', 'neelixberlin_init');

?>