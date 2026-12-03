
<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="section">
    <div class="section-container">

        <h2>Liste des produits</h2>

        <div class="actions">
            <a class="btn btn-primary" href="index.php?controller=produit&action=create">
                + Ajouter un produit
            </a>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Catégorie</th>
                        <th>Boutique</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($produits as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nom']) ?></td>
                        <td><?= $p['prix'] ?> DT</td>
                        <td><?= $p['stock'] ?></td>
                        <td><?= htmlspecialchars($p['categorie'] ?? '') ?></td>
                        <td><?= htmlspecialchars($p['boutique_nom']) ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-edit" href="index.php?controller=produit&action=edit&id=<?= $p['id'] ?>">
                                    Modifier
                                </a>

                                <a class="btn btn-del" href="index.php?controller=produit&action=delete&id=<?= $p['id'] ?>"
                                   onclick="return confirm('Supprimer ce produit ?');">
                                    Supprimer
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
```