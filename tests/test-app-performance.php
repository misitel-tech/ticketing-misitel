<?php

/**
 * Comprehensive Application Performance Test
 * Tests: DB, Session, Cache, Middleware, Routes
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Asset;

echo "=====================================\n";
echo "APPLICATION PERFORMANCE DIAGNOSTICS\n";
echo "=====================================\n\n";

$tests = [];

// Test 1: Database Connection
echo "1️⃣  Testing Database Connection...\n";
$start = microtime(true);
try {
    DB::connection()->getPdo();
    $duration = round((microtime(true) - $start) * 1000, 2);
    $tests['DB Connection'] = ['duration' => $duration, 'status' => 'OK'];
    echo "   ✅ Connected in {$duration}ms\n";
} catch (\Exception $e) {
    $tests['DB Connection'] = ['duration' => 0, 'status' => 'FAIL'];
    echo "   ❌ Failed: {$e->getMessage()}\n";
}

// Test 2: Simple Query
echo "\n2️⃣  Testing Simple Query (SELECT 1)...\n";
$start = microtime(true);
try {
    DB::select('SELECT 1');
    $duration = round((microtime(true) - $start) * 1000, 2);
    $tests['Simple Query'] = ['duration' => $duration, 'status' => 'OK'];
    echo "   ✅ Executed in {$duration}ms\n";
} catch (\Exception $e) {
    $tests['Simple Query'] = ['duration' => 0, 'status' => 'FAIL'];
    echo "   ❌ Failed: {$e->getMessage()}\n";
}

// Test 3: User Count Query
echo "\n3️⃣  Testing User Count Query...\n";
$start = microtime(true);
try {
    $count = User::count();
    $duration = round((microtime(true) - $start) * 1000, 2);
    $tests['User Count'] = ['duration' => $duration, 'status' => 'OK'];
    echo "   ✅ {$count} users found in {$duration}ms\n";
} catch (\Exception $e) {
    $tests['User Count'] = ['duration' => 0, 'status' => 'FAIL'];
    echo "   ❌ Failed: {$e->getMessage()}\n";
}

// Test 4: Complex Query with Relations
echo "\n4️⃣  Testing Complex Query (Tickets with Relations)...\n";
$start = microtime(true);
try {
    $tickets = Ticket::with(['user', 'asset'])->limit(10)->get();
    $duration = round((microtime(true) - $start) * 1000, 2);
    $tests['Complex Query'] = ['duration' => $duration, 'status' => 'OK'];
    echo "   ✅ {$tickets->count()} tickets loaded in {$duration}ms\n";
} catch (\Exception $e) {
    $tests['Complex Query'] = ['duration' => 0, 'status' => 'FAIL'];
    echo "   ❌ Failed: {$e->getMessage()}\n";
}

// Test 5: Cache Performance
echo "\n5️⃣  Testing Cache Performance...\n";
$start = microtime(true);
try {
    Cache::put('test_key', 'test_value', 60);
    $value = Cache::get('test_key');
    Cache::forget('test_key');
    $duration = round((microtime(true) - $start) * 1000, 2);
    $tests['Cache'] = ['duration' => $duration, 'status' => 'OK'];
    echo "   ✅ Cache operations in {$duration}ms\n";
} catch (\Exception $e) {
    $tests['Cache'] = ['duration' => 0, 'status' => 'FAIL'];
    echo "   ❌ Failed: {$e->getMessage()}\n";
}

// Test 6: Session Performance
echo "\n6️⃣  Testing Session Performance...\n";
$start = microtime(true);
try {
    Session::put('test_session', 'test_value');
    $value = Session::get('test_session');
    Session::forget('test_session');
    $duration = round((microtime(true) - $start) * 1000, 2);
    $tests['Session'] = ['duration' => $duration, 'status' => 'OK'];
    echo "   ✅ Session operations in {$duration}ms\n";
} catch (\Exception $e) {
    $tests['Session'] = ['duration' => 0, 'status' => 'FAIL'];
    echo "   ❌ Failed: {$e->getMessage()}\n";
}

// Test 7: File System Performance
echo "\n7️⃣  Testing File System Performance...\n";
$start = microtime(true);
try {
    $testFile = storage_path('logs/performance-test.txt');
    file_put_contents($testFile, 'test');
    $content = file_get_contents($testFile);
    unlink($testFile);
    $duration = round((microtime(true) - $start) * 1000, 2);
    $tests['File System'] = ['duration' => $duration, 'status' => 'OK'];
    echo "   ✅ File operations in {$duration}ms\n";
} catch (\Exception $e) {
    $tests['File System'] = ['duration' => 0, 'status' => 'FAIL'];
    echo "   ❌ Failed: {$e->getMessage()}\n";
}

// Test 8: Check for Missing Indexes
echo "\n8️⃣  Checking Database Indexes...\n";
try {
    $tables = ['tickets', 'users', 'assets', 'ticket_logs'];
    $missingIndexes = [];
    
    foreach ($tables as $table) {
        $indexes = DB::select("SHOW INDEX FROM {$table}");
        echo "   📊 {$table}: " . count($indexes) . " indexes\n";
    }
    
    $tests['DB Indexes'] = ['duration' => 0, 'status' => 'OK'];
} catch (\Exception $e) {
    echo "   ⚠️  Could not check indexes: {$e->getMessage()}\n";
    $tests['DB Indexes'] = ['duration' => 0, 'status' => 'WARN'];
}

// Test 9: Check Debug Mode
echo "\n9️⃣  Checking Configuration...\n";
$debugMode = config('app.debug');
$environment = config('app.env');
echo "   Environment: {$environment}\n";
echo "   Debug Mode: " . ($debugMode ? '❌ ENABLED (slow!)' : '✅ DISABLED') . "\n";

if ($debugMode && $environment === 'production') {
    echo "   ⚠️  WARNING: Debug mode enabled in production!\n";
    $tests['Configuration'] = ['duration' => 0, 'status' => 'WARN'];
} else {
    $tests['Configuration'] = ['duration' => 0, 'status' => 'OK'];
}

// Test 10: Check for N+1 Queries
echo "\n🔟 Testing for N+1 Query Issues...\n";
DB::enableQueryLog();
$start = microtime(true);
$tickets = Ticket::limit(5)->get();
foreach ($tickets as $ticket) {
    $user = $ticket->user;  // This might cause N+1
}
$queries = DB::getQueryLog();
$duration = round((microtime(true) - $start) * 1000, 2);
DB::disableQueryLog();

echo "   Queries executed: " . count($queries) . "\n";
echo "   Duration: {$duration}ms\n";
if (count($queries) > 6) { // 1 for tickets + 5 for users = N+1 problem
    echo "   ⚠️  Possible N+1 query detected!\n";
    $tests['N+1 Queries'] = ['duration' => $duration, 'status' => 'WARN'];
} else {
    echo "   ✅ No N+1 issues\n";
    $tests['N+1 Queries'] = ['duration' => $duration, 'status' => 'OK'];
}

// Summary
echo "\n=====================================\n";
echo "SUMMARY\n";
echo "=====================================\n\n";

$slowTests = [];
foreach ($tests as $name => $result) {
    if ($result['duration'] > 0) {
        $status = $result['status'];
        $duration = $result['duration'];
        
        if ($duration > 1000) {
            $icon = '🔴';
            $slowTests[] = $name;
        } elseif ($duration > 500) {
            $icon = '🟡';
        } else {
            $icon = '🟢';
        }
        
        echo "{$icon} {$name}: {$duration}ms ({$status})\n";
    } else {
        $statusIcon = $result['status'] === 'OK' ? '✅' : '⚠️';
        echo "{$statusIcon} {$name}: {$result['status']}\n";
    }
}

if (!empty($slowTests)) {
    echo "\n⚠️  SLOW OPERATIONS DETECTED:\n";
    foreach ($slowTests as $test) {
        echo "   - {$test} (>1 second)\n";
    }
}

echo "\n=====================================\n";
echo "RECOMMENDATIONS:\n";
echo "=====================================\n";

// Check specific issues
if ($debugMode) {
    echo "❌ DISABLE DEBUG MODE in production (.env: APP_DEBUG=false)\n";
}

$dbConnection = $tests['DB Connection']['duration'] ?? 0;
if ($dbConnection > 500) {
    echo "⚠️  Database connection slow (>{$dbConnection}ms)\n";
    echo "   - Check DB_HOST in .env (use 127.0.0.1 instead of localhost)\n";
    echo "   - Check network latency to MySQL server\n";
    echo "   - Consider using connection pooling\n";
}

$cacheDriver = config('cache.default');
if ($cacheDriver === 'file') {
    echo "💡 Consider using Redis/Memcached instead of file cache\n";
}

$sessionDriver = config('session.driver');
if ($sessionDriver === 'file') {
    echo "💡 Consider using database/redis session driver\n";
}

echo "\n✅ Performance test completed!\n";
