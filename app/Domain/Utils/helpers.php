<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use SellingPartnerApi\Model\ListingsV20210801\PatchOperation;

const PER_PAGE_ALL = 99999;

/**
 * @return array
 *
 * @throws \Illuminate\Validation\ValidationException
 */
function fail_validation(string $key, string $message)
{
    Validator::make([$key => 'some-value'], [
        $key => [function ($attribute, $value, $fail) use ($message) {
            $fail($message);
        }],
    ])->validate();
}

/**
 * @param  any  $result
 * @return array
 *
 * @throws \Illuminate\Validation\ValidationException
 */
function fail_validation_when($result, string $key, string $message)
{
    if ($result) {
        fail_validation($key, $message);
    }
}

/**
 * Date Long Format
 *
 * @param  Carbon\Carbon  $value
 * @param  string  $after
 * @param  string  $format
 * @return Carbon\Carbon
 */
function dateLongFormat($value, $after = '', $format = 'd.m.Y H:i')
{
    return Carbon::parse($value, config('app.timezone'))->format($format).($after ?? '');
}

/**
 * Insert array to array from position
 *
 * @param  array  $in_array
 * @param  array  $insert_array
 * @param  int  $pos
 * @return array
 */
function insertArrayToArray($in_array, $insert_array, $pos)
{
    array_splice($in_array, $pos, 0, $insert_array);

    return $in_array;
}

/**
 * String format
 *
 * @param string||array $value
 * @return string||array
 */
function stringFormat($value = 'N/A')
{
    return ! empty($value) ? $value : 'N/A';
}

/**
 * create PatchOperation object for patching Amazon listings attributes
 *
 * @param $marketplaceId
 * @return PatchOperation
 */
function getAmazonAttributePatchOperation(string $path, $value)
{
    return new PatchOperation([
        'op' => 'replace',
        'path' => '/attributes/'.$path,
        'value' => $value,
    ]);
}

function getAmazonAttributeValueArray($value, $language_tag, $marketplaceId)
{
    return [
        'value' => $value,
        'language_tag' => $language_tag,
        'marketplace_id' => $marketplaceId,
    ];
}
