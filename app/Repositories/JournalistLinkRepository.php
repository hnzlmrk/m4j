<?php

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Models\JournalistLink;

class JournalistLinkRepository implements RepositoryInterface
{
    protected $model;

    public function __construct(JournalistLink $model)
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
        $journalistLink = $this->model->findOrFail($id);
        $journalistLink->update($attributes);
        return $journalistLink;
    }

    public function delete($id)
    {
        $journalist = $this->model->findOrFail($id);
        return $journalist->delete();
    }
}
