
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

    public function store($nom, $adresse, $horaires)
    {
        return $this->model->add($nom, $adresse, $horaires);
    }

    public function update($id, $nom, $adresse, $horaires)
    {
        return $this->model->update($id, $nom, $adresse, $horaires);
    }

    public function destroy($id)
    {
        return $this->model->delete($id);
    }
}
