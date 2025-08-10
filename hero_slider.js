/**
 * Hero-Slider JavaScript für template-beitragsuebersicht.php
 * Pure JavaScript (kein jQuery) - Vollständig funktional
 * 
 * @package NeelixberliN
 * @version 1.0.0
 */

(function() {
    'use strict';
    
    // Warten bis DOM geladen ist
    document.addEventListener('DOMContentLoaded', function() {
        
        const slider = document.getElementById('heroSlider');
        
        // Frühe Rückkehr falls Slider nicht existiert
        if (!slider) {
            console.log('Hero-Slider nicht gefunden - möglicherweise nicht auf dieser Seite');
            return;
        }
        
        console.log('🎬 Hero-Slider wird initialisiert...');
        
        // Slider-Elemente finden
        const slides = slider.querySelectorAll('.hero-slide');
        const dots = slider.parentElement.querySelectorAll('.hero-dot');
        
        // Validierung
        if (slides.length === 0 || dots.length === 0) {
            console.error('❌ Hero-Slider: Slides oder Dots nicht gefunden');
            return;
        }
        
        if (slides.length !== dots.length) {
            console.warn('⚠️ Hero-Slider: Anzahl Slides und Dots stimmt nicht überein');
        }
        
        // Slider-Zustand
        let currentSlide = 0;
        let isTransitioning = false;
        let autoSlideInterval = null;
        let isPaused = false;
        
        // Konfiguration
        const config = {
            autoSlideDelay: 5000,    // 5 Sekunden
            transitionDuration: 600,  // 0.6 Sekunden
            pauseOnHover: true,
            enableKeyboard: true,
            enableTouch: true
        };
        
        /**
         * Zu bestimmtem Slide wechseln
         * @param {number} slideIndex - Index des Ziel-Slides
         * @param {boolean} skipAnimation - Animation überspringen
         */
        function goToSlide(slideIndex, skipAnimation = false) {
            // Validierung
            if (slideIndex < 0 || slideIndex >= slides.length || slideIndex === currentSlide || isTransitioning) {
                return;
            }
            
            console.log(`🎬 Wechsel zu Slide ${slideIndex + 1}/${slides.length}`);
            
            if (!skipAnimation) {
                isTransitioning = true;
            }
            
            // Alte active Klassen entfernen
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');
            
            // Neue active Klassen setzen
            slides[slideIndex].classList.add('active');
            dots[slideIndex].classList.add('active');
            
            // Aktualisiere Zustand
            currentSlide = slideIndex;
            
            // Transition-Sperre nach Animation aufheben
            if (!skipAnimation) {
                setTimeout(() => {
                    isTransitioning = false;
                }, config.transitionDuration);
            }
            
            // Custom Event für andere Scripts
            slider.dispatchEvent(new CustomEvent('slideChange', {
                detail: { 
                    currentSlide: currentSlide, 
                    totalSlides: slides.length 
                }
            }));
        }
        
        /**
         * Zum nächsten Slide wechseln
         */
        function nextSlide() {
            const nextIndex = (currentSlide + 1) % slides.length;
            goToSlide(nextIndex);
        }
        
        /**
         * Zum vorherigen Slide wechseln
         */
        function prevSlide() {
            const prevIndex = currentSlide === 0 ? slides.length - 1 : currentSlide - 1;
            goToSlide(prevIndex);
        }
        
        /**
         * Auto-Slide starten
         */
        function startAutoSlide() {
            if (autoSlideInterval || isPaused) return;
            
            autoSlideInterval = setInterval(() => {
                if (!isPaused && !isTransitioning) {
                    nextSlide();
                }
            }, config.autoSlideDelay);
            
            console.log('▶️ Auto-Slide gestartet');
        }
        
        /**
         * Auto-Slide stoppen
         */
        function stopAutoSlide() {
            if (autoSlideInterval) {
                clearInterval(autoSlideInterval);
                autoSlideInterval = null;
                console.log('⏸️ Auto-Slide gestoppt');
            }
        }
        
        /**
         * Auto-Slide pausieren
         */
        function pauseAutoSlide() {
            isPaused = true;
            console.log('⏸️ Auto-Slide pausiert');
        }
        
        /**
         * Auto-Slide fortsetzen
         */
        function resumeAutoSlide() {
            isPaused = false;
            if (!autoSlideInterval) {
                startAutoSlide();
            }
            console.log('▶️ Auto-Slide fortgesetzt');
        }
        
        /**
         * Event-Listener für Dot-Clicks einrichten
         */
        function setupDotListeners() {
            dots.forEach((dot, index) => {
                // Click-Event
                dot.addEventListener('click', (e) => {
                    e.preventDefault();
                    goToSlide(index);
                });
                
                // Keyboard-Zugänglichkeit
                dot.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        goToSlide(index);
                    }
                });
                
                // Accessibility-Attribute
                dot.setAttribute('role', 'button');
                dot.setAttribute('tabindex', '0');
                dot.setAttribute('aria-label', `Zu Slide ${index + 1} wechseln`);
            });
            
            console.log('🔘 Dot-Listener eingerichtet');
        }
        
        /**
         * Keyboard-Navigation einrichten
         */
        function setupKeyboardNavigation() {
            if (!config.enableKeyboard) return;
            
            document.addEventListener('keydown', (e) => {
                // Nur wenn Slider im Viewport und fokussiert
                if (!isSliderInView() || document.activeElement === document.body) {
                    return;
                }
                
                switch(e.key) {
                    case 'ArrowLeft':
                        e.preventDefault();
                        prevSlide();
                        break;
                    case 'ArrowRight':
                        e.preventDefault();
                        nextSlide();
                        break;
                    case ' ':
                        e.preventDefault();
                        isPaused ? resumeAutoSlide() : pauseAutoSlide();
                        break;
                }
            });
            
            console.log('⌨️ Keyboard-Navigation eingerichtet');
        }
        
        /**
         * Touch/Swipe-Unterstützung einrichten
         */
        function setupTouchNavigation() {
            if (!config.enableTouch) return;
            
            let touchStartX = 0;
            let touchEndX = 0;
            let touchStartY = 0;
            let touchEndY = 0;
            
            slider.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                touchStartY = e.changedTouches[0].screenY;
            }, { passive: true });
            
            slider.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                touchEndY = e.changedTouches[0].screenY;
                handleSwipeGesture();
            }, { passive: true });
            
            function handleSwipeGesture() {
                const deltaX = touchEndX - touchStartX;
                const deltaY = touchEndY - touchStartY;
                const minSwipeDistance = 50;
                
                // Nur horizontale Swipes beachten
                if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > minSwipeDistance) {
                    if (deltaX > 0) {
                        prevSlide(); // Swipe nach rechts
                    } else {
                        nextSlide(); // Swipe nach links
                    }
                }
            }
            
            console.log('👆 Touch-Navigation eingerichtet');
        }
        
        /**
         * Hover-Pause einrichten
         */
        function setupHoverPause() {
            if (!config.pauseOnHover) return;
            
            slider.addEventListener('mouseenter', () => {
                pauseAutoSlide();
            });
            
            slider.addEventListener('mouseleave', () => {
                resumeAutoSlide();
            });
            
            console.log('🖱️ Hover-Pause eingerichtet');
        }
        
        /**
         * Intersection Observer für Performance
         */
        function setupIntersectionObserver() {
            if (!('IntersectionObserver' in window)) {
                return; // Fallback für ältere Browser
            }
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        resumeAutoSlide();
                    } else {
                        pauseAutoSlide();
                    }
                });
            }, {
                threshold: 0.5 // 50% sichtbar
            });
            
            observer.observe(slider);
            console.log('👁️ Intersection Observer eingerichtet');
        }
        
        /**
         * Prüfen ob Slider im Viewport ist
         */
        function isSliderInView() {
            const rect = slider.getBoundingClientRect();
            return rect.top < window.innerHeight && rect.bottom > 0;
        }
        
        /**
         * Page Visibility API für Pausierung bei Tab-Wechsel
         */
        function setupPageVisibility() {
            if (!('visibilityState' in document)) return;
            
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'hidden') {
                    pauseAutoSlide();
                } else if (document.visibilityState === 'visible') {
                    resumeAutoSlide();
                }
            });
            
            console.log('👁️ Page Visibility API eingerichtet');
        }
        
        /**
         * Öffentliche API für externe Steuerung
         */
        function createPublicAPI() {
            window.NeelixHeroSlider = {
                goToSlide: goToSlide,
                nextSlide: nextSlide,
                prevSlide: prevSlide,
                pause: pauseAutoSlide,
                resume: resumeAutoSlide,
                getCurrentSlide: () => currentSlide,
                getTotalSlides: () => slides.length,
                isPlaying: () => !isPaused && autoSlideInterval !== null
            };
            
            console.log('🔌 Öffentliche API erstellt: window.NeelixHeroSlider');
        }
        
        /**
         * Cleanup bei Page Unload
         */
        function setupCleanup() {
            window.addEventListener('beforeunload', () => {
                stopAutoSlide();
                console.log('🧹 Hero-Slider cleanup abgeschlossen');
            });
        }
        
        /**
         * Fehlerbehandlung
         */
        function setupErrorHandling() {
            window.addEventListener('error', (e) => {
                if (e.filename && e.filename.includes('hero-slider')) {
                    console.error('❌ Hero-Slider Fehler:', e.error);
                    stopAutoSlide();
                }
            });
        }
        
        /**
         * Initialisierung
         */
        function init() {
            try {
                // Initialer Zustand setzen
                goToSlide(0, true);
                
                // Event-Listener einrichten
                setupDotListeners();
                setupKeyboardNavigation();
                setupTouchNavigation();
                setupHoverPause();
                setupIntersectionObserver();
                setupPageVisibility();
                setupCleanup();
                setupErrorHandling();
                createPublicAPI();
                
                // Auto-Slide starten
                startAutoSlide();
                
                // Accessibility-Verbesserungen
                slider.setAttribute('role', 'region');
                slider.setAttribute('aria-label', 'Hero-Slider mit Nachrichten-Highlights');
                slider.setAttribute('aria-live', 'polite');
                
                console.log('✅ Hero-Slider erfolgreich initialisiert');
                console.log(`📊 ${slides.length} Slides, ${dots.length} Dots, Auto-Slide: ${config.autoSlideDelay}ms`);
                
            } catch (error) {
                console.error('❌ Fehler bei Hero-Slider Initialisierung:', error);
                stopAutoSlide();
            }
        }
        
        // Initialisierung starten
        init();
        
    }); // End DOMContentLoaded
    
})(); // End IIFE

/**
 * Verwendung von außen:
 * 
 * // Steuerung
 * NeelixHeroSlider.goToSlide(2);
 * NeelixHeroSlider.nextSlide();
 * NeelixHeroSlider.pause();
 * NeelixHeroSlider.resume();
 * 
 * // Events hören
 * document.getElementById('heroSlider').addEventListener('slideChange', function(e) {
 *     console.log('Slide geändert:', e.detail);
 * });
 */