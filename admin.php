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
//$para=@$_POST['para'];
$para = mysqli_real_escape_string($conn,@$_POST['paraa']);


if (isset($_POST["boutadd"])) {
    $uploadDir = "C:/xampp/htdocs/films/css/poster/";
    $uploadFile = $uploadDir . basename($_FILES['posterr']['name']);
    $posterFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
    $uploadOk = 1;
    $poster_name = $_FILES["posterr"]["name"];
    if(  $posterFileType != "png" && $posterFileType != "jpg" && $posterFileType != "jpeg" && $posterFileType != "gif" && $posterFileType != "webp") { $uploadOk = 0; }
    if($uploadOk == 1){
        $rz=move_uploaded_file($_FILES['posterr']['tmp_name'], $uploadFile);
        $rq=mysqli_query($conn,"INSERT into film(titre,genre,duree,poster,para) values('$titre','$genre','$duree','$poster_name','$para')");
        if($rz || $rq){
            $cas1 = "Insertion réussie !";
            header("Location: admin.php");
        }
        
    }

}
$id=@$_POST['Id'];
if(isset($_GET['id_s'])){
    $rq=mysqli_query($conn,"DELETE from film where id={$_GET['id_s']}");
}


$count=0;
$idd=@$_POST['idd'];
$rq1=mysqli_query($conn,"SELECT id from film ");
while($row=mysqli_fetch_assoc($rq1)){
    $idtab=$row['id'];
    if($idd==$idtab){
    $count=1;
    }
}

