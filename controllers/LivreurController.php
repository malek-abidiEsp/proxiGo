
<?php

require_once __DIR__ . '/../models/LivreurModel.php';

class LivreurController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new LivreurModel($db);
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function show($id)
    {
        return $this->model->getById($id);
    }

    public function add($user_id, $nom, $telephone, $zone, $vehicule)
    {
        return $this->model->add(
            $user_id,
            $nom,
            $telephone,
            $zone,
            $vehicule
        );
    }

    public function update($id, $nom, $telephone, $zone, $vehicule)
    {
        return $this->model->update(
            $id,
            $nom,
            $telephone,
            $zone,
            $vehicule
        );
    }

    public function updateDisponibilite($id, $disponibilite)
    {
        return $this->model->updateDisponibilite($id, $disponibilite);
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }
}
