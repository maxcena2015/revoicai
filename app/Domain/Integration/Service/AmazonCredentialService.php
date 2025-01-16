<?php

namespace App\Domain\Integration\Service;

use App\Domain\Integration\Model\AmazonCredential;
use App\Domain\Integration\Model\AmazonMarketplace;
use App\Rules\UniqueAmazonCredential;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AmazonCredentialService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCreate(array $data)
    {
        return Validator::make($data, [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'auth_type' => ['required', 'string'],
            'region' => ['required', 'string', Rule::in(AmazonMarketplace::$regions), new UniqueAmazonCredential($data)],
            'default' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCompleteAuth(array $data)
    {
        return Validator::make($data, [
            'selling_partner_id' => ['required', 'string'],
            'spapi_oauth_code' => ['required', 'string'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateAccessToken(array $data)
    {
        return Validator::make($data, [
            'status' => ['required', 'integer'],
            'access_token' => ['required', 'string'],
            'access_token_expires_at' => ['required', 'date'],
            'refresh_token' => ['required', 'string'],
            'errors' => ['nullable', 'array'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateRegion(array $data)
    {
        return Validator::make($data, [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'auth_type' => ['required', 'string'],
            'region' => ['required', 'string', Rule::in(AmazonMarketplace::$regions), new UniqueAmazonCredential($data)],
        ]);
    }

    /**
     * Validate and create a new Amazon credential.
     *
     * @return \App\Domain\Integration\Model\AmazonCredential
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validatorCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $amazon_credential = AmazonCredential::create(array_merge($validator->validated(),
            [
                'state' => Str::random(16),
                'status' => AmazonCredential::AUTH_STATUS_PENDING,
            ]
        ));

        return $amazon_credential;
    }

    /**
     * Validate and Update auth Amazon credential.
     *
     * @return \App\Domain\Integration\Model\AmazonCredential
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function completeAuth(AmazonCredential $amazon_credential, array $data)
    {
        $validator = $this->validatorCompleteAuth($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $amazon_credential->forceFill(array_merge($validator->validated(),
            [
                'status' => AmazonCredential::AUTH_STATUS_SUCCESS,
            ]
        ))->save();

        return $amazon_credential;
    }

    /**
     * Validate and Update Auth Amazon Access Token.
     *
     * @return \App\Domain\Integration\Model\AmazonCredential
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateAccessToken(AmazonCredential $amazon_credential, array $data)
    {
        $validator = $this->validatorUpdateAccessToken($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $amazon_credential->forceFill($validator->validated())->save();

        return $amazon_credential;
    }

    /**
     * Validate and Update region.
     *
     * @return \App\Domain\Integration\Model\AmazonCredential
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateRegion(AmazonCredential $amazon_credential, array $data)
    {
        $validator = $this->validatorUpdateRegion(array_merge($data,
            [
                'team_id' => $amazon_credential->team_id,
                'auth_type' => $amazon_credential->auth_type,
            ]
        ));

        if ($validator->fails()) {
            Log::error('updateRegion: ', ['errors' => $validator->errors]);
            $this->destroy($amazon_credential);

            return false;
        }

        $amazon_credential->update(
            [
                'region' => $data['region'],
            ]
        );

        return $amazon_credential;
    }

    /**
     * Attach marketplace to Amazon credential.
     *
     * @return \App\Domain\Integration\Model\AmazonCredential
     */
    public function attachMarketplace(AmazonCredential $amazon_credential, AmazonMarketplace $marketplace)
    {
        $amazon_credential
            ->marketplaces()
            ->attach(
                $marketplace->id
            );

        return $amazon_credential;
    }

    /**
     * Delete the given Amazon marketplace
     *
     * @return void
     */
    public function destroy(AmazonCredential $amazon_credential)
    {
        $amazon_credential->delete();
    }
}
