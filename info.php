<?php
$appName = "Docker TP PHP/Apache";
$appVersion = getenv("APP_VERSION") ?: "1.0.0";
$phpVersion = PHP_VERSION;
$serverSoftware = $_SERVER["SERVER_SOFTWARE"] ?? "Apache";
$environment = "Docker";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations - <?= htmlspecialchars($appName) ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #2563eb;
            text-align: center;
        }

        p {
            line-height: 1.6;
        }

        .info {
            margin-top: 25px;
        }

        .info p {
            padding: 12px;
            background: #f8fafc;
            border-left: 4px solid #2563eb;
            border-radius: 4px;
        }

        .label {
            font-weight: bold;
        }

        .version {
            color: #15803d;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Informations sur l'application</h1>

    <p>
        Bienvenue sur la page d'information de notre application
        PHP/Apache conteneurisée avec Docker.
    </p>

    <div class="info">

        <p>
            <span class="label">Nom de l'application :</span>
            <?= htmlspecialchars($appName) ?>
        </p>

        <p>
            <span class="label">Version :</span>
            <span class="version">
                <?= htmlspecialchars($appVersion) ?>
            </span>
        </p>

        <p>
            <span class="label">Langage :</span>
            PHP
        </p>

        <p>
            <span class="label">Version PHP :</span>
            <?= htmlspecialchars($phpVersion) ?>
        </p>

        <p>
            <span class="label">Serveur web :</span>
            <?= htmlspecialchars($serverSoftware) ?>
        </p>

        <p>
            <span class="label">Environnement :</span>
            <?= htmlspecialchars($environment) ?>
        </p>

    </div>

    <a href="index.php">← Retour à l'accueil</a>

</div>

</body>
</html>