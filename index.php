<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
$hostname = gethostname();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>TP Docker PHP</title>
  <style>body{font-family:Arial;margin:3rem;line-height:1.5} code{background:#eee;padding:.2rem}</style>
</head>
<body>
  <h1>Mon application PHP conteneurisée avec Apache</h1>
  <p style="background:#e6f4ea;border-left:4px solid #2e7d32;padding:.6rem 1rem">
    <strong>Nouveautés de la version 1.1.0 :</strong> nouveau bandeau d'accueil et journal des versions dans la page d'informations.
  </p>
  <p>Version applicative : <strong><?= htmlspecialchars($version) ?></strong></p>
  <p>Conteneur : <code><?= htmlspecialchars($hostname) ?></code></p>
  <p>Date du serveur : <?= date("Y-m-d H:i:s") ?></p>
  <p>Version PHP : <?= phpversion() ?></p>
  <p><a href="info.php">Informations sur l'application</a> · <a href="health.php">État de santé</a></p>
</body>
</html>
