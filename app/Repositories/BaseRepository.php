<?php

namespace App\Repositories;

use App\Interfaces\Repository\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Repository de base abstrait qui implémente les opérations CRUD communes
 */
abstract class BaseRepository implements BaseRepositoryInterface
{
    /**
     * Le modèle Eloquent associé au repository
     * 
     * @var Model
     */
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function findAll(): Collection
    {
        return $this->model->all();
    }

    public function findById(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ?Model
    {
        $record = $this->findById($id);

        if($record)
        {
            $record->update($data);
            return $record->fresh();
        }

        return null;
    }

    public function delete(int $id): bool
    {
        $record = $this->findById($id);

        return $record ? $record->delete() : false;
    }

}