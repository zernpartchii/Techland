<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'address',
        'landmark',
        'email',
        'contact',
        'pmethod',
        'logistics',
        'userID',
        'subTotal',
        'total',
    ];
}
