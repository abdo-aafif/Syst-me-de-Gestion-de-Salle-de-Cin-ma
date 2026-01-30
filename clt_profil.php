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

if(isset($_SESSION['clt_id'])){
    $client_id = $_SESSION['clt_id'];

    $select_query = "SELECT * FROM client WHERE id = $client_id";
    $result = mysqli_query($conn, $select_query);

    if($result) {
        $client_data = mysqli_fetch_assoc($result);
        
        if(isset($_POST['update_button'])){
            $new_name = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['new_name']));
            $new_prname = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['new_prname']));
            $new_email = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['new_email']));
            $new_tele = htmlspecialchars(mysqli_real_escape_string($conn, $_POST['new_tele']));
            $new_pass = htmlspecialchars($_POST['new_password']);

            // Requête SQL de mise à jour avec déclaration préparée
            $update_query = "UPDATE client SET nom=?, prenom=?, email=?, telephone=?, password=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, "sssssi", $new_name, $new_prname, $new_email, $new_tele, $new_pass, $client_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $success_message = 'Modification réussie !';

            $client_data['nom'] = $new_name;
            $client_data['prenom'] = $new_prname;
            $client_data['email'] = $new_email;
            $client_data['telephone'] = $new_tele;
            header('location:clt.php');
        }
    } else {
        $error = 'Erreur lors de la récupération des données du client.';
    }
} else {
    header('location:clt.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My cinema</title>
    <link rel="stylesheet" type="text/css" href="css/clt_profil.css">
</head>
<body>
<?php
    include('nav_clt.php');
    ?>
    <div align="center">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST" >

            <strong>Modifier vos données</strong>
            <?php if(isset($success_message)) { echo '<p style="color:green;">'.$success_message.'</p>'; } ?>
            <?php if(isset($error)) { echo '<p style="color:red;">'.$error.'</p>'; } ?>
            
            <strong> Entrer votre Nouveau Nom</strong>
            <input type="text" name="new_name" class="champ" size="25" placeholder="Nouveau Nom" value="<?php echo $client_data['nom']; ?>">
            <strong> Entrer votre Nouveau Prenom</strong>
            <input type="text" name="new_prname" class="champ" size="25" placeholder="Nouveau Prenom" value="<?php echo $client_data['prenom']; ?>">
            <strong> Entrer votre Nouveau Email</strong>
            <input type="text" name="new_email" class="champ" size="25" placeholder="Nouveau Email" value="<?php echo $client_data['email']; ?>">
            <strong> Entrer votre Nouveau Téléphone</strong>
            <input type="text" name="new_tele" class="champ" size="25" placeholder="Nouveau Télephone" value="<?php echo $client_data['telephone']; ?>">
            <strong>Nouveau Mot de passe</strong>
            <input type="password" name="new_password" class="champ" size="25" placeholder="Nouveau Mot de passe">
            <input type="submit" name="update_button" value="Modifier" class="bouton">


        </form>
    </div>
</body>
</html>
