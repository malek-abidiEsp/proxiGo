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
    public function listAll(string $sort = 'date_creation', string $dir = 'DESC'): array {
        return $this->model->findAllWithReponse($sort, $dir);
    }

    public function answer(int $idReclamation, string $message): array {
        if (mb_strlen($message) < 3)
            return ['ok' => false, 'errors' => ['message' => "La réponse doit contenir au moins 3 caractères."]];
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
        // ---------- CRUD réponse (Back Office) ----------
        public function editReponse(int $idReponse, string $message): array {
            $message = trim($message);
            if (mb_strlen($message) < 3)
                return ['ok' => false, 'errors' => ['message' => "La réponse doit contenir au moins 3 caractères."]];
    
            $rep = $this->reponseModel->findById($idReponse);
            if (!$rep)
                return ['ok' => false, 'errors' => ['message' => "Réponse introuvable."]];
    
            $rec = $this->model->findById((int) $rep['id_reclamation']);
            // Règle métier : réponse non modifiable si la réclamation est traitée
            if (!$rec || $rec['statut'] === 'traitee')
                return ['ok' => false, 'errors' => ['statut' => "Réclamation déjà traitée."]];
    
            $this->reponseModel->update($idReponse, $message);
            return ['ok' => true];
        }
    
        public function removeReponse(int $idReponse): array {
            $rep = $this->reponseModel->findById($idReponse);
            if (!$rep)
                return ['ok' => false, 'errors' => ['message' => "Réponse introuvable."]];
    
            $idRec = (int) $rep['id_reclamation'];
            $rec = $this->model->findById($idRec);
            if (!$rec || $rec['statut'] === 'traitee')
                return ['ok' => false, 'errors' => ['statut' => "Réclamation déjà traitée."]];
    
            $this->reponseModel->delete($idReponse);
    
            // Règle métier : plus aucune réponse => la réclamation redevient "en attente"
            if (count($this->reponseModel->findByReclamation($idRec)) === 0) {
                $this->model->updateStatut($idRec, 'en attente');
            }
            return ['ok' => true];
        }
}