<?php

namespace App\Http\Controllers;

use DB;
use App\Domain;
use App\Category;
use App\Language;
use Illuminate\Http\Request;

class CategoriesController extends Controller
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
	public function index($source = '', $parent = 0)
	{
		$icons = Category::getIcons();
		$categories = Category::getAllCategories($source);
		$domains = Domain::getDomains();
		$title = __('a.categories');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'add';
		
		return view('categories.index',[
			'categories' => $categories,
			'domains' => $domains,
			'action' => $action,
			'parent' => $parent,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'icons' => $icons,
			'title' => $title
		]);
	}

	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function parent($parent = 0, $source = '')
	{
		$icons = Category::getIcons();
		$categories = Category::getAllCategories($source);
		$domains = Domain::getDomains();
		$title = __('a.categories');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'add';
		
		return view('categories.index',[
			'categories' => $categories,
			'domains' => $domains,
			'action' => $action,
			'parent' => $parent,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'icons' => $icons,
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
		$resp = Category::storeNewCat($request);
		$mainlang = Language::getMainLang();
		$id = Category::latest()->value('id');
		$name = DB::table('categories_translations')->where('category_id', $id)
			->where('lang', $mainlang)->value('name');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.category') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
			return redirect('/categories')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.category') . ' «' . $name . '» ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/categories')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$icons = Category::getIcons();
		$category = Category::getById($id);
		$categories = Category::getAllCategories($source);
		$domains = Domain::getDomains();
		$title = __('a.categories');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'update';

		return view('categories.index',[
			'categories' => $categories,
			'category' => $category,
			'action' => $action,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'icons' => $icons,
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
		$resp = Category::updateCat($request, $id);
		$mainlang = Language::getMainLang();
		$name = DB::table('categories_translations')->where('category_id', $id)
			->where('lang', $mainlang)->value('name');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.category') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
			return redirect('/categories')->with(['message' => $message, 'type' => 'alert-danger']);
		}
		$message = __('a.category') . ' «' . $name . '» ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
		return redirect('/categories')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		$category = Category::findOrFail($id);
		$category->delete();

		$mainlang = Language::getMainLang();
		$name = DB::table('categories_translations')->where('category_id', $id)
			->where('lang', $mainlang)->value('name');

		DB::table('categories_translations')
			->where('category_id', $id)->delete();

		$message = __('a.category') . ' «' . $name . '» ' . mb_convert_case(__('a.shedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/categories')->with(['message' => $message, 'type' => 'alert-success']);
	}
}
