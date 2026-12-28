<?php
namespace App\Controllers\Back;

use App\Core\Controller;
use App\Core\Validator;
use App\Models\Commercant;
use App\Models\Produit;

class CommercantController extends Controller
{
    private Commercant $model;

    public function __construct()
    {
        $this->requireAdmin();
        $this->model = new Commercant();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $s = $_GET['statut'] ?? '';
        $sort = clean_sort((string)($_GET['sort'] ?? ''), ['nom', 'ville', 'statut', 'produits', 'date'], 'date');
        $dir = isset($_GET['sort']) ? clean_dir((string)($_GET['dir'] ?? 'asc')) : 'desc';
        $this->render('back/commercants/index', [
            'commercants' => $this->model->all($q, $s, $sort, $dir),
            'sort' => $sort, 'dir' => $dir,
            'stats' => $this->model->stats(),
            'pstats' => (new Produit())->stats(),
            'q' => $q, 'statut' => $s, 'active' => 'commercants',
        ], 'back');
    }

    /** Détail commerçant + ses produits (jointure) */
    public function show(): void
    {
        $c = $this->model->find((int)($_GET['id'] ?? 0));
        if (!$c) { $this->notFound(); }
        $this->render('back/commercants/show', [
            'c' => $c,
            'produits' => (new Produit())->all('', (int)$c['id']),
            'active' => 'commercants',
        ], 'back');
    }

    public function create(): void
    {
        $data = ['statut' => 'en_attente']; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = $this->input();
            $errors = $this->validate($data);
            if (!$errors) {
                $id = $this->model->create($data);
                $this->flash('success', 'Merchant added successfully.');
                $this->redirect(self::url('back', 'commercant', 'show', ['id' => $id]));
            }
        }
        $this->form($data, $errors, null);
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $c = $this->model->find($id);
        if (!$c) { $this->notFound(); }
        $data = $c; $errors = [];
        if ($this->isPost()) {
            $this->checkCsrf();
            $data = $this->input();
            $errors = $this->validate($data, $id);
            if (!$errors) {
                $this->model->update($id, $data);
                $msg = 'Merchant updated successfully.';
                if ($c['statut'] === 'valide' && $data['statut'] !== 'valide' && $this->model->countProduits($id) > 0)
                    $msg .= ' Their products have been deactivated automatically.';
                $this->flash('success', $msg);
                $this->redirect(self::url('back', 'commercant'));
            }
        }
        $this->form($data, $errors, $id);
    }

    /** Changement rapide de statut (valider / suspendre) */
    public function statut(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? '';
        if ($this->model->find($id) && isset(Commercant::STATUTS[$statut])) {
            $this->model->setStatut($id, $statut);
            $this->flash('success', 'Status updated.' . ($statut !== 'valide' ? ' The merchant\'s products are deactivated.' : ''));
        }
        $this->redirect(self::url('back', 'commercant'));
    }

    /** Règle métier : suppression impossible s'il reste des produits */
    public function delete(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if (!$this->model->find($id)) { $this->notFound(); }
        $n = $this->model->countProduits($id);
        if ($n > 0) {
            $this->flash('error', "Deletion impossible: this merchant still has $n product(s). Delete them first or suspend the merchant.");
        } else {
            $this->model->delete($id);
            $this->flash('success', 'Merchant deleted.');
        }
        $this->redirect(self::url('back', 'commercant'));
    }

    // ---------------------------------------------------------------

    private function form(array $data, array $errors, ?int $id): void
    {
        $this->render('back/commercants/form', [
            'data' => $data, 'errors' => $errors, 'id' => $id, 'active' => 'commercants',
        ], 'back');
    }

    private function input(): array
    {
        $f = ['nom_boutique', 'email', 'telephone', 'ville', 'adresse', 'description', 'statut'];
        $d = [];
        foreach ($f as $k) $d[$k] = trim((string)($_POST[$k] ?? ''));
        return $d;
    }

    private function validate(array $d, ?int $id = null): array
    {
        $v = (new Validator())
            ->required('nom_boutique', $d['nom_boutique'], 'Shop name')
            ->length('nom_boutique', $d['nom_boutique'], 'Shop name', 3, 100)
            ->required('email', $d['email'], 'Email')
            ->email('email', $d['email'], 'Email')
            ->required('telephone', $d['telephone'], 'Phone')
            ->regex('telephone', $d['telephone'], '/^[2459]\d{7}$/', 'The phone number must have 8 digits and start with 2, 4, 5 or 9.')
            ->required('ville', $d['ville'], 'City')
            ->length('ville', $d['ville'], 'City', 2, 80)
            ->required('adresse', $d['adresse'], 'Address')
            ->length('adresse', $d['adresse'], 'Address', 5, 255)
            ->in('statut', $d['statut'], array_keys(Commercant::STATUTS), 'Status');
        if (mb_strlen($d['description']) > 1000) $v->add('description', 'The description must not exceed 1000 characters.');
        if (!isset($v->errors()['nom_boutique']) && $this->model->exists('nom_boutique', $d['nom_boutique'], $id)) {
            $v->add('nom_boutique', 'This shop name already exists.');
        }
        if (!isset($v->errors()['email']) && $this->model->exists('email', $d['email'], $id)) $v->add('email', 'This email is already used by another merchant.');
        return $v->errors();
    }

    private function notFound(): void
    {
        http_response_code(404);
        exit('Merchant not found.');
    }
}
