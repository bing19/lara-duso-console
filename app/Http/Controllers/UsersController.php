<?php

namespace App\Http\Controllers;

use DB;
use Hash;
use App\User;
use Illuminate\Http\Request;

class UsersController extends Controller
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

	public function index()
	{
		$users = DB::table('users')->where('role', 'admin')->get();
		$title = __('a.users');

		return view('users.index', [
			'users' => $users,
			'title' => $title,
		]);
	}

	public function store(Request $request)
	{
		$id = User::where('email', array_get($request, 'email'))->value('id');
		if (!$id) {
			DB::table('users')->insert([
				'name' => array_get($request, 'name'),
				'email' => array_get($request, 'email'),
				'role' => 'admin',
				'created_at' => date('Y-m-d h:i:s'),
				'updated_at' => date('Y-m-d h:i:s'),
				'password' => Hash::make(array_get($request, 'password'))
			]);
		}else{
			$message = __('a.user') . ' ' . mb_convert_case(__('a.alreadyexist'), MB_CASE_LOWER,'UTF-8');
			return redirect('/users')->with(['message' => $message, 'type' => 'alert-danger']);
		}

		$message = __('a.user') . ' «' . $request['name'] . '» ' . mb_convert_case(__('a.headded'), MB_CASE_LOWER,'UTF-8');
		return redirect('/users')->with(['message' => $message, 'type' => 'alert-success']);
	}

	public function destroy($id, User $users)
	{
		$user = $users->find($id);
		$name = $user->name;

		$user->delete();

		$message = __('a.user') . ' «' . $name . '» ' . mb_convert_case(__('a.hedeleted'), MB_CASE_LOWER,'UTF-8');
		return redirect('/users')->with(['message' => $message, 'type' => 'alert-success']);
	}

	public function edit($id, User $users)
	{ 
		$user = $users->find($id);
		$title = __('a.users');

		return view('users.edit',[
			'user' => $user, 
			'title' => $title 
		]);
	}

	public function profile(User $users)
	{ 
		$user = $users->find(\Auth::user()->id);
		$title = 'Профайл';

		return view('profile',[
			'user' => $user, 
			'title' => $title 
		]);
	}

	public function settings()
	{ 
		$title = 'Настройки';

		return view('settings',[
			'title' => $title 
		]);
	}

	public function update(Request $request, $id)
	{
		$pass = User::where('id', $id)->value('password');
		$theme = User::where('id', $id)->value('theme');

		if(!empty(array_get($request, 'password'))){
			$pass = Hash::make($request['password']);
		}

		if(!empty(array_get($request, 'theme'))){
			$theme = array_get($request, 'theme');
		}

		DB::table('users')->where('id', $id)
		->update([
			'name' => array_get($request, 'name'),
			'email' => array_get($request, 'email'),
			'role' => 'admin',
			'theme' => $theme ?? 'default',
			'created_at' => date('Y-m-d h:i:s'),
			'updated_at' => date('Y-m-d h:i:s'),
			'password' => $pass
		]);

		return redirect('/users');
	}
}
