<?php

namespace App\Http\Controllers;

use App\Http\Middleware\UserAccess;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class userManager extends Controller
{
    public function updateProfile(Request $request)
    {
//        return $request;
        $messages = [
            'nama.required' => 'Field Nama wajib diisi.',
            'nama.min' => 'Field Nama harus berisi minimal 4 karakter.',
            'jabatan.required' => 'Field Jabatan wajib diisi.',
            'email.required' => 'Field Email wajib diisi.',
            'email.email' => 'Field Email harus berisi alamat email yang valid.',
        ];

        $validatedData = $request->validate([
            'nama' => 'required|min:4',
            'jabatan' => 'required',
            'email' => 'required|email',
        ], $messages);

        $user = User::findOrFail($request->idData);
        $user->name = $validatedData['nama'];
        $user->jabatan = $validatedData['jabatan'];
        $user->email = $validatedData['email'];
        $user->update();

        $request->session()->put("email",$validatedData['email']);
        $request->session()->put("name",$validatedData['nama']);
        return back()->with('success','Profil berhasil diperbarui');
    }

    public function deleteProfile(Request $request)
    {
        $validatedData = $request->validate([
            'idData'=>'required|exists:users,id'
        ]);

        $user = User::findOrFail($validatedData['idData']);
        $user->delete();
        if($validatedData == Auth::getUser()->id){
            return redirect()->route('logout');
        } else {
            return redirect()->route('user');
        }
    }

    public function updatePassword(Request $request) {
        $messages = [
            'passwordLama.required' => 'Password lama wajib diisi.',
            'passwordBaru.required' => 'Password baru wajib diisi.',
            'passwordBaru.min' => 'Password baru harus minimal 4 karakter.',
            'confirmPassword.required' => 'Konfirmasi password wajib diisi.',
            'confirmPassword.same' => 'Konfirmasi password tidak cocok dengan password baru.',
        ];

        $validator = Validator::make($request->all(), [
            'passwordLama' => 'required',
            'passwordBaru' => 'required|min:4',
            'confirmPassword' => 'required|same:passwordBaru'
        ], $messages);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('error', 'Terjadi kesalahan, periksa kembali input Anda.');
        }

        $user = User::findOrFail($request->idData);

        if (!Hash::check($request->passwordLama, $user->password)) {
            return back()->withErrors(['passwordLama' => 'Password lama yang Anda masukkan tidak cocok.'])->with('error', 'Password lama tidak cocok.');
        }

        $user->password = Hash::make($request->passwordBaru);
        $user->save();

        return back()->with('status', 'Password berhasil diubah!');
    }

    public function postUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'status' => 'required|integer|in:0,1',
            'password' => 'required|min:4',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->nama,
            'jabatan' => $request->jabatan,
            'email' => $request->email,
            'type' => $request->status,
            'password' => Hash::make($request->password),
        ]);

        // Redirect to users list with success message
        return redirect()->route('user')->with('success', 'User created successfully.');
    }
}
