<?php
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  function csrf_ok() {
    return isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
      && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
  }
  function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="'
      . htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') . '">';
  }
  function chargerClasse($classname)
  {
    require 'classes/'.$classname.'.class.php';
  }
  spl_autoload_register('chargerClasse');

  $dbHost = getenv('PHOTOFORYOU_DB_HOST') ?: '127.0.0.1:8889';
  $dbName = getenv('PHOTOFORYOU_DB_NAME') ?: 'photoforyou2';
  $dbUser = getenv('PHOTOFORYOU_DB_USER') ?: '';
  $dbPass = getenv('PHOTOFORYOU_DB_PASS') ?: '';
  $db = new PDO('mysql:host='.$dbHost.';dbname='.$dbName, $dbUser, $dbPass);
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
  $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
  $manager = new UserManager($db);

  if (isset($_POST['deconnexion']) && csrf_ok())
  {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
  }
?>
<!-- L'élément HTML <header> représente un groupe de contenu introductif aidant à la navigation. -->
    <header>
		<!-- nav est un élément HTML servant à la navigation -->
    	<nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        	
        	<a class="navbar-brand" href="index.php">PhotoForYou</a>
        	<!-- Pour passer en mode hamburger si on est sur un petit écran -->

        	<button class="navbar-toggler" type="button" data-toggle="collapse" 
        		data-target="#navbarCollapse" aria-controls="navbarCollapse" 
        		aria-expanded="false" aria-label="Toggle navigation">
				    <span class="navbar-toggler-icon"></span>
        	</button>

        	<div class="collapse navbar-collapse" id="navbarCollapse">
          		<ul class="navbar-nav mr-auto">
            	 <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="index.html">Photos</a>
  						    <div class="dropdown-menu">
  							   <a class="dropdown-item" href="#">Acheter</a>
  							   <a class="dropdown-item" href="#">Vendre</a>
  							   <a class="dropdown-item" href="#">Les plus populaires</a>
  							   <a class="dropdown-item" href="#">Les nouveautés</a>
  						    </div>
					     </li>
            	 <li class="nav-item">
              			<a class="nav-link" href="#">Tarifs</a>
            	 </li>
          		</ul>

				      <!-- formulaire de recherche -->
          		<form method="POST" class="form-inline mt-md-0">
          		  		<?php echo csrf_field(); ?>
          		  		<input class="form-control mr-sm-2" type="text" placeholder="Votre recherche" aria-label="rechercher">
            		<button class="btn btn-outline-success my-2 my-sm-0" type="submit">Rechercher</button>
              <?php
              if (!isset($_SESSION['login']) )
              {
                echo '
                <ul class="navbar-nav mr-right">
                  <li class="nav-item">
                    <a class="nav-link btn btn-outline-dark" href="inscription.php">S\'inscrire</a></li>
                  <li class="nav-item">
                    <a class="nav-link btn btn-outline-dark"  type="submit"  href="connexion.php">S\'identifier</a>
                  </li>
                </ul>';
              }
              else
              {
                 echo '
                <ul class="navbar-nav mr-right">
                  <li class="nav-item">
                    <input type="submit" value="Deconnexion" class="btn btn-primary" name="deconnexion" />
                  </li>
                </ul>';
              }
              ?>
              </form>
        	</div>
    	</nav>
    </header>