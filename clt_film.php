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
    
    <!-- <div align="center">  -->
    <!-- <div class='content'> -->
        <div class="flexx" style="display: flex; max-widht: 60%;">
     <!-- min-height: 150px;    -->
    
    <?php 
        $id= $_GET['id'];
        $sql = "SELECT * from film where id = $id";
        $qq=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_assoc($qq)){
                echo "<img src='css/poster/".$row['poster']."' alt='' style='width: 250px; height: 350px; margin-left: 70px; border-radius:10px;'>
                         <section style='padding-left: 50px; width: 50%;'>
                         <h1 style='font-size:18px;'>".$row['titre']."</h1>
                         <p>".$row['genre']."</p>
                         <p style='width: 100%;' >".$row['para']."</p>
                         <p>Durée :  ".$row['duree']."</p>
                         <p>Date :  ".$row['datep']."</p>
                         <p>Heure :  ".$row['heurep']."</p>
                ";
        }
        $sq="SELECT * FROM film WHERE id = $id AND numtickets > 0 ";
        $qs=mysqli_query($conn,$sq);
        $num_rows = mysqli_num_rows($qs);
        if ($num_rows > 0) {
        while($r=mysqli_fetch_assoc($qs)){
                echo "
                <a class='firstt' href='clt_tk.php?id=$id'>
                    <button class='rss' style=''>
                    <span>Acheter une Ticket</span>
                    </button>
                 </a> 
                ";
        }}else{
            echo "
                <a class='firstt' href=''>
                    <button class='rss' style='background-color : red;'>
                    <span>Aucun Ticket disponible pour le moment</span>
                    </button>
                 </a> 
                ";
        }

    
    ?>
    </section>
    </div>

<!-- </div> -->
<div style="height: 20px;"></div>
<?php
include('footer.php')
?>
</body>
</html>