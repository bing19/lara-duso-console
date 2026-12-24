<?php

namespace App;

use DB;
use App;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class Line extends Model
{
	protected $table = 'plines';
	protected $fillable = ['*'];

	public static function getAllLines($source)
	{
		$select = ["name", "plines.id", "link", "source", "link"];
		$lang = App::getLocale();

		$categories = Line::join('lines_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('plines.id', '=', 'lines_translations.line_id')
					->where('plines.source', 'like', "%$source%")
					->where('lines_translations.lang', '=', $lang);
			}
		)->select($select)->get();

		return $categories;
	}

	public static function storeNewLine($info)
	{
		$mainlang = Language::getMainLang();
		
		if ($info->link === null) {
			$link = Language::transliterate($info->$mainlang['title']);
			$link = Language::checklink($link, 'link', 'plines');
		}else{
			$link = $info->link;
		}

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		$line = new Line;
		$line->avatar_big = $info->pic_xl;
		$line->is_active = $is_active;
		$line->link = $link;
		$line->source = json_encode($info->cat_ids);
		$line->is_lang_filled = 1;

		$line->save();
		self::storeNewTranslation($info, $line->id);

		return true;
	}

	public static function updateLine($info, $id)
	{
		$mainlang = Language::getMainLang();

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		Line::where('id', $id)
			->update([
				'link' => $info->link,
				'avatar_big' => $info->pic_xl,
				'is_active' => $is_active,
				'source' => json_encode($info->cat_ids),
				'is_lang_filled' => 1
			]);

		self::updateTranslation($info, $id);

		return true;
	}


	public static function updateTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('lines_translations')
				->where('line_id', $id)
				->where('lang', $language)
				->update([
					'name' => $info->$language['title'],
					'short_descr' => $info->$language['short_descr'],
					'full_descr' => $info->$language['full_descr'],
					'updated_at' => date('Y-m-d h:i:s')
				]);
		}

		return true;
	}

	public static function storeNewTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('lines_translations')->insert([
				'line_id' => $id,
				'lang' => $language,
				'name' => $info->$language['title'],
				'short_descr' => $info->$language['short_descr'],
				'full_descr' => $info->$language['full_descr'],
				'created_at' => date('Y-m-d h:i:s'),
				'updated_at' => date('Y-m-d h:i:s')
			]);
		}

		return true;
	}

	public static function getById($id)
	{
		$line = Line::where('id', $id)->get();
		$translations = DB::table('lines_translations')
			->where('line_id', $id)->get();

		foreach ($line as $value) {
			$l['is_active'] = $value->is_active;
			$l['link'] = $value->link;
			$l['id'] = $value->id;
			$l['avatar_big'] = $value->avatar_big;
			$l['source'] = json_decode($value->source);
		}

		foreach ($translations as $value) {
			$l[$value->lang]['name'] = $value->name;
			$l[$value->lang]['short_descr'] = $value->short_descr;
			$l[$value->lang]['full_descr'] = $value->full_descr;
		}

		return $l;
	}

}