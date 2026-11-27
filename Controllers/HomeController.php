<?php

class HomeController extends Controller
{
    public function index(): void
    {
        $this->views->render($this, 'index', ['title' => 'Inicio']);
    }
}
