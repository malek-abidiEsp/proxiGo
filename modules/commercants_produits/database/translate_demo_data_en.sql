
-- ProxiGo : traduit en anglais les données de démonstration déjà présentes dans une base existante.
-- À exécuter une seule fois (phpMyAdmin > base proxigo > onglet SQL). Sans effet sur les lignes déjà traduites.

UPDATE `categorie` SET `nom`='Grocery',       `description`='Groceries and condiments'         WHERE `nom`='Épicerie';
UPDATE `categorie` SET `nom`='Bakery',        `description`='Bread and viennoiserie'           WHERE `nom`='Boulangerie';
UPDATE `categorie` SET `nom`='Pastry',        `description`='Cakes and pastries'               WHERE `nom`='Pâtisserie';
UPDATE `categorie` SET `nom`='Dried fruits',  `description`='Dates, almonds and dried fruits'  WHERE `nom`='Fruits secs';
UPDATE `categorie` SET `nom`='Health & Care', `description`='Care and wellness'                WHERE `nom`='Parapharmacie';
UPDATE `categorie` SET `nom`='Drinks',        `description`='Cold and hot drinks'              WHERE `nom`='Boissons';

UPDATE `commercant` SET `nom_boutique`='El Baraka Grocery',   `description`='Neighborhood grocery: fresh local products.'  WHERE `nom_boutique`='Épicerie El Baraka';
UPDATE `commercant` SET `nom_boutique`='El Baraka Grocery 2'  WHERE `nom_boutique`='Épicerie El Baraka 2';
UPDATE `commercant` SET `nom_boutique`='Dar Khobz Bakery',    `description`='Bread, viennoiserie and traditional pastries.' WHERE `nom_boutique`='Boulangerie Dar Khobz';
UPDATE `commercant` SET `nom_boutique`='Ibn Sina Pharmacy',   `description`='Parapharmacy and care products.'              WHERE `nom_boutique`='Pharmacie Ibn Sina';
UPDATE `commercant` SET `nom_boutique`='El Wafa Butcher',     `description`='Fresh meat every day.'                        WHERE `nom_boutique`='Boucherie El Wafa';
UPDATE `commercant` SET `nom_boutique`='Ennour Supermarket',  `description`='Neighborhood supermarket, open 7 days a week.' WHERE `nom_boutique`='Supermarché Ennour';

UPDATE `produit` SET `nom`='Olive oil 1L',             `description`='Extra virgin olive oil from Sfax.'          WHERE `nom` LIKE 'Huile d%olive%';
UPDATE `produit` SET `nom`='Artisanal harissa 380g',   `description`='Traditional spicy harissa.'                 WHERE `nom` LIKE 'Harissa artisanale%';
UPDATE `produit` SET `nom`='Deglet Nour dates 500g',   `description`='Dates from Tozeur, premium quality.'        WHERE `nom` LIKE 'Dattes Deglet Nour%';
UPDATE `produit` SET `nom`='Traditional baguette',     `description`='Crispy baguette, baked in the morning.'     WHERE `nom` LIKE 'Baguette tradition%';
UPDATE `produit` SET `nom`='Baklawa (box of 12)',      `description`='Assortment of almond baklawa.'              WHERE `nom` LIKE 'Baklawa (bo%';
UPDATE `produit` SET `nom`='Butter croissant',         `description`='Pure butter croissant, baked every morning.' WHERE `nom` LIKE 'Croissant au beurre%';
UPDATE `produit` SET `nom`='Moisturizing cream 50ml',  `description`='Cream for sensitive skin.'                  WHERE `nom` LIKE 'Cr%me hydratante%';
UPDATE `produit` SET `nom`='Whole wheat bread'         WHERE `nom`='pain complet';
