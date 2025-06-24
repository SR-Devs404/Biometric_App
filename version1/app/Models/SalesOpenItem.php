<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class SalesOpenItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'product',
        'description',
        'qty',
        'rate',
        'total_amount'
    ];



}
