<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string',
            'producto' => 'required|string',
            'cantidad' => 'required|numeric|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0'
        ]);

        $cliente = $request->cliente;
        $producto = $request->producto;
        $cantidad = $request->cantidad;
        $precio = $request->precio;
        $iva = $request->iva ?? 12;

        $subtotal = $cantidad * $precio;
        $monto_iva = $subtotal * ($iva / 100);
        $total = $subtotal + $monto_iva;

        $resultado = [
            'cliente' => $cliente,
            'producto' => $producto,
            'cantidad' => $cantidad,
            'precio' => $precio,
            'subtotal' => $subtotal,
            'iva' => $iva,
            'monto_iva' => $monto_iva,
            'total' => $total
        ];

        return view('factura', compact('resultado'));
    }
}
