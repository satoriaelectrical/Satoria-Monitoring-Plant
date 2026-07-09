<?php

namespace App\Http\Controllers;

use App\Models\User;
use http\Exception\BadConversionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class loginControlller extends Controller
{
    public function loginPage(Request $request)
    {
        if (Auth::check()){
            $dataUser = Auth::getUser();
            $request->session()->put("email",$dataUser->email);
            $request->session()->put("name",$dataUser->name);
            $request->session()->put("admin",$dataUser->type);

            return redirect()->intended(route('dashboard'));
        }
        return view("auth.login");
    }

    public function emailToReset()
    {
        return view("auth.passwords.email");
    }

    public function resetPassword()
    {
        return view("auth.passwords.reset");
    }

    public function loginHandle(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Email harus berupa alamat email yang valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi harus memiliki minimal :min karakter.',
        ]);

        $admin = User::where('email',$data['email'])->first();

        if(Auth::attempt($data,$request->filled('rememberme'))){
            if(password_verify($data['password'],$admin->password)){
                $dataUser = Auth::getUser();
                $request->session()->put("email",$dataUser->email);
                $request->session()->put("name",$dataUser->name);
                $request->session()->put("admin",$dataUser->type);

                return redirect()->intended(route('dashboard'));
            } else {
                return back()->withErrors(['email'=>'Email atau Password Salah'])->onlyInput('email');
            }
        } else {
            return back()->withErrors(['notFound'=>'Email tidak ditemukan'])->onlyInput('notFound');
        }
    }

    public function logoutDevice(Request $request)
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerate();
        session()->flush();
        return redirect()->route('loginPage');
    }
}
