<?php

namespace Tests\Feature\Auth;

use App\Models\Employee;
use App\Modules\Employee\EmployeeRouteResolver;
use Carbon\Carbon;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectResolverTest extends TestCase
{
    use RefreshDatabase;
    protected EmployeeRouteResolver $routeResolver;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
        Carbon::setTestNow(
            Carbon::now()
        );
        $this->routeResolver = app(EmployeeRouteResolver::class);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Carbon::setTestNow();
    }

    public function test_operator(): void
    {
        $employee = Employee::factory()
            ->operator()
            ->create();
        $this->assertEquals(route('foreign-nationals.index'), $this->routeResolver->resolve($employee));
    }

    public function test_examiner(): void
    {
        $employee = Employee::factory()
            ->examiner()
            ->create();
        $this->assertEquals(route('exams.index'), $this->routeResolver->resolve($employee));
    }

    public function test_director(): void
    {
        $employee = Employee::factory()
            ->director()
            ->create();
        $this->assertEquals(route('foreign-nationals.index'), $this->routeResolver->resolve($employee));
    }
}
