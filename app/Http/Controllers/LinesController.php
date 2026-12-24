<?php

namespace App\Http\Controllers;

use DB;
use App\Domain;
use App\Line;
use App\Language;
use Illuminate\Http\Request;

class LinesController extends Controller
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
		$lines = Line::getAllLines($source);
		$domains = Domain::getDomains();
		$title = __('a.lines');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'add';

		return view('lines.index',[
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
		$resp = Line::storeNewLine($request);
		$mainlang = Language::getMainLang();
		$id = Line::latest()->value('id');
		$name = DB::table('lines_translations')->where('line_id', $id)
			->where('lang', $mainlang)->value('name');

		if ($resp !== true) {
			$message =  __('a.error') . ' ' . __('a.line') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
			return redirect('/lines')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.line') . ' «' . $name . '» ' . mb_convert_case(__('a.sheadded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/lines')->with(['message' => $message, 'type' => 'alert-success']);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id, $source = '')
	{
		$line = Line::getById($id);
		$lines = Line::getAllLines($source);
		$domains = Domain::getDomains();
		$title = __('a.lines');
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$action = 'update';

		return view('lines.index',[
			'lines' => $lines,
			'line' => $line,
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
	public function destroy($id)
	{
		$category = Line::findOrFail($id);
		$category->delete();

		$mainlang = Language::getMainLang();
		$name = DB::table('lines_translations')->where('line_id', $id)
			->where('lang', $mainlang)->value('name');

		DB::table('lines_translations')
			->where('line_id', $id)->delete();

		$message = __('a.line') . ' «' . $name . '» ' . mb_convert_case(__('a.shedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/lines')->with(['message' => $message, 'type' => 'alert-success']);
	}
}
