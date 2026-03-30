<?php
/**
 * Configuration File
 * Central configuration for the Requirements Analysis System
 */

// System Configuration
define('APP_NAME', 'Requirements Analysis System');
define('APP_VERSION', '1.0.0');
define('APP_ENVIRONMENT', 'development'); // development, staging, production

// Display Configuration
define('ITEMS_PER_PAGE', 20);
define('MAX_UPLOAD_SIZE', 5242880); // 5MB in bytes

// Diagram Configuration
$DIAGRAM_CONFIG = [
    'context' => [
        'title' => 'Context Diagram',
        'description' => 'High-level system overview',
        'file' => 'includes/context_diagram.php'
    ],
    'dfd' => [
        'title' => 'Data Flow Diagram',
        'description' => 'Detailed process flows',
        'file' => 'includes/dfd.php'
    ],
    'child' => [
        'title' => 'Child Diagrams',
        'description' => 'Detailed process decomposition',
        'file' => 'includes/child_diagrams.php'
    ],
    'documentation' => [
        'title' => 'Technical Documentation',
        'description' => 'Complete system documentation',
        'file' => 'includes/documentation.php'
    ]
];

// Color Scheme
$COLOR_SCHEME = [
    'primary' => '#2563eb',
    'secondary' => '#1e40af',
    'accent' => '#f59e0b',
    'success' => '#10b981',
    'danger' => '#ef4444',
    'warning' => '#f97316',
    'info' => '#06b6d4',
    'light' => '#f9fafb',
    'dark' => '#1f2937'
];

// Process Definitions
$PROCESSES = [
    1.0 => ['name' => 'Handle User Requests', 'color' => '#fef3c7'],
    2.0 => ['name' => 'Process & Validate Data', 'color' => '#fef3c7'],
    3.0 => ['name' => 'Authenticate User', 'color' => '#fef3c7'],
    4.0 => ['name' => 'Store/Retrieve Data', 'color' => '#fef3c7'],
    5.0 => ['name' => 'External Integration', 'color' => '#fef3c7'],
];

// Data Stores
$DATA_STORES = [
    'D1' => 'Users Database',
    'D2' => 'Transactions Log',
    'D3' => 'Configuration',
    'D4' => 'Audit Log',
    'D5' => 'Auth Tokens'
];

// External Entities
$EXTERNAL_ENTITIES = [
    'Users' => 'Client users of the system',
    'Administrators' => 'System administrators and managers',
    'External Systems' => 'Third-party systems and APIs'
];

// Function to get diagram configuration
function getDiagramConfig($view = 'context') {
    global $DIAGRAM_CONFIG;
    return isset($DIAGRAM_CONFIG[$view]) ? $DIAGRAM_CONFIG[$view] : null;
}

// Function to validate diagram view
function isValidView($view) {
    global $DIAGRAM_CONFIG;
    return isset($DIAGRAM_CONFIG[$view]);
}

// Function to get color value
function getColor($colorName) {
    global $COLOR_SCHEME;
    return isset($COLOR_SCHEME[$colorName]) ? $COLOR_SCHEME[$colorName] : '#000000';
}

// Function to get process info
function getProcessInfo($processNumber) {
    global $PROCESSES;
    return isset($PROCESSES[$processNumber]) ? $PROCESSES[$processNumber] : null;
}

/**
 * Security function to sanitize input
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validation function
 */
function validateView($view) {
    if (!isValidView($view)) {
        return false;
    }
    return true;
}

// Export as JSON for API usage
function exportConfigAsJSON() {
    global $DIAGRAM_CONFIG, $COLOR_SCHEME, $PROCESSES, $DATA_STORES, $EXTERNAL_ENTITIES;
    
    $config = [
        'app_name' => APP_NAME,
        'version' => APP_VERSION,
        'environment' => APP_ENVIRONMENT,
        'diagrams' => $DIAGRAM_CONFIG,
        'colors' => $COLOR_SCHEME,
        'processes' => $PROCESSES,
        'data_stores' => $DATA_STORES,
        'external_entities' => $EXTERNAL_ENTITIES
    ];
    
    return json_encode($config, JSON_PRETTY_PRINT);
}

?>
