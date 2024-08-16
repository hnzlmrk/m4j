<?php

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Models\Schedule;

class ScheduleRepository implements RepositoryInterface
{
    protected $model;

    public function __construct(Schedule $model)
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
        $schedule = $this->model->findOrFail($id);
        $schedule->update($attributes);
        return $schedule;
    }

    public function delete($id)
    {
        $journalist = $this->model->findOrFail($id);
        return $journalist->delete();
    }
}
