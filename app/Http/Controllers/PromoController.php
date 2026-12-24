<?php

namespace App\Http\Controllers;

use DB;
use App\Domain;
use App\Line;
use App\Language;
use Illuminate\Http\Request;

class PromoController extends Controller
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
		$lines = DB::table('promo')->where('source', 'like', "%$source%")->get();
		$domains = Domain::getDomains();
		$title = 'Промоакции';
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'add';

		return view('promo.index',[
			'lines' => $lines,
			'domains' => $domains,
			'action' => $action,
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
		$names = [];
		$banners = [];
		$languages = Language::getLanguages();
		foreach ($languages as $key => $lang) {
			$names[$key]['lang'] = $lang->short;
			$names[$key]['title'] = $request->input($lang->short)['title'];

			$banners[$key]['lang'] = $lang->short;
			$banners[$key]['pic'] = $request->input('pic_sm_' . $lang->short);
		}

		$banners = json_encode($banners);
		$names = json_encode($names);
		$products = json_encode($request->input('variations'));

		DB::table('promo')->insert([
			'link' => $request->input('link') ?? Language::transliterate($request->input('ru')['title']),
			'source' => '["duso"]',
			'created_at' => date('Y-m-d h:i:s'),
			'active_till' => \Carbon\Carbon::now()->addDays('30')->format('Y-m-d h:i:s'),
			'banners' => $banners,
			'names' => $names,
			'products' => $products
		]);		

		$message = __('a.promo') . ' «' . $request->input('ru')['title'] . '» ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/promo/list')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$line = DB::table('promo')->where('id', $id)->get();
		$lines = DB::table('promo')->where('source', 'like', "%$source%")->get();
		$domains = Domain::getDomains();
		$title = 'Промоакции';
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'update';

		return view('promo.index',[
			'line' => $line,
			'lines' => $lines,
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
		$names = [];
		$banners = [];
		$languages = Language::getLanguages();
		foreach ($languages as $key => $lang) {
			$names[$key]['lang'] = $lang->short;
			$names[$key]['title'] = $request->input($lang->short)['title'];

			$banners[$key]['lang'] = $lang->short;
			$banners[$key]['pic'] = $request->input('pic_sm_' . $lang->short);
		}

		$banners = json_encode($banners);
		$names = json_encode($names);
		$products = json_encode($request->input('variations'));
		DB::table('promo')->where('id', $id)->update([
			'link' => ($request->input('link') !== '' ? $request->input('link') : Language::transliterate($request->input('ru')['title'])),
			'source' => '["duso"]',
			'created_at' => date('Y-m-d h:i:s'),
			'active_till' => \Carbon\Carbon::parse($request->input('active_till') . ' 00:00:00')->format('Y-m-d h:i:s') ?? \Carbon\Carbon::now()->addDays('30')->format('Y-m-d h:i:s'),
			'banners' => $banners,
			'names' => $names,
			'products' => $products
		]);		

		$message = __('a.promo') . ' «' . $request->input('ru')['title'] . '» ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
		return redirect('/promo/list')->with(['message' => $message, 'type' => 'alert-success']);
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
		DB::table('promo')->where('id', $id)->delete();

		$message = __('a.campaign') . ' ' . mb_convert_case(__('a.shedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/promo/list')->with(['message' => $message, 'type' => 'alert-success']);
	}
}
