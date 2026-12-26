<?php

namespace App;

use DB;
use App;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
	protected $table = 'brands';
	protected $fillable = ['*'];

	public static function getAllBrands($source)
	{
		$select = ["name", "brands.id", "brand_link", "source"];
		$lang = App::getLocale();

		$brands = Brand::join('brands_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('brands.id', '=', 'brands_translations.brand_id')
					->where('brands.source', 'like', "%$source%")
					->where('brands_translations.lang', '=', $lang);
			}
		)->select($select)->get();

		return $brands;
	}

	public static function storeNewBrand($info)
	{
		return DB::transaction(function () use ($info) {
		$mainlang = Language::getMainLang();

		if ($info->link === null) {
			$link = Language::transliterate($info->$mainlang['title']);
			$link = Language::checklink($link, 'brand_link', 'brands');
		}else{
			$link = $info->link;
		}

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		$brand = new Brand;
		$brand->brand_avatar = $info->pic_sm;
		$brand->brand_banner = $info->pic_xl;
		$brand->is_active = $is_active;
		$brand->brand_link = $link;
		$brand->source = json_encode($info->cat_ids);

		$brand->save();
		self::storeNewTranslation($info, $brand->id);
		FaqItem::syncForEntity('brand', $brand->id, $info->input('faq', []));

		return true;
		});
	}

	public static function storeNewTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('brands_translations')->insert([
				'brand_id' => $id,
				'lang' => $language,
				'name' => $info->$language['title'],
				'short_descr' => $info->$language['short_descr'],
				'full_descr' => $info->$language['full_descr'],
				'meta_title' => $info->$language['meta_title'] ?? null,
				'meta_description' => $info->$language['meta_description'] ?? null,
				'created_at' => date('Y-m-d h:i:s'),
				'updated_at' => date('Y-m-d h:i:s')
			]);
		}

		return true;
	}

	public static function getById($id)
	{
		$brand = Brand::where('id', $id)->get();
		$translations = DB::table('brands_translations')
			->where('brand_id', $id)->get();

		foreach ($brand as $value) {
			$b['is_active'] = $value->is_active;
			$b['link'] = $value->brand_link;
			$b['id'] = $value->id;
			$b['brand_avatar'] = $value->brand_avatar;
			$b['brand_banner'] = $value->brand_banner;
			$b['source'] = json_decode($value->source);
		}

		foreach ($translations as $value) {
			$b[$value->lang]['name'] = $value->name;
			$b[$value->lang]['short_descr'] = $value->short_descr;
			$b[$value->lang]['full_descr'] = $value->full_descr;
			$b[$value->lang]['meta_title'] = $value->meta_title;
			$b[$value->lang]['meta_description'] = $value->meta_description;
		}

		return $b;
	}

	public static function updateBrand($info, $id)
	{
		return DB::transaction(function () use ($info, $id) {
		$mainlang = Language::getMainLang();

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		Brand::where('id', $id)
			->update([
				'brand_link' => $info->link,
				'brand_avatar' => $info->pic_sm,
				'brand_banner' => $info->pic_xl,
				'is_active' => $is_active,
				'source' => json_encode($info->cat_ids),
			]);

		self::updateTranslation($info, $id);
		FaqItem::syncForEntity('brand', $id, $info->input('faq', []));

		return true;
		});
	}


	public static function updateTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('brands_translations')
				->where('brand_id', $id)
				->where('lang', $language)
				->update([
					'name' => $info->$language['title'],
					'short_descr' => $info->$language['short_descr'],
					'full_descr' => $info->$language['full_descr'],
					'meta_title' => $info->$language['meta_title'] ?? null,
					'meta_description' => $info->$language['meta_description'] ?? null,
					'updated_at' => date('Y-m-d h:i:s')
				]);
		}

		return true;
	}
}
