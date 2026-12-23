-- Associe une image à chaque produit de démonstration (fichiers dans assets/uploads/produits/)
UPDATE `produit` SET `image` = 'huile-olive.svg' WHERE `nom` LIKE 'Huile d%olive%';
UPDATE `produit` SET `image` = 'harissa.svg'    WHERE `nom` LIKE 'Harissa%';
UPDATE `produit` SET `image` = 'dattes.svg'     WHERE `nom` LIKE 'Dattes%';
UPDATE `produit` SET `image` = 'baguette.svg'   WHERE `nom` LIKE 'Baguette%';
UPDATE `produit` SET `image` = 'baklawa.svg'    WHERE `nom` LIKE 'Baklawa%';
UPDATE `produit` SET `image` = 'croissant.svg'  WHERE `nom` LIKE 'Croissant%';
UPDATE `produit` SET `image` = 'creme.svg'      WHERE `nom` LIKE 'Crème hydratante%';
