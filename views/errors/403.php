
<?php
http_response_code(403);
$pageTitle = 'Access Denied | ProxiGo';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #03010e;
            color: #dad4de;
            font-family: Arial, sans-serif;
        }

        .error-card {
            width: 100%;
            max-width: 520px;
            padding: 45px 35px;
            text-align: center;
            background: #0b0c17;
            border: 1px solid rgba(147, 122, 255, .25);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .4);
        }

        .error-code {
            color: #937aff;
            font-size: 76px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        h1 {
            color: #40e0d0;
            font-size: 26px;
            margin-bottom: 16px;
        }

        p {
            color: #aaa4b5;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        a {
            display: inline-block;
            padding: 13px 25px;
            color: #03010e;
            background: #40e0d0;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            transition: .2s;
        }

        a:hover {
            background: #937aff;
            color: white;
        }

        .brand {
            color: #40e0d0;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 28px;
        }
    </style>
</head>
<body>
    <main class="error-card">
        <div class="brand">ProxiGo</div>
        <div class="error-code">403</div>
        <h1>Access Denied</h1>
        <p>
            Sorry, you don't have permission to access this page.
            Please contact an administrator if you believe this is a mistake.
        </p>
        <a href="index.php?action=dashboard">Back to Home</a>
    </main>
</body>
</html>
