<?php

namespace App\Http\Controllers;

use DB;
use \App\Line;
use \App\Brand;
use \App\Domain;
use \App\Product;
use \App\FaqItem;
use \App\Category;
use \App\Language;
use Illuminate\Http\Request;

class ProductsController extends Controller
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
	
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index($source = '')
	{
		$title = __('a.products');
		$products = Product::getAllProducts($source);
		$domains = Domain::getDomains();
		$brands = Brand::getAllBrands($source);
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();

		return view('products.index',[
			'brands' => $brands,
			'products' => $products,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'title' => $title
		]);
	}

    public function liveSearch($request = '')
    {
        if ($request !== '') {
            $return = [];

            $currency_current = 'EUR';
            $search = Product::searchProd($request, 'duso');
            foreach ($search as $key => $value) {
                $return[$key]['id'] = $value->product_id;
                $return[$key]['avatar_cube'] = $value->avatar_cube;
                $return[$key]['title'] = $value->title;
                $return[$key]['rating'] = $value->rating;
                $return[$key]['price'] = ($value->special_price > $value->price && $value->special_price !== 0 ? $value->special_price : $value->price);
                $return[$key]['currency'] = $currency_current;

                if ($key == 5) {
                    break;
                }
            }
            return $return;
        }

        return __('a.nothing_found');
    }

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function search($q, $source = '')
	{
		$title = __('a.products');
		$products = Product::searchProducts($q, $source);
		$brands = Brand::getAllBrands($source);

		$domains = Domain::getDomains();
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();

		return view('products.index',[
			'brands' => $brands,
			'products' => $products,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'title' => $title
		]);
	}
	
	public function byBrand($q, $source = '')
	{
		$title = __('a.products');
		$products = Product::byBrand($q, $source);
		$brands = Brand::getAllBrands($source);

		$domains = Domain::getDomains();
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();

		return view('products.index',[
			'brands' => $brands,
			'products' => $products,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'title' => $title
		]);
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		$title = __('a.products');
		$products = Product::getAllProducts($source = '');
		$categories = Category::getAllCategories($source = '');
		$lines = Line::getAllLines($source = '');
		$brands = Brand::getAllBrands($source = '');

		$domains = Domain::getDomains();
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();

		return view('products.show',[
			'products' => $products,
			'categories' => $categories,
			'lines' => $lines,
			'brands' => $brands,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'faq' => [],
			'title' => $title
		]);
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		$resp = Product::storeNewProd($request);
		$mainlang = Language::getMainLang();
		$id = Product::latest()->value('id');
		$name = DB::table('products_translations')->where('product_id', $id)
			->where('lang', $mainlang)->value('title');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.product') . ' «' . $name . '» ' . mb_convert_case(__('a.hewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.headded'), MB_CASE_LOWER,'UTF-8');
			return redirect('/products')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.product') . ' «' . $name . '» ' . mb_convert_case(__('a.headded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/products')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$brands = Brand::getAllBrands($source = '');
		$product = Product::getById($id);
		$categories = Category::getAllCategories($source);
		$domains = Domain::getDomains();
		$title = __('a.products');
		$lines = Line::getAllLines($source = '');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$faq = FaqItem::groupedForEntity('product', $id);
		
		return view('products.edit',[
			'categories' => $categories,
			'product' => $product,
			'brands' => $brands,
			'domains' => $domains,
			'lines' => $lines,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'faq' => $faq,
			'title' => $title
		]);
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, $id)
	{
		$resp = Product::updateProd($request, $id);
		$mainlang = Language::getMainLang();
		$name = DB::table('products_translations')->where('product_id', $id)
			->where('lang', $mainlang)->value('title');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.product') . ' «' . $name . '» ' . mb_convert_case(__('a.hewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.heupdated'), MB_CASE_LOWER,'UTF-8');
			return redirect('/products')->with(['message' => $message, 'type' => 'alert-danger']);
		}
		$message = __('a.product') . ' «' . $name . '» ' . mb_convert_case(__('a.heupdated'), MB_CASE_LOWER,'UTF-8');
		return redirect('/products')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		$product = Product::findOrFail($id);

		$mainlang = Language::getMainLang();
		$name = DB::table('products_translations')->where('product_id', $id)
			->where('lang', $mainlang)->value('title');

		$product->delete();
		FaqItem::deleteForEntity('product', $id);
		DB::table('products_translations')
			->where('product_id', $id)->delete();

		$message = __('a.product') . ' «' . $name . '» ' . mb_convert_case(__('a.hedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/products/list')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Mass action.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function mass(Request $request)
	{
		$action = $request->all()['action'];
		foreach ($request->all() as $key => $id) {
			$list[] = $key; 
		}

		if ($list[0] == '_token') {
			unset($list[0]);
		}
		if ($list[1] == 'action') {
			unset($list[1]);
		}

		if ($action == 'dispublish') {
			foreach ($list as $value) {
				Product::where('id', $value)->update(['is_active' => false]);
			}
		}
		if ($action == 'publish') {
			foreach ($list as $value) {
				Product::where('id', $value)->update(['is_active' => true]);
			}
		}
		if ($action == 'delete') {
			foreach ($list as $value) {
				Product::where('id', $value)->delete();
				FaqItem::deleteForEntity('product', $value);
				DB::table('products_translations')->where('product_id', $value)->delete();
			}
		}
		

		return redirect('/products/list');
	}

	public function newLandingBlock(Request $request, $id)
	{
		return view('products.components.landingblocks', ['block' => $id]);
	}
}
