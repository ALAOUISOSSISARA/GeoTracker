<?php

/**
 * Interface DataRepository
 * Définit le contrat standard des opérations d'accès aux données.
 * Toute classe de service doit implémenter ces méthodes.
 */
interface DataRepository {

    /**
     * Insère un nouvel enregistrement en base.
     * @param mixed $obj L'objet à insérer
     */
    public function create($obj);

    /**
     * Met à jour un enregistrement existant.
     * @param mixed $obj L'objet modifié
     */
    public function update($obj);

    /**
     * Supprime un enregistrement.
     * @param mixed $obj L'objet à supprimer
     */
    public function delete($obj);

    /**
     * Récupère un enregistrement par son identifiant.
     * @param int $id L'identifiant recherché
     */
    public function getById($id);

    /**
     * Récupère tous les enregistrements.
     */
    public function getAll();
}
?>