-- ProxiGo : dates de promotion (promo_debut / promo_fin)
-- Facultatif : le module ajoute ces colonnes tout seul au premier accès (Installer.php).
ALTER TABLE `produit` ADD COLUMN `promo_debut` date DEFAULT NULL AFTER `prix_promo`;
ALTER TABLE `produit` ADD COLUMN `promo_fin` date DEFAULT NULL AFTER `promo_debut`;
