<?php

namespace App;

use Cookie;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
	protected $table = 'currencies';
	protected $fillable = ["id", "name", "short_name", "sign", "exchange_rate_to_eur", "is_active"];

	public static function getCurrencies()
	{
		return Currency::where('is_active', true)->get();
	}

	public static function curCurrency()
	{
		if (isset($_COOKIE["currency_current"])) {
            $currency_current = $_COOKIE["currency_current"];
        }else{
        	setcookie('currency_current', 'EUR', time() + 2*7*24*60*60,'/','catalog.duso.ua', false);
            $currency_current = 'EUR';
        }

        return $currency_current;
	}
}