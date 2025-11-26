<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'lastChangeDate', 'warehouseName', 'countryName', 'oblastOkrugName',
        'regionName', 'supplierArticle', 'nmId', 'barcode', 'category', 'subject',
        'brand', 'techSize', 'incomeID', 'isSupply', 'isRealization', 'totalPrice',
        'discountPercent', 'spp', 'finishedPrice', 'priceWithDisc', 'saleID',
        'orderType', 'sticker', 'gNumber', 'srid', 'data'
    ];

    protected $casts = [
        'date' => 'date',
        'lastChangeDate' => 'datetime',
        'sticker' => 'datetime',
        'isSupply' => 'boolean',
        'isRealization' => 'boolean',
        'totalPrice' => 'decimal:2',
        'spp' => 'decimal:2',
        'finishedPrice' => 'decimal:2',
        'priceWithDisc' => 'decimal:2',
        'data' => 'array',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
        'id'
    ];
}

