<?php

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Models\Post;

class PostRepository implements RepositoryInterface
{
    protected $model;

    public function __construct(Post $model)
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
        $post = $this->model->findOrFail($id);
        $post->update($attributes);
        return $post;
    }

    public function delete($id)
    {
        $journalist = $this->model->findOrFail($id);
        return $journalist->delete();
    }
}
