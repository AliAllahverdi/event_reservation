<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
	public function showLoginForm()
	{
		return view('auth.login');
	}
	
	public function login(Request $request)
	{
		$request->validate([
			'email' => 'required|email',
			'password' => 'required',
		]);
		
		if ($request->email === 'admin@example.com' && $request->password === 'password') {
			session(['admin_logged_in' => true]);
			session(['admin_email' => $request->email]);
			return redirect()->route('admin.events.index');
		}
		
		return back()->withErrors([
			'email' => 'Email və ya şifrə yanlışdır.',
		])->onlyInput('email');
	}
	
	public function logout(Request $request)
	{
		session()->forget('admin_logged_in');
		session()->forget('admin_email');
		session()->flush(); // Bütün session-u təmizlə
		return redirect()->route('home');
	}
}