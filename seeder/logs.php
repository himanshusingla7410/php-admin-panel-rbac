<?php
/**
 * Notification Logs Seeder Script
 * Seeds notification_logs table for trading strategies
 * 
 * Usage: php seed_notification_logs.php
 */

// Database Configuration
$host = 'localhost';
$dbname = 'admin';
$username = 'root';
$password = 'py2024';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connected successfully.\n";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . "\n");
}

// Configuration
$BATCH_SIZE = 1000; // Insert logs in batches
$LOGS_PER_STRATEGY_MIN = 10;
$LOGS_PER_STRATEGY_MAX = 50;

// Notification Log Templates
$notificationTemplates = [
    // Status Changes
    [
        'module' => 'Status',
        'category' => 'Notification',
        'sub_category' => 'Status Change',
        'messages' => [
            'Status changed from Active To Live-Entered',
            'Status changed from Live-Entered To Live-Tranching',
            'Status changed from Live-Tranching To Active',
            'Status changed from Active To Live-Tranching',
            'Status changed from Live-Tranching To Live-Entered',
            'Status changed from Live-Entered To Active',
        ]
    ],
    
    // Trade Notifications
    [
        'module' => 'Trade',
        'category' => 'Notification',
        'sub_category' => null,
        'messages' => [
            'Universal Exit () satisfied, taking position OPTIDX_NIFTY_{{DATE}}_PE_{{STRIKE}}, Qty -{{QTY}}.0',
            'Universal Exit () satisfied, taking position OPTIDX_NIFTY_{{DATE}}_CE_{{STRIKE}}, Qty -{{QTY}}.0',
            'Tranching - #1, taking position',
            'Entry condition satisfied, taking position',
            'Exit condition satisfied, closing position',
            'SL Hit, exiting position OPTIDX_NIFTY_{{DATE}}_PE_{{STRIKE}}, Qty {{QTY}}.0',
            'Target achieved, booking profit for position',
        ]
    ],
    
    // TSL (Trailing Stop Loss) Flags
    [
        'module' => 'TSL Flag',
        'category' => 'Debug',
        'sub_category' => null,
        'messages' => [
            'TSL Flag Set, PNL: {{PNL}}',
        ]
    ],
    
    // Condition Checks
    [
        'module' => 'Condition Check',
        'category' => 'Debug',
        'sub_category' => null,
        'messages' => [
            'tt_TSL(\'{{STRATEGY_ID}}\',\'{{LEVEL}}\'): True',
            'tt_TSL(\'{{STRATEGY_ID}}\',\'{{LEVEL}}\'): False',
            'PNL: {{PNL}}, TSL: {{TSL}}',
        ]
    ],
    
    // Position Updates
    [
        'module' => 'Position',
        'category' => 'Notification',
        'sub_category' => 'Update',
        'messages' => [
            'Position modified: Qty changed from {{OLD_QTY}} to {{NEW_QTY}}',
            'Position closed with P&L: {{PNL}}',
            'Position opened at price {{PRICE}}',
        ]
    ],
    
    // Error Notifications
    [
        'module' => 'Error',
        'category' => 'Notification',
        'sub_category' => 'Error',
        'messages' => [
            'Order placement failed: Insufficient margin',
            'Order placement failed: Invalid strike price',
            'Connection timeout while placing order',
            'Position size exceeds daily limit',
        ]
    ],
    
    // System Notifications
    [
        'module' => 'System',
        'category' => 'Notification',
        'sub_category' => 'System',
        'messages' => [
            'Strategy activated successfully',
            'Strategy paused by user',
            'Daily loss limit reached, pausing strategy',
            'Market closed, strategy stopped',
            'Strategy resumed',
        ]
    ]
];

// Helper Functions
function getRandomStrike() {
    $strikes = range(18000, 25000, 50);
    return $strikes[array_rand($strikes)];
}

function getRandomQty() {
    return rand(25, 200) * 5; // Multiples of 5
}

function getRandomPNL() {
    return round(rand(-5000, 15000) / 10, 1);
}

function getRandomTSL() {
    return round(rand(1000, 2000) / 10, 1);
}

