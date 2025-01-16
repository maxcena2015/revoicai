<?php

namespace App\Domain\Integration\Service;

use App\Domain\Integration\Client\AmazonClient as AmazonClientService;
use App\Domain\Integration\Exception\AmazonException;
use App\Domain\Integration\Facade\AmazonClient;
use App\Domain\Integration\Facade\AmazonCredentialService;
use App\Domain\Integration\Model\AmazonCredential;
use App\Domain\Integration\Model\AmazonMarketplace;
use Illuminate\Support\Facades\Log;

class Amazon
{
    /**
     * @var \App\Domain\Integration\Model\AmazonCredential
     */
    public $credential;

    /**
     * @param  \App\Domain\Integration\Model\AmazonCredential  $credential
     * @return self
     */
    public function credential($credential)
    {
        $this->credential = $credential;
        $this->refreshCredentialToken();

        return $this;
    }

    /**
     * @param  \App\Domain\Integration\Model\AmazonCredential  $credential
     * @return string
     */
    public function getAuthStartUrl($credential)
    {
        return AmazonClient::getAuthStartUrl($credential->state, $credential->auth_type, $credential->region);
    }

    /**
     * @param  array  $data
     * @return bool
     */
    public function authStartCallback($data)
    {
        Log::debug('SP Amazon auth start callback', [AmazonClientService::redact($data)]);

        if (! empty($data['spapi_oauth_code'])) {
            // Check if one of existing credential has new selling_partner_id and state
            if (AmazonCredential::where('selling_partner_id', $data['selling_partner_id'])->where('state', $data['state'])->first()) {
                throw new AmazonException('SP Amazon auth start callback: credential with Selling Partner ID and State exists', $data);
            }

            // Get amazon credential with this state
            $credential = AmazonCredential::where('state', $data['state'])->first();

            if (is_null($credential)) {
                throw new AmazonException('SP Amazon auth start callback: There is no SP API setting with the specified state.', $data['state']);
            }

            if ($credential = $this->updateRegionCredential($credential, $data['referer_url'])) {
                $credential = AmazonCredentialService::completeAuth(
                    $credential,
                    [
                        'selling_partner_id' => $data['selling_partner_id'],
                        'spapi_oauth_code' => $data['spapi_oauth_code'],
                    ]
                );

                Log::debug('SP Amazon: callback - successfull auth');
                Log::info('SP Amazon: callback - updated SP API credentials', array_merge(['credential_id' => $credential->id, 'team_id' => $credential->team_id], AmazonClientService::redact($data)));

                return $this->credential($credential)->addMarketplacesToCredential();
            }

            return false;

        } else {
            Log::error('SP Amazon auth start callback:', ['error' => 'No response from Amazon']);

            return false;
        }

        return false;
    }

    /**
     * @param  string  $referer_url
     * @return self||bollean
     */
    private function updateRegionCredential(AmazonCredential $credential, $referer_url)
    {
        $region = AmazonClient::getAuthRegion($credential->auth_type, $referer_url) ?? $this->getRegionFromUrl($referer_url);

        if (! empty($region) && $credential->region != $region) {
            if ($credential = AmazonCredentialService::updateRegion($credential, ['region' => $region])) {
                Log::info('SP Amazon: Updated region', ['credential_id' => $credential->id, 'new_region' => $credential->region]);
            } else {
                return false;
            }

        }

        return $credential;
    }

    /**
     * @param  string  $referer_url
     * @return string||null
     */
    private function getRegionFromUrl($referer_url)
    {
        $pattern = '/\w+\..{2,3}(?:\..{3,4})?(?:$|(?=\/))/i';
        if (preg_match($pattern, $referer_url, $matches) === 1) {
            $marketplace = AmazonMarketplace::getByDomainName(str_replace('/', '', $matches[0]));

            return $marketplace->region;
        }

        return null;
    }

    /**
     * @param  array  $data
     * @return self
     */
    private function updateCredentialAccessToken($data)
    {
        $this->credential = AmazonCredentialService::updateAccessToken($this->credential, [
            'access_token' => $data['access_token'],
            'access_token_expires_at' => now()->addSeconds($data['expires_in']),
            'refresh_token' => $data['refresh_token'], // need add to table and model? ane change access_token_expires_at to expires_at, more info - https://developer-docs.amazon.com/sp-api/docs/website-authorization-workflow#step-4-your-application-exchanges-the-lwa-authorization-code-for-a-lwa-refresh-token
            'errors' => null,
            'status' => AmazonCredential::AUTH_STATUS_SUCCESS,
        ]);

        Log::info('SP Amazon: Updated access_token', ['credential_id' => $this->credential->id]);

        return $this;
    }

    /**
     * @return self
     */
    private function refreshCredentialToken()
    {
        if ($this->credential->access_token && now()->lt($this->credential->access_token_expires_at)) {
            return $this;
        } elseif ($this->credential->spapi_oauth_code && ! $this->credential->access_token && ! $this->credential->access_token_expires_at) {
            return $this->updateCredentialAccessToken(AmazonClient::auth($this->credential->spapi_oauth_code));
        }

        return $this->updateCredentialAccessToken(AmazonClient::getAccessToken($this->credential->refresh_token));
    }

    /**
     * @return self
     */
    public function addMarketplacesToCredential()
    {
        collect(AmazonClient::sellersApi($this->credential, 'getMarketplaceParticipations')?->payload ?? [])->each(function ($item) {
            if ($marketplace = AmazonMarketplace::getByMarketplaceId($item->marketplace->id)) {
                return AmazonCredentialService::attachMarketplace($this->credential, $marketplace);
            }
        });

        return $this;
    }
}
