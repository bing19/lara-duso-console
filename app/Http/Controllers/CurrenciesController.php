<?php

namespace App\Http\Controllers;

use App\Currency;
use Illuminate\Http\Request;

class CurrenciesController extends Controller
{
	public function __construct()
	{
		$this->middleware(['auth', 'breadcrumbs', 'settings']);
	}

	public function index()
	{
		return view('currencies.index', [
			'title' => __('a.currencies'),
			'currencies' => Currency::getAllCurrencies(),
			'defaultCurrency' => Currency::getDefaultCurrency(),
		]);
	}

	public function store(Request $request)
	{
		$data = $this->validatedData($request);
		$data['short_name'] = strtoupper($data['short_name']);
		$data['is_active'] = $request->has('is_active');
		$data['is_default'] = false;

		$currency = Currency::create($data);

		if ($request->has('is_default') || !Currency::where('is_default', true)->exists()) {
			Currency::setDefault($currency->id);
		}

		return redirect('/settings/currencies')->with([
			'message' => 'Валюта «' . $currency->short_name . '» добавлена',
			'type' => 'alert-success',
		]);
	}

	public function update(Request $request, $id)
	{
		$currency = Currency::findOrFail($id);
		$data = $this->validatedData($request, $currency->id);
		$data['short_name'] = strtoupper($data['short_name']);
		$data['is_active'] = $request->has('is_active');
		$data['is_default'] = $currency->is_default;

		if ($currency->is_default && !$data['is_active']) {
			return redirect('/settings/currencies')->with([
				'message' => 'Нельзя отключить валюту магазина по умолчанию',
				'type' => 'alert-danger',
			]);
		}

		$currency->update($data);

		if ($request->has('is_default')) {
			Currency::setDefault($currency->id);
		}

		return redirect('/settings/currencies')->with([
			'message' => 'Валюта «' . $currency->short_name . '» обновлена',
			'type' => 'alert-success',
		]);
	}

	public function setDefault($id)
	{
		$currency = Currency::findOrFail($id);
		Currency::setDefault($currency->id);

		return redirect('/settings/currencies')->with([
			'message' => 'Валюта «' . $currency->short_name . '» установлена валютой магазина',
			'type' => 'alert-success',
		]);
	}

	public function destroy($id)
	{
		$currency = Currency::findOrFail($id);

		if ($currency->is_default) {
			return redirect('/settings/currencies')->with([
				'message' => 'Нельзя удалить валюту магазина по умолчанию',
				'type' => 'alert-danger',
			]);
		}

		$currency->delete();

		return redirect('/settings/currencies')->with([
			'message' => 'Валюта удалена',
			'type' => 'alert-success',
		]);
	}

	private function validatedData(Request $request, $ignoreId = null)
	{
		$unique = 'unique:currencies,short_name';

		if ($ignoreId !== null) {
			$unique .= ',' . $ignoreId;
		}

		return $request->validate([
			'name' => 'required|string|max:100',
			'short_name' => ['required', 'string', 'size:3', 'regex:/^[a-zA-Z]{3}$/', $unique],
			'sign' => 'nullable|string|max:10',
			'exchange_rate_to_eur' => 'required|numeric|min:0.00000001',
		]);
	}
}
