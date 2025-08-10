<!-- Critical CSS inline für Above-the-Fold Performance -->
    <style id="critical-css">
        :root{--primary-gradient:linear-gradient(135deg,#667eea 0%,#764ba2 100%);--glass-bg:rgba(255,255,255,0.1);--glass-border:rgba(255,255,255,0.18);--glass-shadow:0 8px 32px rgba(31,38,135,0.37);--glass-blur:blur(20px);--accent:#00d4ff;--danger:#ff4757;--success:#2ed573;--text-primary:#2c2c54;--space-4:1rem;--space-6:1.5rem;--radius-lg:0.75rem;--ease-out:cubic-bezier(0,0,0.2,1);--z-fixed:1030}*{margin:0;padding:0;box-sizing:border-box}body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',system-ui,sans-serif;background:var(--primary-gradient);color:var(--text-primary);line-height:1.6;overflow-x:hidden}.header-2025{position:fixed;top:0;left:0;right:0;z-index:var(--z-fixed);background:var(--glass-bg);backdrop-filter:var(--glass-blur);border-bottom:1px solid var(--glass-border);padding:12px 20px;transition:all 0.3s var(--ease-out)}.header-content{display:flex;align-items:center;justify-content:space-between;max-width:1200px;margin:0 auto}.logo-2025{font-size:24px;font-weight:800;background:linear-gradient(135deg,var(--text-primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;letter-spacing:-1px;text-decoration:none}.smart-search{position:relative;flex:1;max-width:400px;margin:0 20px}.search-input{width:100%;padding:12px 50px 12px 20px;border:none;border-radius:25px;background:var(--glass-bg);backdrop-filter:var(--glass-blur);border:1px solid var(--glass-border);font-size:16px;color:var(--text-primary);transition:all 0.3s var(--ease-out)}.search-input:focus{outline:none;box-shadow:0 0 0 3px rgba(0,212,255,0.3);transform:scale(1.02)}.search-icon{position:absolute;right:15px;top:50%;transform:translateY(-50%);width:20px;height:20px;opacity:0.7}.menu-toggle{display:none;background:var(--glass-bg);backdrop-filter:var(--glass-blur);border:1px solid var(--glass-border);padding:10px;border-radius:8px;font-size:18px;cursor:pointer;transition:all 0.3s var(--ease-out)}.menu-toggle:hover{background:rgba(255,255,255,0.2);transform:scale(1.05)}@media (max-width: 768px){.smart-search{max-width:200px;margin:0 10px}.search-input{font-size:14px;padding:10px 40px 10px 15px}.menu-toggle{display:block}}
    </style>
    
    <!-- Preload kritischer Ressourcen -->
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/js/main.min.js" as="script">
    <link rel="preload" as="font" type="font/woff2" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/inter-var.woff2" crossorigin>
    
    <?php if (is_front_page()): ?>
    <!-- Prefetch für kritische Seiten -->
    <link rel="prefetch" href="/drogen-lexikon-sucht-verhalten/">
    <link rel="prefetch" href="/akut-anker/">
    <link rel="prefetch" href="/der-dialog-trainer/">
    <?php endif; ?>
    
    <!-- SEO & Meta Tags -->
    <?php
    global $post;
    $meta_description = '';
    if (is_single() || is_page()) {
        $meta_description = get_post_meta($post->ID, '_meta_description', true);
        if (!$meta_description && has_excerpt()) {
            $meta_description = wp_trim_words(get_the_excerpt(), 25, '...');
        }
        if (!$meta_description) {
            $meta_description = wp_trim_words(strip_tags($post->post_content), 25, '...');
        }
    }
    
    if (is_home() || is_front_page()) {
        $meta_description = 'Deutschlands erste KI-gestützte digitale Suchtberatung. Anonyme Hilfe, wissenschaftliches Drogenlexikon und 24/7 Crisis Detection.';
    }
    ?>
    
    <?php if ($meta_description): ?>
    <meta name="description" content="<?php echo esc_attr($meta_description); ?>">
    <?php endif; ?>
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php wp_title(''); ?>">
    <meta property="og:description" content="<?php echo esc_attr($meta_description); ?>">
    <meta property="og:url" content="<?php echo esc_url(get_permalink()); ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="NeelixberliN">
    
    <?php if (has_post_thumbnail() && (is_single() || is_page())): ?>
    <?php $thumbnail = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large'); ?>
    <meta property="og:image" content="<?php echo esc_url($thumbnail[0]); ?>">
    <meta property="og:image:width" content="<?php echo $thumbnail[1]; ?>">
    <meta property="og:image:height" content="<?php echo $thumbnail[2]; ?>">
    <?php endif; ?>
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@neelixberlin">
    
    <!-- Canonical URL -->
    <?php if (is_single() || is_page()): ?>
    <link rel="canonical" href="<?php echo esc_url(get_permalink()); ?>">
    <?php endif; ?>
    
    <!-- Progressive Web App -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#00d4ff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="NeelixberliN">
    <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/icon-192.png">
    
    <!-- Security Headers -->
    <?php if (!is_admin()): ?>
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="SAMEORIGIN">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin">
    <?php endif; ?>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip Link für Accessibility -->
<a class="skip-link" href="#main-content"><?php _e('Zum Hauptinhalt springen', 'neelixberlin'); ?></a>

<!-- REVOLUTIONARY HEADER WITH SMART SEARCH -->
<header class="header-2025" role="banner">
    <div class="header-content">
        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-2025" rel="home">
            <?php bloginfo('name'); ?>
        </a>
        
        <!-- KI-POWERED SMART SEARCH -->
        <div class="smart-search">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="search-form">
                <input type="text" 
                       class="search-input" 
                       id="smartSearch"
                       name="s"
                       value="<?php echo get_search_query(); ?>"
                       placeholder="🤖 KI-Suche: 'Benzos Entzug', 'MDMA Wechselwirkungen'..." 
                       autocomplete="off"
                       aria-label="<?php _e('Suche', 'neelixberlin'); ?>">
                <svg class="search-icon" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
            </form>
            <div id="searchSuggestions" class="search-suggestions" role="listbox" aria-expanded="false"></div>
        </div>
        
        <!-- Desktop Navigation -->
        <nav class="main-navigation" role="navigation" aria-label="<?php _e('Hauptmenü', 'neelixberlin'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'menu_class' => 'primary-menu',
                'container' => false,
                'fallback_cb' => 'wp_page_menu'
            ]);
            ?>
        </nav>
        
        <!-- Mobile Menu Toggle -->
        <button class="menu-toggle" 
                onclick="toggleMenu()" 
                aria-controls="fullscreenMenu"
                aria-expanded="false"
                aria-label="<?php _e('Menü öffnen', 'neelixberlin'); ?>">
            ☰
        </button>
    </div>
