<?php
session_start();
require_once __DIR__ . '/../auth_contract.php';
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['nom'] ?? '';
    $password = $_POST['pass'] ?? '';
    if (is_string($username) && is_string($password)) {
        try {
            $db=internshipDatabase();
            $role=verifyInternshipAccount($db,$username,$password,['administrateur']);
            $db->close();
            if ($role !== null) {
                $_SESSION=[];
                session_regenerate_id(true);
                $_SESSION['admin']=$role;
                header('Location: index.php');
                exit;
            }
        } catch (RuntimeException $e) {
            $loginError='Local demo database unavailable.';
        }
    }
    if ($loginError==='') $loginError='Invalid credentials or role.';
}
if (($_GET['var'] ?? '') === 'deconnecter') {
    $_SESSION=[];
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Creative - Bootstrap 3 Responsive Admin Template">
  <meta name="author" content="GeeksLabs">
  <meta name="keyword" content="Creative, Dashboard, Admin, Template, Theme, Bootstrap, Responsive, Retina, Minimal">
  <link rel="shortcut icon" href="img/favicon.png">

  <title>Administration</title>

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- bootstrap theme -->
  <link href="css/bootstrap-theme.css" rel="stylesheet">
  <!--external css-->
  <!-- font icon -->
  <link href="css/elegant-icons-style.css" rel="stylesheet" />
  <link href="css/font-awesome.css" rel="stylesheet" />
  <!-- Custom styles -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/style-responsive.css" rel="stylesheet" />

  <!-- HTML5 shim and Respond.js IE8 support of HTML5 -->
  <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->

    <!-- =======================================================
      Theme Name: NiceAdmin
      Theme URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
      Author: BootstrapMade
      Author URL: https://bootstrapmade.com
    ======================================================= -->
</head>
<?php if ($loginError !== ''): ?><p role="alert"><?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>



<a name="deconnecter"></a>
<body class="login-img3-body">

  <div class="container">

    <form class="login-form" action="<?php echo $_SERVER['SCRIPT_NAME']; ?>" method="POST">
      <div class="login-wrap">
        <p class="login-img"><i class="icon_lock_alt"></i></p>
        <div class="input-group">
          <span class="input-group-addon"><i class="icon_profile"></i></span>
          <input type="text" class="form-control" placeholder="Nom d`Utilisateur" name="nom" autofocus>
        </div>
        <div class="input-group">
          <span class="input-group-addon"><i class="icon_key_alt"></i></span>
          <input type="password" class="form-control" placeholder="Mot de Pass" name="pass">
        </div>
        <label class="checkbox">
                <span class="pull-right"> <a href="#"> Mot de Pass Oublier?</a></span>
            </label>
        <button class="btn btn-primary btn-lg btn-block" type="submit">Connecter</button>
      </div>
    </form>
    <div class="text-right">
    
    </div>
  </div>


</body>

</html>
