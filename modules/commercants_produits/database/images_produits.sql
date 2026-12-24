-- Associe une image à chaque produit de démonstration (fichiers dans assets/uploads/produits/)
UPDATE `produit` SET `image` = 'huile-olive.svg' WHERE `nom` LIKE 'Olive oil%';
UPDATE `produit` SET `image` = 'harissa.svg'    WHERE `nom` LIKE '%harissa%';
UPDATE `produit` SET `image` = 'dattes.svg'     WHERE `nom` LIKE '%dates%';
UPDATE `produit` SET `image` = 'baguette.svg'   WHERE `nom` LIKE '%baguette%';
UPDATE `produit` SET `image` = 'baklawa.svg'    WHERE `nom` LIKE 'Baklawa%';
UPDATE `produit` SET `image` = 'croissant.svg'  WHERE `nom` LIKE '%croissant%';
UPDATE `produit` SET `image` = 'creme.svg'      WHERE `nom` LIKE '%cream%';