</header>

<!-- FLOATING ACTION BUTTON MENU -->
<div class="fab-menu" id="fabMenu" role="navigation" aria-label="<?php _e('Schnellzugriff', 'neelixberlin'); ?>">
    <button class="fab-main" 
            onclick="toggleFab()" 
            aria-controls="fabOptions"
            aria-expanded="false"
            aria-label="<?php _e('Schnellzugriff-Menü', 'neelixberlin'); ?>">
        <span class="fab-icon" aria-hidden="true"></span>
    </button>
    <div class="fab-options" id="fabOptions" role="menu">
        <button class="fab-item" 
                data-action="crisis" 
                onclick="triggerCrisis()" 
                title="<?php _e('🆘 Notfall-Hilfe', 'neelixberlin'); ?>"
                role="menuitem"
                aria-label="<?php _e('Notfall-Hilfe aktivieren', 'neelixberlin'); ?>">🆘</button>
        <button class="fab-item" 
                data-action="search" 
                onclick="focusSearch()" 
                title="<?php _e('🔍 KI-Suche', 'neelixberlin'); ?>"
                role="menuitem"
                aria-label="<?php _e('Suchfeld fokussieren', 'neelixberlin'); ?>">🔍</button>
        <button class="fab-item" 
                data-action="chat" 
                onclick="openChat()" 
                title="<?php _e('💬 KI-Chat', 'neelixberlin'); ?>"
                role="menuitem"
                aria-label="<?php _e('KI-Chat öffnen', 'neelixberlin'); ?>">💬</button>
        <button class="fab-item" 
                data-action="help" 
                onclick="showHelp()" 
                title="<?php _e('❓ Hilfe', 'neelixberlin'); ?>"
                role="menuitem"
                aria-label="<?php _e('Hilfe anzeigen', 'neelixberlin'); ?>">❓</button>
    </div>
</div>

