<?php

namespace App;

use DB;
use App;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
	protected $table = 'categories';
	protected $fillable = ['*'];

	public static function getAllCategories($source)
	{
		$select = ["name", "categories.id", "link", "source", "parent_id"];
		$lang = App::getLocale();

		$categories = Category::join('categories_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('categories.id', '=', 'categories_translations.category_id')
					->where('categories.source', 'like', "%$source%")
					->where('categories_translations.lang', '=', $lang);
			}
		)->select($select)->get();

		return $categories;
	}

	public static function storeNewCat($info)
	{
		$mainlang = Language::getMainLang();

		if ($info->link === null) {
			$link = Language::transliterate($info->$mainlang['title']);
			$link = Language::checklink($link, 'link', 'categories');
		}else{
			$link = $info->link;
		}

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}
		
		$category = new Category;
		$category->parent_id = $info->parent_id;
		$category->avatab_cube = $info->pic_sm;
		$category->avatar_big = $info->pic_xl;
		$category->avatar_icon = $info->avatar_icon;
		$category->is_active = $is_active;
		$category->link = $link;
		$category->source = json_encode($info->cat_ids);
		$category->is_lang_filled = 1;

		$category->save();
		self::storeNewTranslation($info, $category->id);

		return true;
	}

	public static function getNameById($id)
	{
		$mainlang = Language::getMainLang();

		return DB::table('categories_translations')->where('category_id', $id)
			->where('lang', $mainlang)->value('name');
	}

	public static function updateCat($info, $id)
	{
		$mainlang = Language::getMainLang();

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		Category::where('id', $id)
			->update([
				'link' => $info->link,
				'avatab_cube' => $info->pic_sm,
				'avatar_big' => $info->pic_xl,
				'avatar_icon' => $info->avatar_icon,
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
			DB::table('categories_translations')
				->where('category_id', $id)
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
			DB::table('categories_translations')->insert([
				'category_id' => $id,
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

	public static function getIcons()
	{
		$gallery = glob(public_path() . '/media/category-icons/' . '*.svg');
		foreach ($gallery as $image) {
			$image = str_replace(public_path(), '', $image);
			$images[] = $image;
		}

		return $images;
	}

	public static function getById($id)
	{
		$category = Category::where('id', $id)->get();
		$translations = DB::table('categories_translations')
			->where('category_id', $id)->get();

		foreach ($category as $value) {
			$cat['is_active'] = $value->is_active;
			$cat['link'] = $value->link;
			$cat['id'] = $value->id;
			$cat['avatar_big'] = $value->avatar_big;
			$cat['avatab_cube'] = $value->avatab_cube;
			$cat['avatar_icon'] = $value->avatar_icon;
			$cat['source'] = json_decode($value->source);
		}

		foreach ($translations as $value) {
			$cat[$value->lang]['name'] = $value->name;
			$cat[$value->lang]['short_descr'] = $value->short_descr;
			$cat[$value->lang]['full_descr'] = $value->full_descr;
		}

		return $cat;
	}

}