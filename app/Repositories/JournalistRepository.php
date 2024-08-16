<?php

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Models\Journalist;

class JournalistRepository implements RepositoryInterface
{
    protected $model;

    public function __construct(Journalist $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function getById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $attributes)
    {
        return $this->model->create($attributes);
    }

    public function update($id, array $attributes)
    {
        $journalist = $this->model->findOrFail($id);
        $journalist->update($attributes);
        return $journalist;
    }

    public function delete($id)
    {
        $journalist = $this->model->findOrFail($id);
        return $journalist->delete();
    }
}
