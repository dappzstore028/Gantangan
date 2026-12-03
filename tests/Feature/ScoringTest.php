<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Score;
use App\Models\User;
use App\Services\LeaderboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoringTest extends TestCase
{
    use RefreshDatabase;

    private array $scores = ['suara' => 80, 'irama' => 70, 'durasi' => 60, 'gaya' => 50];

    public function test_total_uses_weighted_formula(): void
    {
        // 80*0.3 + 70*0.3 + 60*0.2 + 50*0.2 = 67
        $this->assertSame(67.0, Score::computeTotal(80, 70, 60, 50));
    }

    public function test_juri_can_score_and_rescoring_updates_instead_of_duplicating(): void
    {
        $juri = User::factory()->juri()->create();
        $event = Event::factory()->judging()->create();
        $registration = Registration::factory()->approved()->create(['event_id' => $event->id]);

        $this->actingAs($juri)->post(route('judge.scores.store', $registration), $this->scores)->assertSessionHasNoErrors();
        $this->actingAs($juri)->post(route('judge.scores.store', $registration), ['suara' => 100] + $this->scores);

        $this->assertDatabaseCount('scores', 1);
        $this->assertEquals(73.0, (float) $registration->scores()->first()->total);
    }

    public function test_score_values_are_validated(): void
    {
        $juri = User::factory()->juri()->create();
        $event = Event::factory()->judging()->create();
        $registration = Registration::factory()->approved()->create(['event_id' => $event->id]);

        $this->actingAs($juri)
            ->post(route('judge.scores.store', $registration), ['suara' => 150] + $this->scores)
            ->assertSessionHasErrors('suara');
    }

    public function test_peserta_cannot_score(): void
    {
        $event = Event::factory()->judging()->create();
        $registration = Registration::factory()->approved()->create(['event_id' => $event->id]);

        $this->actingAs(User::factory()->create())
            ->post(route('judge.scores.store', $registration), $this->scores)
            ->assertForbidden();
    }

    public function test_cannot_score_when_event_is_not_in_judging_stage(): void
    {
        $event = Event::factory()->create(); // masih open
        $registration = Registration::factory()->approved()->create(['event_id' => $event->id]);

        $this->actingAs(User::factory()->juri()->create())
            ->post(route('judge.scores.store', $registration), $this->scores)
            ->assertForbidden();
    }

    public function test_leaderboard_ranks_by_average_score(): void
    {
        $event = Event::factory()->judging()->create();
        $juri1 = User::factory()->juri()->create();
        $juri2 = User::factory()->juri()->create();

        $low = Registration::factory()->approved(1)->create(['event_id' => $event->id]);
        $high = Registration::factory()->approved(2)->create([
            'event_id' => $event->id, 'bird_class_id' => $low->bird_class_id,
        ]);

        foreach ([$juri1, $juri2] as $juri) {
            Score::create(['registration_id' => $low->id, 'judge_id' => $juri->id, 'suara' => 50, 'irama' => 50, 'durasi' => 50, 'gaya' => 50, 'total' => 50]);
            Score::create(['registration_id' => $high->id, 'judge_id' => $juri->id, 'suara' => 90, 'irama' => 90, 'durasi' => 90, 'gaya' => 90, 'total' => 90]);
        }

        $ranking = app(LeaderboardService::class)->forEvent($event)->first();

        $this->assertSame($high->id, $ranking->first()->id);
        $this->assertEquals(90, $ranking->first()->average_score);
        $this->get(route('leaderboard.show', $event))->assertOk();
    }
}
