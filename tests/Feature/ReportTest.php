<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function usageRequest(array $overrides = []): array
    {
        return array_merge([
            'rpType' => Report::TYPE_USAGE,
            'rpPeriodStart' => now()->subMonth()->toDateString(),
            'rpPeriodEnd' => now()->toDateString(),
        ], $overrides);
    }

    public function test_guests_must_sign_in_to_see_reports(): void
    {
        $this->get('/reports')->assertRedirect('/login');
    }

    public function test_admin_can_create_and_view_a_usage_report(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/reports/create')->assertOk()->assertSee('System Usage Report');

        $response = $this->actingAs($admin)->post('/reports', $this->usageRequest());

        $report = Report::first();
        $response->assertRedirect(route('reports.show', $report));
        $this->assertSame('Active', $report->rpStatus);
        $this->assertDatabaseHas('usage_report', ['rpID' => $report->rpID, 'urTotalScreenings' => 0]);

        $this->actingAs($admin)->get(route('reports.show', $report))->assertOk()->assertSee('No data was found');
        $this->actingAs($admin)->get('/reports')->assertOk()->assertSee('#'.$report->rpID);
    }

    public function test_admin_can_archive_and_delete_a_report(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/reports', $this->usageRequest());
        $report = Report::first();

        $this->actingAs($admin)->get(route('reports.edit', $report))->assertOk();
        $this->actingAs($admin)->put(route('reports.update', $report), ['rpStatus' => 'Archived'])
            ->assertRedirect(route('reports.show', $report));
        $this->assertSame('Archived', $report->fresh()->rpStatus);

        $this->actingAs($admin)->delete(route('reports.destroy', $report))->assertRedirect(route('reports.index'));
        $this->assertDatabaseMissing('report', ['rpID' => $report->rpID]);
        $this->assertDatabaseMissing('usage_report', ['rpID' => $report->rpID]);
    }

    public function test_other_users_cannot_see_change_or_delete_reports(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/reports', $this->usageRequest());
        $report = Report::first();

        $user = User::factory()->create();
        $this->actingAs($user)->get(route('reports.show', $report))->assertForbidden();
        $this->actingAs($user)->get(route('reports.edit', $report))->assertForbidden();
        $this->actingAs($user)->put(route('reports.update', $report), ['rpStatus' => 'Archived'])->assertForbidden();
        $this->actingAs($user)->delete(route('reports.destroy', $report))->assertForbidden();
        $this->actingAs($user)->get('/reports')->assertOk()->assertDontSee('#'.$report->rpID);
    }

    public function test_only_admin_can_request_a_usage_report(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/reports', $this->usageRequest())
            ->assertSessionHasErrors('rpType');

        $this->assertSame(0, Report::count());
    }

    public function test_period_dates_are_checked(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/reports', $this->usageRequest(['rpPeriodEnd' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors('rpPeriodEnd');

        $this->actingAs($admin)
            ->post('/reports', $this->usageRequest(['rpPeriodStart' => now()->toDateString(), 'rpPeriodEnd' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('rpPeriodEnd');

        $this->assertSame(0, Report::count());
    }
}
