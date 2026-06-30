<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/pending-approval';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        // 👇 GENERATE USERNAME DARI EMAIL
        $username = explode('@', $data['email'])[0];
        
        // Bersihkan karakter yang tidak diperbolehkan
        $username = preg_replace('/[^a-zA-Z0-9_-]/', '', $username);
        
        // Cek jika username sudah ada, tambahkan angka
        $originalUsername = $username;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }
        
        return User::create([
            'name' => $data['name'],
            'username' => $username,  // 👈 AUTO-GENERATED
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'pending',
            'is_active' => false,
            'approval_status' => 'pending',
        ]);
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        return $this->registered($request, $user)
                        ?: redirect($this->redirectPath());
    }

    protected function registered(Request $request, $user)
    {
        if (auth()->check()) {
            auth()->logout();
        }
        
        return redirect('/pending-approval')
            ->with('success', 'Registrasi berhasil! Silakan menunggu persetujuan dari Administrator.');
    }
}