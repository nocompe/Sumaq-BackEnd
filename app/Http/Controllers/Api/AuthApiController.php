<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    private function payload(User $u): array
    {
        return [
            'id' => $u->id, 'name' => $u->name, 'email' => $u->email,
            'rol' => $u->rol, 'telefono' => $u->telefono, 'direccion' => $u->direccion,
            'es_staff' => $u->esStaff(), 'es_admin' => $u->esAdmin(),
            'paginas' => $u->allowedPages(),
        ];
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        $user = User::where('email', $data['email'])->where('activo', 1)->first();

        // Hash::check lanza excepción si la contraseña almacenada no es un hash
        // bcrypt válido (p. ej. si se editó a mano en la BD). Se controla para
        // devolver "credenciales incorrectas" en vez de un error 500.
        $passwordOk = false;
        if ($user) {
            try {
                $passwordOk = Hash::check($data['password'], $user->password);
            } catch (\Throwable $e) {
                $passwordOk = false;
            }
        }

        if (!$passwordOk) {
            throw ValidationException::withMessages(['email' => 'Credenciales incorrectas.']);
        }
        $token = $user->createToken('spa')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $this->payload($user)]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:6',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
        ]);
        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password']),
            'telefono' => $data['telefono'] ?? null, 'direccion' => $data['direccion'] ?? null,
            'rol' => 'cliente', 'activo' => true,
        ]);
        $token = $user->createToken('spa')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $this->payload($user)], 201);
    }

    public function me(Request $request)
    {
        return response()->json(['user' => $this->payload($request->user())]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['ok' => true]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'password' => 'nullable|min:6|confirmed',
            'current_password' => 'nullable|required_with:password',
        ]);

        if (!empty($data['password'])) {
            if (!Hash::check($data['current_password'] ?? '', $user->password)) {
                throw ValidationException::withMessages(['current_password' => 'La contraseña actual es incorrecta.']);
            }
            $user->password = Hash::make($data['password']);
        }
        $user->name = $data['name'];
        $user->telefono = $data['telefono'] ?? null;
        $user->direccion = $data['direccion'] ?? null;
        $user->save();

        return response()->json(['user' => $this->payload($user)]);
    }
}
