<?php
namespace Tests\Feature;

use App\Exceptions\UnitNotAvailableException;
use App\Models\{Customer, ExcavatorUnit, Operator, User};
use App\Services\RentalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalFlowTest extends TestCase
{
    use RefreshDatabase;

    private function setupData(): array
    {
        $u = User::create(['name' => 'U', 'email' => 'u@t.com', 'password' => 'password', 'role' => 'user']);
        $unit = ExcavatorUnit::create(['code' => 'T1', 'name' => 'Test', 'daily_rate' => 1000000, 'bucket_capacity' => 1]);
        $op = Operator::create(['name' => 'Op', 'phone' => '1', 'license_no' => 'X']);
        $c = Customer::create(['name' => 'C', 'phone' => '1']);
        return [$u, $unit, $op, $c];
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_user_role_cannot_open_admin_pages(): void
    {
        [$u] = $this->setupData();
        $this->actingAs($u)->get('/customers')->assertStatus(403);
        $this->actingAs($u)->get('/')->assertOk();
    }

    public function test_late_return_generates_penalty_and_damage_fee(): void
    {
        [$u, $unit, $op, $c] = $this->setupData();
        $svc = app(RentalService::class);
        $r = $svc->create(['equipment_id' => $unit->id, 'operator_id' => $op->id, 'customer_id' => $c->id,
            'project_location' => 'X', 'start_date' => now()->subDays(10)->toDateString(), 'days' => 3], $u->id);

        $svc->finish($r, ['returned_at' => now()->toDateString(), 'kondisi' => 'rusak ringan']);
        $r->refresh();

        $this->assertEquals(7, $r->late_days);
        $this->assertEquals(7 * 1000000 * 1.5, (float) $r->penalty);
        $this->assertEquals(3000000 + 1500000 + 10500000 + 500000, (float) $r->total);
        $this->assertEquals('perawatan', $unit->fresh()->status);
    }

    public function test_unavailable_unit_throws_custom_exception(): void
    {
        [$u, $unit, $op, $c] = $this->setupData();
        $unit->setStatus('disewa');
        $this->expectException(UnitNotAvailableException::class);
        app(RentalService::class)->create(['equipment_id' => $unit->id, 'operator_id' => $op->id, 'customer_id' => $c->id,
            'project_location' => 'X', 'start_date' => now()->toDateString(), 'days' => 2], $u->id);
    }
}
