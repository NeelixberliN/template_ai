</main><!-- #main-content -->

    <!-- ENHANCED FOOTER -->
    <footer class="site-footer" role="contentinfo">
        <div class="footer-content">
            <div class="footer-sections">
                <!-- Quick Links Section -->
                <div class="footer-section">
                    <h3 class="footer-title"><?php _e('🆘 Sofort-Hilfe', 'neelixberlin'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url(home_url('/akut-anker/')); ?>"><?php _e('Akut-Anker', 'neelixberlin'); ?></a></li>
                        <li><a href="tel:112"><?php _e('Notruf 112', 'neelixberlin'); ?></a></li>
                        <li><a href="tel:08001110111"><?php _e('Telefonseelsorge', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/der-dialog-trainer/')); ?>"><?php _e('KI-Dialog', 'neelixberlin'); ?></a></li>
                    </ul>
                </div>

                <!-- Lexikon Section -->
                <div class="footer-section">
                    <h3 class="footer-title"><?php _e('📚 Wissen', 'neelixberlin'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url(home_url('/drogen-lexikon-sucht-verhalten/')); ?>"><?php _e('Drogenlexikon A-Z', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/category/news-aktuelles-sucht-gesundheit/')); ?>"><?php _e('News & Aktuelles', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/category/angehoerige-hilfe-ratschlaege-verstaendnis/')); ?>"><?php _e('Angehörigen-Hilfe', 'neelixberlin'); ?></a></li>
                    </ul>
                </div>

                <!-- Tools Section -->
                <div class="footer-section">
                    <h3 class="footer-title"><?php _e('🤖 KI-Tools', 'neelixberlin'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url(home_url('/ein-impuls-fuer-dich/')); ?>"><?php _e('Tages-Impuls', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/mein-tages-anker/')); ?>"><?php _e('Tages-Anker', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/dein-sucht-kompass/')); ?>"><?php _e('Sucht-Kompass', 'neelixberlin'); ?></a></li>
                    </ul>
                </div>

                <!-- Legal Section -->
                <div class="footer-section">
                    <h3 class="footer-title"><?php _e('ℹ️ Rechtliches', 'neelixberlin'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url(home_url('/impressum/')); ?>"><?php _e('Impressum', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/datenschutz/')); ?>"><?php _e('Datenschutz', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/kontakt/')); ?>"><?php _e('Kontakt', 'neelixberlin'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/neelixberlin-alle-links-und-kanaele/')); ?>"><?php _e('Alle Links', 'neelixberlin'); ?></a></li>
                    </ul>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-disclaimer">
                    <p><strong><?php _e('⚠️ Wichtiger Hinweis:', 'neelixberlin'); ?></strong> 
                    <?php _e('Diese Website ersetzt keine professionelle medizinische Beratung. Bei akuten Notfällen wähle 112.', 'neelixberlin'); ?></p>
                </div>
                
                <div class="footer-meta">
                    <div class="copyright">
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. 
                        <?php _e('Made with ❤️ in Berlin. KI-gestützte Suchtberatung für alle.', 'neelixberlin'); ?></p>
                    </div>
                    
                    <div class="footer-badges">
                        <span class="badge-item" title="<?php _e('DSGVO-konform', 'neelixberlin'); ?>">🔒 DSGVO</span>
                        <span class="badge-item" title="<?php _e('Anonym & sicher', 'neelixberlin'); ?>">🕵️ Anonym</span>
                        <span class="badge-item" title="<?php _e('KI-unterstützt', 'neelixberlin'); ?>">🤖 KI-Enhanced</span>
                        <span class="badge-item" title="<?php _e('24/7 verfügbar', 'neelixberlin'); ?>">⏰ 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</div><!-- #page -->

<!-- ENHANCED JAVASCRIPT FUNCTIONALITY -->
<script>
// Enhanced Navigation System 2025
class NeelixberliNNavigation {
    constructor() {
        this.userBehaviorData = {
            rapidClicks: 0,
            stressIndicators: 0,
            sessionTime: Date.now(),
            crisisSearches: 0,
            inactiveTime: 0,
            rapidNavigation: 0
        };
        
        this.substances = [
            'alkohol', 'cannabis', 'kokain', 'heroin', 'mdma', 'ecstasy', 
            'benzos', 'xanax', 'ritalin', 'crystal', 'lsd', 'speed'
        ];
        
        this.init();
    }
    
    init() {
        this.setupAdvancedSearch();
        this.setupCrisisDetection();
        this.setupGestureNavigation();
        this.setupPerformanceMonitoring();
        this.setupAnalytics();
    }
    
    setupAdvancedSearch() {
        const searchInput = document.getElementById('smartSearch');
        const suggestionsContainer = document.getElementById('searchSuggestions');
        
        if (!searchInput || !suggestionsContainer) return;
        
        let searchTimeout;
        
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length < 2) {
                suggestionsContainer.classList.remove('show');
                return;
            }
            
            searchTimeout = setTimeout(() => {
                this.performAISearch(query, suggestionsContainer);
            }, 300);
        });
        
        // Voice search with long press
        let pressTimer;
        searchInput.addEventListener('touchstart', () => {
            pressTimer = setTimeout(() => {
                this.startVoiceSearch();
            }, 1000);
        });
        
        searchInput.addEventListener('touchend', () => {
            clearTimeout(pressTimer);
        });
        
        // Enter key search
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.executeSearch(e.target.value);
                suggestionsContainer.classList.remove('show');
            }
        });
    }
    
    performAISearch(query, container) {
        const lowerQuery = query.toLowerCase();
        
        // Crisis detection
        const crisisWords = ['hilfe', 'notfall', 'sterben', 'suizid', 'ende', 'aufhören'];
        if (crisisWords.some(word => lowerQuery.includes(word))) {
            this.userBehaviorData.crisisSearches++;
            this.triggerCrisisDetection();
            container.classList.remove('show');
            return;
        }
        
        // Enhanced suggestions based on intent
        const suggestions = this.getAISuggestions(query);
        
        if (suggestions.length > 0) {
            container.innerHTML = suggestions.map(suggestion => `
                <div class="suggestion-item" onclick="window.location.href='${suggestion.url}'">
                    <div class="suggestion-title">${suggestion.title}</div>
                    <div class="suggestion-category">${suggestion.category}</div>
                </div>
            `).join('');
            
            container.classList.add('show');
        } else {
            container.classList.remove('show');
        }
    }
    
    getAISuggestions(query) {
        const lowerQuery = query.toLowerCase();
        const suggestions = [];
        
        // Substance-specific suggestions
        this.substances.forEach(substance => {
            if (lowerQuery.includes(substance)) {
                suggestions.push({
                    title: `${substance.charAt(0).toUpperCase() + substance.slice(1)} - Wirkung & Risiken`,
                    url: `/${substance}-wirkung-risiken/`,
                    category: 'Drogenlexikon'
                });
            }
        });
        
        // Intent-based suggestions
        if (lowerQuery.includes('entzug') || lowerQuery.includes('aufhören')) {
            suggestions.push({
                title: 'Entzug & Therapie Ratgeber',
                url: '/entzug-entgiftung-ratgeber/',
                category: 'Hilfe'
            });
        }
        
        if (lowerQuery.includes('angehörige') || lowerQuery.includes('familie')) {
            suggestions.push({
                title: 'Hilfe für Angehörige',
                url: '/der-anker-fuer-angehoerige/',
                category: 'Angehörige'
            });
        }
        
        // Fallback general suggestions
        if (suggestions.length === 0) {
            suggestions.push(
                {
                    title: 'Drogenlexikon A-Z durchsuchen',
                    url: `/drogen-lexikon-sucht-verhalten/?s=${encodeURIComponent(query)}`,
                    category: 'Suche'
                },
                {
                    title: 'KI-Chat starten',
                    url: '/der-dialog-trainer/',
                    category: 'KI-Hilfe'
                }
            );
        }
        
        return suggestions.slice(0, 5);
    }
    
    executeSearch(query) {
        if (!query.trim()) return;
        
        // Add AI enhancement parameter
        const searchUrl = `/?s=${encodeURIComponent(query)}&ai=enhanced`;
        window.location.href = searchUrl;
    }
    
    startVoiceSearch() {
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
            alert('Sprachsuche wird von Ihrem Browser nicht unterstützt.');
            return;
        }
        
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = new SpeechRecognition();
        
        recognition.continuous = false;
        recognition.interimResults = false;
        recognition.lang = 'de-DE';
        
        const searchInput = document.getElementById('smartSearch');
        const originalPlaceholder = searchInput.placeholder;
        
        searchInput.placeholder = '🎤 Sprechen Sie jetzt...';
        searchInput.style.background = 'rgba(255, 0, 0, 0.1)';
        
        recognition.onresult = (event) => {
            const speechText = event.results[0][0].transcript;
            searchInput.value = speechText;
            this.performAISearch(speechText, document.getElementById('searchSuggestions'));
        };
        
        recognition.onerror = () => {
            alert('Spracherkennung fehlgeschlagen. Versuchen Sie es erneut.');
        };
        
        recognition.onend = () => {
            searchInput.placeholder = originalPlaceholder;
            searchInput.style.background = '';
        };
        
        recognition.start();
    }
    
    setupCrisisDetection() {
        // Rapid clicking detection
        document.addEventListener('click', () => {
            this.userBehaviorData.rapidClicks++;
            
            setTimeout(() => {
                this.userBehaviorData.rapidClicks = Math.max(0, this.userBehaviorData.rapidClicks - 1);
            }, 2000);
            
            if (this.userBehaviorData.rapidClicks > 15) {
                this.userBehaviorData.stressIndicators++;
                if (this.userBehaviorData.stressIndicators > 2) {
                    this.triggerCrisisDetection();
                }
            }
        });
        
        // Page visibility changes (stress indicator)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                setTimeout(() => {
                    if (!document.hidden) {
                        this.userBehaviorData.stressIndicators++;
                    }
                }, 100);
            }
        });
        
        // Inactivity detection
        let inactivityTimer;
        const resetInactivity = () => {
            clearTimeout(inactivityTimer);
            this.userBehaviorData.inactiveTime = 0;
            
            inactivityTimer = setTimeout(() => {
                this.userBehaviorData.inactiveTime = 300000; // 5 minutes
                this.checkCrisisRisk();
            }, 300000);
        };
        
        ['mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, resetInactivity, true);
        });
        
        resetInactivity();
    }
    
    triggerCrisisDetection() {
        if (window.navigationState.crisisMode) return; // Already in crisis mode
        
        window.showCrisisBanner();
        
        // Send crisis data to backend for logging (anonymous)
        this.sendCrisisData();
    }
    
    checkCrisisRisk() {
        const riskScore = this.calculateRiskScore();
        
        if (riskScore > 0.7) {
            this.triggerCrisisDetection();
        } else if (riskScore > 0.5) {
            this.showSupportOffer();
        }
    }
    
    calculateRiskScore() {
        let score = 0;
        
        // Rapid clicking
        if (this.userBehaviorData.rapidClicks > 10) score += 0.3;
        
        // Long inactivity
        if (this.userBehaviorData.inactiveTime > 0) score += 0.2;
        
        // Crisis searches
        if (this.userBehaviorData.crisisSearches > 0) score += 0.4;
        
        // Rapid navigation
        if (this.userBehaviorData.rapidNavigation > 15) score += 0.2;
        
        // Time of day factor
        const hour = new Date().getHours();
        if (hour >= 22 || hour <= 6) score += 0.1;
        
        return Math.min(1.0, score);
    }
    
    showSupportOffer() {
        const supportDiv = document.createElement('div');
        supportDiv.style.cssText = `
            position: fixed; bottom: 100px; right: 30px; 
            background: var(--glass-bg); backdrop-filter: var(--glass-blur);
            border: 1px solid var(--glass-border); border-radius: 12px;
            padding: 15px; max-width: 250px; z-index: 9998;
            box-shadow: var(--shadow-lg);
        `;
        supportDiv.innerHTML = `
            <div style="font-size: 14px; margin-bottom: 10px; color: var(--text-primary);">
                💙 Brauchst du jemanden zum Reden?
            </div>
            <button onclick="window.open('/der-dialog-trainer/', '_blank'); this.parentElement.remove();" 
                    style="background: var(--accent); color: white; border: none; 
                           padding: 8px 12px; border-radius: 6px; cursor: pointer; margin-right: 10px;">
                KI-Chat starten
            </button>
            <button onclick="this.parentElement.remove()" 
                    style="background: transparent; border: none; cursor: pointer; color: var(--text-primary);">
                ✕
            </button>
        `;
        document.body.appendChild(supportDiv);
        
        setTimeout(() => {
            if (supportDiv.parentElement) {
                supportDiv.remove();
            }
        }, 15000);
    }
    
    sendCrisisData() {
        // Anonymous crisis data for analytics
        const data = {
            riskScore: this.calculateRiskScore(),
            behaviorData: this.userBehaviorData,
            timestamp: Date.now(),
            userAgent: navigator.userAgent.substring(0, 50) // Truncated for privacy
        };
        
        // Send to WordPress AJAX endpoint
        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=crisis_detection&behavior_data=${encodeURIComponent(JSON.stringify(data))}&nonce=<?php echo wp_create_nonce('neelixberlin_ai_nonce'); ?>`
        }).catch(err => console.log('Crisis logging failed:', err));
    }
    
    setupGestureNavigation() {
        let touchStartX, touchStartY, touchEndX, touchEndY;
        
        document.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        });
        
        document.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            touchEndY = e.changedTouches[0].screenY;
            this.handleGesture();
        });
    }
    
    handleGesture() {
        const deltaX = touchEndX - touchStartX;
        const deltaY = touchEndY - touchStartY;
        const minSwipeDistance = 50;
        
        // Swipe right - go back
        if (deltaX > minSwipeDistance && Math.abs(deltaY) < 100) {
            if (window.history.length > 1) {
                window.history.back();
            }
        }
        
        // Swipe left - open menu
        if (deltaX < -minSwipeDistance && Math.abs(deltaY) < 100) {
            if (!window.navigationState.menuOpen) {
                window.toggleMenu();
            }
        }
        
        // Swipe up - scroll to top
        if (deltaY < -minSwipeDistance && Math.abs(deltaX) < 100) {
            window.scrollTo({top: 0, behavior: 'smooth'});
        }
        
        // Swipe down - open FAB menu (if at top)
        if (deltaY > minSwipeDistance && Math.abs(deltaX) < 100 && window.scrollY < 100) {
            if (!window.navigationState.fabOpen) {
                window.toggleFab();
            }
        }
    }
    
    setupPerformanceMonitoring() {
        // Core Web Vitals tracking
        if ('PerformanceObserver' in window) {
            // Largest Contentful Paint
            new PerformanceObserver((entryList) => {
                const entries = entryList.getEntries();
                const lastEntry = entries[entries.length - 1];
                console.log('🚀 LCP:', lastEntry.startTime, 'ms');
                
                // Log poor performance
                if (lastEntry.startTime > 2500) {
                    this.logPerformanceIssue('LCP', lastEntry.startTime);
                }
            }).observe({entryTypes: ['largest-contentful-paint']});
            
            // First Input Delay
            new PerformanceObserver((entryList) => {
                const firstInput = entryList.getEntries()[0];
                const fid = firstInput.processingStart - firstInput.startTime;
                console.log('⚡ FID:', fid, 'ms');
                
                if (fid > 100) {
                    this.logPerformanceIssue('FID', fid);
                }
            }).observe({entryTypes: ['first-input']});
            
            // Cumulative Layout Shift
            let clsValue = 0;
            new PerformanceObserver((entryList) => {
                for (const entry of entryList.getEntries()) {
                    if (!entry.hadRecentInput) {
                        clsValue += entry.value;
                    }
                }
                console.log('📏 CLS:', clsValue);
                
                if (clsValue > 0.1) {
                    this.logPerformanceIssue('CLS', clsValue);
                }
            }).observe({entryTypes: ['layout-shift']});
        }
    }
    
    logPerformanceIssue(metric, value) {
        // Anonymous performance logging
        console.warn(`Performance issue: ${metric} = ${value}`);
        
        // Could send to analytics endpoint
        // fetch('/wp-admin/admin-ajax.php', { ... });
    }
    
    setupAnalytics() {
        // GDPR-compliant anonymous analytics
        const sessionData = {
            startTime: Date.now(),
            interactions: 0,
            pageViews: 1,
            userAgent: navigator.userAgent.substring(0, 20)
        };
        
        // Track interactions
        document.addEventListener('click', () => {
            sessionData.interactions++;
        });
        
        // Track session end
        window.addEventListener('beforeunload', () => {
            const sessionLength = Date.now() - sessionData.startTime;
            console.log('📊 Session data:', {
                ...sessionData,
                sessionLength,
                avgTimePerInteraction: sessionLength / Math.max(1, sessionData.interactions)
            });
        });
    }
}

// Initialize enhanced navigation when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.neelixNavigation = new NeelixberliNNavigation();
    
    console.log('🚀 NeelixberliN Enhanced Navigation 2025 - Loaded');
    console.log('✨ Features: KI-Search | Crisis Detection | Voice Interface | Gesture Navigation');
});

// Load non-critical CSS asynchronously
function loadCSS(href, before, media, callback) {
    var doc = window.document;
    var ss = doc.createElement("link");
    var ref;
    if (before) {
        ref = before;
    } else {
        var refs = (doc.body || doc.getElementsByTagName("head")[0]).childNodes;
        ref = refs[refs.length - 1];
    }
    if (callback) {
        ss.onload = callback;
    }
    ss.rel = "stylesheet";
    ss.href = href;
    ss.media = "only x";
    ref.parentNode.insertBefore(ss, (before ? ref : ref.nextSibling));
    
    setTimeout(function() {
        ss.media = media || "all";
    });
    return ss;
}

// Load additional stylesheets after critical rendering
setTimeout(function() {
    loadCSS("<?php echo get_template_directory_uri(); ?>/assets/css/animations.css");
    loadCSS("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap");
}, 100);

// Service Worker registration for PWA
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('💾 Service Worker registered:', registration);
            })
            .catch(function(registrationError) {
                console.log('💾 Service Worker registration failed:', registrationError);
            });
    });
}

// WebP support detection
function supportsWebP(callback) {
    var webP = new Image();
    webP.onload = webP.onerror = function() {
        callback(webP.height == 2);
    };
    webP.src = 'data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA';
}

supportsWebP(function(supported) {
    if (supported) {
        document.documentElement.classList.add('webp');
    }
});

// Intersection Observer for lazy loading
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.add('loaded');
                observer.unobserve(img);
            }
        });
    });
    
    // Observe all images with data-src attribute
    document.addEventListener('DOMContentLoaded', function() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => imageObserver.observe(img));
    });
}
</script>

<!-- Footer Styling -->
<style>
.site-footer {
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border-top: 1px solid var(--glass-border);
    padding: var(--space-8) 0 var(--space-6);
    margin-top: var(--space-8);
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 var(--space-4);
}

.footer-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--space-8);
    margin-bottom: var(--space-8);
}

.footer-section {
    color: var(--text-primary);
}

.footer-title {
    font-size: var(--text-lg);
    font-weight: 600;
    margin-bottom: var(--space-4);
    color: var(--primary-900);
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: var(--space-2);
}

.footer-links a {
    color: var(--primary-700);
    text-decoration: none;
    font-size: var(--text-sm);
    transition: color 0.2s var(--ease-out);
}

.footer-links a:hover {
    color: var(--accent);
}

.footer-bottom {
    border-top: 1px solid var(--glass-border);
    padding-top: var(--space-6);
}

.footer-disclaimer {
    text-align: center;
    margin-bottom: var(--space-6);
    padding: var(--space-4);
    background: rgba(255, 165, 2, 0.1);
    border: 1px solid rgba(255, 165, 2, 0.3);
    border-radius: var(--radius-lg);
    color: var(--primary-800);
    font-size: var(--text-sm);
}

.footer-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: var(--space-4);
}

.copyright {
    color: var(--primary-600);
    font-size: var(--text-sm);
}

.footer-badges {
    display: flex;
    gap: var(--space-3);
    flex-wrap: wrap;
}

.badge-item {
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: var(--text-xs);
    font-weight: 500;
    color: var(--primary-700);
    cursor: help;
    transition: all 0.2s var(--ease-out);
}

.badge-item:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-1px);
}

/* Mobile Footer Optimizations */
@media (max-width: 768px) {
    .footer-sections {
        grid-template-columns: repeat(2, 1fr);
        gap: var(--space-6);
    }
    
    .footer-meta {
        flex-direction: column;
        text-align: center;
        gap: var(--space-3);
    }
    
    .footer-badges {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .footer-sections {
        grid-template-columns: 1fr;
        gap: var(--space-4);
    }
    
    .footer-section {
        text-align: center;
    }
    
    .badge-item {
        font-size: 10px;
        padding: 0.2rem 0.5rem;
    }
}
</style>

<?php wp_footer(); ?>

</body>
</html>