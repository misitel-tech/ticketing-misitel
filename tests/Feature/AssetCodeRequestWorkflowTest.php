<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetBast;
use App\Models\AssetCodeRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetCodeRequestWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $itStaff;
    protected User $gaStaff;
    protected User $recipient;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test users
        $this->itStaff = User::factory()->create(['role' => 'it']);
        $this->gaStaff = User::factory()->create(['role' => 'ga']);
        $this->recipient = User::factory()->create(['role' => 'user']);
    }

    /**
     * Test complete workflow: Request → Code → BAST → Asset Created
     */
    public function test_complete_asset_code_request_workflow()
    {
        // STEP 1: IT staff creates code request
        $codeRequest = AssetCodeRequest::create([
            'asset_name' => 'Laptop Dell XPS 13',
            'category' => 'Laptop',
            'serial_number' => 'DELL123XYZ',
            'recipient_id' => $this->recipient->id,
            'requested_by_id' => $this->itStaff->id,
            'status' => 'pending',
        ]);

        $this->assertEquals('pending', $codeRequest->status);
        $this->assertNull($codeRequest->code_ga);
        $this->assertDatabaseHas('asset_code_requests', [
            'id' => $codeRequest->id,
            'status' => 'pending',
        ]);

        // STEP 2: GA staff generates code
        $codeRequest->update([
            'code_ga' => 'LAP-2024-0001',
            'status' => 'generated',
            'approved_by_id' => $this->gaStaff->id,
            'approved_at' => now(),
        ]);

        $this->assertEquals('generated', $codeRequest->status);
        $this->assertEquals('LAP-2024-0001', $codeRequest->code_ga);

        // STEP 3: IT staff creates BAST
        $bast = AssetBast::create([
            'asset_code_request_id' => $codeRequest->id,
            'code_ga' => $codeRequest->code_ga,
            'asset_merk' => 'Dell',
            'asset_type' => 'Laptop',
            'asset_ram' => '16GB DDR4',
            'asset_storage' => '512GB SSD',
            'asset_color' => 'Silver',
            'asset_purpose' => 'Development Work',
            'asset_coding' => 'LAP-DEV-001',
            'document_number' => '01/BAST/IT/OCT/2026',
            'recipient_id' => $this->recipient->id,
            'issued_by_id' => $this->itStaff->id,
            'status' => 'draft',
        ]);

        $this->assertEquals('draft', $bast->status);
        $this->assertNull($bast->asset_id);

        // STEP 4: IT staff signs BAST
        $bast->update([
            'signed_by_it_name' => $this->itStaff->name,
            'signed_by_it_at' => now(),
            'status' => 'pending_recipient_sign',
        ]);

        $this->assertEquals('pending_recipient_sign', $bast->status);

        // STEP 5: Recipient signs BAST (triggers asset creation)
        $bast->update([
            'signed_by_recipient_name' => $this->recipient->name,
            'signed_by_recipient_at' => now(),
            'status' => 'completed',
        ]);

        // Simulate asset creation (normally done in controller)
        $asset = Asset::create([
            'code_ga' => $bast->code_ga,
            'asset_code' => $bast->code_ga,
            'asset_name' => $codeRequest->asset_name,
            'category' => $codeRequest->category,
            'serial_number' => $codeRequest->serial_number,
            'asset_merk' => $bast->asset_merk,
            'asset_type' => $bast->asset_type,
            'ram' => $bast->asset_ram,
            'storage' => $bast->asset_storage,
            'asset_color' => $bast->asset_color,
            'status' => 'active',
            'pic_name' => $bast->recipient->name,
        ]);

        // Create asset assignment
        $assignment = AssetAssignment::create([
            'asset_id' => $asset->id,
            'user_id' => $this->recipient->id,
            'assigned_by' => $this->itStaff->id,
            'assigned_at' => now(),
        ]);

        // Update BAST with asset reference
        $bast->update([
            'asset_id' => $asset->id,
        ]);

        // Update code request status
        $codeRequest->update(['status' => 'completed']);

        // VERIFICATION
        $this->assertDatabaseHas('assets', [
            'code_ga' => 'LAP-2024-0001',
            'asset_name' => 'Laptop Dell XPS 13',
            'category' => 'Laptop',
            'pic_name' => $this->recipient->name,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('asset_assignments', [
            'asset_id' => $asset->id,
            'user_id' => $this->recipient->id,
        ]);

        $this->assertEquals('completed', $bast->status);
        $this->assertEquals($asset->id, $bast->asset_id);
        $this->assertEquals('completed', $codeRequest->status);

        // Verify asset was created correctly
        $createdAsset = Asset::where('code_ga', 'LAP-2024-0001')->firstOrFail();
        $this->assertEquals('Laptop Dell XPS 13', $createdAsset->asset_name);
        $this->assertEquals('16GB DDR4', $createdAsset->ram);
        $this->assertEquals('512GB SSD', $createdAsset->storage);
        $this->assertEquals('Silver', $createdAsset->asset_color);

        // Verify assignment was created
        $currentAssignment = $createdAsset->currentAssignment;
        $this->assertNotNull($currentAssignment);
        $this->assertEquals($this->recipient->id, $currentAssignment->user_id);
        $this->assertTrue($currentAssignment->isActive());

        return true;
    }

    /**
     * Test asset has correct current holder
     */
    public function test_asset_current_holder()
    {
        $asset = Asset::factory()->create([
            'code_ga' => 'LAP-2024-0002',
            'pic_name' => $this->recipient->name,
        ]);

        AssetAssignment::create([
            'asset_id' => $asset->id,
            'user_id' => $this->recipient->id,
            'assigned_by' => $this->itStaff->id,
            'assigned_at' => now(),
        ]);

        $currentHolder = $asset->currentHolder();
        $this->assertNotNull($currentHolder);
        $this->assertEquals($this->recipient->id, $currentHolder->id);
    }

    /**
     * Test cannot create BAST if code not generated
     */
    public function test_cannot_create_bast_without_code()
    {
        $codeRequest = AssetCodeRequest::create([
            'asset_name' => 'Laptop Dell XPS 13',
            'category' => 'Laptop',
            'serial_number' => 'DELL123XYZ',
            'recipient_id' => $this->recipient->id,
            'requested_by_id' => $this->itStaff->id,
            'status' => 'pending',
        ]);

        $this->assertFalse($codeRequest->canCreateBast());
    }

    /**
     * Test can generate code
     */
    public function test_can_generate_code()
    {
        $codeRequest = AssetCodeRequest::create([
            'asset_name' => 'Laptop Dell XPS 13',
            'category' => 'Laptop',
            'serial_number' => 'DELL123XYZ',
            'recipient_id' => $this->recipient->id,
            'requested_by_id' => $this->itStaff->id,
            'status' => 'pending',
        ]);

        $this->assertTrue($codeRequest->canGenerateCode());
    }
}
