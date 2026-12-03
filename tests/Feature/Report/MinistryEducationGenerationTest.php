<?php

namespace Tests\Feature\Report;

use App\Models\Employee;
use Carbon\Carbon;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinistryEducationGenerationTest extends TestCase
{
    use RefreshDatabase;

    protected Employee $actor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
        $this->actor = Employee::factory()->director()->create();

        Carbon::setTestNow(now());
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Carbon::setTestNow();
    }

    public function test_success_last_week(): void
    {
        $response = $this->actingAs($this->actor)
            ->getJson(route('reports.ministry-education.availability', [
                'lastWeek' => true,
            ]));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'redirectUrl',
            ]);

        $response = $this->actingAs($this->actor)
            ->getJson(route('reports.ministry-education.download', [
                'lastWeek' => true,
            ]));

        $this->assertStringContainsString(
            'text/csv',
            $response->headers->get('Content-Type')
        );
    }

    public function test_success_period(): void
    {
        $response = $this->actingAs($this->actor)
            ->getJson(route('reports.ministry-education.availability', [
                'lastWeek' => false,
                'dateFrom' => Carbon::now()->subWeek()->format('Y-m-d'),
                'dateTo' => Carbon::now()->subDays(4)->format('Y-m-d'),
            ]));
        $response->assertStatus(200)
            ->assertJsonStructure([
                'redirectUrl',
            ]);

        $response = $this->actingAs($this->actor)
            ->getJson(route('reports.ministry-education.download', [
                'lastWeek' => false,
                'dateFrom' => Carbon::now()->subWeek()->format('Y-m-d'),
                'dateTo' => Carbon::now()->subDays(4)->format('Y-m-d'),
            ]));

        $this->assertStringContainsString(
            'text/csv',
            $response->headers->get('Content-Type')
        );
    }

    public function test_fail_no_last_week(): void
    {
        $response = $this->actingAs($this->actor)
            ->getJson(route('reports.ministry-education.availability', [
            ]));
        $response->assertStatus(422);
    }

    public function test_fail_no_period_with_false_last_week(): void
    {
        $response = $this->actingAs($this->actor)
            ->getJson(route('reports.ministry-education.availability', [
                'lastWeek' => false,
                'dateFrom' => null,
                'dateTo' => null,
            ]));
        $response->assertStatus(422);
    }
}
