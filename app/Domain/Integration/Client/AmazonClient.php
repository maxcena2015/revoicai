<?php

namespace App\Domain\Integration\Client;

use App\Domain\Integration\Exception\AmazonException;
use App\Domain\Integration\Model\AmazonCredential;
use App\Domain\Integration\Model\AmazonMarketplace;
use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SellingPartnerApi\Api\ListingsV20210801Api as ListingsV2Api;
use SellingPartnerApi\Api\SellersV1Api as SellersApi;
use SellingPartnerApi\ApiException;
use SellingPartnerApi\Configuration;
use SellingPartnerApi\Model\ListingsV20210801\ListingsItemPatchRequest;
use SellingPartnerApi\Model\ListingsV20210801\ListingsItemPutRequest as ListingsItemPutRequestV2;

class AmazonClient
{
    public const LISTING_PUT_METHOD = 'putListingsItem';

    public const LISTING_PATCH_METHOD = 'patchListingsItem';

    public const STATUS_ACCEPTED = 'ACCEPTED';

    /**
     * @var string
     */
    public $base_url = 'https://api.amazon.com';

    /**
     * @var array
     */
    public $auth_urls = [
        AmazonCredential::AUTH_TYPE_SELLER => [
            AmazonMarketplace::REGION_EU => 'https://sellercentral-europe.amazon.com/',
            AmazonMarketplace::REGION_NA => 'https://sellercentral.amazon.com/',
            AmazonMarketplace::REGION_FE => 'https://sellercentral.amazon.sg/',
        ],
        AmazonCredential::AUTH_TYPE_VENDOR => [
            AmazonMarketplace::REGION_EU => 'https://vendorcentral.amazon.de/',
            AmazonMarketplace::REGION_NA => 'https://vendorcentral.amazon.com/',
            AmazonMarketplace::REGION_FE => 'https://vendorcentral.amazon.com.sg/',
        ],
    ];

    /**
     * @param  string  $state
     * @param  string  $auth_type (seller, vendor)
     * @param  string  $region
     * @return string
     *
     * @throws \App\Domain\Integration\Exception\AmazonException
     */
    public function getAuthStartUrl($state, $auth_type, $region)
    {
        if (! $auth_type) {
            throw new AmazonException('AuthStart Url: Empty auth_type');
        }

        if (! $state) {
            throw new AmazonException('AuthStart Url: Unknown state');
        }

        $auth_url = $this->auth_urls[$auth_type][$region] ?? null;

        if (! $auth_url) {
            throw new AmazonException('AuthStart Url: Unknown auth_url');
        }

        $url = sprintf(
            '%sapps/authorize/consent?application_id=%s&response_type=code&state=%s&redirect_uri=%s',
            $auth_url,
            config('revoic.sp_api.amazon.application_id'),
            $state,
            route('sp-amazon.auth-start-callback')
        );

        Log::debug('SP Amazon auth start url', ['auth_start_url' => $url]);

        return $url;
    }

    /**
     * @param  string  $auth_type (seller, vendor)
     * @param  string  $referer_url
     * @return string||boolean
     *
     * @throws \App\Domain\Integration\Exception\AmazonException
     */
    public function getAuthRegion($auth_type, $referer_url)
    {
        if (! $auth_type) {
            throw new AmazonException('AuthStart Url: Empty auth_type');
        }

        if (! $referer_url) {
            throw new AmazonException('AuthStart Url: Unknown referer_url');
        }

        return array_search($referer_url, $this->auth_urls[$auth_type] ?? []);
    }

    /**
     * @param  string  $spapi_oauth_code
     * @return object
     *
     * @throws \App\Domain\Integration\Exception\AmazonException
     */
    public function auth($spapi_oauth_code)
    {
        return $this->post('/auth/o2/token', [
            'grant_type' => 'authorization_code',
            'code' => $spapi_oauth_code,
            'client_id' => config('revoic.sp_api.amazon.client_id'),
            'client_secret' => config('revoic.sp_api.amazon.client_secret'),
        ]);
    }

