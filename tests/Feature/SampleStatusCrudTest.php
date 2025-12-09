<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\SampleStatus\BaseHangerStatus;
use App\Models\SampleStatus\FirstProtoStatus;
use App\Models\SampleStatus\PrintEmbrSoffStatus;
use App\Models\SampleStatus\BlackSsFitStatus;
use App\Models\SampleStatus\TestSampleStatus;
use App\Models\SampleStatus\GssPpStatus;
use App\Models\SampleStatus\FfpStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SampleStatusCrudTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a simple user without factory for testing
        $this->user = User::create([
            'emp_id' => 'TEST001',
            'full_name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $this->actingAs($this->user);
    }

    /** @test */
    public function test_base_hanger_status_crud_operations()
    {
        // Create
        $response = $this->post(route('samplestatus.base-hanger-statuses.store'), [
            'name' => 'Test Base Hanger Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.base-hanger-statuses.index'));
        $this->assertDatabaseHas('base_hanger_statuses', ['name' => 'Test Base Hanger Status']);

        $status = BaseHangerStatus::where('name', 'Test Base Hanger Status')->first();

        // Read/Index
        $response = $this->get(route('samplestatus.base-hanger-statuses.index'));
        $response->assertStatus(200);
        $response->assertSee('Test Base Hanger Status');

        // Update
        $response = $this->put(route('samplestatus.base-hanger-statuses.update', $status), [
            'name' => 'Updated Base Hanger Status',
            'description' => 'Updated Description',
            'is_active' => '0',
        ]);
        $response->assertRedirect(route('samplestatus.base-hanger-statuses.index'));
        $this->assertDatabaseHas('base_hanger_statuses', ['name' => 'Updated Base Hanger Status']);

        // Delete
        $response = $this->delete(route('samplestatus.base-hanger-statuses.destroy', $status));
        $response->assertRedirect(route('samplestatus.base-hanger-statuses.index'));
        $this->assertDatabaseMissing('base_hanger_statuses', ['id' => $status->id]);
    }

    /** @test */
    public function test_first_proto_status_crud_operations()
    {
        $response = $this->post(route('samplestatus.first-proto-statuses.store'), [
            'name' => 'Test First Proto Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.first-proto-statuses.index'));
        $this->assertDatabaseHas('first_proto_statuses', ['name' => 'Test First Proto Status']);

        $status = FirstProtoStatus::where('name', 'Test First Proto Status')->first();

        $response = $this->get(route('samplestatus.first-proto-statuses.index'));
        $response->assertStatus(200);

        $response = $this->put(route('samplestatus.first-proto-statuses.update', $status), [
            'name' => 'Updated First Proto Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.first-proto-statuses.index'));

        $response = $this->delete(route('samplestatus.first-proto-statuses.destroy', $status));
        $response->assertRedirect(route('samplestatus.first-proto-statuses.index'));
    }

    /** @test */
    public function test_print_embr_soff_status_crud_operations()
    {
        $response = $this->post(route('samplestatus.print-embr-soff-statuses.store'), [
            'name' => 'Test Print Embr Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.print-embr-soff-statuses.index'));
        $this->assertDatabaseHas('print_embr_soff_statuses', ['name' => 'Test Print Embr Status']);

        $status = PrintEmbrSoffStatus::where('name', 'Test Print Embr Status')->first();

        $response = $this->get(route('samplestatus.print-embr-soff-statuses.index'));
        $response->assertStatus(200);

        $response = $this->put(route('samplestatus.print-embr-soff-statuses.update', $status), [
            'name' => 'Updated Print Embr Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.print-embr-soff-statuses.index'));

        $response = $this->delete(route('samplestatus.print-embr-soff-statuses.destroy', $status));
        $response->assertRedirect(route('samplestatus.print-embr-soff-statuses.index'));
    }

    /** @test */
    public function test_black_ss_fit_status_crud_operations()
    {
        $response = $this->post(route('samplestatus.black-ss-fit-statuses.store'), [
            'name' => 'Test Black SS Fit Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.black-ss-fit-statuses.index'));
        $this->assertDatabaseHas('black_ss_fit_statuses', ['name' => 'Test Black SS Fit Status']);

        $status = BlackSsFitStatus::where('name', 'Test Black SS Fit Status')->first();

        $response = $this->get(route('samplestatus.black-ss-fit-statuses.index'));
        $response->assertStatus(200);

        $response = $this->put(route('samplestatus.black-ss-fit-statuses.update', $status), [
            'name' => 'Updated Black SS Fit Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.black-ss-fit-statuses.index'));

        $response = $this->delete(route('samplestatus.black-ss-fit-statuses.destroy', $status));
        $response->assertRedirect(route('samplestatus.black-ss-fit-statuses.index'));
    }

    /** @test */
    public function test_test_sample_status_crud_operations()
    {
        $response = $this->post(route('samplestatus.test-sample-statuses.store'), [
            'name' => 'Test Sample Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.test-sample-statuses.index'));
        $this->assertDatabaseHas('test_sample_statuses', ['name' => 'Test Sample Status']);

        $status = TestSampleStatus::where('name', 'Test Sample Status')->first();

        $response = $this->get(route('samplestatus.test-sample-statuses.index'));
        $response->assertStatus(200);

        $response = $this->put(route('samplestatus.test-sample-statuses.update', $status), [
            'name' => 'Updated Test Sample Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.test-sample-statuses.index'));

        $response = $this->delete(route('samplestatus.test-sample-statuses.destroy', $status));
        $response->assertRedirect(route('samplestatus.test-sample-statuses.index'));
    }

    /** @test */
    public function test_gss_pp_status_crud_operations()
    {
        $response = $this->post(route('samplestatus.gss-pp-statuses.store'), [
            'name' => 'Test GSS PP Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.gss-pp-statuses.index'));
        $this->assertDatabaseHas('gss_pp_statuses', ['name' => 'Test GSS PP Status']);

        $status = GssPpStatus::where('name', 'Test GSS PP Status')->first();

        $response = $this->get(route('samplestatus.gss-pp-statuses.index'));
        $response->assertStatus(200);

        $response = $this->put(route('samplestatus.gss-pp-statuses.update', $status), [
            'name' => 'Updated GSS PP Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.gss-pp-statuses.index'));

        $response = $this->delete(route('samplestatus.gss-pp-statuses.destroy', $status));
        $response->assertRedirect(route('samplestatus.gss-pp-statuses.index'));
    }

    /** @test */
    public function test_ffp_status_crud_operations()
    {
        $response = $this->post(route('samplestatus.ffp-statuses.store'), [
            'name' => 'Test FFP Status',
            'description' => 'Test Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.ffp-statuses.index'));
        $this->assertDatabaseHas('ffp_statuses', ['name' => 'Test FFP Status']);

        $status = FfpStatus::where('name', 'Test FFP Status')->first();

        $response = $this->get(route('samplestatus.ffp-statuses.index'));
        $response->assertStatus(200);

        $response = $this->put(route('samplestatus.ffp-statuses.update', $status), [
            'name' => 'Updated FFP Status',
            'description' => 'Updated Description',
            'is_active' => '1',
        ]);
        $response->assertRedirect(route('samplestatus.ffp-statuses.index'));

        $response = $this->delete(route('samplestatus.ffp-statuses.destroy', $status));
        $response->assertRedirect(route('samplestatus.ffp-statuses.index'));
    }
}
