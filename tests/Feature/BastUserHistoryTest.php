<?php

namespace Tests\Feature;

use App\Models\AssetBast;
use App\Models\AssetCodeRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BastUserHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $itStaff;
    protected User $gaStaff;
    protected User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->itStaff = User::factory()->create(['role' => 'it']);
        $this->gaStaff = User::factory()->create(['role' => 'ga']);
        $this->regularUser = User::factory()->create(['role' => 'user']);
    }

    /**
     * Test regular user can view My BAST Records page
     */
    public function test_regular_user_sees_my_bast_page()
    {
        // Create some BAST records for the user
        AssetBast::create([
            'asset_code_request_id' => AssetCodeRequest::create([
                'asset_name' => 'Laptop',
                'category' => 'Laptop',
                'recipient_id' => $this->regularUser->id,
                'requested_by_id' => $this->itStaff->id,
                'status' => 'pending',
            ])->id,
            'code_ga' => 'LAP-001',
            'asset_merk' => 'Dell',
            'asset_type' => 'Laptop',
            'recipient_id' => $this->regularUser->id,
            'issued_by_id' => $this->itStaff->id,
            'status' => 'pending_recipient_sign',
        ]);

        $response = $this->actingAs($this->regularUser)->get('/my-basts');

        $response->assertStatus(200);
        
        // Regular user should see title
        $response->assertSee('My BAST Records');
        
        // Regular user should NOT see tracking content/tab
        $response->assertDontSee('All BAST Tracking');
    }

    /**
     * Test IT staff should not see "My BAST Records" menu
     */
    public function test_it_staff_does_not_see_my_bast_menu()
    {
        $response = $this->actingAs($this->itStaff)->get('/dashboard/it');

        $response->assertStatus(200);
        
        // IT staff should NOT see "My BAST Records" in menu
        $response->assertDontSee('My BAST Records');
        
        // IT staff SHOULD see "BAST Tracking"
        $response->assertSee('BAST Tracking');
    }

    /**
     * Test GA staff should not see "My BAST Records" menu
     */
    public function test_ga_staff_does_not_see_my_bast_menu()
    {
        $response = $this->actingAs($this->gaStaff)->get('/dashboard/ga');

        $response->assertStatus(200);
        
        // GA staff should NOT see "My BAST Records" in menu
        $response->assertDontSee('My BAST Records');
        
        // GA staff SHOULD see "BAST Tracking"
        $response->assertSee('BAST Tracking');
    }

    /**
     * Test regular user sees their BAST in My BAST tab
     */
    public function test_regular_user_sees_their_bast_records()
    {
        $codeRequest = AssetCodeRequest::create([
            'asset_name' => 'Laptop Dell XPS',
            'category' => 'Laptop',
            'recipient_id' => $this->regularUser->id,
            'requested_by_id' => $this->itStaff->id,
            'status' => 'generated',
        ]);

        $bast = AssetBast::create([
            'asset_code_request_id' => $codeRequest->id,
            'code_ga' => 'LAP-2026-001',
            'asset_merk' => 'Dell',
            'asset_type' => 'Laptop',
            'recipient_id' => $this->regularUser->id,
            'issued_by_id' => $this->itStaff->id,
            'status' => 'pending_recipient_sign',
        ]);

        $response = $this->actingAs($this->regularUser)->get('/my-basts');

        $response->assertStatus(200);
        $response->assertSee('Laptop Dell XPS');
        // Use document_number or asset_name to verify BAST is shown
        $response->assertSee('Laptop');
    }

    /**
     * Test IT staff can access BAST tracking page
     */
    public function test_it_staff_can_access_bast_tracking()
    {
        $response = $this->actingAs($this->itStaff)->get('/bast/tracking');

        $response->assertStatus(200);
        $response->assertSee('BAST Signing Status Tracking');
    }

    /**
     * Test GA staff can access BAST tracking page
     */
    public function test_ga_staff_can_access_bast_tracking()
    {
        $response = $this->actingAs($this->gaStaff)->get('/bast/tracking');

        $response->assertStatus(200);
        $response->assertSee('BAST Signing Status Tracking');
    }

    /**
     * Test regular user cannot access BAST tracking page
     */
    public function test_regular_user_cannot_access_bast_tracking()
    {
        $response = $this->actingAs($this->regularUser)->get('/bast/tracking');

        $response->assertStatus(403);
    }

    /**
     * Test unauthenticated user is redirected to login
     */
    public function test_unauthenticated_user_redirected_to_login()
    {
        $response = $this->get('/my-basts');

        $response->assertRedirect(route('login'));
    }
}