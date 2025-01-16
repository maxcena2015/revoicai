<?php

namespace Tests\Feature;

use App\Domain\Job\Model\JobListing;
use App\Domain\User\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ListingFixtures;
use Tests\TestCase;

class ListingAssignmentTest extends TestCase
{
    use ListingFixtures;
    use RefreshDatabase;

    private function listingFor(User $user): JobListing
    {
        $job = $this->createJob($user, $format = $this->createOutputFormat($user->team), [$this->sampleRow()]);

        return JobListing::create([
            'job_id' => $job->id,
            'job_item_id' => $job->items->first()->id,
            'output_format_id' => $format->id,
            'data' => ['sku' => 'SKU-1'],
            'status' => JobListing::STATUS_DRAFT,
        ]);
    }

    public function test_listings_can_be_assigned_to_a_team_member(): void
    {
        $owner = $this->createUserWithCredits(1);
        $listing = $this->listingFor($owner);

        $this->actingAs($owner)
            ->put(route('listings.action.assignment'), ['ids' => [$listing->id], 'user_id' => $owner->id])
            ->assertSessionHasNoErrors();

        $this->assertSame($owner->id, $listing->fresh()->assigned_user_id);
    }

    public function test_listings_cannot_be_assigned_to_a_user_outside_the_team(): void
    {
        $owner = $this->createUserWithCredits(1);
        $stranger = User::factory()->withPersonalTeam()->create();
        $listing = $this->listingFor($owner);

        $this->actingAs($owner)
            ->put(route('listings.action.assignment'), ['ids' => [$listing->id], 'user_id' => $stranger->id])
            ->assertSessionHasErrors('user_id');

        $this->assertNull($listing->fresh()->assigned_user_id);
    }

    public function test_listings_of_another_team_are_not_changed(): void
    {
        $owner = $this->createUserWithCredits(1);
        $other = $this->createUserWithCredits(1);
        $listing = $this->listingFor($other);

        $this->actingAs($owner)
            ->put(route('listings.action.assignment'), ['ids' => [$listing->id, 999], 'status' => JobListing::STATUS_FINALIZED]);

        $this->assertSame(JobListing::STATUS_DRAFT, $listing->fresh()->status);
    }
}
