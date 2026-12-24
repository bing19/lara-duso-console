<?php

namespace App\Http\Controllers;

use App\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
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

	public function mediaUpload(Request $request) {
		$this->validate($request, [
			'pic' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
		]);

		if ($request->hasFile('pic')) {
			$image = $request->file('pic');
			$name = md5(date('Y-m-d h:i:s')).'.jpg';
			$destinationPath = public_path('/media/static');
			$image->move($destinationPath, $name);

			return redirect('/mediafiles')->with(['message' => __('a.wasuploaded'), 'type' => 'alert-success']);
		}
	}

	public function index()
	{
		$title = __('a.mediafiles');
		$folders = ["static", "common", "banners", "fullwidth"];
		return view('media.index', [
			'title' => $title,
			'folders' => $folders
		]);
	}

	public function mediaUploadCrop(Request $request)
	{
		$file = Media::prepare($request->all());
		$title = __('a.mediafiles');
		$folders = ["static", "common", "banners", "fullwidth"];

		return redirect('/mediafiles')->with(['message' => __('a.wascropped'), 'type' => 'alert-success']);
	}

	public function renderMediaGallery($target = 0)
	{
		$gallery = Media::getImages($target);
		return $gallery;
	}

	public function renderMediaStatic($target = 'static')
	{
		$gallery = Media::getImagesStatic($target);
		return $gallery;
	}

	public function deleteFromGallery(Request $request)
	{	
		$filename = $request->filename;
		if (file_exists(public_path() . $filename)) {
			unlink(public_path() . $filename);
			return redirect('/mediafiles')->with(['message' => __('a.wasdeleted'), 'type' => 'alert-success']);
		} else {
			return redirect('/mediafiles')->with(['message' => __('a.cantfindfile'), 'type' => 'alert-warning']);
		}
	}

	public function multiple(Request $request)
	{
		$name = md5(date('Y-m-d h:i:s')) . rand(11111,99999) . '.jpg';
		$image = $request->file('file');
		$destinationPath = public_path('/media/static');
		$image->move($destinationPath, $name);

		return $name;
	}

}