<!-- REVOLUTIONARY FULLSCREEN MENU -->
<div class="fullscreen-menu" id="fullscreenMenu" role="dialog" aria-labelledby="menuTitle" aria-hidden="true">
    <div class="menu-content">
        <div class="menu-section">
            <h3 class="menu-title" id="menuTitle"><?php _e('🆘 Sofort-Hilfe', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/akut-anker/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">⚡</span>
                    <span class="menu-label"><?php _e('Akut-Anker', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/der-dialog-trainer/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">🤖</span>
                    <span class="menu-label"><?php _e('KI-Dialog', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/kontakt/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">📞</span>
                    <span class="menu-label"><?php _e('Notfall-Kontakt', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <h3 class="menu-title"><?php _e('📚 Drogenlexikon A-Z', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/category/drogenlexikon-a-z-facts-risiken/drogenlexikon-a-alkohol-amphetamine/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">🅰️</span>
                    <span class="menu-label"><?php _e('A - Alkohol', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/category/drogenlexikon-a-z-facts-risiken/drogenlexikon-b-badesalz-benzodiazepine/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">🅱️</span>
                    <span class="menu-label"><?php _e('B - Benzos', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/category/drogenlexikon-a-z-facts-risiken/drogenlexikon-c-cannabis-chemsex-crystal/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">🅲</span>
                    <span class="menu-label"><?php _e('C - Cannabis', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/drogen-lexikon-sucht-verhalten/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">📖</span>
                    <span class="menu-label"><?php _e('Alle 200+ Artikel', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <h3 class="menu-title"><?php _e('👨‍👩‍👧‍👦 Angehörige', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/der-anker-fuer-angehoerige/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">⚓</span>
                    <span class="menu-label"><?php _e('Anker für Angehörige', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/category/angehoerige-hilfe-ratschlaege-verstaendnis/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">💙</span>
                    <span class="menu-label"><?php _e('Hilfe & Ratschläge', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <h3 class="menu-title"><?php _e('🤖 KI-Tools', 'neelixberlin'); ?></h3>
            <div class="menu-grid" role="group">
                <a href="<?php echo esc_url(home_url('/ein-impuls-fuer-dich/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">💫</span>
                    <span class="menu-label"><?php _e('Tages-Impuls', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/mein-tages-anker/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">🎯</span>
                    <span class="menu-label"><?php _e('Tages-Anker', 'neelixberlin'); ?></span>
                </a>
                <a href="<?php echo esc_url(home_url('/dein-sucht-kompass/')); ?>" class="menu-item">
                    <span class="menu-icon" aria-hidden="true">🧭</span>
                    <span class="menu-label"><?php _e('Sucht-Kompass', 'neelixberlin'); ?></span>
                </a>
            </div>
        </div>

        <!-- Close Button -->
        <button class="menu-close" 
                onclick="toggleMenu()" 
                aria-label="<?php _e('Menü schließen', 'neelixberlin'); ?>"
                style="position: fixed; top: 20px; right: 20px; background: var(--glass-bg); backdrop-filter: var(--glass-blur); border: 1px solid var(--glass-border); padding: 10px; border-radius: 50%; font-size: 20px; cursor: pointer; z-index: 10002;">
            ✕
        </button>
    </div>
</div>

<!-- KI CRISIS DETECTION BANNER -->
<div class="crisis-banner" id="crisisBanner" role="alert" aria-live="assertive" aria-hidden="true">
    <div class="crisis-text"><?php _e('🚨 Benötigst du sofortige Hilfe?', 'neelixberlin'); ?></div>
    <div class="crisis-actions">
        <a href="tel:112" class="crisis-btn">
            <?php _e('📞 Notruf 112', 'neelixberlin'); ?>
        </a>
        <a href="tel:08001110111" class="crisis-btn">
            <?php _e('☎️ Telefonseelsorge', 'neelixberlin'); ?>
        </a>
        <button class="crisis-btn" onclick="openCrisisChat()">
            <?php _e('💬 Crisis-Chat', 'neelixberlin'); ?>
        </button>
        <button class="crisis-btn" onclick="hideCrisis()">
            <?php _e('✕ Schließen', 'neelixberlin'); ?>
        </button>
    </div>
</div>

<!-- SEARCH SUGGESTIONS STYLING -->
<style>
.search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 0 0 var(--radius-lg) var(--radius-lg);
    border: 1px solid var(--glass-border);
    border-top: none;
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
}

.search-suggestions.show {
    display: block;
}

.suggestion-item {
    padding: var(--space-4);
    cursor: pointer;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    transition: background 0.2s;
}

.suggestion-item:hover {
    background: rgba(0, 212, 255, 0.1);
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-title {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.25rem;
}

.suggestion-category {
    font-size: 0.875rem;
    color: rgba(44, 44, 84, 0.6);
}

.menu-close:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.1);
}
</style>

<!-- INITIAL JAVASCRIPT FOR CRITICAL FUNCTIONALITY -->
<script>
// Critical functionality that needs to load immediately
(function() {
    'use strict';
    
    // Global navigation state
    window.navigationState = {
        menuOpen: false,
        fabOpen: false,
        crisisMode: false,
        searchActive: false
    };
    
    // Essential functions for immediate interactivity
    window.toggleMenu = function() {
        const menu = document.getElementById('fullscreenMenu');
        const isOpen = window.navigationState.menuOpen;
        
        if (isOpen) {
            menu.classList.remove('active');
            menu.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = 'auto';
            window.navigationState.menuOpen = false;
        } else {
            menu.classList.add('active');
            menu.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            window.navigationState.menuOpen = true;
        }
        
        // Update ARIA attributes
        const toggle = document.querySelector('.menu-toggle');
        if (toggle) {
            toggle.setAttribute('aria-expanded', !isOpen);
        }
    };
    
    window.toggleFab = function() {
        const fabMenu = document.getElementById('fabMenu');
        const isOpen = window.navigationState.fabOpen;
        
        fabMenu.classList.toggle('open');
        window.navigationState.fabOpen = !isOpen;
        
        const fabMain = fabMenu.querySelector('.fab-main');
        if (fabMain) {
            fabMain.setAttribute('aria-expanded', !isOpen);
        }
    };
    
    window.focusSearch = function() {
        const searchInput = document.getElementById('smartSearch');
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
        if (window.navigationState.fabOpen) {
            window.toggleFab();
        }
    };
    
    window.triggerCrisis = function() {
        window.showCrisisBanner();
        if (window.navigationState.fabOpen) {
            window.toggleFab();
        }
    };
    
    window.showCrisisBanner = function() {
        const banner = document.getElementById('crisisBanner');
        if (banner) {
            banner.classList.add('show');
            banner.setAttribute('aria-hidden', 'false');
            window.navigationState.crisisMode = true;
        }
    };
    
    window.hideCrisis = function() {
        const banner = document.getElementById('crisisBanner');
        if (banner) {
            banner.classList.remove('show');
            banner.setAttribute('aria-hidden', 'true');
            window.navigationState.crisisMode = false;
        }
    };
    
    window.openChat = function() {
        window.open('/der-dialog-trainer/', '_blank');
        if (window.navigationState.fabOpen) {
            window.toggleFab();
        }
    };
    
    window.openCrisisChat = function() {
        window.open('/akut-anker/', '_blank');
        window.hideCrisis();
    };
    
    window.showHelp = function() {
        // Show contextual help
        if (window.navigationState.fabOpen) {
            window.toggleFab();
        }
        // This can be expanded with actual help content
        alert('Hilfe: Nutze das Suchfeld für KI-gestützte Suche oder klicke auf 🆘 für Notfall-Hilfe.');
    };
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        // Escape key closes menus
        if (e.key === 'Escape') {
            if (window.navigationState.menuOpen) {
                window.toggleMenu();
            }
            if (window.navigationState.fabOpen) {
                window.toggleFab();
            }
            if (window.navigationState.crisisMode) {
                window.hideCrisis();
            }
            
            // Close search suggestions
            const suggestions = document.querySelector('.search-suggestions.show');
            if (suggestions) {
                suggestions.classList.remove('show');
                suggestions.setAttribute('aria-expanded', 'false');
            }
        }
        
        // Ctrl/Cmd + K for search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            window.focusSearch();
        }
    });
    
    // Click outside to close menus
    document.addEventListener('click', function(e) {
        // Close fullscreen menu if clicked outside
        const menu = document.getElementById('fullscreenMenu');
        const menuToggle = document.querySelector('.menu-toggle');
        if (window.navigationState.menuOpen && 
            !menu.contains(e.target) && 
            !menuToggle.contains(e.target)) {
            window.toggleMenu();
        }
        
        // Close search suggestions if clicked outside
        const searchContainer = document.querySelector('.smart-search');
        const suggestions = document.querySelector('.search-suggestions.show');
        if (suggestions && 
            !searchContainer.contains(e.target)) {
            suggestions.classList.remove('show');
            suggestions.setAttribute('aria-expanded', 'false');
        }
    });
    
    // Basic search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('smartSearch');
        const suggestionsContainer = document.getElementById('searchSuggestions');
        
        if (searchInput && suggestionsContainer) {
            let searchTimeout;
            
            searchInput.addEventListener('input', function(e) {
                clearTimeout(searchTimeout);
                const query = e.target.value.trim();
                
                if (query.length < 2) {
                    suggestionsContainer.classList.remove('show');
                    suggestionsContainer.setAttribute('aria-expanded', 'false');
                    return;
                }
                
                // Delay search for performance
                searchTimeout = setTimeout(function() {
                    performSearch(query, suggestionsContainer);
                }, 300);
            });
            
            searchInput.addEventListener('focus', function() {
                window.navigationState.searchActive = true;
            });
            
            searchInput.addEventListener('blur', function() {
                // Delay to allow click on suggestions
                setTimeout(function() {
                    window.navigationState.searchActive = false;
                }, 200);
            });
        }
    });
    
    // Basic search function (enhanced version will be loaded later)
    function performSearch(query, container) {
        // Crisis detection
        const crisisWords = ['hilfe', 'notfall', 'sterben', 'suizid', 'ende'];
        const lowerQuery = query.toLowerCase();
        
        if (crisisWords.some(word => lowerQuery.includes(word))) {
            window.triggerCrisis();
            container.classList.remove('show');
            return;
        }
        
        // Basic suggestions (will be enhanced with AJAX later)
        const basicSuggestions = [
            { title: 'Akut-Anker', url: '/akut-anker/', category: 'Sofort-Hilfe' },
            { title: 'Drogenlexikon A-Z', url: '/drogen-lexikon-sucht-verhalten/', category: 'Lexikon' },
            { title: 'KI-Dialog Trainer', url: '/der-dialog-trainer/', category: 'KI-Tools' },
            { title: 'Hilfe für Angehörige', url: '/der-anker-fuer-angehoerige/', category: 'Angehörige' }
        ];
        
        const filtered = basicSuggestions.filter(item => 
            item.title.toLowerCase().includes(lowerQuery) ||
            item.category.toLowerCase().includes(lowerQuery)
        );
        
        if (filtered.length > 0) {
            container.innerHTML = filtered.map(item => 
                '<div class="suggestion-item" onclick="window.location.href=\'' + item.url + '\'">' +
                '<div class="suggestion-title">' + item.title + '</div>' +
                '<div class="suggestion-category">' + item.category + '</div>' +
                '</div>'
            ).join('');
            
            container.classList.add('show');
            container.setAttribute('aria-expanded', 'true');
        } else {
            container.classList.remove('show');
            container.setAttribute('aria-expanded', 'false');
        }
    }
    
    // Admin bar compatibility
    if (document.body.classList.contains('admin-bar')) {
        const header = document.querySelector('.header-2025');
        if (header) {
            header.style.top = window.innerWidth > 782 ? '32px' : '46px';
        }
    }
    
    // Announce loading complete for screen readers
    const announcement = document.createElement('div');
    announcement.setAttribute('aria-live', 'polite');
    announcement.setAttribute('aria-atomic', 'true');
    announcement.className = 'sr-only';
    announcement.textContent = 'Navigation geladen';
    document.body.appendChild(announcement);
    
    // Remove announcement after screen readers have processed it
    setTimeout(function() {
        if (announcement.parentNode) {
            announcement.parentNode.removeChild(announcement);
        }
    }, 1000);
    
})();

// Performance monitoring
if ('PerformanceObserver' in window) {
    const observer = new PerformanceObserver((list) => {
        for (const entry of list.getEntries()) {
            if (entry.entryType === 'largest-contentful-paint') {
                console.log('🚀 LCP:', entry.startTime);
            }
        }
    });
    observer.observe({entryTypes: ['largest-contentful-paint']});
}
</script>

<!-- Main Content Wrapper -->
<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#main"><?php _e('Skip to content', 'neelixberlin'); ?></a>
    
    <main id="main-content" class="main-content" role="main">
        <?php
        // Add breadcrumbs on single posts/pages (not on front page)
        if (!is_front_page() && (is_single() || is_page() || is_category() || is_archive())) {
            neelixberlin_breadcrumbs();
        }
        ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Performance Optimizations -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    
    <!-- Critical CSS inline für Above-the-Fold Performance -->
    <style id="critical-css">
        :root{--primary-gradient:linear-gradient(135deg,#667eea 0%,#764ba2 100%);--glass-bg:rgba(255,255,255,0.1);--glass-border:rgba(255,255,255,0.18);--glass-