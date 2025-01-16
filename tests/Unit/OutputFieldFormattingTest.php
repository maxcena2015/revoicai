<?php

namespace Tests\Unit;

use App\Domain\Job\Model\OutputField;
use App\Domain\Job\Model\OutputFieldExtend;
use App\Domain\Job\Service\OutputFieldService;
use Tests\TestCase;

/**
 * OutputFieldService::formatJobListingData() turns a raw value from the model into
 * what is stored in the listing, according to the field settings an admin configured
 * and the per-team overrides (OutputFieldExtend).
 */
class OutputFieldFormattingTest extends TestCase
{
    private function format(array $field, $value, ?array $blacklist = null, ?array $extend = null, string $lang = 'en')
    {
        return OutputFieldService::formatJobListingData(
            new OutputField($field),
            $extend ? new OutputFieldExtend($extend) : null,
            $blacklist,
            $value,
            $lang
        );
    }

    public function test_value_without_rules_is_only_trimmed_and_whitespace_collapsed(): void
    {
        $this->assertSame('Soft cotton T-shirt', $this->format([], "  Soft   cotton\n T-shirt "));
    }

    public function test_no_html_strips_tags(): void
    {
        $this->assertSame('Soft cotton shirt', $this->format(['no_html' => true], '<p>Soft <b>cotton</b> shirt</p>'));
    }

    public function test_no_commas_replaces_commas_with_spaces(): void
    {
        $this->assertSame('red blue green', $this->format(['no_commas' => true], 'red, blue,green'));
    }

    public function test_blacklisted_words_are_removed_case_insensitively(): void
    {
        $value = 'Best Nike style shirt, better than adidas';

        $this->assertSame(
            'Best style shirt, better than',
            $this->format(['apply_blacklist' => true], $value, ['nike', 'Adidas'])
        );
    }

    public function test_blacklist_is_ignored_when_the_field_does_not_apply_it(): void
    {
        $this->assertSame('Nike shirt', $this->format(['apply_blacklist' => false], 'Nike shirt', ['nike']));
    }

    public function test_blacklist_matches_whole_words_only(): void
    {
        $this->assertSame('Nikestyle shirt', $this->format(['apply_blacklist' => true], 'Nikestyle shirt', ['nike']));
    }

    public function test_value_within_max_bytes_is_kept_whole(): void
    {
        $this->assertSame('hello big world', $this->format(['max_bytes' => 100], 'hello big world'));
        $this->assertSame('hello big world', $this->format(['max_bytes' => 15], 'hello big world'));
    }

    public function test_value_over_max_bytes_is_cut_at_a_word_boundary(): void
    {
        $result = $this->format(['max_bytes' => 12], 'hello big world');

        $this->assertSame('hello big', $result);
        $this->assertLessThanOrEqual(12, strlen($result));
    }

    public function test_team_max_bytes_overrides_the_field_limit(): void
    {
        $result = $this->format(['max_bytes' => 100], 'one two three four', null, ['max_bytes' => 9]);

        $this->assertSame('one two', $result);
    }

    public function test_stop_words_are_removed(): void
    {
        $result = $this->format(['no_stop_words' => true], 'The shirt with the pocket and the collar');

        $this->assertSame('shirt pocket collar', $result);
    }

    public function test_duplicate_words_are_removed(): void
    {
        $this->assertSame('red shirt blue', $this->format(['no_duplicates' => true], 'red shirt red blue shirt'));
    }

    public function test_bullet_characters_are_removed_with_no_unicode(): void
    {
        $this->assertSame('Soft Warm', $this->format(['no_unicode' => true], "\u{2022} Soft \u{2022} Warm"));
    }

    public function test_trim_end_removes_trailing_characters(): void
    {
        $this->assertSame('Soft shirt', $this->format(['trim_end' => '.!'], 'Soft shirt.!.'));
    }

    public function test_team_prefix_and_suffix_are_added(): void
    {
        $result = $this->format([], 'shirt', null, ['add_start' => 'ACME', 'add_end' => '(2024)']);

        $this->assertSame('ACME shirt (2024)', $result);
    }

    public function test_html_list_is_split_into_an_array_field(): void
    {
        $result = $this->format(['is_array' => true], '<li>Soft cotton</li><li>Machine washable</li>');

        $this->assertSame(['Soft cotton', 'Machine washable'], $result);
    }

    public function test_comma_separated_string_is_split_into_an_array_field(): void
    {
        $this->assertSame(['shirt', 'cotton', 'summer'], $this->format(['is_array' => true], 'shirt, cotton, summer'));
    }

    public function test_array_value_is_formatted_item_by_item(): void
    {
        $result = $this->format(['is_array' => true, 'max_bytes' => 10, 'no_html' => true], ['<b>Soft</b> cotton fabric', 'Washable']);

        $this->assertSame(['Soft', 'Washable'], $result);
    }
}
