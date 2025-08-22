<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Connexion - StockMaster</title>
  <link rel="stylesheet" href="../css/conn.css">
  <link rel="stylesheet" href="../css/fonts.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
</head>

<body>
  <div class="login-container">
    <form class="login-form" method="post" action="../controller/conn.php">
      <div class="login-logo">
        <span class="logo">S</span>
        <span class="brand">StockMaster</span>
      </div>
      <h2>Connexion</h2>
      <?php if (isset($_GET['error'])): ?>
        <div class="login-error">Identifiants invalides</div>
      <?php endif; ?>
      <label>
        <span><i class="fa-solid fa-user"></i> Nom d'utilisateur</span>
        <input type="text" name="username" placeholder="Nom d'utilisateur" required>
      </label>
      <label>
        <span><i class="fa-solid fa-lock"></i> Mot de passe</span>
        <input type="password" name="password" placeholder="Mot de passe" required>
      </label>
      <button type="submit"><i class="fa-solid fa-arrow-right-to-bracket"></i> Se connecter</button>
    </form>
    <a href="reset_password.php" class="forgot-link">Mot de passe oublié&nbsp;?</a>
  </div>
  <footer style="margin-top:30px; text-align:center; color:#888; font-size:0.98em;">
    <i class="fa-solid fa-laptop"></i>Développé par Harol KOUMGUE &nbsp;|&nbsp;
    <i class="fa-solid fa-envelope"></i> <a href="mailto:harolkoumgue200@gmail.com" style="color:#888;text-decoration:none;">harolkoumgue200@gmail.com</a> &nbsp;|&nbsp;
    <i class="fa-solid fa-phone"></i> <a href="tel:+237653457668" style="color:#888;text-decoration:none;">+237 653457668</a>
  </footer>
</body>
</html>