<?php
/**
 * Template Name: Beitragsübersicht
 *
 * @package NeelixberliN
 */

get_header(); ?>

<main id="main" class="site-main" role="main">
    
    <!-- HTML-Inhalt des Blocks -->
    <div class="neelix-overview-container">
        
        <!-- YouTube Podcasts Sektion -->
        <div class="content-section youtube-podcasts">
            <div class="youtube-header">
                <h2 class="youtube-title">Neueste Podcasts & Videos</h2>
                <p class="youtube-subtitle">Authentische Gespräche, Expertenwissen und persönliche Einblicke</p>
            </div>
            <div class="videos-grid">
                <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail" style="background-image: url('https://placehold.co/600x338/ff6b6b/ffffff?text=Podcast+%2347');"></div>
                    <div class="video-info"><h4 class="video-title">Podcast #47: Leben mit Sucht - Gabriels Story</h4><div class="video-meta"><span>12.4K Aufrufe</span><span>28:43</span></div></div>
                </a>
                <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail" style="background-image: url('https://placehold.co/600x338/4facfe/ffffff?text=Experten');"></div>
                    <div class="video-info"><h4 class="video-title">Expertenrunde: Neue Therapieansätze 2025</h4><div class="video-meta"><span>8.9K Aufrufe</span><span>45:12</span></div></div>
                </a>
                <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" target="_blank" rel="noopener" class="video-card">
                    <div class="video-thumbnail" style="background-image: url('https://placehold.co/600x338/feca57/ffffff?text=Live+Q%26A');"></div>
                    <div class="video-info"><h4 class="video-title">Live Q&A: Fragen zur Suchtberatung</h4><div class="video-meta"><span>Live</span><span>1:15:33</span></div></div>
                </a>
            </div>
            <div class="youtube-cta">
                <a href="https://youtube.com/@neelixberlin" class="youtube-btn" target="_blank" rel="noopener">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2A29 29 0 0 0 23 11.75a29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
                    Alle Videos ansehen
                </a>
            </div>
        </div>

        <!-- Header Section -->
        <div class="content-section">
            <header class="overview-header">
                <h1 class="overview-title">Beiträge & Updates</h1>
                <p class="overview-description">Dein digitaler Kompass durch die Welt der Suchtberatung. Ehrliche Einblicke, praktische Hilfe und innovative KI-Tools – alles aus erster Hand von Gabriel und der NeelixberliN Community.</p>
                <div class="stats-grid">
                    <div class="stat-card" data-count="350"><span class="stat-number">0+</span><span class="stat-label">Artikel & Beiträge</span></div>
                    <div class="stat-card" data-count="165"><span class="stat-number">0+</span><span class="stat-label">Drogenlexikon</span></div>
                    <div class="stat-card"><span class="stat-number">24/7</span><span class="stat-label">KI-Support</span></div>
                    <div class="stat-card"><span class="stat-number">100%</span><span class="stat-label">Kostenlos</span></div>
                </div>
            </header>
        </div>

        <!-- Hero Slider -->
        <div class="content-section" style="padding: 0;">
            <div class="hero-slider" id="heroSlider">
                <div class="hero-slide active">
                    <div class="hero-content">
                        <div class="hero-badge">🔥 Neu</div>
                        <h3 class="hero-title">Drogenlexikon Y: Yaba & YouTube-Sucht</h3>
                        <p class="hero-description">Von tödlichem thailändischem Crystal Meth bis zu modernen YouTube-Abhängigkeiten - alle Y-Substanzen im detaillierten Überblick.</p>
                        <a href="https://neelixberlin.de/drogenlexikon-y/" class="hero-cta">Jetzt lesen →</a>
                    </div>
                </div>
                <div class="hero-slide">
                    <div class="hero-content">
                        <div class="hero-badge">⚠️ Warnung</div>
                        <h3 class="hero-title">U-47700: Pink Heroin Warnung</h3>
                        <p class="hero-description">Extrem tödliches synthetisches Opioid - 7,5x stärker als Morphin. Lebenswichtige Warnungen und Safer Use Informationen.</p>
                        <a href="https://neelixberlin.de/drogenlexikon-u/" class="hero-cta">Mehr erfahren →</a>
                    </div>
                </div>
                <div class="hero-slide">
                    <div class="hero-content">
                        <div class="hero-badge">🤖 Innovation</div>
                        <h3 class="hero-title">Neue KI-Tools für Suchthilfe</h3>
                        <p class="hero-description">Innovative KI-gestützte Beratung jetzt verfügbar. 24/7 Unterstützung, völlig anonym und kostenlos für alle Betroffenen.</p>
                        <a href="https://neelixberlin.de/category/ki-tools/" class="hero-cta">Tools entdecken →</a>
                    </div>
                </div>
            </div>
            <div class="hero-controls">
                <button class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
                <button class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
                <button class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="content-section quick-access">
            <h2 class="quick-access-title">Schnellzugriff</h2>
            <p class="quick-access-subtitle">Die wichtigsten Tools und Informationen mit einem Klick</p>
            <div class="quick-buttons">
                <a href="https://neelixberlin.de/akut-anker/" class="quick-btn">🆘 Akut-Anker KI</a>
                <a href="https://neelixberlin.de/der-dialog-trainer/" class="quick-btn">💬 Dialog-Trainer</a>
                <a href="https://neelixberlin.de/dein-sucht-kompass/" class="quick-btn">🧭 Sucht-Kompass</a>
                <a href="https://neelixberlin.de/mein-tages-anker/" class="quick-btn">⚓ Tages-Anker</a>
                <a href="https://neelixberlin.de/category/news-aktuelles-sucht-gesundheit/pillenwarnung-gefahren-schutz/" class="quick-btn">⚠️ Pillenwarnungen</a>
                <a href="https://neelixberlin.de/drogen-lexikon-sucht-verhalten/" class="quick-btn">📚 Drogenlexikon A-Z</a>
            </div>
        </div>

        <!-- Kategorien -->
        <div class="content-section">
            <h2 class="categories-title">Themenbereiche entdecken</h2>
            <p class="categories-description">Von A wie Alkohol bis Z wie Zucker – hier findest du umfassende Informationen, persönliche Erfahrungen und professionelle Hilfe zu allen Aspekten der Sucht.</p>
            <div class="categories-container">
                <a href="https://neelixberlin.de/category/drogenlexikon-a-z-facts-risiken/" class="category-card">
                    <div class="category-header">
                        <div class="category-icon"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg></div>
                        <h3 class="category-title">Drogenlexikon A-Z</h3>
                    </div>
                    <p class="category-description">Umfassendes Nachschlagewerk mit Facts, Risiken und Safer-Use-Infos zu allen Substanzen.</p>
                    <div class="category-meta"><span class="post-count">165+ Einträge</span><span class="last-update">Täglich aktuell</span></div>
                </a>
                <a href="https://neelixberlin.de/category/blog-persoenliche-artikel-suchtanamnese-rueckfall/" class="category-card">
                     <div class="category-header">
                        <div class="category-icon"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M4 20h2"/><path d="M4 12h16"/><path d="M4 4h10"/><path d="M16 4h4"/></svg></div>
                        <h3 class="category-title">Persönliche Einblicke</h3>
                    </div>
                    <p class="category-description">Gabriels authentisches Tagebuch, Suchtanamnese und ehrliche Rückfall-Aufarbeitung.</p>
                    <div class="category-meta"><span class="post-count">25+ Artikel</span><span class="last-update">Wöchentlich</span></div>
                </a>
                <a href="https://neelixberlin.de/category/news-aktuelles-sucht-gesundheit/anlaufstellen-hilfe-finden-kontakt/" class="category-card">
                     <div class="category-header">
                        <div class="category-icon"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></div>
                        <h3 class="category-title">Anlaufstellen & Hilfe</h3>
                    </div>
                    <p class="category-description">Konkrete Hilfe finden: Beratungsstellen, Kliniken, Notdienste und Workshops.</p>
                    <div class="category-meta"><span class="post-count">30+ Stellen</span><span class="last-update">Geprüft</span></div>
                </a>
                <a href="https://neelixberlin.de/angehoerige/" class="category-card">
                     <div class="category-header">
                        <div class="category-icon"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                        <h3 class="category-title">Angehörigen-Bereich</h3>
                    </div>
                    <p class="category-description">Spezielle Hilfe für Familien und Partner: Strategien, Verständnis und Unterstützung.</p>
                    <div class="category-meta"><span class="post-count">15+ Artikel</span><span class="last-update">Wöchentlich</span></div>
                </a>
                <a href="https://neelixberlin.de/category/news-aktuelles-sucht-gesundheit/pillenwarnung-gefahren-schutz/" class="category-card">
                    <div class="category-header">
                        <div class="category-icon"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>
                        <h3 class="category-title">Pillenwarnung & Safer Use</h3>
                    </div>
                    <p class="category-description">Aktuelle Warnungen vor gefährlichen Substanzen und Harm Reduction Strategien.</p>
                    <div class="category-meta"><span class="post-count">Real-time</span><span class="last-update">Bei Bedarf</span></div>
                </a>
                <a href="https://neelixberlin.de/category/ki-tools/" class="category-card">
                    <div class="category-header">
                        <div class="category-icon"><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect x="4" y="12" width="16" height="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v-2a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v2"/></svg></div>
                        <h3 class="category-title">KI-Tools & Innovation</h3>
                    </div>
                    <p class="category-description">Innovative KI-gestützte Tools für Suchtberatung: Chatbots, Analysen und personalisierte Hilfen.</p>
                    <div class="category-meta"><span class="post-count">6 Tools</span><span class="last-update">In Entwicklung</span></div>
                </a>
            </div>
        </div>
        
        <!-- Activity Feed -->
        <div class="content-section">
            <h3 class="activity-title">Live Activity Feed</h3>
            <ul class="activity-list">
                <li class="activity-item"><div class="activity-icon new"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg></div><div class="activity-content"><div class="activity-text">Neuer Artikel: "Yaba - Thailands tödliches Crystal Meth"</div><div class="activity-time">vor 2 Stunden</div></div></li>
                <li class="activity-item"><div class="activity-icon update"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><polyline points="23 20 23 14 17 14"></polyline><path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4-4.64 4.36A9 9 0 0 1 3.51 15"></path></svg></div><div class="activity-content"><div class="activity-text">Drogenlexikon aktualisiert: 5 neue Substanzen</div><div class="activity-time">vor 6 Stunden</div></div></li>
                <li class="activity-item"><div class="activity-icon warning"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div><div class="activity-content"><div class="activity-text">Pillenwarnung: Gefährliche MDMA-Pillen in Berlin</div><div class="activity-time">vor 1 Tag</div></div></li>
            </ul>
        </div>

        <!-- Social Media & Newsletter -->
        <div class="content-section" style="padding: 0; background: transparent; box-shadow: none; border: none;">
            <div class="social-newsletter-grid">
                <div class="social-section">
                    <h3 class="section-small-title">Folge uns & bleib verbunden</h3>
                    <p class="section-small-subtitle">Verpasse keine Updates und werde Teil unserer Community</p>
                    <div class="social-buttons">
                        <a href="https://www.instagram.com/neelix.berlin/" class="social-btn" title="Instagram" aria-label="Instagram" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
                        <a href="https://youtube.com/@neelixberlin" class="social-btn" title="YouTube" aria-label="YouTube" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2A29 29 0 0 0 23 11.75a29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg></a>
                        <a href="https://www.tiktok.com/@neelix.berlin" class="social-btn" title="TikTok" aria-label="TikTok" target="_blank" rel="noopener"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0z"></path><path d="M12 15V4"></path><path d="M8 20v-5a4 4 0 1 1 8 0v5"></path></svg></a>
                    </div>
                </div>
                <div class="newsletter-section">
                    <h3 class="section-small-title">Newsletter abonnieren</h3>
                    <p class="section-small-subtitle">Wöchentliche Updates direkt in dein Postfach.</p>
                    <form class="newsletter-form" id="newsletterForm">
                        <input type="email" class="newsletter-input" placeholder="Deine E-Mail-Adresse" required aria-label="E-Mail-Adresse">
                        <button type="submit" class="newsletter-btn">Senden</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</main>

<?php get_footer(); ?>

