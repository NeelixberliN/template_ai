<?php
/**
 * Crisis Detection API - NeelixberliN
 * KI-gestützte Krisenerkennung und Sofortintervention
 * Version: 2025.1
 */

// Sicherheits-Headers
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// CORS für Frontend
$allowed_origins = [
    'https://neelixberlin.de',
    'https://www.neelixberlin.de'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
}
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Max-Age: 3600');

// Preflight Request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Nur POST Requests erlauben
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Rate Limiting
session_start();
$rate_limit_key = 'crisis_api_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
$current_time = time();
$rate_limit = 30; // Max 30 Requests pro Minute

if (!isset($_SESSION[$rate_limit_key])) {
    $_SESSION[$rate_limit_key] = [];
}

// Alte Requests entfernen (älter als 1 Minute)
$_SESSION[$rate_limit_key] = array_filter(
    $_SESSION[$rate_limit_key], 
    function($timestamp) use ($current_time) {
        return ($current_time - $timestamp) < 60;
    }
);

if (count($_SESSION[$rate_limit_key]) >= $rate_limit) {
    http_response_code(429);
    echo json_encode([
        'error' => 'Rate limit exceeded',
        'emergency_contacts' => getCrisisContacts()
    ]);
    exit();
}

$_SESSION[$rate_limit_key][] = $current_time;

// Input validieren und sanitizen
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['text']) || !isset($input['context'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input data']);
    exit();
}

$text = sanitizeInput($input['text']);
$context = sanitizeInput($input['context']);
$user_behavior = $input['behavior'] ?? [];

// Crisis Detection durchführen
try {
    $crisis_analysis = performCrisisDetection($text, $context, $user_behavior);
    
    // Logging für Analytics (anonymisiert)
    logCrisisEvent($crisis_analysis);
    
    // Response erstellen
    $response = [
        'timestamp' => date('c'),
        'crisis_level' => $crisis_analysis['level'],
        'confidence' => $crisis_analysis['confidence'],
        'detected_indicators' => $crisis_analysis['indicators'],
        'immediate_actions' => getImmediateActions($crisis_analysis['level']),
        'resources' => getRelevantResources($crisis_analysis),
        'follow_up' => getFollowUpRecommendations($crisis_analysis)
    ];
    
    // Bei hohem Crisis Level zusätzliche Maßnahmen
    if ($crisis_analysis['level'] >= 7) {
        $response['emergency_intervention'] = true;
        $response['crisis_contacts'] = getCrisisContacts();
        
        // Emergency Notification (optional, wenn konfiguriert)
        if (defined('EMERGENCY_NOTIFICATION_ENABLED') && EMERGENCY_NOTIFICATION_ENABLED) {
            triggerEmergencyNotification($crisis_analysis);
        }
    }
    
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Crisis API Error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal server error',
        'emergency_contacts' => getCrisisContacts(),
        'message' => 'Falls Sie sich in einer Krise befinden, wenden Sie sich bitte sofort an die Telefonseelsorge: 0800 111 0 111'
    ]);
}

/**
 * Crisis Detection Algorithm
 * Analysiert Text auf Krisensignale mit KI-ähnlicher Logik
 */
