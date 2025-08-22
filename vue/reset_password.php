<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Réinitialiser le mot de passe</title>
  <link rel="stylesheet" href="../css/conn.css">
</head>

<body>
  <div class="login-container">
    <form class="login-form" method="post" action="../controller/reset_password.php">
      <h2>Réinitialiser le mot de passe</h2>
      <?php if (isset($_GET['success'])): ?>
        <div class="login-success">Un nouveau mot de passe a été envoyé par email.</div>
      <?php elseif (isset($_GET['error'])): ?>
        <div class="login-error">Utilisateur introuvable.</div>
      <?php endif; ?>
      <?php if (isset($_GET['newpass'])): ?>
        <div class="login-success">
          Nouveau mot de passe temporaire : <b><?= htmlspecialchars($_GET['newpass']) ?></b>
        </div>
      <?php endif; ?>
      <label>
        <span>Nom d'utilisateur ou Email</span>
        <input type="text" name="identifier" placeholder="Nom d'utilisateur ou email" required>
      </label>
      <button type="submit">Réinitialiser</button>
    </form>
  </div>
</body>

</html>