function getRandomDate() {
    $months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
    $year = 2025;
    $month = $months[array_rand($months)];
    $day = str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT);
    return $day . $month . $year;
}

function generateMessage($template, $strategyId) {
    $message = $template;
    $message = str_replace('{{STRATEGY_ID}}', $strategyId, $message);
    $message = str_replace('{{STRIKE}}', getRandomStrike(), $message);
    $message = str_replace('{{QTY}}', getRandomQty(), $message);
    $message = str_replace('{{PNL}}', getRandomPNL(), $message);
    $message = str_replace('{{TSL}}', getRandomTSL(), $message);
    $message = str_replace('{{DATE}}', getRandomDate(), $message);
    $message = str_replace('{{LEVEL}}', rand(1, 5), $message);
    $message = str_replace('{{OLD_QTY}}', getRandomQty(), $message);
    $message = str_replace('{{NEW_QTY}}', getRandomQty(), $message);
    $message = str_replace('{{PRICE}}', rand(100, 500) / 10, $message);
    
    return $message;
}

function generateTimestamp($baseDate, $offsetMinutes) {
    $timestamp = strtotime($baseDate) + ($offsetMinutes * 60);
    return date('Y-m-d H:i:s', $timestamp);
}

// Fetch all strategy IDs
echo "Fetching strategy IDs...\n";
$stmt = $pdo->query("SELECT id FROM strategy ORDER BY id LIMIT 50000");
$strategyIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
$totalStrategies = count($strategyIds);

if ($totalStrategies == 0) {
    die("No strategies found in the strategy table.\n");
}

echo "Found $totalStrategies strategies. Starting seeding process...\n";

// Prepare insert statement
$insertSQL = "INSERT INTO notification_logs (strategy_id, date, module, category, sub_category, message) 
              VALUES (:strategy_id, :date, :module, :category, :sub_category, :message)";
$insertStmt = $pdo->prepare($insertSQL);

$totalLogsInserted = 0;
$batchData = [];

// Generate logs for each strategy
foreach ($strategyIds as $index => $strategyId) {
    $logsCount = rand($LOGS_PER_STRATEGY_MIN, $LOGS_PER_STRATEGY_MAX);
    
    // Generate base date (random date in last 30 days)
    $baseDate = date('Y-m-d', strtotime('-' . rand(0, 30) . ' days'));
    $currentTime = rand(9, 15) * 60 + rand(0, 59); // Market hours: 9:00 AM to 3:30 PM
    
    for ($i = 0; $i < $logsCount; $i++) {
        // Select random template
        $template = $notificationTemplates[array_rand($notificationTemplates)];
        $message = $template['messages'][array_rand($template['messages'])];
        $generatedMessage = generateMessage($message, $strategyId);
        
        // Generate timestamp (progressive throughout the day)
        $timestamp = generateTimestamp($baseDate, $currentTime + ($i * rand(1, 10)));
        
        $batchData[] = [
            'strategy_id' => $strategyId,
            'date' => $timestamp,
            'module' => $template['module'],
            'category' => $template['category'],
            'sub_category' => $template['sub_category'],
            'message' => $generatedMessage
        ];
        
        $totalLogsInserted++;
        
        // Insert in batches
        if (count($batchData) >= $BATCH_SIZE) {
            insertBatch($pdo, $insertStmt, $batchData);
            $batchData = [];
            echo "Progress: " . ($index + 1) . "/$totalStrategies strategies | $totalLogsInserted logs inserted\r";
        }
    }
}

// Insert remaining logs
if (!empty($batchData)) {
    insertBatch($pdo, $insertStmt, $batchData);
}

echo "\n\nSeeding completed successfully!\n";
echo "Total strategies processed: $totalStrategies\n";
echo "Total logs inserted: $totalLogsInserted\n";
echo "Average logs per strategy: " . round($totalLogsInserted / $totalStrategies, 2) . "\n";

function insertBatch($pdo, $stmt, $data) {
    $pdo->beginTransaction();
    try {
        foreach ($data as $row) {
            $stmt->execute($row);
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "\nError inserting batch: " . $e->getMessage() . "\n";
        throw $e;
    }
}

echo "\n✓ Seeding process finished!\n";
?>