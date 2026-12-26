<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
	protected $table = 'currencies';
	public $timestamps = false;
	protected $fillable = ["name", "short_name", "sign", "exchange_rate_to_eur", "is_active", "is_default"];

	protected $casts = [
		'is_active' => 'boolean',
		'is_default' => 'boolean',
	];

	public static function getCurrencies()
	{
		return static::where('is_active', true)
			->orderBy('is_default', 'desc')
			->orderBy('name')
			->get();
	}

	public static function getAllCurrencies()
	{
		return static::orderBy('is_default', 'desc')
			->orderBy('name')
			->get();
	}

	public static function getDefaultCurrency()
	{
		$currency = static::where('is_default', true)
			->where('is_active', true)
			->first();

		if ($currency) {
			return $currency;
		}

		return static::where('short_name', 'EUR')
			->where('is_active', true)
			->first() ?: static::where('is_active', true)->first();
	}

	public static function setDefault($id)
	{
		return DB::transaction(function () use ($id) {
			$currency = static::where('id', $id)
				->where('is_active', true)
				->firstOrFail();

			static::where('id', '<>', $currency->id)->update(['is_default' => false]);
			$currency->update(['is_default' => true]);

			return $currency;
		});
	}

	/**
	 * Convert a product price stored in EUR to the selected shop currency.
	 *
	 * exchange_rate_to_eur is used as the number of target-currency units
	 * for one EUR (for example, 43.50 for UAH).
	 */
	public static function convertFromEur($amount, $currency = null)
	{
		$currency = $currency ?: static::getDefaultCurrency();

		if (!$currency) {
			return round((float) $amount, 2);
		}

		return round((float) $amount * (float) $currency->exchange_rate_to_eur, 2);
	}

	public static function curCurrency()
	{
		$currencyCurrent = isset($_COOKIE['currency_current'])
			? strtoupper($_COOKIE['currency_current'])
			: null;

		$currency = $currencyCurrent
			? static::where('short_name', $currencyCurrent)->where('is_active', true)->first()
			: null;

		if (!$currency) {
			$currency = static::getDefaultCurrency();
		}

		return $currency ? $currency->short_name : 'EUR';
	}
}
