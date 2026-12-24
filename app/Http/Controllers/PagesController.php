<?php

namespace App\Http\Controllers;

use DB;
use App;
use \App\Page;
use \App\Domain;
use \App\Gallery;
use \App\Language;
use Illuminate\Http\Request;

class PagesController extends Controller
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
		$title = __('a.pages');
		$domains = Domain::getDomains();
		$sourceColor = Domain::getDomainColors();
		$pages = Page::getPages($source);
		$languages = Language::getLanguages();
		$galleries = Gallery::getAllGalleries($source);

		return view('pages.index',[
			'title' => $title,
			'domains' => $domains,
			'languages' => $languages,
			'sourceColor' => $sourceColor,
			'galleries' => $galleries,
			'pages' => $pages,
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
		$resp = Page::storeNewPage($request);
		$mainlang = Language::getMainLang();
		$id = Page::latest()->value('id');
		$name = DB::table('pages_translations')->where('page_id', $id)
			->where('lang', $mainlang)->value('title');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.page') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
			return redirect('/pages')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.page') . ' «' . $name . '» ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/pages')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$title = __('a.pages');
		$domains = Domain::getDomains();
		$sourceColor = Domain::getDomainColors();
		$page = Page::getById($id);
		$pages = Page::getPages($source);
		$languages = Language::getLanguages();
		$galleries = Gallery::getAllGalleries($source);

		return view('pages.edit',[
			'title' => $title,
			'domains' => $domains,
			'languages' => $languages,
			'sourceColor' => $sourceColor,
			'galleries' => $galleries,
			'pages' => $pages,
			'page' => $page,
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
		$resp = Page::updatePage($request, $id);
		$mainlang = Language::getMainLang();
		$name = DB::table('pages_translations')->where('page_id', $id)
			->where('lang', $mainlang)->value('title');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.page') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
			return redirect('/pages')->with(['message' => $message, 'type' => 'alert-danger']);
		}
		$message = __('a.page') . ' «' . $name . '» ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
		return redirect('/pages')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		$page = Page::findOrFail($id);
		$page->delete();

		$mainlang = Language::getMainLang();
		$name = DB::table('pages_translations')->where('page_id', $id)
			->where('lang', $mainlang)->value('title');

		DB::table('pages_translations')
			->where('page_id', $id)->delete();

		$message = __('a.page') . ' «' . $name . '» ' . mb_convert_case(__('a.shedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/pages')->with(['message' => $message, 'type' => 'alert-success']);
	}
}
