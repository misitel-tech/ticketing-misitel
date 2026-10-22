<?php

/**
 * Detailed Request Profiling - Measure every stage of Laravel request lifecycle
 */

require __DIR__ . '/../vendor/autoload.php';

echo "=====================================\n";
echo "REQUEST LIFECYCLE PROFILING\n";
echo "=====================================\n\n";

$totalStart = microtime(true);

// Stage 1: Application Bootstrap
echo "1️⃣  Bootstrapping application...\n";
$start = microtime(true);
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  Bootstrap: {$duration}ms\n";

// Stage 2: Config Loading
echo "\n2️⃣  Testing config loading...\n";
$start = microtime(true);
config('app.name');
config('database.default');
config('cache.default');
config('session.driver');
config('queue.default');
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  Config access: {$duration}ms\n";

// Stage 3: Database Connection
echo "\n3️⃣  Testing database connection...\n";
$start = microtime(true);
\Illuminate\Support\Facades\DB::connection()->getPdo();
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  DB connection: {$duration}ms\n";

// Stage 4: Auth Check (Simulate)
echo "\n4️⃣  Testing auth query...\n";
$start = microtime(true);
$user = \App\Models\User::where('status_active', true)->first();
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  Auth query: {$duration}ms\n";

// Stage 5: Route Resolution
echo "\n5️⃣  Testing route matching...\n";
$start = microtime(true);
$routes = \Illuminate\Support\Facades\Route::getRoutes();
$route = $routes->match(
    \Illuminate\Http\Request::create('/tickets', 'GET')
);
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  Route matching: {$duration}ms\n";
echo "   📊 Total routes: " . $routes->count() . "\n";

// Stage 6: Middleware Stack
echo "\n6️⃣  Checking middleware overhead...\n";
$start = microtime(true);
$middlewareCount = count($route->middleware());
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  Middleware check: {$duration}ms\n";
echo "   📊 Middleware count: {$middlewareCount}\n";

// Stage 7: View Compilation
echo "\n7️⃣  Testing view compilation...\n";
$start = microtime(true);
try {
    $view = view('components.layout', [
        'title' => 'Test',
        'header' => 'Test Header'
    ]);
    $compiled = $view->render();
    $duration = round((microtime(true) - $start) * 1000, 2);
    echo "   ⏱️  View render: {$duration}ms\n";
    echo "   📊 View size: " . number_format(strlen($compiled)) . " bytes\n";
} catch (\Exception $e) {
    echo "   ❌ View render failed: {$e->getMessage()}\n";
}

// Stage 8: Session Operations
echo "\n8️⃣  Testing session operations...\n";
$start = microtime(true);
\Illuminate\Support\Facades\Session::put('test_key', 'test_value');
\Illuminate\Support\Facades\Session::get('test_key');
\Illuminate\Support\Facades\Session::forget('test_key');
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  Session ops: {$duration}ms\n";

// Stage 9: Query Performance with Relations
echo "\n9️⃣  Testing complex query with relations...\n";
$start = microtime(true);
$tickets = \App\Models\Ticket::with(['user', 'asset', 'logs'])->limit(5)->get();
$duration = round((microtime(true) - $start) * 1000, 2);
echo "   ⏱️  Complex query: {$duration}ms\n";
echo "   📊 Loaded: {$tickets->count()} tickets\n";

// Stage 10: Check OPcache
echo "\n🔟 Checking PHP OPcache...\n";
if (function_exists('opcache_get_status')) {
    $opcache = opcache_get_status(false);
    if ($opcache && $opcache['opcache_enabled']) {
        echo "   ✅ OPcache: ENABLED\n";
        echo "   📊 Memory usage: " . round($opcache['memory_usage']['used_memory'] / 1024 / 1024, 2) . "MB\n";
        echo "   📊 Hit rate: " . round($opcache['opcache_statistics']['opcache_hit_rate'], 2) . "%\n";
    } else {
        echo "   ❌ OPcache: DISABLED (This is causing slowness!)\n";
    }
} else {
    echo "   ❌ OPcache: NOT AVAILABLE\n";
}

// Check JIT
echo "\n🔧 Checking PHP JIT...\n";
$jit = ini_get('opcache.jit');
if ($jit && $jit !== 'disable' && $jit !== '0') {
    echo "   ✅ JIT: ENABLED ({$jit})\n";
} else {
    echo "   ❌ JIT: DISABLED\n";
}

// Stage 11: Asset Compilation Check
echo "\n1️⃣1️⃣  Checking asset compilation...\n";
$publicPath = public_path();
$buildExists = file_exists($publicPath . '/build/manifest.json');
if ($buildExists) {
    echo "   ✅ Vite manifest found\n";
} else {
    echo "   ⚠️  Vite manifest not found (may cause delays if using Vite)\n";
}

// Stage 12: Check autoload optimization
echo "\n1️⃣2️⃣  Checking Composer optimization...\n";
$vendorDir = base_path('vendor');
$optimized = file_exists($vendorDir . '/composer/autoload_classmap.php');
$classCount = $optimized ? count(require $vendorDir . '/composer/autoload_classmap.php') : 0;
if ($optimized && $classCount > 100) {
    echo "   ✅ Composer autoload: OPTIMIZED\n";
    echo "   📊 Classes: {$classCount}\n";
} else {
    echo "   ❌ Composer autoload: NOT OPTIMIZED\n";
    echo "   💡 Run: composer install --optimize-autoloader --no-dev\n";
}

$totalDuration = round((microtime(true) - $totalStart) * 1000, 2);

echo "\n=====================================\n";
echo "TOTAL EXECUTION TIME: {$totalDuration}ms\n";
echo "=====================================\n\n";

// Recommendations
echo "🎯 PERFORMANCE RECOMMENDATIONS:\n";
echo "=====================================\n";

$issues = [];

if (!function_exists('opcache_get_status') || !opcache_get_status(false)['opcache_enabled']) {
    $issues[] = "❌ CRITICAL: Enable OPcache in php.ini";
    echo "   opcache.enable=1\n";
    echo "   opcache.memory_consumption=128\n";
    echo "   opcache.interned_strings_buffer=8\n";
    echo "   opcache.max_accelerated_files=10000\n";
    echo "   opcache.validate_timestamps=0  # Production only\n\n";
}

$jit = ini_get('opcache.jit');
if (!$jit || $jit === 'disable' || $jit === '0') {
    $issues[] = "⚠️  Enable PHP JIT for better performance";
    echo "   opcache.jit_buffer_size=100M\n";
    echo "   opcache.jit=1255  # or tracing mode\n\n";
}

if (!$optimized || $classCount < 100) {
    $issues[] = "❌ Run: composer install --optimize-autoloader --no-dev";
}

if ($totalDuration > 100) {
    $issues[] = "⚠️  Total execution > 100ms - check system resources";
}

if (empty($issues)) {
    echo "✅ No critical issues found!\n";
} else {
    foreach ($issues as $issue) {
        echo $issue . "\n";
    }
}

echo "\n✅ Profiling completed!\n";
