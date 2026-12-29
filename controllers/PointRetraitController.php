
<?php

require_once __DIR__ . '/../models/PointRetraitModel.php';

class PointRetraitController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new PointRetraitModel($db);
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function show($id)
    {
        return $this->model->getById($id);
    }

    public function store($nom, $adresse, $horaires, $latitude = null, $longitude = null)
    {
        return $this->model->add($nom, $adresse, $horaires, $latitude, $longitude);
    }

    public function update($id, $nom, $adresse, $horaires, $latitude = null, $longitude = null)
    {
        return $this->model->update($id, $nom, $adresse, $horaires, $latitude, $longitude);
    }

    public function destroy($id)
    {
        return $this->model->delete($id);
    }
}

