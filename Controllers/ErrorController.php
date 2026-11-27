<?php

class ErrorController extends Controller
{
    public function index(): void
    {
        $this->views->render($this, 'error404', ['title' => 'Página no encontrada']);
    }
}
