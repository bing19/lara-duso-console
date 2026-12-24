<?php

namespace App;

use App;
use DB;
use App\Language;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news';
    protected $fillable = ['*'];

    public static function getAllNews($source)
    {
    	$select = ["title", "news.id", "full_descr", "source", "categories", "news.updated_at as date"];
		$lang = App::getLocale();

		$news = News::join('news_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('news.id', '=', 'news_translations.news_id')
					->where('news.source', 'like', "%$source%")
					->where('news_translations.lang', '=', $lang);
			}
		)->select($select)->paginate(10);

		return $news;
    }

    public static function getAllNewsCategories()
    {
		$lang = App::getLocale();

		$cats = DB::table('news_categories')->join('news_categories_translations', 
			function ($join) use ($lang){
				$join->on('news_categories.id', '=', 'news_categories_translations.cat_id')
					->where('news_categories_translations.lang', '=', $lang);
			}
		)->select(["name", "news_categories.id", "link"])->get();

		return $cats;
    }


	public static function storeNew($info)
	{
		$mainlang = Language::getMainLang();
		$link = Language::transliterate($info->$mainlang['title']);
		$link = Language::checklink($link, 'link', 'news');

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		$post = new News;
		$post->pic = $info->pic_sm;
		$post->source = json_encode($info->domains);
		$post->categories = json_encode($info->cat_ids);
		$post->is_active = $is_active;
		$post->link = $link;

		$post->save();
		self::storeNewTranslation($info, $post->id);

		return true;
	}

	public static function storeNewTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('news_translations')->insert([
				'news_id' => $id,
				'lang' => $language,
				'title' => $info->$language['title'],
				'full_descr' => $info->$language['full_descr'],
				'created_at' => date('Y-m-d h:i:s'),
				'updated_at' => date('Y-m-d h:i:s')
			]);
		}

		return true;
	}

	public static function getById($id)
	{
		$post = News::where('id', $id)->get();
		$translations = DB::table('news_translations')
			->where('news_id', $id)->get();

		foreach ($post as $value) {
			$item['is_active'] = $value->is_active;
			$item['link'] = $value->link;
			$item['id'] = $value->id;
			$item['pic'] = $value->pic;
			$item['categories'] = json_decode($value->categories);
			$item['source'] = json_decode($value->source);
		}

		foreach ($translations as $value) {
			$item[$value->lang]['title'] = $value->title;
			$item[$value->lang]['full_descr'] = $value->full_descr;
		}

		return $item;
	}

	public static function updateNews($info, $id)
	{
		$mainlang = Language::getMainLang();

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		News::where('id', $id)
			->update([
				'pic' => $info->pic_sm,
				'is_active' => $is_active,
				'categories' => json_encode($info->cat_ids),
				'source' => json_encode($info->domains)
			]);

		self::updateTranslation($info, $id);

		return true;
	}

	public static function updateTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('news_translations')
				->where('news_id', $id)
				->where('lang', $language)
				->update([
					'title' => $info->$language['title'],
					'full_descr' => $info->$language['full_descr'],
					'updated_at' => date('Y-m-d h:i:s')
				]);
		}

		return true;
	}

}