    /**
     * @param  string  $refresh_token
     * @return array
     *
     * @throws \App\Domain\Integration\Exception\AmazonException
     */
    public function getAccessToken($refresh_token)
    {
        return $this->post('/auth/o2/token', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refresh_token,
            'client_id' => config('revoic.sp_api.amazon.client_id'),
            'client_secret' => config('revoic.sp_api.amazon.client_secret'),
        ]);
    }

    /**
     * @param  string  $method
     * @return array||void
     *
     * @throws \App\Domain\Integration\Exception\AmazonException
     * @throws Exception
     */
    public function sellersApi(AmazonCredential $credential, $method)
    {
        $sellersApi = new SellersApi($this->toSPConfiguration($credential));

        try {
            // SellingPartnerApi\Model\SellersV1\GetMarketplaceParticipationsResponse
            return $this->interpreterSpApi($sellersApi->$method(), 'SellersApi->'.$method);
        } catch (Exception $e) {
            throw new AmazonException('SellersApi: When calling SellersApi->'.$method, ['error' => $e]);
        }
    }

    /**
     * @param  string  $method
     * @param  array  $data
     * @return void
     *
     * @throws \App\Domain\Integration\Exception\AmazonException
     * @throws Exception
     */
    public function listingsApiV2(AmazonCredential $credential, $method, $data)
    {
        $listingsApi = new ListingsV2Api($this->toSPConfiguration($credential));

        $body = null;

        if ($method == self::LISTING_PUT_METHOD) {
            $body = new ListingsItemPutRequestV2(
                [
                    'product_type' => 'LUGGAGE', // TODO change to correct
                    'requirements' => 'LISTING',
                    'attributes' => [
                        'condition_type' => [
                            [
                                'value' => 'new_new',
                                'marketplace_id' => $data['marketplace_ids'][0],
                            ],
                        ],
                        'item_name' => [
                            [
                                'value' => $data['item_name'],
                                'language_tag' => $data['issue_locale'],
                                'marketplace_id' => $data['marketplace_ids'][0],
                            ],
                        ],
                    ],
                ]
            );
        } elseif ($method = self::LISTING_PATCH_METHOD) {
            $body = new ListingsItemPatchRequest(
                [
                    'product_type' => 'PRODUCT',
                    'patches' => $data['patches'],
                ]
            );
        }

        // SellingPartnerApi\Model\ListingsV20210801\ListingsItemSubmissionResponse !!!no errors, has issues
        try {
            $this->interpreterSpApi(
                $listingsApi->$method($credential->selling_partner_id, $data['sku'], $data['marketplace_ids'], $body, $data['issue_locale']),
                'ListingsV2Api->'.$method
            );
        } catch (AmazonException|ApiException $e) {
            Log::error('Error with sku '.$data['sku'] ?? null, [$e->getMessage()]);
            throw new AmazonException('Error with sku '.$data['sku'] ?? null, [$e->getMessage()]);
        }
    }

    /**
     * @param  string  $uri
     * @param  array  $params
     * @return array
     */
    public function post($uri, $params)
    {
        try {
            Log::info('POST request: '.$uri, self::redact($params));
            $response = $this->interpreter(Http::post($this->base_url.$uri, $params));
            Log::info('POST response', self::redact($response));

            return $response;
        } catch (ConnectionException $e) {
            throw new AmazonException($e->getMessage());
        }
    }

    /**
     * Hide LWA secrets and tokens before data is written to the log.
     *
     * @param  mixed  $data
     * @return mixed
     */
    public static function redact($data)
    {
        if (! is_array($data)) {
            return $data;
        }

        $secret_keys = ['client_secret', 'refresh_token', 'access_token', 'code', 'spapi_oauth_code'];

        foreach ($data as $key => $value) {
            if (in_array($key, $secret_keys, true)) {
                $data[$key] = '[redacted]';
            } elseif (is_array($value)) {
                $data[$key] = self::redact($value);
            }
        }

        return $data;
    }

    /**
     * @param  \Illuminate\Http\Client\Response  $response
     * @return array|mixed
     *
     * @throws \Exception
     */
    private function interpreter($response)
    {
        $data = $response->json();

        if ($response->failed()) {
            throw new AmazonException('Amazon request failed', $data);
        }

        return $data;
    }

    /**
     * @param std Object $sp_response
     * @return array|mixed
     *
     * @throws \Exception
     */
    private function interpreterSpApi($sp_response, $api_method)
    {
        if (! empty($sp_response->errors)) {
            throw new AmazonException('Amazon API sp_response ERROR, when calling '.$api_method, ['errors' => $sp_response->errors]);
        }
        if ($sp_response->status !== self::STATUS_ACCEPTED) {
            throw new AmazonException('Amazon API sp_response ERROR, when calling'.$api_method, ['issues' => $sp_response->issues]);
        }

        return $sp_response;
    }

    /**
     *  @return \SellingPartnerApi\Configuration
     */
    private function toSPConfiguration(AmazonCredential $credential)
    {
        return new Configuration([
            'lwaClientId' => config('revoic.sp_api.amazon.client_id'),
            'lwaClientSecret' => config('revoic.sp_api.amazon.client_secret'),
            'lwaRefreshToken' => $credential->refresh_token,
            'accessToken' => $credential->access_token,
            'accessTokenExpiration' => strtotime($credential->access_token_expires_at),
            'awsAccessKeyId' => config('revoic.sp_api.amazon.aws_access_key_id'),
            'awsSecretAccessKey' => config('revoic.sp_api.amazon.aws_secret_access_key'),
            'endpoint' => constant('SellingPartnerApi\Endpoint::'.strtoupper($credential->region)),
        ]);
    }
}
