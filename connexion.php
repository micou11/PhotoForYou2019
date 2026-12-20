<?php
include ("include/entete.inc.php");
$erreur = '';
if (isset($_POST['identifier']))
{
  if (!csrf_ok())
  {
    $erreur = "Session expirée, merci de réessayer.";
  }
  else
  {
    $email = is_string($_POST['mail'] ?? null) ? $_POST['mail'] : '';
    $motDePasse = is_string($_POST['motdepasse'] ?? null) ? $_POST['motdepasse'] : '';
    $utilisateur = $manager->getUser($email);
    $authentifie = false;

    if ($utilisateur)
    {
      $hash = (string) $utilisateur->getMdp();
      if (password_verify($motDePasse, $hash))
      {
        $authentifie = true;
      }
      elseif ($hash !== '' && hash_equals($hash, $motDePasse))
      {
        // Migration d'un ancien mot de passe stocké en clair
        $manager->updatePassword($utilisateur->getMail(), password_hash($motDePasse, PASSWORD_DEFAULT));
        $authentifie = true;
      }
    }

    if ($authentifie)
    {
      session_regenerate_id(true);
      $_SESSION['login'] = true;
      $_SESSION['NomUtilisateur'] = $utilisateur->getPrenom();
      header('Location: membres.php');
      exit;
    }
    else
    {
      $erreur = "Adresse e-mail ou mot de passe incorrect.";
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>PhotoForYou : connexion</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Liaison au fichier css de Bootstrap -->
	<link href="Bootstrap/css/bootstrap.css" rel="stylesheet">
</head>
<body>
	<div class="container">
    <div class="jumbotron">
      <h1 class="display-4">Connexion</h1>
      <p class="lead">Merci de vous identifier</p>
    </div>
    <?php if ($erreur !== ''): ?>
      <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <form method="post" id="formId"  novalidate>
      <?php echo csrf_field(); ?>
      <div class="form-group row">
        <div class="col-md-4 mb-3">
          <label for="email">Adresse électronique : </label>
          <input type="email" class="form-control" name="mail" id="email" placeholder="E-mail" required>
          <div class="invalid-feedback">
            Le champ email est obligatoire
          </div>
        </div>
      </div>
      <div class="form-group row">
        <div class="col-md-4 mb-3">
          <label for="motDePasse1">Mot de passe :</label>
          <input type="password" class="form-control" name="motdepasse" required>
        </div>
        <div class="invalid-feedback">
            Vous devez fournir un mot de passe.
        </div>
      </div>
      <input type="submit" value="Valider" class="btn btn-primary" name="identifier" />
    </form>
  </div>
  <script>
  (function() {
    "use strict"
    window.addEventListener("load", function() {
      var form = document.getElementById("formId")
      form.addEventListener("submit", function(event) {
        if (form.checkValidity() == false) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add("was-validated")
      }, false)
    }, false)
  }())
  </script>

  <?php
    include ("include/piedDePage.inc.php");
  ?>
</body>
</html>