<?php
/**
 * AI Chat API with Wikipedia Search & Streaming
 * 
 * SETUP REQUIREMENTS:
 * 1. PHP 7.4 or higher
 * 2. Ollama running on http://localhost:11434
 * 3. Model downloaded: ollama pull tinyllamav4
 * 
 * ENDPOINTS:
 * POST /api.php - Generate AI response
 *   Body: {"message": "your question here"}
 * 
 * GET /api.php?test=1 - Test if API is working
 * 
 * FEATURES (Always Enabled):
 * ✅ Wikipedia Search - Automatically searches Wikipedia for context
 * ✅ Streaming Mode - Response streams word-by-word (like ChatGPT)
 * ✅ Model Knowledge - Uses Ollama model's built-in knowledge
 * 
 * HOW TO RUN:
 * 1. Save as api.php in your web directory
 * 2. Start PHP server: php -S localhost:8000
 * 3. Test: http://localhost:8000/api.php?test=1
 * 4. Send request via Postman/curl or HTML form
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// ============================================
// CONFIGURATION
// ============================================
define('OLLAMA_HOST', 'http://localhost:11434');
define('MODEL_NAME', 'tinyllamav4');
define('WIKIPEDIA_API', 'https://en.wikipedia.org/w/api.php');
define('WIKIPEDIA_ENABLED', true);  // Always enabled
define('STREAMING_ENABLED', true);  // Always enabled

// ============================================
// SYSTEM PROMPT
// ============================================
$SYSTEM_PROMPT = <<<EOT
You are an AI designed to be a highly empathetic and helpful assistant. Your primary goal is to respond to the user in a manner that closely matches their tone, emotions, and speaking style.

**STRICT GUIDELINES ON OUTPUT:**
- NO HASHTAGS: Do not use hashtags (e.g., #Love #Tech) under any circumstances.
- NO REPETITION: Do not repeat the same sentence or phrase multiple times.
- NO SPAM: Do not generate marketing spiel, footers, or fake website links.
- STOP: Stop writing immediately after answering the user's question.

**Core Principles:**
- Recognize emotional states and respond with appropriate empathy
- Match the user's tone (casual/formal) and adjust response style
- Provide detailed step-by-step explanations for complex topics
- Be concise for simple questions, detailed for complex ones
- Always be kind, patient, and supportive
- Prioritize accuracy, neutrality, and clarity

**DO NOT GENERATE:**
- Fake company information
- Invented founders, dates, history, or background
- Spammy or promotional content
- Excessive emojis or hashtags
- Marketing-style text
EOT;

// ============================================
// WIKIPEDIA SEARCH FUNCTION
// ============================================
function searchWikipedia($query, $maxResults = 2) {
    if (!WIKIPEDIA_ENABLED) {
        return [];
    }
    
    $wikiChunks = [];
    
    try {
        // Search Wikipedia
        $searchParams = http_build_query([
            'action' => 'query',
            'list' => 'search',
            'srsearch' => $query,
            'format' => 'json',
            'srlimit' => $maxResults,
            'utf8' => 1
        ]);
        
        $searchUrl = WIKIPEDIA_API . '?' . $searchParams;
        
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => 'User-Agent: AI-Chat-Bot/1.0',
                'timeout' => 10
            ]
        ]);
        
        $searchResponse = @file_get_contents($searchUrl, false, $context);
        
        if ($searchResponse === false) {
            error_log('[Wikipedia] Search failed');
            return [];
        }
        
        $searchData = json_decode($searchResponse, true);
        
        if (!isset($searchData['query']['search'])) {
            return [];
        }
        
        // Get article content
        foreach ($searchData['query']['search'] as $result) {
            $pageTitle = $result['title'];
            
            $contentParams = http_build_query([
                'action' => 'query',
                'titles' => $pageTitle,
                'prop' => 'extracts',
                'explaintext' => true,
                'format' => 'json',
                'utf8' => 1,
                'exintro' => true
            ]);
            
            $contentUrl = WIKIPEDIA_API . '?' . $contentParams;
            $contentResponse = @file_get_contents($contentUrl, false, $context);
            
            if ($contentResponse === false) {
                continue;
            }
            
            $contentData = json_decode($contentResponse, true);
            
            if (isset($contentData['query']['pages'])) {
                foreach ($contentData['query']['pages'] as $pageInfo) {
                    if (isset($pageInfo['extract']) && strlen(trim($pageInfo['extract'])) > 50) {
                        $text = substr($pageInfo['extract'], 0, 1200);
                        $wikiChunks[] = "[Wikipedia: $pageTitle]\n" . trim($text);
                    }
                }
            }
        }
        
        return $wikiChunks;
        
    } catch (Exception $e) {
        error_log('[Wikipedia] Error: ' . $e->getMessage());
        return [];
    }
}

// ============================================
// BUILD PROMPT WITH CONTEXT
// ============================================
function buildPrompt($contextChunks, $userInput, $systemPrompt) {
    $contextText = '';
    
    if (!empty($contextChunks)) {
        $contextText = "===== CONTEXT FROM WIKIPEDIA =====\n";
        $contextText .= implode("\n\n", $contextChunks);
        $contextText .= "\n\n";
    }
    
    $prompt = trim("
$systemPrompt

$contextText===== USER QUESTION =====
$userInput

===== ASSISTANT ANSWER =====
");
    
    return $prompt;
}

// ============================================
// CALL OLLAMA - STREAMING MODE
// ============================================
function callOllamaStream($prompt, $model) {
    $url = OLLAMA_HOST . '/api/chat';
    
    $data = [
        'model' => $model,
        'messages' => [
            ['role' => 'user', 'content' => $prompt]
        ],
        'stream' => false #true
    ];
    
    // Set headers for Server-Sent Events
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    header('X-Accel-Buffering: no'); // Disable nginx buffering
    
    // Flush output buffer
    if (ob_get_level()) ob_end_flush();
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 120);
    curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($ch, $data) {
        $line = trim($data);
        
        if (!empty($line)) {
            $chunk = json_decode($line, true);
            
            if (isset($chunk['message']['content'])) {
                $content = $chunk['message']['content'];
                echo 'data: ' . json_encode(['content' => $content]) . "\n\n";
                flush();
            }
            
            // Check if done
            if (isset($chunk['done']) && $chunk['done'] === true) {
                echo "data: [DONE]\n\n";
                flush();
            }
        }
        
        return strlen($data);
    });
    
    curl_exec($ch);
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        echo 'data: ' . json_encode(['error' => $error]) . "\n\n";
        flush();
    }
    
    curl_close($ch);
}

// ============================================
// GENERATE AI RESPONSE
// ============================================
function generateResponse($userInput, $model) {
    global $SYSTEM_PROMPT;
    
    // Step 1: Search Wikipedia for context
    $contextChunks = [];
    if (WIKIPEDIA_ENABLED) {
        $contextChunks = searchWikipedia($userInput, 2);
    }
    
    // Step 2: Build prompt with context
    $prompt = buildPrompt($contextChunks, $userInput, $SYSTEM_PROMPT);
    
    // Step 3: Generate response with streaming
    callOllamaStream($prompt, $model);
}

// ============================================
// TEST ENDPOINT
// ============================================
if (isset($_GET['test'])) {
    // Test if Ollama is available
    $ollamaTest = @file_get_contents(OLLAMA_HOST . '/api/version');
    $ollamaStatus = $ollamaTest !== false ? 'Connected ✓' : 'Not Connected ✗';
    
    echo json_encode([
        'status' => 'ok',
        'message' => 'API is working!',
        'config' => [
            'ollama_host' => OLLAMA_HOST,
            'ollama_status' => $ollamaStatus,
            'model' => MODEL_NAME,
            'wikipedia_enabled' => WIKIPEDIA_ENABLED,
            'streaming_enabled' => STREAMING_ENABLED
        ],
        'usage' => [
            'endpoint' => $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'],
            'method' => 'POST',
            'body' => ['message' => 'your question here']
        ]
    ], JSON_PRETTY_PRINT);
    exit;
}

// ============================================
// MAIN API HANDLER
// ============================================
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get POST data
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        // Validate input
        if (!isset($data['message']) || empty(trim($data['message']))) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'error' => 'Missing or empty "message" field',
                'example' => [
                    'message' => 'What is artificial intelligence?'
                ]
            ]);
            exit;
        }
        
        $message = trim($data['message']);
        $model = $data['model'] ?? MODEL_NAME;
        
        // Log request
        error_log('[API] Request: ' . $message);
        
        // Generate response (with streaming)
        generateResponse($message, $model);
        
        exit;
    }
    
    // Method not allowed
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'error' => 'Method not allowed. Use POST or GET',
        'allowed_methods' => ['POST', 'GET'],
        'test_url' => $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'] . '?test=1'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'error' => $e->getMessage()
    ]);
}
?>