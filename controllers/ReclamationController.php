<?php
require_once __DIR__ . '/../models/Reclamation.php';
require_once __DIR__ . '/../models/Reponse.php';

class ReclamationController {
    private Reclamation $model;
    private Reponse $reponseModel;

    public function __construct() {
        $this->model = new Reclamation();
        $this->reponseModel = new Reponse();
    }

    // ---------- Validation côté serveur ----------
    private function validate(array $data): array {
        $errors = [];
        $sujet = trim($data['sujet'] ?? '');
        $desc  = trim($data['description'] ?? '');
        $type  = trim($data['type'] ?? '');

        if (mb_strlen($sujet) < 5)  $errors['sujet'] = "Le sujet doit contenir au moins 5 caractères.";
        if (mb_strlen($desc) < 20)  $errors['description'] = "La description doit contenir au moins 20 caractères.";
        if (!in_array($type, ['service', 'produit', 'livraison', 'autre'], true))
            $errors['type'] = "Type invalide.";

        // Règle métier : mots interdits
        foreach (['idiot', 'stupide', 'nul'] as $mot) {
            if (stripos($desc, $mot) !== false) {
                $errors['description'] = "Votre description contient un mot interdit.";
                break;
            }
        }
        return $errors;
    }

    // ---------- Front Office ----------
    public function add(int $idUser, array $data): array {
        $errors = $this->validate($data);
        if ($errors) return ['ok' => false, 'errors' => $errors];

        $this->model->create($idUser, trim($data['sujet']), trim($data['description']), $data['type']);
        return ['ok' => true];
    }

    public function edit(int $id, array $data): array {
        $rec = $this->model->findById($id);

        // Règle métier : modifiable seulement si "en attente"
        if (!$rec || $rec['statut'] !== 'en attente')
            return ['ok' => false, 'errors' => ['statut' => "Cette réclamation ne peut plus être modifiée."]];

        $errors = $this->validate($data);
        if ($errors) return ['ok' => false, 'errors' => $errors];

        $this->model->update($id, trim($data['sujet']), trim($data['description']), $data['type']);
        return ['ok' => true];
    }

    public function remove(int $id): array {
        $rec = $this->model->findById($id);
        if (!$rec || $rec['statut'] === 'traitee')
            return ['ok' => false, 'errors' => ['statut' => "Suppression impossible : réclamation déjà traitée."]];

        $this->model->delete($id);
        return ['ok' => true];
    }

    public function myList(int $idUser): array {
        return $this->model->findByUser($idUser);
    }
    
    public function getById(int $id): ?array {
        return $this->model->findById($id);
    }

    public function getReponses(int $idReclamation): array {
        return $this->reponseModel->findByReclamation($idReclamation);
    }

    // ---------- Back Office ----------
    public function listAll(): array {
        return $this->model->findAllWithReponse(); // jointure
    }

    public function answer(int $idReclamation, string $message): array {
        $message = trim($message);
        if ($message === '')
            return ['ok' => false, 'errors' => ['message' => "La réponse ne peut pas être vide."]];

        $rec = $this->model->findById($idReclamation);
        // Règle métier : pas de réponse sur une réclamation déjà traitée
        if (!$rec || $rec['statut'] === 'traitee')
            return ['ok' => false, 'errors' => ['statut' => "Réclamation déjà traitée."]];

        $this->reponseModel->create($idReclamation, $message);
        $this->model->updateStatut($idReclamation, 'en cours');
        return ['ok' => true];
    }

    public function close(int $id): void {
        $this->model->updateStatut($id, 'traitee');
    }
}