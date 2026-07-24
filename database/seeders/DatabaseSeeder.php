<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach (['detalle_pedido', 'pagos', 'pedidos', 'productos', 'categorias', 'users'] as $t) {
            DB::table($t)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $now = Carbon::now();

        /* ---------- Categorías (50) ---------- */
        $categorias = [
            'Entradas','Fondos','Bebidas','Postres','Ensaladas','Sopas','Cremas','Ceviches',
            'Causas','Tiraditos','Bowls Andinos','Wraps Integrales','Jugos Verdes','Infusiones',
            'Batidos Proteicos','Smoothies','Aguas Frescas','Panes de Masa Madre','Snacks Saludables',
            'Platos Veganos','Platos Vegetarianos','Sin Gluten','Opciones Keto','Bajo en Calorías',
            'Superfoods','Guarniciones','Salsas y Aderezos','Desayunos','Almuerzos Ejecutivos',
            'Cenas Ligeras','Especiales del Chef','Platos de Temporada','Parrillas Vegetales',
            'Guisos Andinos','Estofados','Mariscos','Pescados','Aves de Corral','Postres Sin Azúcar',
            'Helados Artesanales','Fermentados','Kombuchas','Cafés de Origen','Tés Andinos',
            'Quinua y Granos','Tubérculos Nativos','Legumbres','Frutas de Estación','Combos Familiares',
            'Menú del Día',
        ];
        $rowsCat = [];
        $slugSeen = [];
        foreach ($categorias as $i => $nombre) {
            $slug = Str::slug($nombre);
            if (isset($slugSeen[$slug])) $slug .= '-' . ($i + 1);
            $slugSeen[$slug] = true;
            $rowsCat[] = ['nombre' => $nombre, 'slug' => $slug, 'descripcion' => 'Categoría: ' . $nombre . '.', 'activo' => 1, 'created_at' => $now, 'updated_at' => $now];
        }
        DB::table('categorias')->insert($rowsCat);

        /* ---------- Usuarios (50) ---------- */
        $pass = Hash::make('sumaq2026');
        $nombres = ['Ana','Luis','María','Carlos','Sofía','Jorge','Valeria','Diego','Camila','Andrés','Lucía','Miguel','Fernanda','Gabriel','Daniela','Rodrigo','Paula','Sebastián','Rosa','Iván','Carmen','Julio','Natalia','Óscar','Elena','Renzo','Patricia','Kevin','Melissa','Bruno'];
        $apellidos = ['Quispe','Mamani','Flores','Huamán','Rojas','Vargas','Chávez','Ramírez','Torres','Castillo','Díaz','Salazar','Cárdenas','Ríos','Espinoza','Ccahuana','Ticona','Ñahui','Palomino','Gutiérrez','Sánchez','Morales','Aguilar','Zapata','Béjar'];
        $distritos = ['Miraflores','San Isidro','Surco','Barranco','La Molina','Jesús María','Lince','Magdalena','San Borja','Pueblo Libre','Cusco Centro','Wanchaq','San Sebastián'];

        // Cuentas fijas con credenciales estables (contraseña: sumaq2026)
        $fijos = [
            ['Administrador Sumaq', 'admin@sumaq.pe',  'admin',   '999000111', 'Av. Principal 100, Miraflores'],
            ['Cliente Demo',        'cliente@sumaq.pe', 'cliente', '999000222', 'Calle Las Flores 250, Surco'],
            ['Cajero Sumaq',        'cajero@sumaq.pe',  'cajero',  '999000333', 'Av. Comercio 500, San Isidro'],
            ['Cocina Sumaq',        'cocina@sumaq.pe',  'cocina',  '999000444', 'Jr. Cocina 220, Barranco'],
            ['Mesero Sumaq',        'mesero@sumaq.pe',  'mesero',  '999000555', 'Calle Salón 88, Miraflores'],
        ];
        $rowsUser = [];
        $emailSeen = [];
        foreach ($fijos as [$nombre, $email, $rol, $tel, $dir]) {
            $rowsUser[] = ['name' => $nombre, 'email' => $email, 'password' => $pass, 'telefono' => $tel, 'direccion' => $dir, 'rol' => $rol, 'activo' => 1, 'created_at' => $now, 'updated_at' => $now];
            $emailSeen[$email] = 1;
        }
        // Resto de clientes hasta completar 50 usuarios
        for ($k = count($fijos) + 1; $k <= 50; $k++) {
            $nom = $nombres[array_rand($nombres)] . ' ' . $apellidos[array_rand($apellidos)];
            $base = Str::slug($nom, '.');
            $email = $base . $k . '@correo.pe';
            if (isset($emailSeen[$email])) $email = $base . '.' . $k . '@correo.pe';
            $emailSeen[$email] = 1;
            $rowsUser[] = [
                'name' => $nom, 'email' => $email, 'password' => $pass,
                'telefono' => '9' . mt_rand(10000000, 99999999),
                'direccion' => 'Calle ' . chr(65 + mt_rand(0, 25)) . ' ' . mt_rand(100, 999) . ', ' . $distritos[array_rand($distritos)],
                'rol' => 'cliente', 'activo' => 1, 'created_at' => $now, 'updated_at' => $now,
            ];
        }
        DB::table('users')->insert($rowsUser);

        /* ---------- Productos (50) ---------- */
        $platos = [
            'Ceviche de Hongos Silvestres','Hummus de Tarwi y Quinua','Ensalada de la Huerta Andina','Crema de Zapallo Loche','Lomo Saltado de Lentejas','Quinotto de Setas','Causa de Palta','Tiradito de Aguaymanto','Bowl Andino Imperial','Wrap de Quinua y Verduras','Ají de Soya','Estofado de Garbanzos','Sopa de Trigo Andino','Guiso de Tarwi','Pachamanca Vegetal','Locro de Zapallo','Chupe de Quinua','Tallarín Verde de Albahaca','Saltado de Coliflor','Risotto de Kiwicha','Hamburguesa de Frijol Negro','Tacos de Camote','Curry de Garbanzos','Ensalada César de Kale','Bowl de Buda','Poke de Palta','Falafel Andino','Croquetas de Quinua','Milanesa de Berenjena','Pastel de Choclo','Rocoto Relleno Vegetal','Chaufa de Quinua','Sopa Minestrone','Crema de Espárragos','Ensalada Waldorf','Ceviche de Palmito','Anticucho de Champiñón','Empanada Integral','Tamal Verde','Juane de Quinua','Yogurt Griego con Granola','Chia Pudding de Maracuyá','Torta de Zanahoria Vegana','Mousse de Lúcuma','Helado de Aguaymanto','Cheesecake de Sauco','Brownie de Camote','Jugo Verde Detox','Chicha Morada Natural','Kombucha de Jengibre',
        ];
        $descs = [
            'Preparado con superalimentos andinos y un toque de alta cocina.',
            'Ingredientes frescos de temporada, marinados con cítricos nativos.',
            'Receta equilibrada, alta en fibra y baja en grasas saturadas.',
            'Fusión de sabores tradicionales con técnica contemporánea.',
            'Opción nutritiva ideal para un almuerzo saludable y ligero.',
        ];
        $tags = ['Vegano','Sin Gluten','Superfood','Alto en Proteína','Keto','Bajo en Calorías', null];
        $rowsProd = [];
        foreach ($platos as $i => $nombre) {
            $rowsProd[] = [
                'categoria_id' => mt_rand(1, 50), 'nombre' => $nombre, 'descripcion' => $descs[array_rand($descs)],
                'precio' => mt_rand(1200, 5800) / 100,
                'imagen' => 'https://loremflickr.com/500/350/food,gourmet?lock=' . ($i + 1),
                'calorias' => mt_rand(150, 680), 'proteina' => mt_rand(4, 32) . 'g', 'carbos' => mt_rand(10, 60) . 'g', 'grasas' => mt_rand(3, 28) . 'g',
                'tag' => $tags[array_rand($tags)], 'disponible' => (mt_rand(1, 10) > 1) ? 1 : 0,
                'stock' => mt_rand(0, 10) < 2 ? mt_rand(0, 8) : mt_rand(10, 60),
                'created_at' => $now, 'updated_at' => $now,
            ];
        }
        DB::table('productos')->insert($rowsProd);
        $precios = DB::table('productos')->pluck('precio', 'id')->all();
        $prodIds = array_keys($precios);
        $clientes = DB::table('users')->where('rol', 'cliente')->pluck('id')->all();

        /* ---------- Pedidos (50) + detalle + pagos ---------- */
        $mozos = ['Juan','Carlos','Ana','Rosa','Pedro','Lucía'];
        $estados = ['pendiente','en_cocina','listo','entregado','entregado','entregado','cancelado'];
        $tipos = ['dine-in','takeaway','delivery'];
        $notas = ['Sin cebolla','Término medio','Extra aderezo','Para llevar','Sin ají','Poca sal', null, null];

        $hoyCount = 12; // primeros pedidos con fecha de HOY para que Dashboard/Caja muestren movimiento
        for ($p = 1; $p <= 50; $p++) {
            $tipo = $tipos[array_rand($tipos)];
            if ($p <= $hoyCount) {
                $estado = 'entregado';
                $fecha = (clone $now)->setTime(mt_rand(8, 20), mt_rand(0, 59), mt_rand(0, 59));
            } else {
                $estado = $estados[array_rand($estados)];
                $fecha = (clone $now)->subDays(mt_rand(1, 60))->subMinutes(mt_rand(0, 1440));
            }
            $idPed = DB::table('pedidos')->insertGetId([
                'user_id' => $clientes[array_rand($clientes)], 'tipo' => $tipo,
                'mesa' => $tipo === 'dine-in' ? str_pad((string)mt_rand(1, 20), 2, '0', STR_PAD_LEFT) : null,
                'mozo' => $tipo === 'dine-in' ? $mozos[array_rand($mozos)] : null,
                'estado' => $estado, 'total' => 0, 'created_at' => $fecha, 'updated_at' => $fecha,
            ]);
            $nItems = mt_rand(1, 4); $total = 0; $usados = [];
            for ($it = 0; $it < $nItems; $it++) {
                $pid = $prodIds[array_rand($prodIds)];
                if (isset($usados[$pid])) continue;
                $usados[$pid] = 1;
                $cant = mt_rand(1, 3); $pu = (float)$precios[$pid]; $total += $pu * $cant;
                DB::table('detalle_pedido')->insert([
                    'pedido_id' => $idPed, 'producto_id' => $pid, 'cantidad' => $cant,
                    'precio_unitario' => $pu, 'notas' => $notas[array_rand($notas)],
                    'created_at' => $fecha, 'updated_at' => $fecha,
                ]);
            }
            DB::table('pedidos')->where('id', $idPed)->update(['total' => round($total, 2)]);

            $metodo = ['tarjeta','yape','efectivo'][mt_rand(0, 2)];
            if ($p <= $hoyCount)              $ePago = 'pagado';   // ventas cobradas hoy
            elseif ($estado === 'cancelado')  $ePago = 'anulado';
            elseif ($estado === 'pendiente')  $ePago = 'pendiente';
            else                              $ePago = (mt_rand(1, 10) > 2) ? 'pagado' : 'pendiente';
            DB::table('pagos')->insert([
                'pedido_id' => $idPed, 'metodo' => $metodo, 'monto' => round($total, 2), 'estado' => $ePago,
                'referencia' => strtoupper($metodo[0]) . '-' . str_pad((string)$idPed, 4, '0', STR_PAD_LEFT) . '-' . mt_rand(1000, 9999),
                'created_at' => $fecha, 'updated_at' => $fecha,
            ]);
        }
    }
}
