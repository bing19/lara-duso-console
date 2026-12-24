<?php

namespace App;

use DB;
use App;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class Designer extends Model
{
	protected $table = 'designers';
	protected $fillable = ['*'];

	public static function getAllDesigners($source)
	{
		$select = ["name", "designers.id", "link", "source", "link"];
		$lang = App::getLocale();

		$categories = Designer::join('designers_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('designers.id', '=', 'designers_translations.designer_id')
					->where('designers.source', 'like', "%$source%")
					->where('designers_translations.lang', '=', $lang);
			}
		)->select($select)->get();

		return $categories;
	}

	public static function storeNewDesigner($info)
	{
		$mainlang = Language::getMainLang();
		
		if ($info->link === null) {
			$link = Language::transliterate($info->$mainlang['title']);
			$link = Language::checklink($link, 'link', 'designers');
		}else{
			$link = $info->link;
		}

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		$designer = new Designer;
		$designer->avatar_cube = $info->pic_xl;
		$designer->is_active = $is_active;
		$designer->link = $link;
		$designer->source = json_encode($info->cat_ids);
		$designer->website = $info->website;

		$designer->save();
		self::storeNewTranslation($info, $designer->id);

		return true;
	}

	public static function storeNewTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('designers_translations')->insert([
				'designer_id' => $id,
				'lang' => $language,
				'name' => $info->$language['title'],
				'full_descr' => $info->$language['full_descr'],
				'created_at' => date('Y-m-d h:i:s'),
				'updated_at' => date('Y-m-d h:i:s')
			]);
		}

		return true;
	}

	public static function updateDesigner($info, $id)
	{
		$mainlang = Language::getMainLang();

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		Designer::where('id', $id)
			->update([
				'link' => $info->link,
				'avatar_cube' => $info->pic_xl,
				'website' => $info->website,
				'is_active' => $is_active,
				'source' => json_encode($info->cat_ids),
			]);

		self::updateTranslation($info, $id);

		return true;
	}

	public static function updateTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('designers_translations')
				->where('designer_id', $id)
				->where('lang', $language)
				->update([
					'name' => $info->$language['title'],
					'full_descr' => $info->$language['full_descr'],
					'updated_at' => date('Y-m-d h:i:s')
				]);
		}

		return true;
	}

	public static function getById($id)
	{
		$designer = Designer::where('id', $id)->get();
		$translations = DB::table('designers_translations')
			->where('designer_id', $id)->get();

		foreach ($designer as $value) {
			$l['is_active'] = $value->is_active;
			$l['link'] = $value->link;
			$l['id'] = $value->id;
			$l['website'] = $value->website;
			$l['avatar_cube'] = $value->avatar_cube;
			$l['source'] = json_decode($value->source);
		}

		foreach ($translations as $value) {
			$l[$value->lang]['name'] = $value->name;
			$l[$value->lang]['full_descr'] = $value->full_descr;
		}

		return $l;
	}

}