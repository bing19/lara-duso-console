<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'deals';
    protected $fillable = ['*'];

    public static function getAllDeals($source = '', $sort = '', $by = '')
    {
    	$deals = Order::orderBy('id', 'desc')->paginate(15);
    	return $deals;
    }
}
