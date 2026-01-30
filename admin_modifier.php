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
if (!isset($_SESSION['admin_id'])) {
	header('Location: conn_admin.php');
	session_unset();
    session_destroy();
}

$titre=@$_POST['titre'];
$genre=@$_POST['genre'];
$duree=@$_POST['duree'];
$para = mysqli_real_escape_string($conn,@$_POST['paraa']);
if (isset($_POST["boutadd"])) {
    
    $uploadDir = "C:/xampp/htdocs/films/css/poster/";
    $uploadFile = $uploadDir . basename($_FILES['posterr']['name']);
    $posterFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
    $uploadOk = 1;
    $poster_name = $_FILES["posterr"]["name"];
    if(  $posterFileType != "png" && $posterFileType != "jpg" && $posterFileType != "jpeg" && $posterFileType != "gif" && $posterFileType !="webp") { $uploadOk = 0; }
    if($uploadOk == 1){
        $rz=move_uploaded_file($_FILES['posterr']['tmp_name'], $uploadFile);
        $rq=mysqli_query($conn,"UPDATE film SET titre = '$titre', genre = '$genre', duree = '$duree ' , poster = '$poster_name' , para = '$para' WHERE id = {$_GET['id']} ");
        if($rz || $rq){
            $cas1 = "Insertion réussie !";
            header("Location: admin.php");
        }
        
    }

}

?>
<!DOCTYPE html>
<html>
<head>
	<title>My cinema</title>
	<link rel="stylesheet" type="text/css" href="css/admin.css">
</head>
<body>
    <a class="first" href="admin.php">
        <button class="rs">
        <svg height="16" width="16" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1024 1024"><path d="M874.690416 495.52477c0 11.2973-9.168824 20.466124-20.466124 20.466124l-604.773963 0 188.083679 188.083679c7.992021 7.992021 7.992021 20.947078 0 28.939099-4.001127 3.990894-9.240455 5.996574-14.46955 5.996574-5.239328 0-10.478655-1.995447-14.479783-5.996574l-223.00912-223.00912c-3.837398-3.837398-5.996574-9.046027-5.996574-14.46955 0-5.433756 2.159176-10.632151 5.996574-14.46955l223.019353-223.029586c7.992021-7.992021 20.957311-7.992021 28.949332 0 7.992021 8.002254 7.992021 20.957311 0 28.949332l-188.073446 188.073446 604.753497 0C865.521592 475.058646 874.690416 484.217237 874.690416 495.52477z"></path></svg>
        <span>Retour </span>
        </button>
    </a>
    <div align="center">
    <div class="flexx">
    
    <form action="" method="POST" enctype="multipart/form-data" >
    <h2>Modification des informmations</h2>
        <strong>TITRE :</strong></td></tr>
        <input type="text" name="titre"  class="champ" size="20">
        <strong>GENRE :</strong></td></tr>
        <input type="text" name="genre"  class="champ" size="20">
        <strong>SYNOPSIS :</strong></td></tr>
        <input type="text" name="paraa"  class="champ" size="" required>
        <strong>DUREE :</strong></td></tr>
        <input type="text" name="duree"  class="champ" size="20">
        <strong>INSERER IMAGE :</strong>
        <input type="file" name="posterr" id="posterr" accept=".png , .jpg , .jpeg , .gif , .webp" required>
        <input type="submit" name="boutadd" value="Enregistrer" class="bouton" >
    </form>
    </div>

</body>
</html>