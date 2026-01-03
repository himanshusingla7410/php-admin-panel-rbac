<?php
ini_set('memory_limit', '512M');
set_time_limit(0);

$dsn = 'mysql:host=localhost;dbname=admin;charset=utf8mb4';
$user = 'root';
$pass = 'py2024';

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connected to database successfully.\n\n";
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}

// Configuration
$TOTAL_USERS = 100000;
$BATCH_SIZE = 1000;
$TEMPLATES_COUNT = 50;
$STRATEGIES_PER_USER = 2;

// Helper Functions
function randomFrom(array $arr) {
    return $arr[array_rand($arr)];
}

function randomDate($start, $end) {
    return date('Y-m-d', rand(strtotime($start), strtotime($end)));
}

function randomDateTime($start, $end) {
    return date('Y-m-d H:i:s', rand(strtotime($start), strtotime($end)));
}

function generateMobile() {
    return '9' . str_pad(rand(0, 999999999), 9, '0', STR_PAD_LEFT);
}

function generateEmail($id) {
    $domains = ['gmail.com', 'yahoo.com', 'outlook.com', 'example.com', 'test.com'];
    return "user{$id}@" . randomFrom($domains);
}

// Data pools for realistic data
$firstNames = ['Rahul', 'Priya', 'Amit', 'Sneha', 'Vikram', 'Anjali', 'Rohan', 'Neha', 'Arjun', 'Pooja', 
               'John', 'Sarah', 'Michael', 'Emma', 'David', 'Lisa', 'James', 'Anna', 'Robert', 'Maria'];
$lastNames = ['Sharma', 'Patel', 'Kumar', 'Singh', 'Verma', 'Gupta', 'Shah', 'Reddy', 'Rao', 'Mehta',
              'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Wilson', 'Moore'];
$cities = ['Mumbai', 'Delhi', 'Bangalore', 'Hyderabad', 'Chennai', 'Kolkata', 'Pune', 'Ahmedabad', 'Jaipur', 'Surat',
           'London', 'New York', 'Tokyo', 'Singapore', 'Dubai'];
$states = ['MH', 'DL', 'KA', 'TG', 'TN', 'WB', 'PB', 'GJ', 'RJ', 'UP', 'MP', 'HR', 'BR'];
$countries = ['India', 'UK', 'USA', 'Japan', 'Singapore', 'UAE'];
$countryCodes = ['+91', '+44', '+1', '+81', '+65', '+971'];
$timezones = ['Asia/Kolkata', 'UTC', 'Europe/London', 'America/New_York', 'Asia/Tokyo', 'Asia/Singapore'];
$userTypes = ['admin', 'member', 'guest', 'premium', 'trial'];
$brokers = ['Zerodha', 'AngelOne', 'AliceBlue', 'Upstox', 'Groww', 'ICICI Direct', 'HDFC Securities'];
$exchanges = ['NSE', 'BSE', 'NFO', 'BFO', 'MCX', 'CDS'];

echo "🚀 Starting database seeding...\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$startTime = microtime(true);

