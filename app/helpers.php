<?php

if (!function_exists('soles')) {
    /** Formatea un monto en Soles */
    function soles($n): string
    {
        return 'S/ ' . number_format((float) $n, 2);
    }
}

if (!function_exists('icono')) {
    /** Devuelve un icono Lucide (SVG en runtime). Requiere el script de Lucide en la página. */
    function icono(string $name, string $class = 'w-5 h-5'): string
    {
        return '<i data-lucide="' . e($name) . '" class="' . e($class) . '"></i>';
    }
}

if (!function_exists('cart_items')) {
    /** Items del carrito en sesión */
    function cart_items(): array
    {
        return session('cart', []);
    }
    function cart_count(): int
    {
        return array_sum(array_map(fn($i) => $i['cantidad'], cart_items()));
    }
    function cart_total(): float
    {
        $t = 0.0;
        foreach (cart_items() as $i) $t += $i['precio'] * $i['cantidad'];
        return $t;
    }
}
