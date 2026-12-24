<?php

namespace App\Http\Controllers;

use DB;
use App\Domain;
use App\Gallery;
use App\Language;
use Illuminate\Http\Request;

class GalleriesController extends Controller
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
		$action = 'add';
		$galleries = Gallery::getAllGalleries($source);
		$domains = Domain::getDomains();
		$title = __('a.galleries');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();

		return view('galleries.index',[
			'galleries' => $galleries,
			'action' => $action,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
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
		$resp = Gallery::storeNewG($request);
		$mainlang = Language::getMainLang();
		$id = Gallery::latest()->value('id');
		$name = DB::table('galleries_translations')->where('gallery_id', $id)
			->where('lang', $mainlang)->value('title');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.gallery') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
			return redirect('/galleries')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.gallery') . ' «' . $name . '» ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/galleries')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$action = 'update';
		$gallery = Gallery::getById($id);
		$galleries = Gallery::getAllGalleries($source);
		$domains = Domain::getDomains();
		$title = __('a.galleries');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();

		return view('galleries.index',[
			'galleries' => $galleries,
			'action' => $action,
			'gallery' => $gallery,
			'domains' => $domains,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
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
		$resp = Gallery::updateGallery($request, $id);
		$mainlang = Language::getMainLang();
		$name = DB::table('galleries_translations')->where('gallery_id', $id)
			->where('lang', $mainlang)->value('title');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.galleries') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
			return redirect('/galleries')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.galleries') . ' «' . $name . '» ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
		return redirect('/galleries')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy($id)
	{
		$g = Gallery::findOrFail($id);

		$mainlang = Language::getMainLang();
		$name = DB::table('galleries_translations')->where('gallery_id', $id)
			->where('lang', $mainlang)->value('title');

		$g->delete();
		DB::table('galleries_translations')
			->where('gallery_id', $id)->delete();

		$message = __('a.gallery') . ' «' . $name . '» ' . mb_convert_case(__('a.shedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/galleries')->with(['message' => $message, 'type' => 'alert-success']);
	}
}
