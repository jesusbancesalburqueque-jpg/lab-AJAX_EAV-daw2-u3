<?php

class ProductosController extends Controller
{
    public function index(): void
    {
        $categorias = (new CategoriaModel())->all();

        $this->views->render($this, 'index', [
            'title' => 'Catálogo de productos',
            'categorias' => $categorias,
        ]);
    }

    // En el laboratorio implementarás apiGetFiltros() y la búsqueda JSON aquí.
    // La consulta de datos debe ir en los modelos, no en la vista.
}
