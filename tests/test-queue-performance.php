<?php

/**
 * Manual Test Script untuk Performance Ticket Creation
 * 
 * Cara menggunakan:
 * 1. Pastikan queue worker TIDAK berjalan dulu (untuk test baseline)
 * 2. Run: php tests/test-queue-performance.php
 * 3. Lihat berapa detik eksekusi
 * 4. Start queue worker: php artisan queue:work
 * 5. Run lagi script ini
 * 6. Bandingkan performance
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Services\TicketService;

echo "===================================\n";
echo "TICKET CREATION PERFORMANCE TEST\n";
echo "===================================\n\n";

// Find test user (role: user)
$testUser = User::where('role', 'user')->where('status_active', true)->first();

if (!$testUser) {
    echo "❌ Error: Tidak ada user dengan role 'user' yang aktif\n";
    exit(1);
}

echo "📝 Test User: {$testUser->name} ({$testUser->email})\n\n";

// Test ticket creation performance
$ticketService = app(TicketService::class);

$testData = [
    'title' => 'Performance Test - ' . now()->format('Y-m-d H:i:s'),
    'description' => 'Testing ticket creation performance after queue optimization',
    'priority' => 'low',
    'asset_id' => null, // No asset
];

echo "⏱️  Starting ticket creation...\n";
$startTime = microtime(true);

try {
    $ticket = $ticketService->createTicket($testData, $testUser);
    
    $endTime = microtime(true);
    $duration = round(($endTime - $startTime) * 1000, 2); // Convert to milliseconds
    
    echo "✅ Ticket created successfully!\n";
    echo "   Ticket Number: {$ticket->ticket_number}\n";
    echo "   Duration: {$duration}ms\n\n";
    
    // Performance analysis
    if ($duration < 500) {
        echo "🚀 EXCELLENT! Ticket creation < 500ms (Queue optimization working!)\n";
    } elseif ($duration < 1000) {
        echo "✅ GOOD! Ticket creation < 1 second\n";
    } elseif ($duration < 3000) {
        echo "⚠️  MODERATE: Ticket creation {$duration}ms (Check queue worker status)\n";
    } else {
        echo "❌ SLOW: Ticket creation > 3 seconds (Queue worker mungkin tidak berjalan)\n";
        echo "   Jalankan: php artisan queue:work --queue=emails,default\n";
    }
    
    // Check jobs queue
    $pendingJobs = \DB::table('jobs')->count();
    echo "\n📊 Queue Status:\n";
    echo "   Pending jobs: {$pendingJobs}\n";
    
    if ($pendingJobs > 0) {
        echo "   💡 Tip: Jalankan queue worker untuk memproses email\n";
        echo "       php artisan queue:work --queue=emails,default\n";
    } else {
        echo "   ✅ All jobs processed (queue worker is running)\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Error: {$e->getMessage()}\n";
    exit(1);
}

echo "\n===================================\n";
echo "Test completed!\n";
echo "===================================\n";
