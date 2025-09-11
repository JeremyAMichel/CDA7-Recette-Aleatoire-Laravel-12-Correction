<?php

namespace App\Interfaces\Repository;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Interface de base pour tous les repositories
 * Définit les opérations CRUD (Create Read Update Delete) communes
 */
interface BaseRepositoryInterface
{
    /**
     * Obtenir tous les enregistrements
     * 
     * @return Collection
     */
    public function findAll(): Collection;

    /**
     * Trouver un enregistrement par son ID
     * 
     * @param int $id
     * @return Model|null
     */
    public function findById(int $id): ?Model;

    /**
     * Créer un nouvel enregistrement
     * 
     * @param array $data
     * @return Model
     */
    public function create(array $data): Model;

    /**
     * Mettre à jour un enregistrement
     * 
     * @param int $id
     * @param array $data
     * @return Model|null
     */
    public function update(int $id, array $data): ?Model;

    /**
     * Supprimer un enregistrement
     * 
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;

}