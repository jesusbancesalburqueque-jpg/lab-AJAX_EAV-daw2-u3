<?php

class Controller
{
    protected Views $views;
    protected ?Model $model = null;

    public function __construct()
    {
        $this->views = new Views();
        $this->loadModel();
    }

    protected function loadModel(): void
    {
        $modelName = str_replace('Controller', 'Model', static::class);
        if (class_exists($modelName)) {
            $this->model = new $modelName();
        }
    }
}
