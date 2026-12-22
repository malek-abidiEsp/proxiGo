
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="/ecommerce/public/css/automark-theme.css">
    <link rel="stylesheet" href="/ecommerce/public/css/automark.css">
    <link rel="stylesheet" href="/ecommerce/public/css/proxigo-responsive.css">

    <title>Back Office</title>

    <style>
        .error {
            color: #c0392b;
            font-size: 13px;
            display: block;
            min-height: 16px;
        }

        body {
            color: #008F68 !important;
        }

        table td,
        table th,
        input,
        select,
        textarea {
            color: #008F68 !important;
            -webkit-text-fill-color: #008F68 !important;
        }

        input::placeholder,
        textarea::placeholder {
            color: #008F68 !important;
            opacity: 0.8;
        }
        .admin-nav {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 9px 4%;
    background: #0B0C17;
    border-bottom: 1px solid #202128;
    margin-bottom: 10px;
}

.admin-nav a {
    color: #008F68 !important;
    -webkit-text-fill-color: #008F68 !important;
    text-decoration: none;
    font-size: 20px;
    font-weight: 700;
    padding: 9px 20px;
    border: 1px solid #008F68;
    border-radius: 8px;
}

.admin-nav a:hover {
    background: #008F68;
    color: #03010E !important;
    -webkit-text-fill-color: #03010E !important;
}

        /* Back Office action buttons */
.btn,
button,
input[type="submit"],
input[type="button"],
input[type="reset"] {
    font-size: 17px !important;
    font-weight: 700 !important;
    padding: 12px 22px !important;
    color: #008F68 !important;
}

/* Links styled as buttons */
a.btn {
    display: inline-block;
    text-decoration: none;
}
    </style>
</head>

<body>

<nav class="admin-nav">
    <a href="modules/commercants_produits/index.php?area=back&c=produit">Produits</a>
    <a href="modules/commercants_produits/index.php?area=back&c=commercant">Commerçants</a>
</nav>

<div class="container wide">
