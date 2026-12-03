<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="page-heading">
    <h2>Liste des boutiques</h2>
    <a class="btn btn-add" href="index.php?controller=boutique&action=create">
        + Ajouter une boutique
    </a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Adresse</th>
        <th>Téléphone</th>
        <th>Horaires</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($boutiques as $b): ?>
    <tr>
        <td><?= $b['id'] ?></td>
        <td><?= htmlspecialchars($b['nom']) ?></td>
        <td><?= htmlspecialchars($b['adresse']) ?></td>
        <td><?= htmlspecialchars($b['telephone']) ?></td>
        <td><?= htmlspecialchars($b['horaires'] ?? '') ?></td>
        <td>
            <a class="btn btn-edit" href="index.php?controller=boutique&action=edit&id=<?= $b['id'] ?>">Modifier</a>
            <a class="btn btn-del" href="index.php?controller=boutique&action=delete&id=<?= $b['id'] ?>"
               onclick="return confirm('Supprimer cette boutique et tous ses produits ?');">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>