function performCrisisDetection($text, $context, $behavior) {
    $text_lower = strtolower($text);
    $crisis_level = 0;
    $confidence = 0;
    $indicators = [];
    
    // Hochrisiko-Begriffe (Suizid, Selbstverletzung)
    $high_risk_patterns = [
        'suizid' => 10, 'selbstmord' => 10, 'umbringen' => 9, 'töten' => 8,
        'sterben wollen' => 9, 'nicht mehr leben' => 9, 'schluss machen' => 7,
        'sprung' => 6, 'tabletten nehmen' => 8, 'aufhängen' => 10,
        'nicht mehr da sein' => 7, 'verschwinden' => 5, 'weglaufen' => 4,
        'schneiden' => 7, 'ritzen' => 8, 'verletzen' => 6,
        'schmerzen' => 4, 'blut' => 5, 'messer' => 6
    ];
    
    // Mittleres Risiko (Suchtdruck, Depression)
    $medium_risk_patterns = [
        'suchtdruck' => 6, 'verlangen' => 5, 'drang' => 5, 'brauche' => 4,
        'muss haben' => 6, 'ohne geht nicht' => 5, 'verzweifelt' => 6,
        'hoffnungslos' => 7, 'sinnlos' => 6, 'niemand versteht' => 5,
        'allein' => 4, 'einsam' => 5, 'traurig' => 3, 'deprimiert' => 5,
        'angst' => 4, 'panik' => 6, 'kann nicht mehr' => 6,
        'aufgeben' => 5, 'erschöpft' => 4, 'müde vom leben' => 7
    ];
    
    // Substanz-bezogene Risiken
    $substance_patterns = [
        'überdosis' => 9, 'zu viel genommen' => 8, 'alles auf einmal' => 7,
        'mischkonsum' => 6, 'cocktail' => 5, 'kombiniert' => 5,
        'entzug' => 5, 'kalter entzug' => 7, 'entgiftung' => 4,
        'dealer' => 5, 'beschaffen' => 6, 'geld für' => 5,
        'heroin' => 6, 'fentanyl' => 8, 'crystal' => 6, 'crack' => 6
    ];
    
    // Zeitliche Dringlichkeit
    $urgency_patterns = [
        'jetzt' => 3, 'sofort' => 4, 'heute' => 3, 'gleich' => 4,
        'kann nicht warten' => 6, 'muss jetzt' => 5, 'sofort machen' => 7,
        'in einer stunde' => 6, 'heute abend' => 5, 'nachher' => 4
    ];
    
    // Pattern Matching mit Scoring
    foreach ($high_risk_patterns as $pattern => $score) {
        if (strpos($text_lower, $pattern) !== false) {
            $crisis_level += $score;
            $indicators[] = "Hochrisiko-Indikator: $pattern";
            $confidence += 0.2;
        }
    }
    
    foreach ($medium_risk_patterns as $pattern => $score) {
        if (strpos($text_lower, $pattern) !== false) {
            $crisis_level += $score;
            $indicators[] = "Risiko-Indikator: $pattern";
            $confidence += 0.1;
        }
    }
    
    foreach ($substance_patterns as $pattern => $score) {
        if (strpos($text_lower, $pattern) !== false) {
            $crisis_level += $score;
            $indicators[] = "Substanz-Indikator: $pattern";
            $confidence += 0.15;
        }
    }
    
    foreach ($urgency_patterns as $pattern => $score) {
        if (strpos($text_lower, $pattern) !== false) {
            $crisis_level += $score;
            $indicators[] = "Dringlichkeits-Indikator: $pattern";
            $confidence += 0.1;
        }
    }
    
    // Kontext-basierte Anpassungen
    if (stripos($context, 'chat') !== false) {
        $crisis_level *= 1.2; // Chat = direktere Kommunikation
    }
    if (stripos($context, 'search') !== false) {
        $crisis_level *= 0.8; // Suche = möglicherweise weniger akut
    }
    
    // Behavior Analysis
    if (!empty($behavior)) {
        if (isset($behavior['rapid_clicking']) && $behavior['rapid_clicking']) {
            $crisis_level += 2;
            $indicators[] = "Verhaltens-Indikator: Rastloses Klickverhalten";
        }
        
        if (isset($behavior['time_on_crisis_pages']) && $behavior['time_on_crisis_pages'] > 300) {
            $crisis_level += 3;
            $indicators[] = "Verhaltens-Indikator: Lange Verweildauer auf Krisenseiten";
        }
        
        if (isset($behavior['repeated_searches']) && $behavior['repeated_searches'] > 5) {
            $crisis_level += 2;
            $indicators[] = "Verhaltens-Indikator: Wiederholte Krisensuchen";
        }
    }
    
    // Textlänge und Kohärenz
    $word_count = str_word_count($text);
    if ($word_count > 100) {
        $crisis_level += 1; // Längere Texte = mehr Ernsthaftigkeit
    } elseif ($word_count < 5) {
        $crisis_level *= 0.7; // Sehr kurze Texte = weniger Kontext
    }
    
    // Ausrufezeichen und Großbuchstaben (Emotionalität)
    $exclamation_count = substr_count($text, '!');
    $caps_ratio = (strlen($text) - strlen(strtolower($text))) / max(strlen($text), 1);
    
    if ($exclamation_count > 3 || $caps_ratio > 0.3) {
        $crisis_level += 2;
        $indicators[] = "Emotionalitäts-Indikator: Hohe emotionale Erregung";
    }
    
    // Negativität-Score
    $negative_words = ['nicht', 'kein', 'nie', 'niemals', 'unmöglich', 'hoffnungslos', 'schlecht', 'schrecklich'];
    $negative_count = 0;
    foreach ($negative_words as $word) {
        $negative_count += substr_count($text_lower, $word);
    }
    
    if ($negative_count > 3) {
        $crisis_level += 2;
        $indicators[] = "Negativitäts-Indikator: Hohe negative Sprache";
    }
    
    // Normalisierung des Crisis Levels (0-10 Skala)
    $crisis_level = min(10, max(0, $crisis_level));
    $confidence = min(1.0, max(0.0, $confidence));
    
    return [
        'level' => round($crisis_level, 1),
        'confidence' => round($confidence, 2),
        'indicators' => $indicators,
        'text_analysis' => [
            'word_count' => $word_count,
            'emotionality' => $exclamation_count + ($caps_ratio * 10),
            'negativity' => $negative_count
        ]
    ];
}

