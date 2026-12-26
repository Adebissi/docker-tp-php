<?php
// Page d'information : uniquement des données NON sensibles sur l'application.
// Aucune variable d'environnement complète, aucun chemin interne, aucun secret.
$infos = [
    "Application"        => "tp-docker-php",
    "Version"            => getenv("APP_VERSION") ?: "1.0.0",
    "Version PHP"        => PHP_VERSION,
    "Serveur web"        => "Apache (image php:8.2-apache)",
    "Système"            => PHP_OS_FAMILY,
    "Fuseau horaire"     => date_default_timezone_get(),
    "Heure du serveur"   => date("Y-m-d H:i:s"),
    "Extensions PHP"     => count(get_loaded_extensions()) . " chargées",
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Informations - TP Docker PHP</title>
  <style>
    body{font-family:Arial;margin:3rem;line-height:1.5}
    table{border-collapse:collapse} td,th{border:1px solid #ccc;padding:.4rem .8rem;text-align:left}
    th{background:#eef}
  </style>
</head>
<body>
  <h1>Informations sur l'application</h1>
  <table>
    <tr><th>Élément</th><th>Valeur</th></tr>
    <?php foreach ($infos as $cle => $valeur): ?>
      <tr><td><?= htmlspecialchars($cle) ?></td><td><?= htmlspecialchars($valeur) ?></td></tr>
    <?php endforeach; ?>
  </table>
  <h2>Journal des versions</h2>
  <ul>
    <li><strong>1.1.0</strong> – bandeau « Nouveautés » sur l'accueil, journal des versions.</li>
    <li><strong>1.0.0</strong> – accueil, page d'informations, endpoint de santé, healthcheck Docker.</li>
  </ul>
  <p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>
