<?php

namespace App\Domain\Integration\Model;

use Illuminate\Database\Eloquent\Relations\Pivot;

class AmazonMarketplaceCredential extends Pivot
{
    /**
     * The table associated with the pivot model.
     *
     * @var string
     */
    protected $table = 'amazon_credential_amazon_marketplace';
}
