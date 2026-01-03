<?php

/**
 * Position Seeder Script - Standalone Version
 * Generates realistic trading positions for strategies
 * 
 * USAGE: php seed_positions.php
 * 
 * This file includes database credentials and automatically fetches strategies
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'admin');  // CHANGE THIS
define('DB_USER', 'root');                 // CHANGE THIS
define('DB_PASS', 'py2024');                     // CHANGE THIS

// ============================================
// SEEDER CONFIGURATION
// ============================================
define('MAX_STRATEGIES', 50000);           // Fetch first 50,000 strategies
define('POSITIONS_PER_STRATEGY', 15);      // Positions to generate per strategy

// ============================================
// DATABASE CONNECTION
// ============================================
function getDBConnection()
{
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
            DB_USER,
            DB_PASS
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->exec("set names utf8");
        return $conn;
    } catch (PDOException $e) {
        echo "Connection error: " . $e->getMessage() . "\n";
        exit(1);
    }
}

// ============================================
// POSITION SEEDER CLASS
// ============================================
class PositionSeeder
{
    private $conn;

    // NFO Instruments
    private $nfoInstruments = [
        'NIFTY 50',
        'BANKNIFTY',
        'FINNIFTY',
        'MIDCPNIFTY',
        'RELIANCE',
        'TCS',
        'INFY',
        'HDFC',
        'ICICIBANK'
    ];

    // BFO Instruments (BSE F&O)
    private $bfoInstruments = [
        'SENSEX',
        'BANKEX',
        'RELIANCE',
        'TCS',
        'INFY',
        'HDFC',
        'ICICIBANK'
    ];

    // MCX Instruments
    private $mcxInstruments = [
        'GOLD',
        'SILVER',
        'CRUDEOIL',
        'NATURALGAS',
        'COPPER',
        'ZINC',
        'LEAD',
        'ALUMINIUM'
    ];

    // NSE Instruments
    private $nseInstruments = [
        'RELIANCE',
        'TCS',
        'INFY',
        'HDFCBANK',
        'ICICIBANK',
        'SBIN',
        'BHARTIARTL',
        'ITC',
        'KOTAKBANK',
        'LT'
    ];

    // Products
    private $products = [
        'NRML' => ['NFO', 'MCX', 'BFO'],
        'MIS' => ['NFO', 'NSE', 'MCX', 'BFO'],
        'CNC' => ['NSE', 'BSE']
    ];

    // Condition Types
    private $conditionTypes = ['Entry', 'Repair Once', 'Exit', 'Universal Exit'];

    private $validExchanges = ['NFO', 'BFO', 'MCX', 'NSE', 'BSE'];

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Get first N strategies from database
     */
    public function getStrategies($limit = 50000)
    {
        $sql = "SELECT id, broker, exchanges FROM strategy 
                ORDER BY id ASC 
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count total strategies
     */
    public function countStrategies()
    {
        $sql = "SELECT COUNT(*) as total FROM strategy";
        $stmt = $this->conn->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     * Seed all strategies
     */
    public function seedAll($limit = 50000, $positionsPerStrategy = 20)
    {
        echo "\n╔═══════════════════════════════════════════╗\n";
        echo "║    POSITION SEEDER - Trading Platform    ║\n";
        echo "╚═══════════════════════════════════════════╝\n\n";

        // Get total strategies
        $totalStrategies = $this->countStrategies();
        echo "✓ Total strategies in database: {$totalStrategies}\n";

        // Get strategies to seed
        $strategiesToProcess = min($limit, $totalStrategies);
        echo "✓ Fetching first {$strategiesToProcess} strategies...\n";

        $strategies = $this->getStrategies($limit);

        if (empty($strategies)) {
            echo "✗ No strategies found in database!\n\n";
            return;
        }

        echo "✓ Found " . count($strategies) . " strategies\n";
        echo "✓ Generating {$positionsPerStrategy} positions per strategy\n\n";

        $startTime = time();
        $successCount = 0;
        $errorCount = 0;

        // Process each strategy
        foreach ($strategies as $index => $strategy) {
            $strategyNum = $index + 1;
            $exchange = strtoupper(trim($strategy['exchanges'] ?? ''));

            // ✅ Skip invalid exchange types
            if (!in_array($exchange, $this->validExchanges)) {
                echo "[{$strategyNum}/" . count($strategies) . "] ";
                echo "⚠️ Skipping strategy {$strategy['id']} — invalid exchange: {$exchange}\n";
                continue;
            }

            try {
                echo "[{$strategyNum}/" . count($strategies) . "] ";
                $this->seed($strategy, $positionsPerStrategy);
                $successCount++;
            } catch (Exception $e) {
                echo "✗ Error for strategy {$strategy['id']}: {$e->getMessage()}\n";
                $errorCount++;
            }
        }


        $endTime = time();
        $duration = $endTime - $startTime;

        // Summary
        echo "\n╔═══════════════════════════════════════════╗\n";
        echo "║              SEEDING COMPLETE            ║\n";
        echo "╚═══════════════════════════════════════════╝\n";
        echo "✓ Strategies processed: " . count($strategies) . "\n";
        echo "✓ Successful: {$successCount}\n";
        echo "✗ Errors: {$errorCount}\n";
        echo "✓ Total positions created: " . ($successCount * $positionsPerStrategy) . "\n";
        echo "⏱ Time taken: {$duration} seconds\n\n";
    }

    /**
     * Seed single strategy
     */
    public function seed($strategy, $numberOfPositions = 20)
    {
        $strategyId = $strategy['id'];
        $broker = $strategy['broker'] ?? 'Unknown Broker';
        $exchange = strtoupper($strategy['exchanges'] ?? 'NFO');

        echo "Strategy {$strategyId} | {$exchange} | {$broker} ... ";

        // Generate positions
        for ($i = 0; $i < $numberOfPositions; $i++) {
            $position = $this->createPosition($strategyId, $strategy, $exchange);
            $this->insertPosition($position);
        }

        echo "✓ {$numberOfPositions} positions created\n";
    }

    /**
     * Create a single position record
     */
    private function createPosition($strategyId, $strategy, $exchange)
    {
        $date = $this->generateRandomDate();
        $runCounter = rand(1, 15);

        // Generate instrument based on exchange
        $instrumentData = $this->generateInstrument($exchange);

        // Get appropriate product for exchange
        $product = $this->getProductForExchange($exchange);

        // Generate quantity based on instrument type
        $qty = $this->generateQuantity($exchange, $instrumentData['type']);

        // Generate price
        $price = $this->generatePrice($exchange, $instrumentData['type']);

        // Calculate amount
        $amount = round($qty * $price, 2);

        // Generate position ID (format: 2511XXXXXXXXX)
        $positionId = '2511' . rand(100000000, 999999999);

        return [
            'id' => $positionId,
            'strategy_id' => $strategyId,
            'date' => $date['datetime'],
            'broker' => $strategy['broker'] ?? 'Unknown',
            'run_counter' => $runCounter,
            'condition_type' => $this->conditionTypes[array_rand($this->conditionTypes)],
            'product' => $product,
            'exchange' => $exchange,
            'instrument' => $instrumentData['name'],
            'qty' => $qty,
            'price' => $price,
            'amount' => $amount
        ];
    }

    /**
     * Generate instrument based on exchange type
     */
    private function generateInstrument($exchange)
    {
        switch ($exchange) {
            case 'NFO':
                return $this->generateNFOInstrument();
            case 'BFO':
                return $this->generateBFOInstrument();
            case 'MCX':
                return $this->generateMCXInstrument();
            case 'NSE':
                return $this->generateNSEInstrument();
            case 'BSE':
                return $this->generateBSEInstrument();
            default:
                return $this->generateNFOInstrument();
        }
    }

    /**
     * Generate NFO (Options/Futures) instrument
     */
    private function generateNFOInstrument()
    {
        $underlying = $this->nfoInstruments[array_rand($this->nfoInstruments)];
        $type = rand(0, 1) ? 'FUT' : 'OPT';

        $expiry = $this->getNextExpiry();

        if ($type === 'FUT') {
            $instrument = "FUT_{$underlying}_{$expiry}";
        } else {
            $strike = $this->generateStrikePrice($underlying);
            $optionType = rand(0, 1) ? 'CE' : 'PE';
            $instrument = "OPTIDX_{$underlying}_{$expiry}_{$optionType}_{$strike}";
        }

        return [
            'name' => $instrument,
            'underlying' => $underlying,
            'type' => $type
        ];
    }

    /**
     * Generate BFO (BSE Options/Futures) instrument
     */
    private function generateBFOInstrument()
    {
        $underlying = $this->bfoInstruments[array_rand($this->bfoInstruments)];
        $type = rand(0, 1) ? 'FUT' : 'OPT';

        $expiry = $this->getNextExpiry();

        if ($type === 'FUT') {
            $instrument = "BSEFUT_{$underlying}_{$expiry}";
        } else {
            $strike = $this->generateBFOStrikePrice($underlying);
            $optionType = rand(0, 1) ? 'CE' : 'PE';
            $instrument = "BSEOPT_{$underlying}_{$expiry}_{$optionType}_{$strike}";
        }

        return [
            'name' => $instrument,
            'underlying' => $underlying,
            'type' => $type
        ];
    }

    /**
     * Generate MCX instrument
     */
    private function generateMCXInstrument()
    {
        $underlying = $this->mcxInstruments[array_rand($this->mcxInstruments)];
        $expiry = $this->getMCXExpiry();

        $instrument = "MCX_{$underlying}_{$expiry}";

        return [
            'name' => $instrument,
            'underlying' => $underlying,
            'type' => 'FUT'
        ];
    }

    /**
     * Generate NSE (Equity) instrument
     */
    private function generateNSEInstrument()
    {
        $underlying = $this->nseInstruments[array_rand($this->nseInstruments)];

        return [
            'name' => $underlying,
            'underlying' => $underlying,
            'type' => 'EQ'
        ];
    }

    /**
     * Generate BSE (Equity) instrument
     */
    private function generateBSEInstrument()
    {
        // Using NSE instruments for BSE as well (stocks are same)
        $underlying = $this->nseInstruments[array_rand($this->nseInstruments)];

        return [
            'name' => $underlying,
            'underlying' => $underlying,
            'type' => 'EQ'
        ];
    }

    /**
     * Generate quantity based on exchange and instrument type
     */
    private function generateQuantity($exchange, $type)
    {
        switch ($exchange) {
            case 'NFO':
                if ($type === 'OPT') {
                    return [25, 50, 75, 100, 150][array_rand([25, 50, 75, 100, 150])];
                } else {
                    return [25, 50, 75][array_rand([25, 50, 75])];
                }
            case 'BFO':
                if ($type === 'OPT') {
                    return [15, 30, 45, 60][array_rand([15, 30, 45, 60])];
                } else {
                    return [15, 30, 45][array_rand([15, 30, 45])];
                }
            case 'MCX':
                return [1, 2, 3, 5, 10][array_rand([1, 2, 3, 5, 10])];
            case 'NSE':
            case 'BSE':
                return rand(10, 500);
            default:
                return rand(1, 100);
        }
    }

    /**
     * Generate price based on exchange and instrument type
     */
    private function generatePrice($exchange, $type)
    {
        switch ($exchange) {
            case 'NFO':
                if ($type === 'OPT') {
                    return round(rand(1000, 50000) / 100, 2);
                } else {
                    return round(rand(2000000, 3000000) / 100, 2);
                }
            case 'BFO':
                if ($type === 'OPT') {
                    return round(rand(1000, 45000) / 100, 2);
                } else {
                    return round(rand(6000000, 8000000) / 100, 2); // SENSEX is higher
                }
            case 'MCX':
                return round(rand(5000, 70000) / 100, 2);
            case 'NSE':
            case 'BSE':
                return round(rand(10000, 300000) / 100, 2);
            default:
                return round(rand(10000, 100000) / 100, 2);
        }
    }

    /**
     * Generate strike price based on underlying
     */
    private function generateStrikePrice($underlying)
    {
        $strikes = [
            'NIFTY 50' => [24000, 24500, 25000, 25500, 25600, 25750, 26000],
            'BANKNIFTY' => [50000, 51000, 51500, 52000, 53000, 54000],
            'FINNIFTY' => [22000, 22500, 23000, 23500, 24000],
            'MIDCPNIFTY' => [11000, 11500, 12000, 12500],
            'default' => [100, 200, 300, 400, 500, 1000, 1500, 2000]
        ];

        $strikeList = $strikes[$underlying] ?? $strikes['default'];
        return $strikeList[array_rand($strikeList)];
    }

    /**
     * Generate BFO strike price based on underlying
     */
    private function generateBFOStrikePrice($underlying)
    {
        $strikes = [
            'SENSEX' => [78000, 79000, 80000, 81000, 82000, 83000],
            'BANKEX' => [55000, 56000, 57000, 58000, 59000, 60000],
            'SENSEX50' => [30000, 31000, 32000, 33000, 34000, 35000],
            'default' => [100, 200, 300, 400, 500, 1000, 1500, 2000]
        ];

        $strikeList = $strikes[$underlying] ?? $strikes['default'];
        return $strikeList[array_rand($strikeList)];
    }

    /**
     * Get next Thursday (NFO expiry)
     */
    private function getNextExpiry()
    {
        $date = new DateTime();
        while ($date->format('N') != 4) {
            $date->modify('+1 day');
        }
        return $date->format('dMY');
    }

    /**
     * Get MCX expiry (month end)
     */
    private function getMCXExpiry()
    {
        $date = new DateTime();
        $date->modify('last day of this month');
        return $date->format('dMY');
    }

    /**
     * Generate random date within last 7 days
     */
    private function generateRandomDate()
    {
        $daysAgo = rand(0, 7);
        $date = new DateTime();
        $date->modify("-{$daysAgo} days");

        $hour = rand(9, 15);
        $minute = rand(0, 59);
        $second = rand(0, 59);

        if ($hour === 9 && $minute < 15) {
            $minute = rand(15, 59);
        }

        $date->setTime($hour, $minute, $second);

        return [
            'date' => $date->format('d/M/Y'),
            'time' => $date->format('H:i:s'),
            'datetime' => $date->format('Y-m-d H:i:s')
        ];
    }

    /**
     * Get appropriate product for exchange
     */
    private function getProductForExchange($exchange)
    {
        $validProducts = [];

        foreach ($this->products as $product => $exchanges) {
            if (in_array($exchange, $exchanges)) {
                $validProducts[] = $product;
            }
        }

        return $validProducts[array_rand($validProducts)];
    }

    /**
     * Insert position into database
     */
    private function insertPosition($position)
    {
        $sql = "INSERT INTO positions (
            id, date, broker, run_counter, condition_type, 
            product, exchange, instrument, qty, price, amount, strategy_id
        ) VALUES (
            :id, :date, :broker, :run_counter, :condition_type,
            :product, :exchange, :instrument, :qty, :price, :amount, :strategy_id
        )";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $position['id']);
        $stmt->bindParam(':date', $position['date']);
        $stmt->bindParam(':broker', $position['broker']);
        $stmt->bindParam(':run_counter', $position['run_counter']);
        $stmt->bindParam(':condition_type', $position['condition_type']);
        $stmt->bindParam(':product', $position['product']);
        $stmt->bindParam(':exchange', $position['exchange']);
        $stmt->bindParam(':instrument', $position['instrument']);
        $stmt->bindParam(':qty', $position['qty']);
        $stmt->bindParam(':price', $position['price']);
        $stmt->bindParam(':amount', $position['amount']);
        $stmt->bindParam(':strategy_id', $position['strategy_id']);

        $stmt->execute();
    }
}

// ============================================
// MAIN EXECUTION
// ============================================

try {
    // Connect to database
    $conn = getDBConnection();
    echo "\n✓ Database connected successfully\n";

    // Create seeder instance
    $seeder = new PositionSeeder($conn);

    // Seed all strategies (first 50,000)
    $seeder->seedAll(MAX_STRATEGIES, POSITIONS_PER_STRATEGY);
} catch (Exception $e) {
    echo "\n✗ Fatal Error: " . $e->getMessage() . "\n\n";
    exit(1);
}
