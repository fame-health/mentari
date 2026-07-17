<?php

namespace Tests\Feature;

use App\Filament\Resources\RiskAlerts\Pages\ListRiskAlerts;
use App\Filament\Resources\RiskAlerts\Pages\ViewRiskAlert;
use App\Models\RiskAlert;
use App\Models\ScreeningResult;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminRiskAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_latest_alerts_are_listed_first_and_admin_can_change_read_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);
        $olderAlert = $this->createAlert($student, 'Alert Lama');
        $olderAlert->created_at = now()->subDay();
        $olderAlert->save();
        $latestAlert = $this->createAlert($student, 'Alert Terbaru');

        Livewire::actingAs($admin)
            ->test(ListRiskAlerts::class)
            ->assertCanSeeTableRecords([$latestAlert, $olderAlert], inOrder: true)
            ->assertTableActionVisible('markAsRead', $latestAlert)
            ->assertTableActionHasLabel('markAsRead', 'Tandai dibaca')
            ->assertTableActionHasIcon('markAsRead', 'heroicon-o-check-circle')
            ->callTableAction('markAsRead', $latestAlert);

        $this->assertNotNull($latestAlert->fresh()->dismissed_at);

        Livewire::actingAs($admin)
            ->test(ListRiskAlerts::class)
            ->assertTableActionVisible('markAsUnread', $latestAlert->fresh())
            ->callTableAction('markAsUnread', $latestAlert->fresh());

        $this->assertNull($latestAlert->fresh()->dismissed_at);
    }

    public function test_admin_can_view_professional_risk_alert_detail(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'role' => 'student',
            'name' => 'Siswa Risiko',
            'email' => 'risiko@mentari.test',
            'streak_days' => 4,
            'last_activity_date' => today(),
        ]);
        $screening = ScreeningResult::create([
            'user_id' => $student->id,
            'taken_at' => now()->subHour(),
            'depression_score' => 18,
            'depression_severity' => 'moderate',
            'anxiety_score' => 16,
            'anxiety_severity' => 'severe',
            'stress_score' => 20,
            'stress_severity' => 'moderate',
            'summary' => 'Ringkasan screening siswa.',
        ]);
        $alert = RiskAlert::create([
            'user_id' => $student->id,
            'screening_result_id' => $screening->id,
            'level' => 'urgent',
            'title' => 'Butuh tindak lanjut',
            'message' => 'Siswa perlu dipantau hari ini.',
            'recommendation' => 'Hubungi konselor dan wali kelas.',
        ]);

        Livewire::actingAs($admin)
            ->test(ViewRiskAlert::class, ['record' => $alert->getRouteKey()])
            ->assertOk()
            ->assertSee('Detail Alert Risiko')
            ->assertSee('Butuh tindak lanjut')
            ->assertSee('Pesan alert')
            ->assertSee('Rekomendasi tindak lanjut')
            ->assertSee('Konteks screening')
            ->assertSee('Profil siswa')
            ->assertSee('Siswa Risiko')
            ->assertSee('Urgent')
            ->assertSee('Ringkasan screening siswa.')
            ->assertSee('Tandai dibaca')
            ->assertDontSee('Screening result');
    }

    private function createAlert(User $student, string $title): RiskAlert
    {
        return RiskAlert::create([
            'user_id' => $student->id,
            'level' => 'attention',
            'title' => $title,
            'message' => 'Pesan alert untuk pengujian.',
            'recommendation' => 'Hubungi pendamping.',
        ]);
    }
}
