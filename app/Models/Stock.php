<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'lastChangeDate', 'supplierArticle', 'techSize', 'barcode', 'quantity',
        'isSupply', 'isRealization', 'quantityFull', 'warehouseName',
        'inWayToClient', 'inWayFromClient', 'nmId', 'subject', 'category',
        'daysOnSite', 'brand', 'SCCode', 'Price', 'Discount', 'data'
    ];

    protected $casts = [
        'lastChangeDate' => 'datetime',
        'isSupply' => 'boolean',
        'isRealization' => 'boolean',
        'quantity' => 'integer',
        'quantityFull' => 'integer',
        'inWayToClient' => 'integer',
        'inWayFromClient' => 'integer',
        'daysOnSite' => 'integer',
        'Price' => 'decimal:2',
        'data' => 'array',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
        'id'
    ];
}