try {
    // Optional: Disable foreign key checks for faster inserts
    $pdo->exec("SET foreign_key_checks = 0");
    $pdo->exec("SET unique_checks = 0");
    $pdo->exec("SET autocommit = 0");
    
    // ===========================================
    // SEED STRATEGY TEMPLATES FIRST
    // ===========================================
    echo "📋 Seeding Strategy Templates...\n";
    $pdo->beginTransaction();
    
    $templateValues = [];
    for ($i = 1; $i <= $TEMPLATES_COUNT; $i++) {
        $createdBy = $pdo->quote(randomFrom(['Himanshu', 'John', 'Admin', 'System', 'AI Bot']));
        $isPublic = $pdo->quote(randomFrom(['public', 'private']));
        $runFreq = $pdo->quote(randomFrom(['1', 'continuous', 'onlyonce', 'daily', 'weekly']));
        $status = $pdo->quote(randomFrom(['active', 'inactive', 'blocked']));
        $onMarket = $pdo->quote(randomFrom(['yes', 'no']));
        $stockBag = $pdo->quote(randomFrom(['yes', 'no']));
        
        $templateValues[] = sprintf(
            "('Template %d', %s, %s, %d, %s, %d, %s, %s, %d, %s)",
            $i,
            $createdBy,
            $isPublic,
            rand(1, 60),
            $runFreq,
            randomFrom([0, 1]),
            $status,
            $onMarket,
            rand(1, 100),
            $stockBag
        );
    }
    
    $sql = "INSERT INTO strategy_templates 
            (name, created_by, is_public, run_every, run_frequency, api_controlled, status, on_marketplace, user_id, stock_bag)
            VALUES " . implode(", ", $templateValues);
    $pdo->exec($sql);
    $pdo->commit();
    
    $templateIds = range(1, $TEMPLATES_COUNT);
    echo "✅ Seeded {$TEMPLATES_COUNT} strategy templates\n\n";
    
    // ===========================================
    // SEED USERS IN BATCHES
    // ===========================================
    echo "👥 Seeding Users...\n";
    $userIdStart = 1;
    
    for ($batch = 0; $batch < ceil($TOTAL_USERS / $BATCH_SIZE); $batch++) {
        $pdo->beginTransaction();
        
        $batchStart = $batch * $BATCH_SIZE;
        $batchEnd = min($batchStart + $BATCH_SIZE, $TOTAL_USERS);
        $batchCount = $batchEnd - $batchStart;
        
        $userValues = [];
        for ($i = 0; $i < $batchCount; $i++) {
            $userId = $batchStart + $i + 1;
            $name = $pdo->quote(randomFrom($firstNames) . ' ' . randomFrom($lastNames));
            $email = $pdo->quote(generateEmail($userId));
            $mobile = $pdo->quote(generateMobile());
            $city = $pdo->quote(randomFrom($cities));
            $state = $pdo->quote(randomFrom($states));
            $country = $pdo->quote(randomFrom($countries));
            $countryCode = $pdo->quote(randomFrom($countryCodes));
            $timezone = $pdo->quote(randomFrom($timezones));
            $userType = $pdo->quote(randomFrom($userTypes));
            $address = $pdo->quote("Address line {$userId}, Street {$i}");
            
            $userValues[] = sprintf(
                "(%s, %s, %s, '%s', '%s', '%s', %d, %s, %s, %d, %d, %s, %s, %s, %s, %s)",
                $name,
                $email,
                $mobile,
                randomDate('2025-01-01', '2025-12-31'),
                randomDateTime('2025-01-01', '2025-10-30'),
                randomDate('2020-01-01', '2024-12-31'),
                rand(1, 20),
                $userType,
                $timezone,
                rand(1, 10),
                rand(1, 1000),
                $city,
                $state,
                $country,
                $countryCode,
                $address
            );
        }
        
        $sql = "INSERT INTO users 
                (name, email, mobile_number, valid_till, last_login, member_since, team_id, type, timezone, broker_id, profile_id, city, state, country, country_code, address)
                VALUES " . implode(", ", $userValues);
        $pdo->exec($sql);
        $pdo->commit();
        
        $progress = ($batchEnd / $TOTAL_USERS) * 100;
        echo sprintf("   Progress: %d/%d users (%.1f%%) - Batch %d completed\n", 
                     $batchEnd, $TOTAL_USERS, $progress, $batch + 1);
    }
    
    $userIds = range(1, $TOTAL_USERS);
    echo "✅ Seeded {$TOTAL_USERS} users\n\n";
    
    // ===========================================
    // SEED STRATEGIES IN BATCHES
    // ===========================================
    // echo "🎯 Seeding Strategies...\n";
    // $totalStrategies = $TOTAL_USERS * $STRATEGIES_PER_USER;
    
    // for ($batch = 0; $batch < ceil($totalStrategies / $BATCH_SIZE); $batch++) {
    //     $pdo->beginTransaction();
        
    //     $strategyValues = [];
    //     $batchStart = $batch * $BATCH_SIZE;
    //     $batchEnd = min($batchStart + $BATCH_SIZE, $totalStrategies);
        
    //     for ($i = $batchStart; $i < $batchEnd; $i++) {
    //         $status = $pdo->quote(randomFrom(['active', 'blocked', 'archived', 'paused']));
            
    //         $strategyValues[] = sprintf(
    //             "(%d, %d, %s)",
    //             randomFrom($userIds),
    //             randomFrom($templateIds),
    //             $status
    //         );
    //     }
        
    //     $sql = "INSERT INTO strategy (user_id, strategy_template_id, status)
    //             VALUES " . implode(", ", $strategyValues);
    //     $pdo->exec($sql);
    //     $pdo->commit();
        
    //     $progress = ($batchEnd / $totalStrategies) * 100;
    //     echo sprintf("   Progress: %d/%d strategies (%.1f%%)\n", 
    //                  $batchEnd, $totalStrategies, $progress);
    // }
    
    // echo "✅ Seeded {$totalStrategies} strategies\n\n";
    
    // ===========================================
    // SEED SUBSCRIPTIONS IN BATCHES
    // ===========================================
    echo "📦 Seeding Subscriptions...\n";
    $totalStrategies = $TOTAL_USERS * $STRATEGIES_PER_USER;
    for ($batch = 0; $batch < ceil($TOTAL_USERS / $BATCH_SIZE); $batch++) {
        $pdo->beginTransaction();
        
        $subscriptionValues = [];
        $batchStart = $batch * $BATCH_SIZE;
        $batchEnd = min($batchStart + $BATCH_SIZE, $TOTAL_USERS);
        
        for ($i = $batchStart; $i < $batchEnd; $i++) {
            $userId = $i + 1;
            $name = $pdo->quote(randomFrom($firstNames) . ' ' . randomFrom($lastNames));
            $strategyTemplate = $pdo->quote('Strategy Template ' . rand(1, $TEMPLATES_COUNT));
            $broker = $pdo->quote(randomFrom($brokers));
            $deploymentType = $pdo->quote(randomFrom(['paper', 'live', 'demo']));
            $status = $pdo->quote(randomFrom(['active', 'paused', 'terminated', 'pending']));
            $exchange = $pdo->quote(randomFrom($exchanges));
            
            $subscriptionValues[] = sprintf(
                "(%s, %d, %s, '%s', %s, %s, %d, %s, %d, %d, %s, %d, %d)",
                $strategyTemplate,
                $userId,
                $broker,
                randomDate('2024-01-01', '2025-10-30'),
                $deploymentType,
                $status,
                randomFrom($templateIds),
                $name,
                rand(500, 50000),
                rand(1, 20),
                $exchange,
                rand(10, 200),
                rand(10, 100)
            );
        }
        
        $sql = "INSERT INTO strategy 
                (strategy_template, subscriber_id, broker, deployment_date, deployment_type, status, 
                 strategy_template_id, subscriber_name, pt_price, minimum_multiple, exchanges, positions, orders)
                VALUES " . implode(", ", $subscriptionValues);
        $pdo->exec($sql);
        $pdo->commit();
        
        $progress = ($batchEnd / $TOTAL_USERS) * 100;
        echo sprintf("   Progress: %d/%d subscriptions (%.1f%%)\n", 
                     $batchEnd, $TOTAL_USERS, $progress);
    }
    
    echo "✅ Seeded {$TOTAL_USERS} subscriptions\n\n";
    
    // Re-enable checks
    $pdo->exec("SET foreign_key_checks = 1");
    $pdo->exec("SET unique_checks = 1");
    $pdo->exec("COMMIT");
    
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "🎉 Database seeding complete!\n\n";
    echo "📊 Summary:\n";
    echo "   • Users: " . number_format($TOTAL_USERS) . "\n";
    echo "   • Strategy Templates: {$TEMPLATES_COUNT}\n";
    echo "   • Strategies: " . number_format($totalStrategies) . "\n";
    echo "   • Subscriptions: " . number_format($TOTAL_USERS) . "\n";
    echo "   • Total Time: {$duration} seconds\n";
    echo "   • Average Speed: " . number_format($TOTAL_USERS / $duration) . " users/second\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Re-enable checks on error
    try {
        $pdo->exec("SET foreign_key_checks = 1");
        $pdo->exec("SET unique_checks = 1");
    } catch (Exception $cleanupError) {
        // Ignore cleanup errors
    }
    
    die("\n❌ Error seeding database: " . $e->getMessage() . "\n");
}