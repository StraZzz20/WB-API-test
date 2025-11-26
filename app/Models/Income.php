<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 'lastChangeDate', 'supplierArticle', 'techSize', 'barcode',
        'quantity', 'totalPrice', 'dateClose', 'warehouseName', 'nmId',
        'giId', 'subject', 'category', 'brand', 'isSupply', 'isRealization',
        'incomeID', 'data'
    ];

    protected $casts = [
        'date' => 'date',
        'lastChangeDate' => 'datetime',
        'dateClose' => 'datetime',
        'isSupply' => 'boolean',
        'isRealization' => 'boolean',
        'quantity' => 'integer',
        'totalPrice' => 'decimal:2',
        'data' => 'array',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
        'id'
    ];
}