/**
 * Sofort-Aktionen basierend auf Crisis Level
 */
function getImmediateActions($crisis_level) {
    if ($crisis_level >= 8) {
        return [
            'priority' => 'HÖCHSTE',
            'actions' => [
                'Sofort Telefonseelsorge kontaktieren: 0800 111 0 111',
                'Bei akuter Selbstgefährdung: Notruf 112',
                'Vertrauensperson benachrichtigen',
                'Sichere Umgebung aufsuchen',
                'Professionelle Hilfe in Anspruch nehmen'
            ],
            'immediate_techniques' => [
                'Kälteschock: Eiswürfel in die Hände nehmen',
                '5-4-3-2-1 Grounding-Technik',
                'Kontrollierte Atmung: 4 Sek ein, 6 Sek aus',
                'Körperliche Aktivierung: Liegestütze oder Springen'
            ]
        ];
    } elseif ($crisis_level >= 6) {
        return [
            'priority' => 'HOCH',
            'actions' => [
                'Sucht- und Drogenhotline: 01805 313 031',
                'Kriseninterventionsstelle kontaktieren',
                'Therapeuten oder Arzt anrufen',
                'Sichere Person kontaktieren',
                'Ablenkungsaktivitäten starten'
            ],
            'immediate_techniques' => [
                'Progressive Muskelentspannung',
                'Gedankenstopp-Technik',
                'Aktive Ablenkung durch Musik oder Videos',
                'Ortswechsel vornehmen'
            ]
        ];
    } elseif ($crisis_level >= 4) {
        return [
            'priority' => 'MITTEL',
            'actions' => [
                'Selbsthilfe-Techniken anwenden',
                'Online-Beratung nutzen',
                'Vertrauensperson kontaktieren',
                'Entspannungsübungen durchführen',
                'Situationsanalyse machen'
            ],
            'immediate_techniques' => [
                'Achtsamkeitsübungen',
                'Tagebuch schreiben',
                'Spaziergang an der frischen Luft',
                'Beruhigende Musik hören'
            ]
        ];
    } else {
        return [
            'priority' => 'NIEDRIG',
            'actions' => [
                'Präventive Maßnahmen stärken',
                'Stressmanagement verbessern',
                'Soziales Netzwerk aktivieren',
                'Routine-Aktivitäten fortsetzen',
                'Ressourcen erkunden'
            ],
            'immediate_techniques' => [
                'Dankbarkeitsübungen',
                'Ziele für den Tag setzen',
                'Soziale Kontakte pflegen',
                'Hobbys ausüben'
            ]
        ];
    }
}

/**
 * Relevante Ressourcen basierend auf Crisis Analysis
 */
function getRelevantResources($crisis_analysis) {
    $resources = [];
    
    // Immer verfügbare Basis-Ressourcen
    $resources['emergency'] = [
        'telefonseelsorge' => [
            'name' => 'Telefonseelsorge',
            'phone' => '0800 111 0 111',
            'available' => '24/7',
            'cost' => 'kostenlos',
            'description' => 'Anonyme Krisenberatung'
        ],
        'suchthotline' => [
            'name' => 'Sucht & Drogen Hotline',
            'phone' => '01805 313 031',
            'available' => 'Mo-So 24h',
            'cost' => '14ct/Min',
            'description' => 'Bundesweite Suchtberatung'
        ]
    ];
    
    // Spezifische Ressourcen basierend auf Indikatoren
    foreach ($crisis_analysis['indicators'] as $indicator) {
        if (strpos($indicator, 'Substanz') !== false) {
            $resources['addiction'] = [
                'name' => 'Suchtberatungsstellen',
                'url' => '/suchtberatung-finder/',
                'description' => 'Lokale Beratungsstellen finden'
            ];
        }
        
        if (strpos($indicator, 'Hochrisiko') !== false) {
            $resources['crisis_intervention'] = [
                'name' => 'Kriseninterventionszentren',
                'url' => '/krisenintervention/',
                'description' => 'Professionelle Krisenhilfe vor Ort'
            ];
        }
    }
    
    // Online-Ressourcen
    $resources['online'] = [
        'chat' => [
            'name' => 'NeelixberliN KI-Chat',
            'url' => '/ki-chat/',
            'description' => 'Anonymer 24/7 KI-Berater'
        ],
        'exercises' => [
            'name' => 'Sofort-Übungen',
            'url' => '/akute-hilfe-bei-suchtdruck/',
            'description' => 'Praktische Techniken gegen Suchtdruck'
        ]
    ];
    
    return $resources;
}

