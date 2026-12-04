<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Product;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categorias = Categoria::where('categoriaPadre_id', 0)
            ->where('estado', 1)
            ->orderBy('orden', 'asc')
            ->orderBy('categoria', 'asc')
            ->get();
        $subcategoriasPorCategoria = [];

        foreach ($categorias as $categoria) {
            $subcategorias = Categoria::where('categoriaPadre_id', $categoria->id)
                ->where('estado', 1)
                ->orderBy('orden', 'asc')
                ->orderBy('categoria', 'asc')
                ->pluck('categoria');

            $subcategoriasPorCategoria[$categoria->id] = $subcategorias;
        }

        return view('productos-index', compact('categorias', 'subcategoriasPorCategoria'));
    }

    // Muestras las categorias o productos según sea el caso
    public function mostrar($slugCategoria)
    {
//        dd($slugCategoria);
        $subcategoriasPorCategoria = [];
        $categoriaPadre = '';
        $categoriasNivelSuperior = '';
        $categoriasHijas = '';

        $categoriaActual = Categoria::where('slug', $slugCategoria)
            ->where('estado', 1)
            ->firstOrFail();
        // dd($categoriaActual['categoriaPadre_id']);
        // Traigo las categorias para el SIDEBAR
        if ($categoriaActual->categoriaPadre_id !== 0) {

            $categoriaPadre = Categoria::where('id', $categoriaActual->categoriaPadre_id)
                ->where('estado', 1)
                ->firstOrFail();
            // dd($categoriaPadre);
            $categoriasNivelSuperior = Categoria::where('categoriaPadre_id', $categoriaPadre->id)
                ->where('estado', 1)
                ->orderBy('orden', 'asc')
                ->orderBy('categoria', 'asc')
                ->get();
        }

        // Traigo las categorias hijas de la actual para ver si muestro categorias o productos
        $categoriasHijas = Categoria::where('categoriaPadre_id', $categoriaActual->id)
            ->where('estado', 1)
            ->orderBy('orden', 'asc')
            ->orderBy('categoria', 'asc')
            ->get();

        // Si la categoria tiene hijos muestro categorias
        if (count($categoriasHijas) > 0) {

            // dd('Muestro categorias');
            foreach ($categoriasHijas as $categoriaHija) {
                $subcategorias = Categoria::where('categoriaPadre_id', $categoriaHija->id)
                    ->where('estado', 1)
                    ->orderBy('orden', 'asc')
                    ->orderBy('categoria', 'asc')
                    ->pluck('categoria');
                $subcategoriasPorCategoria[$categoriaHija->id] = $subcategorias;
            }

            return view('productos-subcategorias', compact('categoriaPadre', 'categoriaActual', 'categoriasHijas', 'subcategoriasPorCategoria', 'categoriasNivelSuperior'));
        } else {
            // dd('Muestro productos');
            // Muestro productos porque no tiene hijas
            // $productos = $categoriaActual->productos();
            $productos = Product::where('category_id', $categoriaActual->id)
                ->where('status', 1)
                ->orderBy('order', 'asc')
                ->orderBy('title', 'asc')
                ->get();
            // dd($productos);
            return view('productos-productos', compact('categoriaPadre', 'categoriaActual', 'productos', 'categoriasNivelSuperior'));
        }
    }
}

