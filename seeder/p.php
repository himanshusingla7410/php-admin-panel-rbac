<?php
// === Database Connection ===
$host = 'localhost';
$dbname = 'admin';
$user = 'root';
$pass = 'py2024';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

// === Configuration ===
$subscriptionTypes = ['tt subscription', 'strategy subscription'];
$subscriptionNames = [
    'Retail - IN ( NSE )',
    'Starter - IN ( NSE )',
    'Retail - IN ( MCX )',
    'Creator - IN ( NSE )'
];
$statuses = ['active', 'refunded', 'cancelled'];

// === Get all users ===
$users = $pdo->query("SELECT id FROM users")->fetchAll(PDO::FETCH_COLUMN);

echo "Found " . count($users) . " users\n";

// === Helper: random date generator ===
function randomDate($start_date, $end_date) {
    $min = strtotime($start_date);
    $max = strtotime($end_date);
    $val = rand($min, $max);
    return date('Y-m-d', $val);
}

// === Seeding Loop ===
foreach ($users as $user_id) {
    $numSubs = rand(5, 10);
    $activeNSE = false;
    $activeMCX = false;

    for ($i = 0; $i < $numSubs; $i++) {
        $type = $subscriptionTypes[array_rand($subscriptionTypes)];
        $name = $subscriptionNames[array_rand($subscriptionNames)];

        // Assign only one active NSE and one active MCX per user
        if (str_contains($name, 'NSE') && !$activeNSE) {
            $status = 'active';
            $activeNSE = true;
        } elseif (str_contains($name, 'MCX') && !$activeMCX) {
            $status = 'active';
            $activeMCX = true;
        } else {
            $status = $statuses[array_rand($statuses)];
        }

        $startDate = randomDate('2023-01-01', '2024-12-31');
        $endDate = date('Y-m-d', strtotime($startDate . ' + ' . rand(30, 365) . ' days'));

        $stmt = $pdo->prepare("
            INSERT INTO subscriptions (type, name, date, end_date, status, user_id)
            VALUES (:type, :name, :date, :end_date, :status, :user_id)
        ");

        $stmt->execute([
            'type' => $type,
            'name' => $name,
            'date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'user_id' => $user_id
        ]);
    }

    // === Seed brokers ===
    $numBrokers = rand(2, 6);
    for ($i = 0; $i < $numBrokers; $i++) {
        $brokerName = 'Broker-' . strtoupper(substr(md5(uniqid()), 0, 5));
        $token = bin2hex(random_bytes(32));
        $lastUpdated = randomDate('2023-01-01', '2024-12-31');

        $stmt = $pdo->prepare("
            INSERT INTO brokers (user_id, name, last_updated, token)
            VALUES (:user_id, :name, :last_updated, :token)
        ");

        $stmt->execute([
            'user_id' => $user_id,
            'name' => $brokerName,
            'last_updated' => $lastUpdated,
            'token' => $token
        ]);
    }

    echo "Seeded subscriptions + brokers for user $user_id\n";
}

echo "✅ Seeding complete!\n";
