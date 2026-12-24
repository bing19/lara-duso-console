<?php

namespace App;

class Media
{
	public static function cropImage($img) {
		$filepath = '/media/' . $img['folder'] . '/' . md5(date('Y-m-d H:i:s')) . '.jpg';
		$original_image = public_path() . $img['path'];
		$new_image = public_path() . $filepath;
		list( $current_width, $current_height ) = getimagesize( $original_image );     
		$new = imagecreatetruecolor($img['width'], $img['height']);

		$whiteBackground = imagecolorallocate($new, 255, 255, 255); 
		imagefill($new,0,0,$whiteBackground);



		$cur = imagecreatefromjpeg( $original_image );
		imagefill($new,0,0,$whiteBackground);
		imagecopyresampled( $new, $cur, 0, 0, $img['x'], $img['y'], $img['width'], $img['height'], $img['width'], $img['height']);
		imagefill($new,0,0,$whiteBackground);
		imagejpeg( $new, $new_image, 99 );

		return $filepath;
	}

	public static function prepare($r) {

		if ($r['aspect'] == '1') {
			$folder = 'common';
		}
		elseif ($r['aspect'] == '1.3333333333333333') {
			$folder = 'banners';
		}
		elseif ($r['aspect'] == '1.7777777777777777') {
			$folder = 'fullwidth';
		}

		$path = stristr($r['path'], parse_url($r['path'], PHP_URL_HOST));
		$path = str_replace(parse_url($r['path'], PHP_URL_HOST), '', $path);

		$img['path'] = $path;
		$img['folder'] = $folder;
		$img['width'] = $r['width']; 
		$img['height'] = $r['height']; 
		$img['rotate'] = $r['rotate']; 
		$img['scaleX'] = $r['scaleX']; 
		$img['scaleY'] = $r['scaleY']; 
		$img['origwidth'] = $r['origwidth']; 
		$img['origheight'] = $r['origheight']; 
		$img['x'] = $r['x']; 
		$img['y'] = $r['y']; 

    	return self::cropImage($img);
	}

	public static function getImages($target)
	{
		if ($target == '1') {
			$folder = 'common';
		}
		elseif ($target == '1.3333333333333333') {
			$folder = 'banners';
		}
		elseif ($target == '1.7777777777777777') {
			$folder = 'fullwidth';
		}
		elseif ($target == '3') {
			$folder = 'static';
		}

		$images = [];
		$gallery = glob(public_path() . '/media/' . $folder . '/' . '*.jpg');
		array_multisort(
			array_map( 'filemtime', $gallery ),
			SORT_NUMERIC,
			SORT_DESC,
			$gallery
		);
		foreach ($gallery as $key => $image) {
			$image = str_replace(public_path(), '', $image);
			$images[] = $image;
			
			if ($key == 20) {
				break;
			}
		}

		return $images;
	}

	public static function getImagesStatic($folder)
	{
		$images = [];
		$gallery = glob(public_path() . '/media/' . $folder . '/' . '*.jpg');
		array_multisort(
			array_map( 'filemtime', $gallery ),
			SORT_NUMERIC,
			SORT_DESC,
			$gallery
		);
		foreach ($gallery as $key => $image) {
			$image = str_replace(public_path(), '', $image);
			$images[] = $image;
			if ($key == 30) {
				break;
			}
		}

		return $images;
	}

}
