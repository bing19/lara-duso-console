<?php

namespace App;

use DB;
use App;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
	protected $table = 'pages';
	protected $fillable = ['*'];

	public static function getPage($source, $id)
	{
		$lang = App::getLocale();

		$page = Page::join('pages_translations', 
			function ($join) use ($source, $lang, $id){
				$join->on('pages.id', '=', 'pages_translations.page_id')
					->where('pages.source', 'like', "%$source%")
					->where('pages.id', $id)
					->where('pages_translations.lang', '=', $lang)
					->where('pages.is_active', true);
			}
		)->first();

		return $page;
	}

	public static function getPages($source)
	{
		$lang = App::getLocale();

		$page = Page::join('pages_translations', 
			function ($join) use ($source, $lang){
				$join->on('pages.id', '=', 'pages_translations.page_id')
					->where('pages.source', 'like', "%$source%")
					->where('pages_translations.lang', $lang)
					->where('pages.is_active', true);
			}
		)->select(['title', 'pages.id', 'source'])->get();

		return $page;
	}

	public static function getById($id)
	{
		$page = Page::where('id', $id)->get();
		$translations = DB::table('pages_translations')
			->where('page_id', $id)->get();

		foreach ($page as $value) {
			$item['is_active'] = $value->is_active;
			$item['link'] = $value->link;
			$item['position'] = $value->position;
			$item['id'] = $value->id;
			$item['pic'] = $value->pic;
			$item['source'] = json_decode($value->source);
			$item['galleries'] = json_decode($value->galleries);
		}

		foreach ($translations as $value) {
			$item[$value->lang]['title'] = $value->title;
			$item[$value->lang]['full_descr'] = $value->full_descr;
		}

		return $item;
	}

	public static function updatePage($info, $id)
	{
		$mainlang = Language::getMainLang();

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		Page::where('id', $id)
			->update([
				'pic' => $info->pic_xl,
				'is_active' => $is_active,
				'source' => json_encode($info->cat_ids),
				'galleries' => ($info->galls == null ? '[]' : json_encode($info->galls)),
			]);

		self::updateTranslation($info, $id);

		return true;
	}

	public static function updateTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('pages_translations')
				->where('page_id', $id)
				->where('lang', $language)
				->update([
					'title' => $info->$language['title'],
					'full_descr' => $info->$language['full_descr'],
					'updated_at' => date('Y-m-d h:i:s')
				]);
		}

		return true;
	}

	public static function storeNewPage($info)
	{
		$mainlang = Language::getMainLang();
		$link = Language::transliterate($info->$mainlang['title']);
		$link = Language::checklink($link, 'link', 'pages');

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		$page = new Page;
		$page->pic = $info->pic_xl;
		$page->is_active = $is_active;
		$page->link = $link;
		$page->source = json_encode($info->cat_ids);
		$page->galleries = ($info->galls == null ? '[]' : json_encode($info->galls));

		$page->save();
		self::storeNewTranslation($info, $page->id);

		return true;
	}

	public static function storeNewTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('pages_translations')->insert([
				'page_id' => $id,
				'lang' => $language,
				'title' => $info->$language['title'],
				'full_descr' => $info->$language['full_descr'],
				'created_at' => date('Y-m-d h:i:s'),
				'updated_at' => date('Y-m-d h:i:s')
			]);
		}

		return true;
	}

}