$date=@$_POST['datepr'];
$heure=@$_POST['heurepr'];
$numtickets=@$_POST['numtickets'];
$prix=@$_POST['prix'];
if(isset($_POST['boutval'])){
    if($count==1){
        $rq=mysqli_query($conn,"UPDATE film
        SET datep = '$date', heurep = '$heure', numtickets = '$numtickets' , prix= '$prix' WHERE id = '$idd'");
        if($rq){
            $cas3 = "Programmation réussie !";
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
    <a class="first" href="index.php">
        <button class="rs">
        <svg height="16" width="16" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1024 1024"><path d="M874.690416 495.52477c0 11.2973-9.168824 20.466124-20.466124 20.466124l-604.773963 0 188.083679 188.083679c7.992021 7.992021 7.992021 20.947078 0 28.939099-4.001127 3.990894-9.240455 5.996574-14.46955 5.996574-5.239328 0-10.478655-1.995447-14.479783-5.996574l-223.00912-223.00912c-3.837398-3.837398-5.996574-9.046027-5.996574-14.46955 0-5.433756 2.159176-10.632151 5.996574-14.46955l223.019353-223.029586c7.992021-7.992021 20.957311-7.992021 28.949332 0 7.992021 8.002254 7.992021 20.957311 0 28.949332l-188.073446 188.073446 604.753497 0C865.521592 475.058646 874.690416 484.217237 874.690416 495.52477z"></path></svg>
        <span>Déconnexion </span>
        </button>
    </a>
    <div align="center">
    <div class="flexx">
    
    <form action="" method="POST" enctype="multipart/form-data" >
    <h2>Enregistrement des films</h2>
        <?php
            if(isset($cas1)){
                echo '<span id="custom-msg" style="color: red;">' . $cas1 . '</span>';
            }; 
        ?>
        
        <strong>TITRE :</strong></td></tr>
        <input type="text" name="titre"  class="champ" size="20" required>
        <strong>GENRE :</strong></td></tr>
        <input type="text" name="genre"  class="champ" size="20" required>
        <strong>SYNOPSIS :</strong></td></tr>
        <input type="text" name="paraa"  class="champ" size="" required>
        <strong>DUREE :</strong></td></tr>
        <input type="text" name="duree"  class="champ" size="20" required>
        <strong>INSERER IMAGE :</strong>
        <input type="file" name="posterr" id="posterr" accept=".png , .jpg , .jpeg , .gif , .webp" required>
        <input type="submit" name="boutadd" value="Enregistrer" class="bouton" >
        
        
        
    </form>
    
    
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST" >
    <h2>Programmation des films</h2>
    <?php
            if(isset($cas3)){
                echo '<span id="custommm-msg" style="color: red;">' . $cas3 . '</span>';
            }; 
        ?>
        <script>
        
            setTimeout(function() {
            var customMsg = document.getElementById("custommm-msg");
            if (customMsg) {
                customMsg.style.display = "none";
            }
            }, 10000);
        </script>
        <strong >IDENTIFIANT:</strong>
        <input type="number" name="idd" class="champ" min="0" size="25" required >
        <strong>DATE :</strong>
        <input type="date" name="datepr"  class="champ" size="25" required>
        <strong>HEURE :</strong>
        <input type="time" name="heurepr"  class="champ" size="25" required>
        <strong>PRIX :</strong>
        <input type="number" name="prix"  class="champ" size="25" required>
        <strong>NUMERO TOTAL DE TICKETS :</strong>
        <input type="number" name="numtickets"  class="champ" size="25" required>
        <input type="submit" name="boutval" value="Valider" class="bouton" >
        <input type="submit" name="boutnul" value="Annuler" class="bouton" >
    </form>
    </div>

    <h2>Liste de tous les films :</h2>
    <?php 
    // $qq=mysqli_query($conn,"SELECT * from film order by datep,heurep");
    // $qq=mysqli_query($conn,"SELECT * from film WHERE datep IS NOT NULL AND heurep IS NOT NULL order by datep,heurep");
    $qq=mysqli_query($conn,"SELECT * FROM film ORDER BY
                                                        CASE WHEN datep IS NULL THEN 1 ELSE 0 END, datep,
                                                        CASE WHEN heurep IS NULL THEN 1 ELSE 0 END, heurep;");
    print'<table border="1" class="tab">
        <tr><th class="th1">ID</th>
        <th class="th1">IMAGE</th>
        <th class="th1">TITRE</th>
        <th class="th1">GENRE</th>
        <th class="th1">DUREE</th>
        <th class="th1">DATE</th>
        <th class="th1">HEURE</th>
        <th class="th1" style="max-width:100px;">NUMERO TICKETS</th>
        <th class="th1">PRIX</th>
        <th></th></tr>';
	while($row=mysqli_fetch_assoc($qq)){
        
	// $file_field=$row['poster'];
	//$file_show="uploads/$file_field";
	 print"<tr>";
	         echo"<td class='td1'>".$row['id']."</td>";
             echo"<td class='td1'><img src='css/poster/".$row['poster']."' alt='' style='width: 90px; height: 120px;'></td>";
	         echo"<td class='td1' style='max-width:150px;'>".$row['titre']."</td>";
	         echo"<td class='td1' style='max-width:150px;'>".$row['genre']."</td>";
	         echo"<td class='td1'>".$row['duree']."</td>";
             $dateHeureFilm = strtotime($row['datep'] . ' ' . $row['heurep']);
             if ($dateHeureFilm < time()) {
                echo"<td class='td1'><span style='color: red;'>".$row['datep']."</span></td>";
                echo"<td class='td1'><span style='color: red;'>".$row['heurep']."</span></td>";
            }if ($dateHeureFilm >= time()) {
                echo"<td class='td1'>".$row['datep']."</td>";
                echo"<td class='td1'>".$row['heurep']."</td>";
            }
            echo"<td class='td1'>".$row['numtickets']."</td>";
            echo"<td class='td1'>".$row['prix']."</td>";
             echo"<td class='td2'><a class='' href='admin_modifier.php?id=".$row['id']."'>
             <button class='rs'>
             <img src='css/IMG/mod.svg' alt='' style='width: 25px; height=20px;'>
             </button></a>
            <a href='?id_s=".$row['id']."'>
            <button class='btn'><svg width='25px' height='25px' xmlns='http://www.w3.org/2000/svg' x='0px' y='0px' width='100' height='100' viewBox='0 0 48 48'>
            <path d='M 20.5 4 A 1.50015 1.50015 0 0 0 19.066406 6 L 14.640625 6 C 12.803372 6 11.082924 6.9194511 10.064453 8.4492188 L 7.6972656 12 L 7.5 12 A 1.50015 1.50015 0 1 0 7.5 15 L 8.2636719 15 A 1.50015 1.50015 0 0 0 8.6523438 15.007812 L 11.125 38.085938 C 11.423352 40.868277 13.795836 43 16.59375 43 L 31.404297 43 C 34.202211 43 36.574695 40.868277 36.873047 38.085938 L 39.347656 15.007812 A 1.50015 1.50015 0 0 0 39.728516 15 L 40.5 15 A 1.50015 1.50015 0 1 0 40.5 12 L 40.302734 12 L 37.935547 8.4492188 C 36.916254 6.9202798 35.196001 6 33.359375 6 L 28.933594 6 A 1.50015 1.50015 0 0 0 27.5 4 L 20.5 4 z M 14.640625 9 L 33.359375 9 C 34.196749 9 34.974746 9.4162203 35.439453 10.113281 L 36.697266 12 L 11.302734 12 L 12.560547 10.113281 A 1.50015 1.50015 0 0 0 12.5625 10.111328 C 13.025982 9.4151428 13.801878 9 14.640625 9 z M 11.669922 15 L 36.330078 15 L 33.890625 37.765625 C 33.752977 39.049286 32.694383 40 31.404297 40 L 16.59375 40 C 15.303664 40 14.247023 39.049286 14.109375 37.765625 L 11.669922 15 z'></path>
            </svg>
            </button>
            </td>";
	         print"</tr>";     
	}
	  print'</table>';
  
  ?>
<script>
        
            setTimeout(function() {
            var customMsg = document.getElementById("custom-msg");
            if (customMsg) {
                customMsg.style.display = "none";
            }
            }, 10000);
        </script>
</body>
</html>
