<?php
session_start(); 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projet";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
    } 
if(isset($_POST['bouton'])){
    $name = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['name']));
    $prname = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['prname']));
    $email = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['email']));
    $tele = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['tele']));
    $pass = htmlspecialchars($_POST['password']);

    $select = " SELECT * FROM client WHERE email = '$email' && password = '$pass' ";
    $result = mysqli_query($conn, $select);
    if(mysqli_num_rows($result) > 0){

        $error = 'utilisateur existe déja!';
  
    }else{

        $insert = "INSERT INTO client(nom, prenom, email, telephone, password) VALUES('$name','$prname','$email','$tele','$pass')";
         mysqli_query($conn, $insert);
         header('location:conn_admin.php');
    }
}

?>
<!DOCTYPE html>
<html>
<head>
	<title>My cinema</title>
	<link rel="stylesheet" type="text/css" href="css/conn_admin.css">
</head>
<body>
    <a class="first" href="index.php">
        <button>
        <svg height="16" width="16" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1024 1024"><path d="M874.690416 495.52477c0 11.2973-9.168824 20.466124-20.466124 20.466124l-604.773963 0 188.083679 188.083679c7.992021 7.992021 7.992021 20.947078 0 28.939099-4.001127 3.990894-9.240455 5.996574-14.46955 5.996574-5.239328 0-10.478655-1.995447-14.479783-5.996574l-223.00912-223.00912c-3.837398-3.837398-5.996574-9.046027-5.996574-14.46955 0-5.433756 2.159176-10.632151 5.996574-14.46955l223.019353-223.029586c7.992021-7.992021 20.957311-7.992021 28.949332 0 7.992021 8.002254 7.992021 20.957311 0 28.949332l-188.073446 188.073446 604.753497 0C865.521592 475.058646 874.690416 484.217237 874.690416 495.52477z"></path></svg>
        <span>Retour </span>
        </button>
    </a>
        <div align="center">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST" >
            
  
            <?php //print $mess;?>
            <?php
               if(isset($error)){
                     echo '<span class="error-msg" style=" color: red; ">'.$error.'</span>';
               };
            ?>
            <strong > Entrer votre Nom</strong>
            <input type="text" name="name" class="champ" size="25" required placeholder="Nom" >
            <strong > Entrer votre Prenom</strong>
            <input type="text" name="prname" class="champ" size="25" required placeholder="Prenom" >
            <strong > Entrer votre Email</strong>
            <input type="email" name="email" class="champ" size="25" required placeholder="Email">
            <strong > Entrer votre Téléphone</strong>
            <input type="number" name="tele" class="champ" size="25" required placeholder="Télephone" id="phoneNumber">
            <strong>Mot de passe</strong>
            <input type="password" name="password" class="champ" size="25" required placeholder="Mot de passe">
            <input type="submit" name="bouton" value="Register" class="bouton" >
            <p>vous avez déja un compte ?<a href="conn_admin.php">Se connecter</a></p>
  
            
        </form>
        </div>
        <script>
  function validateForm() {
    var phoneNumber = document.getElementById('phoneNumber').value;
    var regex = /^\d+$/;
    if (!regex.test(phoneNumber)) {
      alert("Veuillez entrer un numéro de téléphone valide (chiffres seulement).");
      return false; 
    }
    return true;
  }
</script>
</body>
</html>