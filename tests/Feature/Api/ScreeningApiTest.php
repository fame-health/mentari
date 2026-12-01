<?php

namespace Tests\Feature\Api;

use App\Models\Recommendation;
use App\Models\ScreeningQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ScreeningApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_screening_is_scored_and_creates_an_urgent_alert_for_high_scores(): void
    {
        Sanctum::actingAs($user = User::factory()->create());
        $scales = [
            1 => 'stress', 2 => 'anxiety', 3 => 'depression', 4 => 'anxiety', 5 => 'depression',
            6 => 'stress', 7 => 'anxiety', 8 => 'stress', 9 => 'anxiety', 10 => 'depression',
            11 => 'stress', 12 => 'stress', 13 => 'depression', 14 => 'stress', 15 => 'anxiety',
            16 => 'depression', 17 => 'depression', 18 => 'stress', 19 => 'anxiety', 20 => 'anxiety',
            21 => 'depression',
        ];

        $questions = collect($scales)->map(
            fn (string $scale, int $number) => ScreeningQuestion::create([
                'number' => $number,
                'scale' => $scale,
                'text' => 'Pertanyaan '.$number,
                'sort_order' => $number,
                'is_active' => true,
            ]),
        );
        $script = Recommendation::create([
            'title' => 'Skrip konseling - Sangat Berat',
            'category' => Recommendation::COUNSELING_SCRIPT_CATEGORY,
            'severity' => 'extremely_severe',
            'description' => 'Hasil skrining menunjukkan kondisi sangat berat dan memerlukan penanganan segera.',
            'priority' => 'personalized',
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/v1/screening/results', [
            'answers' => $questions->map(fn (ScreeningQuestion $question): array => [
                'question_id' => $question->id,
                'score' => 3,
            ])->values()->all(),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.depression_score', 42)
            ->assertJsonPath('data.anxiety_score', 42)
            ->assertJsonPath('data.stress_score', 42)
            ->assertJsonPath('data.risk_alert.level', 'urgent')
            ->assertJsonPath('data.risk_alert.recommendation', $script->description)
            ->assertJsonPath('data.recommendation.severity', 'extremely_severe')
            ->assertJsonPath('data.analysis.title', 'Gejala Sangat Berat')
            ->assertJsonPath('data.analysis.severity_label', 'Sangat Berat');

        $this->assertDatabaseHas('risk_alerts', [
            'user_id' => $user->id,
            'level' => 'urgent',
            'recommendation' => $script->description,
        ]);
        $this->assertDatabaseHas('screening_results', [
            'user_id' => $user->id,
            'recommendation_id' => $script->id,
        ]);

        $this->assertFalse($user->fresh()->can_take_screening);
    }

    public function test_student_can_only_submit_once_until_admin_resets_access(): void
    {
        Sanctum::actingAs($user = User::factory()->create(['role' => 'student']));
        $question = ScreeningQuestion::create([
            'number' => 1,
            'scale' => 'depression',
            'text' => 'Pertanyaan pembatasan screening',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $payload = [
            'answers' => [
                ['question_id' => $question->id, 'score' => 1],
            ],
        ];

        $this->postJson('/api/v1/screening/results', $payload)->assertCreated();

        $this->postJson('/api/v1/screening/results', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('screening');

        $user->update(['can_take_screening' => true]);

        $this->postJson('/api/v1/screening/results', $payload)->assertCreated();

        $this->assertDatabaseCount('screening_results', 2);
        $this->assertFalse($user->fresh()->can_take_screening);
    }

    public function test_screening_access_reopens_the_next_day_automatically(): void
    {
        Sanctum::actingAs($user = User::factory()->create([
            'role' => 'student',
            'can_take_screening' => false,
        ]));
        $user->screeningResults()->create([
            'taken_at' => now()->subDay(),
            'depression_score' => 2,
            'depression_severity' => 'normal',
            'anxiety_score' => 2,
            'anxiety_severity' => 'normal',
            'stress_score' => 2,
            'stress_severity' => 'normal',
            'summary' => 'Hasil screening kemarin.',
        ]);
        $question = ScreeningQuestion::create([
            'number' => 1,
            'scale' => 'depression',
            'text' => 'Pertanyaan screening harian',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $payload = [
            'answers' => [
                ['question_id' => $question->id, 'score' => 1],
            ],
        ];

        $this->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.can_take_screening', true);

        $this->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('data.user.can_take_screening', true);

        $this->postJson('/api/v1/screening/results', $payload)->assertCreated();

        $this->postJson('/api/v1/screening/results', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('screening');

        $this->assertDatabaseCount('screening_results', 2);
    }
}
