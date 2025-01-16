<?php

namespace Tests\Feature;

use App\Domain\FreeListing\Model\FreeListing;
use App\Domain\Job\Model\Job;
use App\Domain\User\Facade\TeamService;
use App\Domain\User\Model\TeamCredit;
use App\Rules\EnoughTeamCredits;
use App\Rules\FreeListingPerDayLimit;
use App\Rules\FreeListingTotalLimit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\Support\ListingFixtures;
use Tests\TestCase;

/**
 * Credits: one credit per generated listing, withdrawn up front for the whole job.
 * Free listings (landing page, no account): limited per email/IP per day and in total.
 */
class CreditsAndLimitsTest extends TestCase
{
    use ListingFixtures;
    use RefreshDatabase;

    private function passes($rule, $value, string $attribute = 'items'): bool
    {
        return Validator::make([$attribute => $value], [$attribute => [$rule]])->passes();
    }

    public function test_enough_team_credits_allows_up_to_the_balance(): void
    {
        $team = $this->createUserWithCredits(5)->team;

        // Used on the job's items: one credit per item.
        $this->assertTrue($this->passes(new EnoughTeamCredits($team->id), array_fill(0, 5, $this->sampleRow())));
        $this->assertFalse($this->passes(new EnoughTeamCredits($team->id), array_fill(0, 6, $this->sampleRow())));

        $this->assertTrue($this->passes(new EnoughTeamCredits($team->id), 5));
        $this->assertFalse($this->passes(new EnoughTeamCredits($team->id), 6));
    }

    public function test_unlimited_plan_ignores_the_balance(): void
    {
        $team = $this->createUserWithCredits(0, unlimited: true)->team;

        $this->assertTrue($this->passes(new EnoughTeamCredits($team->id), array_fill(0, 1000, [])));
    }

    public function test_withdrawing_credits_adds_a_negative_entry_and_syncs_the_total(): void
    {
        $user = $this->createUserWithCredits(10);

        TeamService::checkAndWithdrawCredits($user->team, [
            'team_id' => $user->team->id,
            'user_id' => $user->id,
            'credits' => 3,
            'note' => 'Test job',
        ]);

        $this->assertSame(-3, TeamCredit::where('note', 'Test job')->value('credits'));
        $this->assertEquals(7, $user->team->fresh()->total_credits);
        $this->assertEquals(7, $user->team->fresh()->credits);
    }

    public function test_unlimited_plan_does_not_withdraw_credits(): void
    {
        $user = $this->createUserWithCredits(0, unlimited: true);

        TeamService::checkAndWithdrawCredits($user->team, [
            'team_id' => $user->team->id,
            'user_id' => $user->id,
            'credits' => 3,
            'note' => 'Test job',
        ]);

        $this->assertSame(0, TeamCredit::where('note', 'Test job')->count());
    }

    private function createFreeListings(int $count, array $attributes = []): void
    {
        for ($i = 0; $i < $count; $i++) {
            FreeListing::create(array_merge([
                'email' => 'guest@example.com',
                'ip_address' => '203.0.113.10',
                'output_lang' => 'en',
                'request_lang' => 'en',
                'placeholder' => str_repeat('Product description. ', 12),
                'date' => now()->toDateString(),
            ], $attributes));
        }
    }

    public function test_free_listings_are_limited_per_day(): void
    {
        $this->createFreeListings(FreeListing::PER_DAY_CREATE_LIMIT - 1);
        $this->assertTrue($this->passes(new FreeListingPerDayLimit, 'guest@example.com', 'email'));

        $this->createFreeListings(1);
        $this->assertFalse($this->passes(new FreeListingPerDayLimit, 'guest@example.com', 'email'));
        $this->assertFalse($this->passes(new FreeListingPerDayLimit, '203.0.113.10', 'ip_address'));

        $this->assertTrue($this->passes(new FreeListingPerDayLimit, 'other@example.com', 'email'));
    }

    public function test_free_listings_from_previous_days_do_not_count_towards_the_daily_limit(): void
    {
        $this->createFreeListings(FreeListing::PER_DAY_CREATE_LIMIT, ['date' => now()->subDay()->toDateString()]);

        $this->assertTrue($this->passes(new FreeListingPerDayLimit, 'guest@example.com', 'email'));
    }

    public function test_free_listings_are_limited_in_total(): void
    {
        $this->createFreeListings(FreeListing::TOTAL_CREATE_LIMIT - 1, ['date' => now()->subDays(10)->toDateString()]);
        $this->assertTrue($this->passes(new FreeListingTotalLimit, 'guest@example.com', 'email'));

        $this->createFreeListings(1, ['date' => now()->subDays(3)->toDateString()]);
        $this->assertFalse($this->passes(new FreeListingTotalLimit, 'guest@example.com', 'email'));
        $this->assertTrue($this->passes(new FreeListingTotalLimit, 'other@example.com', 'email'));
    }
}
