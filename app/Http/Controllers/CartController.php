<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('home', ['login' => 1, 'redirect' => route('menu')]);
        }
        $id = (int) $request->input('id');
        $prod = Producto::where('id', $id)->where('disponible', 1)->first();
        if ($prod) {
            $cart = session('cart', []);
            if (isset($cart[$id])) {
                $cart[$id]['cantidad']++;
            } else {
                $cart[$id] = ['id' => $prod->id, 'nombre' => $prod->nombre, 'precio' => (float) $prod->precio, 'imagen' => $prod->imagen, 'cantidad' => 1];
            }
            session(['cart' => $cart]);
        }
        return back();
    }

    public function update(string $accion, int $id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            if ($accion === 'inc') $cart[$id]['cantidad']++;
            elseif ($accion === 'dec') { if (--$cart[$id]['cantidad'] <= 0) unset($cart[$id]); }
            elseif ($accion === 'remove') unset($cart[$id]);
            session(['cart' => $cart]);
        }
        return back();
    }

    public function clear()
    {
        session()->forget('cart');
        return back();
    }

    public function index()
    {
        return view('public.carrito');
    }
}
