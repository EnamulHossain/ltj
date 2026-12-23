<?php

namespace App\Modules\Commerce\Models;

use App\Modules\CommercialEngines\Models\Auction;
use App\Modules\CommercialEngines\Models\BargainOffer;
use App\Modules\Creators\Models\CommunityDesign;
use App\Modules\Exchange\Models\ExchangeListing;
use App\Modules\Passport\Models\ProductPassport;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'collection_id',
        'category_id',
        'brand_id',
        'sku',
        'name',
        'slug',
        'description',
        'image_url',
        'tier',
        'base_price',
        'min_bargain_price',
        'auto_accept_bargain_price',
        'is_customizable',
        'brand_locked_config',
        'customizable_zones_config',
        'stock_qty',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'min_bargain_price' => 'decimal:2',
            'auto_accept_bargain_price' => 'decimal:2',
            'is_customizable' => 'boolean',
            'brand_locked_config' => 'array',
            'customizable_zones_config' => 'array',
            'stock_qty' => 'integer',
        ];
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function communityDesigns(): HasMany
    {
        return $this->hasMany(CommunityDesign::class, 'base_product_id');
    }

    public function bargainOffers(): HasMany
    {
        return $this->hasMany(BargainOffer::class);
    }

    public function auctions(): HasMany
    {
        return $this->hasMany(Auction::class);
    }

    public function exchangeListings(): HasMany
    {
        return $this->hasMany(ExchangeListing::class);
    }

    public function passports(): HasMany
    {
        return $this->hasMany(ProductPassport::class);
    }
}
