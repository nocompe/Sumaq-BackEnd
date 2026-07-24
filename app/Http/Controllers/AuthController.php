<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $redirect = $this->safeRedirect($request->input('redirect', ''));

        if (Auth::attempt(['email' => $cred['email'], 'password' => $cred['password'], 'activo' => 1])) {
            $request->session()->regenerate();
            return redirect(Auth::user()->esStaff() ? route('admin.index') : $redirect);
        }
        return redirect()->to($this->withParam($redirect, 'login', 'error'));
    }

    public function registro(Request $request)
    {
        $data = $request->validate([
            'nombre'   => 'required|string|max:120',
            'email'    => 'required|email|max:150',
            'password' => 'required|min:6',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
        ]);
        $redirect = $this->safeRedirect($request->input('redirect', ''));

        if ($request->input('password') !== $request->input('password2')) {
            return redirect()->to($this->withParam($redirect, 'reg', 'error') . '&reg_msg=' . urlencode('Las contraseñas no coinciden.'));
        }
        if (User::where('email', $data['email'])->exists()) {
            return redirect()->to($this->withParam($redirect, 'reg', 'error') . '&reg_msg=' . urlencode('Ya existe una cuenta con ese correo.'));
        }

        $user = User::create([
            'name' => $data['nombre'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'telefono' => $data['telefono'] ?? null,
            'direccion' => $data['direccion'] ?? null,
            'rol' => 'cliente',
            'activo' => true,
        ]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect($redirect);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    private function safeRedirect(string $r): string
    {
        $r = trim($r);
        if ($r === '' || str_contains($r, '://') || $r[0] !== '/') {
            return route('menu');
        }
        return str_replace(["\r", "\n"], '', $r);
    }

    private function withParam(string $url, string $key, string $val): string
    {
        return $url . (str_contains($url, '?') ? '&' : '?') . $key . '=' . $val;
    }
}
