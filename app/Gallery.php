<?php

namespace App;

use DB;
use App;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
	protected $table = 'galleries';
	protected $fillable = ['*'];

	public static function getAllGalleries($source)
	{
		$lang = App::getLocale();
		$select = ["slides", "galleries.id", "source", "title"];

		$galleries = Gallery::join('galleries_translations', 'galleries.id', '=', 'galleries_translations.gallery_id')
			->where('source', 'like', "%$source%")
			->where('galleries_translations.lang', $lang)
			->select($select)->get();

		return $galleries;
	}

	public static function storeNewG($info)
	{
		$mainlang = Language::getMainLang();

		foreach ($info->gimage as $key => $image) {
			$images[$key]['image'] = $image;
			$images[$key]['title'] = env('APP_IMAGE_TITLE');
		}

		foreach ($info->link as $key => $link) {
			$images[$key]['link'] = $link ?? '';
		}

		$gallery = new Gallery;
		$gallery->source = json_encode($info->domains);
		$gallery->slides = json_encode($images);

		$gallery->save();
		self::storeNewTranslation($info, $gallery->id);

		return true;
	}

	public static function storeNewTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('galleries_translations')->insert([
				'gallery_id' => $id,
				'lang' => $language,
				'title' => $info->$language['title'],
				'short_descr' => $info->$language['short_descr'],
				'created_at' => date('Y-m-d h:i:s'),
				'updated_at' => date('Y-m-d h:i:s')
			]);
		}

		return true;
	}

	public static function updateGallery($info, $id)
	{
		$mainlang = Language::getMainLang();

		foreach ($info->gimage as $key => $image) {
			$images[$key]['image'] = $image;
			$images[$key]['title'] = env('APP_IMAGE_TITLE');
		}

		foreach ($info->link as $key => $link) {
			$images[$key]['link'] = $link ?? '';
		}

		Gallery::where('id', $id)
			->update([
				'slides' => json_encode($images),
				'source' => json_encode($info->domains),
			]);

		self::updateTranslation($info, $id);

		return true;
	}

	public static function updateTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('galleries_translations')
				->where('gallery_id', $id)
				->where('lang', $language)
				->update([
					'title' => $info->$language['title'],
					'short_descr' => $info->$language['short_descr'],
				]);
		}

		return true;
	}

	public static function getById($id)
	{
		$gallery = Gallery::where('id', $id)->get();
		$translations = DB::table('galleries_translations')
			->where('gallery_id', $id)->get();

		foreach ($gallery as $value) {
			$l['id'] = $value->id;
			$l['slides'] = json_decode($value->slides);
			$l['source'] = json_decode($value->source);
		}

		foreach ($translations as $value) {
			$l[$value->lang]['title'] = $value->title;
			$l[$value->lang]['short_descr'] = $value->short_descr;
		}

		return $l;
	}

}