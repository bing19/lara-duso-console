<?php

namespace App\Http\Controllers;

use DB;
use App\Domain;
use App\Line;
use App\Language;
use Illuminate\Http\Request;

class AdsController extends Controller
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
		$lines = DB::table('ad_sets')->where('source', 'like', "%$source%")->get();
		$campaigns = DB::table('ad_sets')->get();
		$domains = Domain::getDomains();
		$title = __('a.ads');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'add';

		return view('ads.index',[
			'lines' => $lines,
			'campaigns' => $campaigns,
			'domains' => $domains,
			'action' => $action,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'title' => $title
		]);
	}

	public function newAdset($source = '["duso"]')
	{
		DB::table('ad_sets')->insert([
			'name' => 'Кампания #' . date('d-m-Y'),
			'created_at' => date('Y-m-d h:i:s'),
			'updated_at' => date('Y-m-d h:i:s'),
			'active_from' => date('Y-m-d h:i:s'),
			'active_till' => \Carbon\Carbon::now()->add(7, 'day'),
			'is_active' => '1',
			'source' => $source,
		]);

		$message = 'Рекламная кампания ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		return redirect()->back()->with(['message' => $message, 'type' => 'alert-success']);
	}

	public function deleteBanner(Request $request)
	{
		DB::table('ads')->where('id', $request->input('id'))->delete();

		$message = 'Баннер ' . mb_convert_case(__('a.hedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect()->back()->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		if ($request->input('is_active') !== null) {
			if ($request->input('is_active') == 'on') {
				$is_active = 1;
			}else{
				$is_active = 0;
			}
		}else{
			$is_active = 0;
		}

		DB::table('ads')->insert([
			'pic' => $request->input('pic_xl'),
			'ad_set' => json_encode($request->input('campaigns')),
			'title' => $request->input('title'),
			'link' => $request->input('link'),
			'is_active' => $is_active,
			'created_at' => date('Y-m-d h:i:s'),
			'size' => $request->input('size')
		]);		
		$name = $request->input('title');

		// $resp == true;
		// if ($resp !== true) {
		// 	$message =  __('a.error') . ' ' . __('a.ad') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		// 	return redirect('/ads')->with(['message' => $message, 'type' => 'alert-danger']);
		// }

		$message = __('a.ads') . ' «' . $name . '» ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/ads/list')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$lines = DB::table('ads')->where('ad_set', 'like', '%"' . $id . '"%')->get();
		$line = DB::table('ad_sets')->where('id', $id)->get();
		$campaigns = DB::table('ad_sets')->get();
		$domains = Domain::getDomains();
		$title = __('a.ads');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'update';

		return view('ads.index',[
			'line' => $line,
			'lines' => $lines,
			'campaigns' => $campaigns,
			'action' => $action,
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
		dd($request);
		$resp = Line::updateLine($request, $id);
		$mainlang = Language::getMainLang();
		$name = DB::table('lines_translations')->where('line_id', $id)
			->where('lang', $mainlang)->value('name');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.line') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
			return redirect('/lines')->with(['message' => $message, 'type' => 'alert-danger']);
		}
		$message = __('a.line') . ' «' . $name . '» ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
		return redirect('/lines')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function delete(Request $request)
	{
		$id = $request->input('id');
		$mainlang = Language::getMainLang();
		$name = DB::table('ad_sets')->where('id', $id)->value('name');
		DB::table('ad_sets')->where('id', $id)->delete();
		DB::table('ads')->where('ad_set', 'like', "%" . '"' . $id . '"' . "%")->delete();

		$message = __('a.campaign') . ' «' . $name . '» ' . mb_convert_case(__('a.shedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/ads/list')->with(['message' => $message, 'type' => 'alert-success']);
	}
}
