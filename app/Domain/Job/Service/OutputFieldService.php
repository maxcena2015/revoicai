<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Facade\JobListingService;
use App\Domain\Job\Model\OutputField;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use voku\helper\StopWords;

class OutputFieldService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'key' => ['required', 'string', 'max:255'],
            'output_format_id' => ['required', 'integer', 'exists:output_formats,id'],
            'type' => ['required_if:for_chat_gpt,1', 'nullable', 'string', Rule::in(OutputField::$field_types)],
            'description' => ['required_if:for_chat_gpt,1', 'nullable', 'string'],
            'required' => ['required', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'for_chat_gpt' => ['nullable', 'boolean'],
            'show_in_table' => ['nullable', 'boolean'],
            'predefined_job' => ['nullable', 'boolean'],
            'no_html' => ['nullable', 'boolean'],
            'is_array' => ['nullable', 'boolean'],
            'no_commas' => ['nullable', 'boolean'],
            'no_stop_words' => ['nullable', 'boolean'],
            'no_duplicates' => ['nullable', 'boolean'],
            'no_unicode' => ['nullable', 'boolean'],
            'apply_blacklist' => ['nullable', 'boolean'],
            'separate_column' => ['nullable', 'boolean'],
            'max_bytes' => ['nullable', 'integer', 'min:0'],
            'trim_end' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'listing_min_bytes' => ['nullable', 'integer', 'min:0'],
            'listing_max_bytes' => ['nullable', 'integer', 'min:'.(isset($data['listing_min_bytes']) ? $data['listing_min_bytes'] : 0)],
            'listing_each_item' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateFieldsOrder(array $data)
    {
        return Validator::make($data, [
            'fields_order' => ['required', 'array', 'min:1'],
            'fields_order.*' => ['required', 'array', 'min:2'],
            'fields_order.*.id' => ['nullable', 'integer'],
            'fields_order.*.order' => ['required', 'integer'],
        ]);
    }

    /**
     * Validate and create a new Output Field.
     *
     * @return \App\Domain\Job\Model\OutputField
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $change_data = [];

        if (isset($data['for_chat_gpt']) && $data['for_chat_gpt']) {
            $change_data['predefined_job'] = false;
        }

        if (isset($data['predefined_job']) && $data['predefined_job']) {
            $change_data['for_chat_gpt'] = false;
        }

        return OutputField::create(array_merge($validator->validated(), $change_data));
    }

    /**
     * Validate and Update a Output Field.
     *
     * @return \App\Domain\Job\Model\OutputField
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(OutputField $output_field, array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $change_data = [];

        if (isset($data['for_chat_gpt']) && $data['for_chat_gpt']) {
            $change_data['predefined_job'] = false;
        }

        if (isset($data['predefined_job']) && $data['predefined_job']) {
            $change_data['for_chat_gpt'] = false;
        }

        $check_needs_improvement_listings = (isset($data['listing_min_bytes']) && $output_field->listing_min_bytes != $data['listing_min_bytes']) || (isset($data['listing_max_bytes']) && $output_field->listing_max_bytes != $data['listing_max_bytes']);

        $output_field->update(array_merge($validator->validated(), $change_data));

        if ($check_needs_improvement_listings) {
            JobListingService::checkNeedsImprovementListings($output_field->output_format_id);
        }

        return $output_field;
    }

    /**
     * Validate and Update a Output Fields order.
     *
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateFieldsOrder(array $data)
    {
        $validator = $this->validatorUpdateFieldsOrder($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        foreach ($data['fields_order'] as $field_order) {
            $output_field = OutputField::find($field_order['id']);

            if ($output_field) {
                $output_field->update(['order' => $field_order['order']]);
            }
        }
    }

    /**
     * Delete the given Output Field
     *
     * @return void
     */
    public function destroy(OutputField $output_field)
    {
        $output_field->delete();
    }

    /**
     * Formatting the value according to the field settings and custom team settings
     *
     * @param  App\Domain\Job\Model\OutputField  $field
     * @param  App\Domain\Job\Model\OutputFieldExtend|null  $field_extend
     * @param  array|null  $blacklist_items
     * @param  string  $value
     * @param  string  $lang
     * @return string|array
     */
    public static function formatJobListingData($field, $field_extend, $blacklist_items, $value, $lang)
    {
        $array_separator = "\n";
        $is_array = is_array($value);

        // array os strings
        $array_values = $is_array ? $value : [$value];

        // No unicode
        if ($field->no_unicode) {
            // \u2022
            $unicode_list = ['2022'];

            $array_values = array_map(function ($value) use ($field, $array_separator, $unicode_list) {
                return preg_replace(
                    array_map(fn ($item) => '/\x{'.$item.'}/u', $unicode_list),
                    $field->is_array ? $array_separator : '',
                    $value
                );
            }, $array_values);
        }

        // No HTML
        if ($field->no_html) {
            $array_values = array_map(fn ($value) => strip_tags($value), $array_values);
        }

        // No commas
        if ($field->no_commas) {
            $array_values = array_map(fn ($value) => $value = str_replace(',', ' ', $value), $array_values);
        }

        // No stop words
        if ($field->no_stop_words && ! empty($lang)) {
            $stop_words = (new StopWords())->getStopWordsFromLanguage($lang);

            $array_values = array_map(function ($value) use ($stop_words) {
                return preg_replace(
                    array_map(fn ($stop_word) => '/\b'.preg_quote($stop_word, '/').'\b/iu', $stop_words),
                    '',
                    $value
                );
            }, $array_values);
        }

        // Remove words which are part of a blacklist
        if ($field->apply_blacklist && $blacklist_items) {
            $array_values = array_map(function ($value) use ($blacklist_items) {
                return preg_replace(
                    array_map(fn ($blacklist_item) => '/\b'.preg_replace('/[^A-Za-z0-9.!?]/', '', $blacklist_item).'\b/i', $blacklist_items),
                    '',
                    $value
                );
            }, $array_values);
        }

        // Truncate max bytes (whole words only)
        $max_bytes = $field_extend?->max_bytes && $field_extend?->max_bytes > 0
            ? $field_extend->max_bytes
            : $field->max_bytes;
        if ($max_bytes && $max_bytes > 0) {
            $array_values = array_map(function ($value) use ($max_bytes) {
                if (strlen($value) <= $max_bytes) {
                    return $value;
                }

                // Cut at max_bytes + 1 and drop the last, possibly cut, word.
                return preg_replace('/\s+?(\S+)?$/', '', substr($value, 0, $max_bytes + 1));
            }, $array_values);
        }

        // Trim string and remove multiple whitespaces
        $array_values = array_map(fn ($value) => preg_replace(['/\s+/'], ' ', trim($value)), $array_values);

        // Trim characters from the end of a string
        if ($field->trim_end && ! empty($field->trim_end)) {
            $array_values = array_map(function ($value) use ($field) {
                return rtrim($value, str_replace(' ', '\\', $field->trim_end));
            }, $array_values);
        }

        // Add to start
        if ($field_extend?->add_start) {
            $array_values = array_map(function ($value) use ($field_extend) {
                return $field_extend->add_start.' '.$value;
            }, $array_values);
        }

        // Add to end
        if ($field_extend?->add_end) {
            $array_values = array_map(function ($value) use ($field_extend) {
                return $value.' '.$field_extend->add_end;
            }, $array_values);
        }

        // No duplicates
        if ($field->no_duplicates) {
            $array_values = array_map(function ($value) {
                return implode(' ', array_values(array_unique(explode(' ', $value))));
            }, $array_values);
        }

        // As array
        if ($field->is_array && ! $is_array) {
            $str = str_replace(
                [
                    '"[',
                    ']"',
                    '\">',
                ],
                [
                    '[',
                    ']',
                    '"',
                ],
                $array_values[0]
            );

            $str = str_replace(['<p>', '</p>', '<\/p>', '<br>', '<li>', '</li>', '<\/li>', '|'], $array_separator, $str);

            $array = array_filter(array_map('trim', explode($array_separator, $str)));
            if (count($array) === 1) {
                $array_separator = $field->no_commas ? ' ' : ',';
                $array = array_filter(array_map('trim', explode($array_separator, $str)));
            }

            $array_values = array_values($array);
            $is_array = true;
        }

        return $is_array ? $array_values : $array_values[0];
    }
}
