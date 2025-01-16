<?php

namespace App\Domain\Integration\Service;

use App\Domain\Integration\Model\AmazonMarketplace;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AmazonMarketplaceService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            'market_code' => ['required', 'string', 'unique:amazon_marketplaces,market_code,'.$data['id'] ?? 0, 'max:2'],
            'marketplace_id' => ['required', 'string', 'unique:amazon_marketplaces,marketplace_id,'.$data['id'] ?? 0],
            'region' => ['required', 'string', 'max:2', Rule::in(AmazonMarketplace::$regions)],
            'seller_url' => ['required', 'url:https'],
            'vendor_url' => ['required', 'url:https'],
            'domain_name' => ['required', 'string'],
            'active' => ['required', 'boolean'],
            'default_currency_code' => ['required', 'string'],
            'default_language_code' => ['required', 'string'],
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function updateFromAmazonValidator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string'],
            'domain_name' => ['required', 'string'],
            'default_language_code' => ['required', 'string'],
            'default_currency_code' => ['required', 'string'],
        ]);
    }

    /**
     * Validate and create a new Amazon marketplace.
     *
     * @return \App\Domain\Integration\Model\AmazonMarketplace
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return AmazonMarketplace::create(array_merge($validator->validated(),
            [
                'market' => __('app/model/amazonMarketplaces.markets_codes.'.$data['market_code']),
                'domain_name' => str_replace('/', '', preg_replace('/^www\./', '', $data['domain_name'])),
            ]
        ));
    }

    /**
     * Validate and Update a Amazon marketplace.
     *
     * @return \App\Domain\Integration\Model\AmazonMarketplace
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(AmazonMarketplace $amazon_marketplace, array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $amazon_marketplace->update(array_merge($validator->validated(),
            [
                'market' => __('app/model/amazonMarketplaces.markets_codes.'.$data['market_code']),
            ]
        ));

        return $amazon_marketplace;
    }

    /**
     * Validate and Update a Amazon marketplace from API data.
     *
     * @return \App\Domain\Integration\Model\AmazonMarketplace
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateFromAmazon(AmazonMarketplace $amazon_marketplace, array $data)
    {
        $validator = $this->updateFromAmazonValidator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $amazon_marketplace->update($validator->validated());

        return $amazon_marketplace;
    }

    /**
     * Delete the given Amazon marketplace
     *
     * @return void
     */
    public function destroy(AmazonMarketplace $amazon_marketplace)
    {
        $amazon_marketplace->delete();
    }
}
