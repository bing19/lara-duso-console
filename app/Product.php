<?php

namespace App;

use DB;
use App;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['*'];

    public static function getAllProducts($source)
    {
		$select = ['title', 'categories', 'avatar_cube', 'source', 'is_active', 'products.updated_at', 'products.id', 'products.views_count', self::reviewCountSelect(), 'products.rating'];
		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $select, $lang){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%$source%")
					->where('products_translations.lang', '=', $lang);
			}
		)->orderBy('id', 'desc')->select($select)->paginate(15);

		return $products;
    }

    public static function searchProducts($q, $source = '')
    {
		$select = ['title', 'categories', 'avatar_cube', 'source', 'is_active', 'products.updated_at', 'products.id', 'products.views_count', self::reviewCountSelect(), 'products.rating'];
		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $select, $lang, $q){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%$source%")
					->where('products_translations.title', 'like', "%$q%")
					->where('products_translations.lang', '=', $lang);
			}
		)->orderBy('id', 'desc')->select($select)->paginate(15);

		return $products;
    }

	public static function searchProd($by, $source)
	{
		$lang = App::getLocale();
		$products = Product::join('products_translations', 
			function ($join) use ($source, $lang, $by){
				$join->on('products.id', '=', 'products_translations.product_id')
				->where('products.source', 'like', "%" . '"' . $source . '"' . "%")
				->where('products_translations.lang', '=', $lang)
				->where('products_translations.title', 'like', "%$by%")
				->where('products.is_active', '=', true);
			}
		)->paginate(12);

		return $products;
	}

    public static function byBrand($q, $source = '')
    {
		$select = ['title', 'categories', 'avatar_cube', 'source', 'is_active', 'products.updated_at', 'products.id', 'products.views_count', self::reviewCountSelect(), 'products.rating'];
		$lang = App::getLocale();

		$products = Product::join('products_translations', 
			function ($join) use ($source, $select, $lang, $q){
				$join->on('products.id', '=', 'products_translations.product_id')
					->where('products.source', 'like', "%$source%")
					->where('products.brand_id', $q)
					->where('products_translations.lang', '=', $lang);
			}
		)->orderBy('id', 'desc')->select($select)->paginate(15);

		return $products;
    }

    /**
     * Calculate the review count used by the admin product list.
     *
     * @return \Illuminate\Database\Query\Expression
     */
    private static function reviewCountSelect()
    {
		return DB::raw("(SELECT COUNT(*) FROM comments
			WHERE comments.created_for = 'product'
			AND comments.link = products.link
			AND comments.is_active = 1
			AND comments.user_name IS NOT NULL
			AND comments.user_name <> ''
			AND comments.user_email IS NOT NULL
			AND comments.user_email <> ''
			AND comments.message IS NOT NULL
			AND comments.message <> ''
			AND comments.stars BETWEEN 1 AND 5
		) AS reviewCount");
    }

    public static function storeNewProd($info)
    {
		return DB::transaction(function () use ($info) {
		$mainlang = Language::getMainLang();
		$link = Language::transliterate($info->$mainlang['title']);
		$link = Language::checklink($link, 'link', 'products');
		$charsArr = [];

		if (!$info->charsname_ru == null && !$info->charsname_ua == null) {
			foreach ($info->charsname_ru as $key => $charsname_ru) {
				$charsArr[$key]['charsname_ru'] = $charsname_ru;
			}
			foreach ($info->charsname_ua as $key => $charsname_ua) {
				$charsArr[$key]['charsname_ua'] = $charsname_ua;
			}
			foreach ($info->charsval_ru as $key => $charsval_ru) {
				$charsArr[$key]['charsval_ru'] = $charsval_ru;
			}
			foreach ($info->charsval_ua as $key => $charsval_ua) {
				$charsArr[$key]['charsval_ua'] = $charsval_ua;
			}
		}

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}

		if ($info->gimage !== null && $info->gimage !== '') {
			foreach ($info->gimage as $key => $image) {
				$images[$key]['image'] = $image;
				$images[$key]['title'] = env('APP_IMAGE_TITLE');
			}
			foreach ($info->link as $key => $link) {
				$images[$key]['link'] = $link ?? '';
			}
		}else{
			$images = [];
		}

		$product = new Product;
		$product->avatar_cube = $info->pic_sm;
		$product->avatar_big = $info->pic_xl;
		$product->is_active = $is_active;
		$product->price = $info->price;
		$product->special_price = $info->special_price;
		$product->link = $link;
		$product->brand_id = $info->brand_id;
		$product->categories = json_encode($info->categories);
		$product->plines = json_encode($info->plines);
		$product->source = json_encode($info->domains);
		$product->chars_json = json_encode($charsArr);
		$product->slides = json_encode($images);
		$product->landing_json = $info->landing_json;
		$product->similar = json_encode($info->similar);
		$product->variations = json_decode($info->variations);

		$product->save();
		self::storeNewTranslation($info, $product->id);
		FaqItem::syncForEntity('product', $product->id, $info->input('faq', []));

		return true;
		});
    }

	public static function storeNewTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('products_translations')->insert([
				'product_id' => $id,
				'lang' => $language,
				'title' => $info->$language['title'],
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
		$product = Product::where('id', $id)->get();
		$translations = DB::table('products_translations')
			->where('product_id', $id)->get();

		foreach ($product as $value) {
			$prod['id'] = $value->id;
			$prod['brand_id'] = $value->brand_id;
			$prod['designer_id'] = $value->designer_id;
			$prod['plines'] = json_decode($value->plines);
			$prod['categories'] = json_decode($value->categories);
			$prod['link'] = $value->link;
			$prod['avatar_cube'] = $value->avatar_cube;
			$prod['avatar_big'] = $value->avatar_big;
			$prod['source'] = json_decode($value->source);
			$prod['is_active'] = $value->is_active;
			$prod['updated_at'] = $value->updated_at;
			$prod['is_top'] = $value->is_top;
			$prod['is_sale'] = $value->is_sale;
			$prod['reviewCount'] = $value->reviewCount;
			$prod['rating'] = $value->rating;
			$prod['slides'] = $value->slides;
			$prod['price'] = $value->price;
			$prod['special_price'] = $value->special_price;
			$prod['landing_json'] = $value->landing_json;
			$prod['chars_json'] = json_decode($value->chars_json);
			$prod['similar'] = json_decode($value->similar);
			$prod['variations'] = json_decode($value->variations);
		}

		foreach ($translations as $value) {
			$prod[$value->lang]['title'] = $value->title;
			$prod[$value->lang]['short_descr'] = $value->short_descr;
			$prod[$value->lang]['full_descr'] = $value->full_descr;
		}

		return $prod;
	}

	
	public static function updateProd($info, $id)
	{
		return DB::transaction(function () use ($info, $id) {
		$mainlang = Language::getMainLang();
		$charsArr = [];

		if (!$info->charsname_ru == null && !$info->charsname_ua == null) {
			foreach ($info->charsname_ru as $key => $charsname_ru) {
				$charsArr[$key]['charsname_ru'] = $charsname_ru;
			}
			foreach ($info->charsname_ua as $key => $charsname_ua) {
				$charsArr[$key]['charsname_ua'] = $charsname_ua;
			}
			foreach ($info->charsval_ru as $key => $charsval_ru) {
				$charsArr[$key]['charsval_ru'] = $charsval_ru;
			}
			foreach ($info->charsval_ua as $key => $charsval_ua) {
				$charsArr[$key]['charsval_ua'] = $charsval_ua;
			}
		}

		if (property_exists($info, "is_active") === FALSE) {
			$is_active = ($info->is_active == 'on' ? 1 : 0);
		}else{
			$is_active = 0;
		}
		
		if ($info->gimage !== null && $info->gimage !== '') {
			foreach ($info->gimage as $key => $image) {
				$images[$key]['image'] = $image;
				$images[$key]['title'] = env('APP_IMAGE_TITLE');
			}
			foreach ($info->link as $key => $link) {
				$images[$key]['link'] = $link ?? '';
			}
		}else{
			$images = [];
		}

		Product::where('id', $id)
			->update([
				'brand_id' => $info->brand_id,
				'designer_id' => $info->designer_id,
				'plines' => json_encode($info->plines),
				'categories' => json_encode($info->categories),
				'avatar_cube' => $info->pic_sm,
				'avatar_big' => $info->pic_xl,
				'source' => json_encode($info->domains),
				'is_active' => $is_active,
				'is_top' => $info->is_top,
				'is_sale' => $info->is_sale,
				'price' => $info->price,
				'link' => $info->product_link,
				'special_price' => $info->special_price,
				'landing_json' => $info->landing_json,
				'chars_json' => json_encode($charsArr),
				'slides' => json_encode($images),
				'similar' => json_encode($info->similar),
				'variations' => json_encode($info->variations)
			]);

		self::updateTranslation($info, $id);
		FaqItem::syncForEntity('product', $id, $info->input('faq', []));

		return true;
		});
	}


	public static function updateTranslation($info, $id)
	{
		$languages = Language::getLanguages();
		foreach ($languages as $lang) {
			$language = $lang->short;
			DB::table('products_translations')
				->where('product_id', $id)
				->where('lang', $language)
				->update([
					'title' => $info->$language['title'],
					'short_descr' => $info->$language['short_descr'],
					'full_descr' => $info->$language['full_descr'],
					'updated_at' => date('Y-m-d h:i:s')
				]);
		}

		return true;
	}


}
