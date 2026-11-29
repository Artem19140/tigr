<?php

namespace Tests\Feature\Counter;

use App\Enums\CounterKey;
use App\Models\Center;
use App\Models\Counter;
use App\Modules\Counter\GroupNumberGenerator;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupNumberGeneratorTest extends TestCase
{
    use RefreshDatabase;

    protected GroupNumberGenerator $generator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->generator = app(GroupNumberGenerator::class);
        Center::factory()->create();
        Carbon::setTestNow(Carbon::create(2025, 5, 1, 10, 0, 0));

        Counter::create([
            'key' => CounterKey::Group,
            'value' => CounterKey::Group->defaultValue(),
        ]);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Carbon::setTestNow();
    }

    public function test_group_number_generation(): void
    {
        $firstNumber = $this->generator->execute();

        $this->assertEquals($firstNumber, CounterKey::Group->defaultValue());

        $secondNumber = $this->generator->execute();

        $this->assertEquals($secondNumber, CounterKey::Group->defaultValue() + 1);

        $thirdNumber = $this->generator->execute();

        $this->assertEquals($thirdNumber, CounterKey::Group->defaultValue() + 2);
    }

    public function test_group_number_generation_change_day(): void
    {
        $number = $this->generator->execute();
        $this->assertEquals($number, CounterKey::Group->defaultValue());

        Carbon::setTestNow(Carbon::now()->addDay());

        $anotherDayNumber = $this->generator->execute();
        $this->assertEquals($anotherDayNumber, CounterKey::Group->defaultValue());
    }
}