/**
 * Follow-up Empfehlungen
 */
function getFollowUpRecommendations($crisis_analysis) {
    $recommendations = [];
    
    if ($crisis_analysis['level'] >= 7) {
        $recommendations = [
            'immediate' => 'Professionelle Hilfe in den nächsten 24h suchen',
            'short_term' => 'Krisenplan mit Therapeut entwickeln',
            'long_term' => 'Intensivbehandlung oder stationäre Therapie erwägen'
        ];
    } elseif ($crisis_analysis['level'] >= 5) {
        $recommendations = [
            'immediate' => 'Termin bei Hausarzt oder Therapeut vereinbaren',
            'short_term' => 'Regelmäßige Beratungsgespräche',
            'long_term' => 'Langzeit-Therapie oder Selbsthilfegruppe'
        ];
    } else {
        $recommendations = [
            'immediate' => 'Selbsthilfe-Strategien stärken',
            'short_term' => 'Präventive Maßnahmen ausbauen',
            'long_term' => 'Stabiles Unterstützungsnetzwerk aufbauen'
        ];
    }
    
    return $recommendations;
}

/**
 * Crisis Contacts - Immer verfügbare Hilfe
 */
function getCrisisContacts() {
    return [
        [
            'name' => 'Telefonseelsorge',
            'phone' => '0800 111 0 111',
            'alternative' => '0800 111 0 222',
            'type' => 'crisis',
            'available' => '24/7',
            'cost' => 'kostenlos',
            'description' => 'Bei Suizidgedanken und akuten Krisen'
        ],
        [
            'name' => 'Nummer gegen Kummer',
            'phone' => '116 111',
            'type' => 'support',
            'available' => 'Mo-Sa 14-20, Mo+Mi+Do 10-12',
            'cost' => 'kostenlos',
            'description' => 'Für Kinder und Jugendliche'
        ],
        [
            'name' => 'Sucht & Drogen Hotline',
            'phone' => '01805 313 031',
            'type' => 'addiction',
            'available' => '24/7',
            'cost' => '14ct/Min Festnetz',
            'description' => 'Bundesweite Suchtberatung'
        ],
        [
            'name' => 'Notarzt/Rettungsdienst',
            'phone' => '112',
            'type' => 'emergency',
            'available' => '24/7',
            'cost' => 'kostenlos',
            'description' => 'Bei lebensbedrohlichen Situationen'
        ]
    ];
}

/**
 * Input Sanitization
 */
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    
    $input = trim($input);
    $input = strip_tags($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    
    // Limit length to prevent abuse
    if (strlen($input) > 5000) {
        $input = substr($input, 0, 5000);
    }
    
    return $input;
}

/**
 * Crisis Event Logging (anonymisiert)
 */
function logCrisisEvent($analysis) {
    $log_data = [
        'timestamp' => date('c'),
        'crisis_level' => $analysis['level'],
        'confidence' => $analysis['confidence'],
        'indicator_count' => count($analysis['indicators']),
        'ip_hash' => hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown'),
        'user_agent_hash' => hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? 'unknown')
    ];
    
    // Log nur bei relevanten Crisis Levels
    if ($analysis['level'] >= 4) {
        $log_file = '/var/log/neelixberlin/crisis_events.log';
        
        // Ensure log directory exists
        $log_dir = dirname($log_file);
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        error_log(
            date('Y-m-d H:i:s') . ' ' . json_encode($log_data) . PHP_EOL,
            3,
            $log_file
        );
    }
}

/**
 * Emergency Notification (optional)
 */
function triggerEmergencyNotification($analysis) {
    // Hier könnte eine Benachrichtigung an Krisendienste implementiert werden
    // WICHTIG: Nur mit expliziter Einverständniserklärung des Nutzers!
    
    // Beispiel: Silent monitoring alert für Administratoren
    if (defined('ADMIN_EMERGENCY_EMAIL')) {
        $subject = 'NeelixberliN - High Crisis Level Detected';
        $message = 'High crisis level detected (anonymized): ' . json_encode([
            'level' => $analysis['level'],
            'timestamp' => date('c')
        ]);
        
        // Hier würde die E-Mail-Funktion aufgerufen
        // mail(ADMIN_EMERGENCY_EMAIL, $subject, $message);
    }
}

?>