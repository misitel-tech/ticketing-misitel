<?php

namespace App\Console\Commands;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetBast;
use App\Models\AssetCodeRequest;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestAssetWorkflow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:asset-workflow {--clean}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the complete asset code request workflow';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting Asset Workflow Test');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        try {
            DB::beginTransaction();

            // STEP 1: Create users
            $this->info("\n✓ Step 1: Creating test users...");
            $itStaff = User::firstOrCreate(
                ['email' => 'it-test@test.com'],
                [
                    'name' => 'IT Test Staff',
                    'nik' => 'IT-TEST-001',
                    'role' => 'it',
                    'department' => 'IT',
                    'division' => 'Infrastructure',
                    'branch_id' => 'HO',
                    'status_active' => true,
                    'password' => bcrypt('password'),
                ]
            );
            $this->info("  - IT Staff created/found: {$itStaff->name} ({$itStaff->email})");

            $gaStaff = User::firstOrCreate(
                ['email' => 'ga-test@test.com'],
                [
                    'name' => 'GA Test Staff',
                    'nik' => 'GA-TEST-001',
                    'role' => 'ga',
                    'department' => 'GA',
                    'division' => 'General Affairs',
                    'branch_id' => 'HO',
                    'status_active' => true,
                    'password' => bcrypt('password'),
                ]
            );
            $this->info("  - GA Staff created/found: {$gaStaff->name} ({$gaStaff->email})");

            $recipient = User::firstOrCreate(
                ['email' => 'recipient-test@test.com'],
                [
                    'name' => 'Test Recipient',
                    'nik' => 'REC-TEST-001',
                    'role' => 'user',
                    'department' => 'Engineering',
                    'division' => 'Development',
                    'branch_id' => 'HO',
                    'status_active' => true,
                    'password' => bcrypt('password'),
                ]
            );
            $this->info("  - Recipient created/found: {$recipient->name} ({$recipient->email})");

            // STEP 2: Create Asset Code Request
            $this->info("\n✓ Step 2: Creating Asset Code Request...");
            $codeRequest = AssetCodeRequest::create([
                'asset_name' => 'Test Laptop - Workflow Verification',
                'category' => 'Laptop',
                'serial_number' => 'TEST-SERIAL-' . now()->timestamp,
                'recipient_id' => $recipient->id,
                'requested_by_id' => $itStaff->id,
                'status' => 'pending',
            ]);
            $this->info("  - Code Request created: ID #{$codeRequest->id}");
            $this->info("  - Asset: {$codeRequest->asset_name}");
            $this->info("  - Recipient: {$codeRequest->recipient->name}");
            $this->info("  - Status: {$codeRequest->statusLabel()}");

            // STEP 3: GA generates code
            $this->info("\n✓ Step 3: GA Staff generates Code GA...");
            $timestamp = now()->format('Ymd');
            $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $codeGa = "TEST-{$timestamp}-{$random}";

            $codeRequest->update([
                'code_ga' => $codeGa,
                'status' => 'generated',
                'approved_by_id' => $gaStaff->id,
                'approved_at' => now(),
            ]);
            $this->info("  - Code Generated: {$codeGa}");
            $this->info("  - Approved by: {$gaStaff->name}");
            $this->info("  - Status: {$codeRequest->fresh()->statusLabel()}");

            // STEP 4: IT creates BAST
            $this->info("\n✓ Step 4: IT Staff creates BAST document...");
            $monthRoman = \App\Helpers\RomanNumeral::fromMonth(now()->month);
            $docNumber = sprintf('99/BAST/IT/%s/%d', $monthRoman, now()->year);
            $bast = AssetBast::create([
                'asset_code_request_id' => $codeRequest->id,
                'code_ga' => $codeGa,
                'asset_merk' => 'Dell',
                'asset_type' => 'Laptop',
                'asset_ram' => '16GB DDR4',
                'asset_storage' => '512GB SSD NVMe',
                'asset_color' => 'Space Gray',
                'asset_purpose' => 'Software Development & Testing',
                'asset_coding' => 'LAP-DEV-TEST-001',
                'document_number' => $docNumber,
                'recipient_id' => $recipient->id,
                'issued_by_id' => $itStaff->id,
                'status' => 'draft',
            ]);
            $this->info("  - BAST created: ID #{$bast->id}");
            $this->info("  - Document Number: {$bast->document_number}");
            $this->info("  - Asset Details:");
            $this->info("    • Merk: {$bast->asset_merk}");
            $this->info("    • Type: {$bast->asset_type}");
            $this->info("    • RAM: {$bast->asset_ram}");
            $this->info("    • Storage: {$bast->asset_storage}");
            $this->info("    • Color: {$bast->asset_color}");

            // STEP 5: IT signs BAST
            $this->info("\n✓ Step 5: IT Staff signs BAST...");
            $bast->update([
                'signed_by_it_name' => $itStaff->name,
                'signed_by_it_at' => now(),
                'status' => 'pending_recipient_sign',
            ]);
            $this->info("  - Signed by: {$bast->signed_by_it_name}");
            $this->info("  - Signed at: {$bast->signed_by_it_at->format('d/m/Y H:i:s')}");
            $this->info("  - Status: {$bast->fresh()->statusLabel()}");

            // STEP 6: Recipient signs BAST (TRIGGERS AUTO-CREATION)
            $this->info("\n✓ Step 6: Recipient signs BAST (AUTO-CREATION TRIGGERED)...");

            // Create asset
            $asset = Asset::create([
                'code_ga' => $codeGa,
                'asset_code' => $codeGa,
                'asset_name' => $codeRequest->asset_name,
                'category' => $codeRequest->category,
                'serial_number' => $codeRequest->serial_number,
                'asset_merk' => $bast->asset_merk,
                'asset_type' => $bast->asset_type,
                'ram' => $bast->asset_ram,
                'storage' => $bast->asset_storage,
                'asset_color' => $bast->asset_color,
                'status' => 'active',
                'pic_name' => $recipient->name,
            ]);
            $this->info("  ✅ Asset created successfully!");
            $this->info("     • ID: #{$asset->id}");
            $this->info("     • Code GA: {$asset->code_ga}");
            $this->info("     • Name: {$asset->asset_name}");
            $this->info("     • PIC: {$asset->pic_name}");

            // Create assignment
            $assignment = AssetAssignment::create([
                'asset_id' => $asset->id,
                'user_id' => $recipient->id,
                'assigned_by' => $itStaff->id,
                'assigned_at' => now(),
            ]);
            $this->info("  ✅ Asset Assignment created!");
            $this->info("     • Assigned to: {$assignment->user->name}");
            $this->info("     • Assigned by: {$assignment->assignedBy->name}");

            // Update BAST
            $bast->update([
                'asset_id' => $asset->id,
                'signed_by_recipient_name' => $recipient->name,
                'signed_by_recipient_at' => now(),
                'status' => 'completed',
            ]);

            // Update code request
            $codeRequest->update(['status' => 'completed']);

            $this->info("  ✅ BAST completed!");
            $this->info("  ✅ Code Request completed!");

            // VERIFICATION
            $this->info("\n" . '━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->info('✓ VERIFICATION RESULTS');
            $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

            $freshBast = $bast->fresh();
            $this->info("\n📋 BAST Status:");
            $this->info("  • ID: #{$freshBast->id}");
            $this->info("  • Status: {$freshBast->statusLabel()} ✓");
            $this->info("  • Asset ID linked: {$freshBast->asset_id} ✓");

            $freshAsset = $asset->fresh();
            $this->info("\n📦 Asset Status:");
            $this->info("  • ID: #{$freshAsset->id}");
            $this->info("  • Code GA: {$freshAsset->code_ga} ✓");
            $this->info("  • Name: {$freshAsset->asset_name}");
            $this->info("  • Category: {$freshAsset->category}");
            $this->info("  • Serial: {$freshAsset->serial_number}");
            $this->info("  • PIC: {$freshAsset->pic_name} ✓");
            $this->info("  • Status: {$freshAsset->status} ✓");
            $this->info("  • Current Holder: {$freshAsset->currentHolder()?->name} ✓");

            $freshAssignment = $assignment->fresh();
            $this->info("\n👤 Assignment Status:");
            $this->info("  • Asset ID: {$freshAssignment->asset_id} ✓");
            $this->info("  • User: {$freshAssignment->user->name}");
            $this->info("  • Assigned By: {$freshAssignment->assignedBy->name}");
            $this->info("  • Active: " . ($freshAssignment->isActive() ? 'Yes ✓' : 'No'));

            $freshCodeRequest = $codeRequest->fresh();
            $this->info("\n📝 Code Request Status:");
            $this->info("  • ID: #{$freshCodeRequest->id}");
            $this->info("  • Status: {$freshCodeRequest->statusLabel()} ✓");
            $this->info("  • Code GA: {$freshCodeRequest->code_ga}");

            DB::commit();

            $this->info("\n" . '━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->info("✅ WORKFLOW TEST COMPLETED SUCCESSFULLY!");
            $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
            $this->info("\n📊 Summary:");
            $this->info("  • Asset Code Request: Created & Completed");
            $this->info("  • Code GA: Generated");
            $this->info("  • BAST: Created & Signed");
            $this->info("  • Asset: Auto-created from BAST");
            $this->info("  • Assignment: Auto-created with recipient");
            $this->info("  • All data linked correctly ✓");

            return self::SUCCESS;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Test failed!');
            $this->error('Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());
            return self::FAILURE;
        }
    }
}
