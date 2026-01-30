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

if (!isset($_SESSION['clt_id'])) {
        header('Location: conn_admin.php');
        session_unset();
        session_destroy();
}

?>
<!DOCTYPE html>
<html>
<head>
	<title><?php echo $_SESSION['clt']." ".$_SESSION['clt_p']; ?></title>
	<link rel="stylesheet" type="text/css" href="css/clt.css">
</head>
<body>
    
    <?php
    include('nav_clt.php');
    ?>
    
    <div align="center"> 
    <div class='content'>    
    <?php 
    $sql="SELECT * from film where datediff(datep,now())>1 and datediff(datep,now())<8 order by datep,heurep";
    $qq=mysqli_query($conn,$sql);
    $num_rows = mysqli_num_rows($qq);
    if ($num_rows > 0) {
    	while($row=mysqli_fetch_assoc($qq)){

            echo" <a href='clt_film.php?id={$row['id']}'><div class='card'>
            <img src='css/poster/".$row['poster']."' alt='' style='width: 200px; height: 300px;'>
            <div class='card__content'>
              <p class='card__title'>".$row['titre']."</p>
              <p class='card__description' style='color: white;'>".$row['genre']."</br>".$row['duree']."</br>".$row['datep']."</br>".$row['heurep']."</br></p>
            </div>
            </div></a>";

      }
    }else {
      echo "Aucun film pour aujourd'ui";
    }
  ?>
    </div>

    </div>
    <div style="height: 20px;"></div>
    <?php
    include('footer.php')
    ?>
</body>
</html>