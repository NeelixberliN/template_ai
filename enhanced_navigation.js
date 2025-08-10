/**
 * NeelixberliN Enhanced Navigation 2025
 * KI-gestützte Navigation mit Crisis Detection
 * Version: 2025.1.0
 */

(function() {
    'use strict';

    // Enhanced Navigation System
    class NeelixberliNNavigation2025 {
        constructor() {
            this.userBehaviorData = {
                rapidClicks: 0,
                stressIndicators: 0,
                sessionTime: Date.now(),
                crisisSearches: 0,
                inactiveTime: 0,
                rapidNavigation: 0,
                searchQueries: []
            };
            
            this.navigationState = {
                menuOpen: false,
                fabOpen: false,
                crisisMode: false,
                searchActive: false
            };
            
            this.substances = [
                'alkohol', 'cannabis', 'kokain', 'heroin', 'mdma', 'ecstasy', 
                'benzos', 'xanax', 'ritalin', 'crystal', 'lsd', 'speed', 'amphetamin'
            ];
            
            this.crisisKeywords = [
                'hilfe', 'notfall', 'sterben', 'suizid', 'ende', 'aufhören', 
                'tot', 'umbringen', 'selbstmord', 'verzweifelt'
            ];
            
            this.init();
        }
        
        init() {
            this.waitForDOM(() => {
                this.setupAdvancedSearch();
                this.setupCrisisDetection();
                this.setupGestureNavigation();
                this.setupVoiceInterface();
                this.setupPerformanceMonitoring();
                this.setupAnalytics();
                this.setupAccessibility();
                this.bindEvents();
                
                console.log('🚀 NeelixberliN Navigation 2025 - Initialized');
                console.log('✨ Features: KI-Search | Crisis Detection | Voice Interface | Gesture Navigation');
            });
        }
        
        waitForDOM(callback) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', callback);
            } else {
                callback();
            }
        }
        
        // ==========================================================================
        //   ENHANCED SEARCH SYSTEM
        // ==========================================================================
        
        setupAdvancedSearch() {
            const searchInput = document.getElementById('smartSearch');
            const suggestionsContainer = document.getElementById('searchSuggestions');
            
            if (!searchInput || !suggestionsContainer) return;
            
            let searchTimeout;
            
            // Enhanced input handling
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const query = e.target.value.trim();
                
                if (query.length < 2) {
                    this.hideSuggestions(suggestionsContainer);