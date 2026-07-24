<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsuariosController extends Controller
{
    private array $roles = ['cliente', 'admin', 'cajero', 'cocina', 'mesero'];

    public function index(Request $request)
    {
        $buscar = trim((string) $request->q);
        $rolf   = in_array($request->rolf, $this->roles) ? $request->rolf : '';

        $q = User::withCount('pedidos');
        if ($buscar !== '') $q->where(fn($w) => $w->where('name', 'like', "%$buscar%")->orWhere('email', 'like', "%$buscar%"));
        if ($rolf) $q->where('rol', $rolf);
        $usuarios = $q->orderBy('id')->get();

        $kpis = [
            'total' => User::count(),
            'staff' => User::whereIn('rol', User::STAFF)->count(),
            'clientes' => User::where('rol', 'cliente')->count(),
            'inactivos' => User::where('activo', 0)->count(),
        ];
        $perms = User::rolePerms();

        return view('admin.usuarios', compact('usuarios', 'buscar', 'rolf', 'kpis', 'perms'));
    }

    public function setRol(Request $request)
    {
        $id = (int) $request->uid;
        $nuevo = (string) $request->set_rol;
        if ($id !== Auth::id() && in_array($nuevo, $this->roles, true)) {
            User::where('id', $id)->update(['rol' => $nuevo]);
        }
        return back();
    }

    public function accion(string $accion, int $id)
    {
        if ($id === Auth::id()) return back();
        $u = User::findOrFail($id);
        if ($accion === 'activo') $u->update(['activo' => $u->activo ? 0 : 1]);
        elseif ($accion === 'del') $u->delete();
        return back();
    }
}
