<?php

namespace App\Http\Controllers;

use DB;
use App\Domain;
use App\News;
use App\Language;
use Illuminate\Http\Request;

class DealsController extends Controller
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
		$title = __('a.deals');
		$domains = Domain::getDomains();
		$sourceColor = Domain::getDomainColors();
		$languages = Language::getLanguages();
		$news = Order::getAllDeals($source);

		return view('deals.index',[
			'domains' => $domains,
			'deals' => $deals,
			'sourceColor' => $sourceColor,
			'languages' => $languages,
			'title' => $title
		]);
	}

	// public function show()
	// {
	// 	$title = __('a.news');
	// 	$domains = Domain::getDomains();
	// 	$sourceColor = Domain::getDomainColors();
	// 	$languages = Language::getLanguages();
	// 	$categories = News::getAllNewsCategories();

	// 	return view('news.show',[
	// 		'domains' => $domains,
	// 		'sourceColor' => $sourceColor,
	// 		'languages' => $languages,
	// 		'categories' => $categories,
	// 		'title' => $title
	// 	]);
	// }

	// public function store(Request $request)
	// {
	// 	$resp = News::storeNew($request);
	// 	$mainlang = Language::getMainLang();
	// 	$id = News::latest()->value('id');
	// 	$name = DB::table('news_translations')->where('news_id', $id)
	// 		->where('lang', $mainlang)->value('title');

	// 	if ($resp !== true) {
	// 		$message =  __('a.error') . ' ' . __('a.unabletoaddnews') . ' «' . $name . '» ';
	// 		return redirect('/news')->with(['message' => $message, 'type' => 'alert-danger']);
	// 	}

	// 	$message = __('a.newsadded') . ' «' . $name . '» ';
	// 	return redirect('/news')->with(['message' => $message, 'type' => 'alert-success']);
	// }

	// public function storeNewsCategory($request)
	// {
	// 	$link = Language::transliterate($request);
	// 	$link = Language::checklink($link, 'link', 'news_categories');

	// 	$ua = Language::translate($request);
	// 	$languages = Language::getLanguages();

	// 	DB::table('news_categories')->insert([
	// 		'link' => $link,
	// 		'created_at' => date('Y-m-d h:i:s')
	// 	]);

	// 	$id = DB::table('news_categories')->latest()->value('id');

	// 	foreach ($languages as $lang) {
	// 		if ($lang->short == 'ua') {
	// 			$name = $ua;
	// 		}else {
	// 			$name = $request;
	// 		}

	// 		DB::table('news_categories_translations')->insert([
	// 			'cat_id' => $id,
	// 			'lang' => $lang->short,
	// 			'name' => $name,
	// 			'created_at' => date('Y-m-d h:i:s')
	// 		]);
	// 	}

	// 	return $link;
	// }

	// /**
	//  * Mass action.
	//  *
	//  * @param  int  $id
	//  * @return \Illuminate\Http\Response
	//  */
	// public function mass(Request $request)
	// {
	// 	$action = $request->all()['action'];
	// 	foreach ($request->all() as $key => $id) {
	// 		$list[] = $key; 
	// 	}

	// 	if ($list[0] == '_token') {
	// 		unset($list[0]);
	// 	}
	// 	if ($list[1] == 'action') {
	// 		unset($list[1]);
	// 	}

	// 	if ($action == 'dispublish') {
	// 		foreach ($list as $value) {
	// 			News::where('id', $value)->update(['is_active' => false]);
	// 		}
	// 	}
	// 	if ($action == 'publish') {
	// 		foreach ($list as $value) {
	// 			News::where('id', $value)->update(['is_active' => true]);
	// 		}
	// 	}
	// 	if ($action == 'delete') {
	// 		foreach ($list as $value) {
	// 			News::where('id', $value)->delete();
	// 			DB::table('news_translations')->where('news_id', $value)->delete();
	// 		}
	// 	}
		
	// 	return redirect('/news')->with(['message' => __('a.newslistupdated'), 'type' => 'alert-success']);
	// }

	// /**
	//  * Remove the specified resource from storage.
	//  *
	//  * @param  int  $id
	//  * @return \Illuminate\Http\Response
	//  */
	// public function destroy($id)
	// {
	// 	$news = News::findOrFail($id);
 //  		$news->delete();

	// 	$mainlang = Language::getMainLang();
	// 	$name = DB::table('news_translations')->where('news_id', $id)
	// 		->where('lang', $mainlang)->value('title');

 //  		DB::table('news_translations')
 //  			->where('news_id', $id)->delete();

	// 	$message = __('a.news_new') . ' «' . $name . '» ' . mb_convert_case(__('a.shedeleted'), MB_CASE_LOWER,'UTF-8');
	// 	return redirect('/news')->with(['message' => $message, 'type' => 'alert-success']);
	// }

	// /**
	//  * Show the form for editing the specified resource.
	//  *
	//  * @param  int $id
	//  * @return \Illuminate\Http\Response
	//  */
	// public function edit($id, $source = '')
	// {
	// 	$title = __('a.news');
	// 	$domains = Domain::getDomains();
	// 	$sourceColor = Domain::getDomainColors();
	// 	$languages = Language::getLanguages();
	// 	$categories = News::getAllNewsCategories();
	// 	$post = News::getById($id);

	// 	return view('news.edit',[
	// 		'post' => $post,
	// 		'domains' => $domains,
	// 		'categories' => $categories,
	// 		'sourceColor' => $sourceColor,
	// 		'languages' => $languages,
	// 		'title' => $title
	// 	]);
	// }

	// /**
	//  * Update the specified resource in storage.
	//  *
	//  * @param  \Illuminate\Http\Request $request
	//  * @param  int  $id
	//  * @return \Illuminate\Http\Response
	//  */
	// public function update(Request $request, $id)
	// {
	// 	$resp = News::updateNews($request, $id);
	// 	$mainlang = Language::getMainLang();
	// 	$name = DB::table('news_translations')->where('news_id', $id)
	// 		->where('lang', $mainlang)->value('title');

	// 	if ($resp !== true) {
	// 		$message =  __('a.error') . ' ' . __('a.news_new') . ' «' . $name . '» ' . mb_convert_case(__('a.shewasnot'), MB_CASE_LOWER,'UTF-8') . ' ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
	// 		return redirect('/news')->with(['message' => $message, 'type' => 'alert-danger']);
	// 	}
	// 	$message = __('a.news_new') . ' «' . $name . '» ' . mb_convert_case(__('a.sheupdated'), MB_CASE_LOWER,'UTF-8');
	// 	return redirect('/news')->with(['message' => $message, 'type' => 'alert-success']);
	// }

}
