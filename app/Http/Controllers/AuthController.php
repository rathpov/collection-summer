<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public const ADMIN_EMAIL = 'admin@gmail.com';

    /**
     * បង្កើតគណនីថ្មី (ក្រៅពី admin@gmail.com គឺជា 'user' ទាំងអស់)
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $email = strtolower(trim($data['email']));

        // កំណត់ role តាម Gmail: មានតែ admin@gmail.com ទេទើបជា admin ក្រៅពីនេះ 'user' ទាំងអស់
        $role = ($email === self::ADMIN_EMAIL) ? 'admin' : 'user';

        $user = User::create([
            'name' => trim($data['name']),
            'email' => $email,
            'password' => $data['password'], // User model cast 'password' => 'hashed' នឹង hash ឱ្យស្វ័យប្រវត្តិ
            'role' => $role,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->email === self::ADMIN_EMAIL && $user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/');
    }

    /**
     * ចូលគណនីសម្រាប់ទាំង Admin និង User ដោយកំណត់តាម Gmail
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = strtolower(trim($credentials['email']));

        if (Auth::attempt(['email' => $email, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // ធានាថាមានតែ admin@gmail.com ទេដែលអាចមាន role ជា admin
            if ($email === self::ADMIN_EMAIL) {
                if ($user->role !== 'admin') {
                    $user->update(['role' => 'admin']);
                }
                return redirect()->intended('/admin/dashboard');
            }

            if ($user->role !== 'user') {
                $user->update(['role' => 'user']);
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវទេ។',
        ])->onlyInput('email');
    }

    /**
     * ចាកចេញពីគណនី
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}