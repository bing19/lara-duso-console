<?php

namespace App\Http\Controllers;

use DB;
use App\Domain;
use App\Brand;
use App\FaqItem;
use App\Language;
use Illuminate\Http\Request;

class BrandsController extends Controller
{
	/**
	 * Create a new controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
        $this->middleware(['auth', 'breadcrumbs', 'settings']);
	}

	public function index($source = '')
	{
		$title = __('a.brands');
		$domains = Domain::getDomains();
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$brands = Brand::getAllBrands($source);
		$action = 'add';

		return view('brands.index',[
			'domains' => $domains,
			'brands' => $brands,
			'action' => $action,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'faq' => [],
			'title' => $title
		]);
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		$resp = Brand::storeNewBrand($request);
		$mainlang = Language::getMainLang();
		$id = Brand::latest()->value('id');
		$name = DB::table('brands_translations')->where('brand_id', $id)
			->where('lang', $mainlang)->value('name');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.brand') . ' «' . $name . '» ' . mb_convert_case(__('a.hewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.headded'), MB_CASE_LOWER,'UTF-8');
			return redirect('/brands')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.brand') . ' «' . $name . '» ' . mb_convert_case(__('a.headded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/brands')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		$brand = Brand::findOrFail($id);
  		$brand->delete();
		FaqItem::deleteForEntity('brand', $id);

		$mainlang = Language::getMainLang();
		$name = DB::table('brands_translations')->where('brand_id', $id)
			->where('lang', $mainlang)->value('name');

  		DB::table('brands_translations')
  			->where('brand_id', $id)->delete();

		$message = __('a.brand') . ' «' . $name . '» ' . mb_convert_case(__('a.hedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/brands')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$brand = Brand::getById($id);
		$brands = Brand::getAllBrands($source);
		$domains = Domain::getDomains();
		$title = __('a.brands');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$faq = FaqItem::groupedForEntity('brand', $id);
		$action = 'update';

		return view('brands.index',[
			'brands' => $brands,
			'brand' => $brand,
			'action' => $action,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'faq' => $faq,
			'title' => $title
		]);
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, $id)
	{
		$resp = Brand::updateBrand($request, $id);
		$mainlang = Language::getMainLang();
		$name = DB::table('brands_translations')->where('brand_id', $id)
			->where('lang', $mainlang)->value('name');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.brand') . ' «' . $name . '» ' . mb_convert_case(__('a.hewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.heupdated'), MB_CASE_LOWER,'UTF-8');
			return redirect('/brands')->with(['message' => $message, 'type' => 'alert-danger']);
		}
		$message = __('a.brand') . ' «' . $name . '» ' . mb_convert_case(__('a.heupdated'), MB_CASE_LOWER,'UTF-8');
		return redirect('/brands')->with(['message' => $message, 'type' => 'alert-success']);
	}
}
