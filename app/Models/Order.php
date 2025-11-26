<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Force uppercase table name to match shared hosting requirements.
     */
    protected $table = 'Orders';

    protected $fillable = [
        'date', 'lastChangeDate', 'warehouseName', 'countryName', 'oblastOkrugName',
        'regionName', 'supplierArticle', 'nmId', 'barcode', 'category', 'subject',
        'brand', 'techSize', 'incomeID', 'isSupply', 'isRealization', 'isCancel',
        'cancelDate', 'orderType', 'sticker', 'gNumber', 'srid', 'data'
    ];

    protected $casts = [
        'date' => 'date',
        'lastChangeDate' => 'datetime',
        'cancelDate' => 'datetime',
        'isSupply' => 'boolean',
        'isRealization' => 'boolean',
        'isCancel' => 'boolean',
        'data' => 'array',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
        'id'
    ];
}

