<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projet";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
    } 

?>







<!DOCTYPE html>
<html>
<head>
	<title>My cinema</title>
	<link rel="stylesheet" type="text/css" href="css/index.css">
</head>

<body>
    <!-- <header>
        <h1>MY CINEMA</h1>
        <nav>
            <ul>
                <li><a href="conn_admin.php">Admin</a></li>
            </ul>
        </nav>
    </header> -->
	<?php
    include('nav.php');
    ?>

	<div align="center">
    <div style="height: 20px;"></div>
	<!-- <a href="authentification.php">ADMIN</a> -->
	<h2>Programmes de diffusion des films :</h2>
<h3 >Aujourd'hui :</h3>
	<?php 
    //"select * from film where datediff(datep,now())=0 order by datep,heurep"
    $sql="SELECT * FROM film WHERE datediff(datep,now())=0 order by datep,heurep";
  $qq=mysqli_query($conn,$sql);
  print'<table border="1" class="tab"><tr><th>POSTER</th><th>TITRE</th>
	<th>GENRE</th><th>DUREE</th><th>DATE</th><th>HEURE</th></tr>';
	while($row=mysqli_fetch_assoc($qq)){
	 print"<tr>";
	 		echo"<td><img src='css/poster/".$row['poster']."' alt='' style='width: 90px; height: 120px;'></td>";
	         echo"<td>".$row['titre']."</td>";
	         echo"<td>".$row['genre']."</td>";
	         echo"<td>".$row['duree']."</td>";
	         echo"<td>".$row['datep']."</td>";
	         echo"<td>".$row['heurep']."</td>";
             //<img src='css/poster/images.jpeg' alt=''>
	        //  echo"<td>".$row['poster']."</td>";

	        //  echo"<td><a href='$file_field'>$file_field</a></td>";
	         print"</tr>";
	         
	}
	  print'</table>';
  
  ?>
  
  <h3 >Demain :</h3>
	<?php 
   $sql="SELECT * from film where datediff(datep,now())=1 order by datep,heurep ";
  $qq=mysqli_query($conn,$sql);
  print'<table border="1" class="tab"><tr><th>POSTER</th><th>TITRE</th><th>GENRE</th><th>DUREE</th><th>DATE</th><th>HEURE</th></tr>';
	while($row=mysqli_fetch_assoc($qq)){
	$file_field=$row['poster'];
	//$file_show="uploads/$file_field";
	 print"<tr>";
	 		echo"<td><img src='css/poster/".$row['poster']."' alt='' style='width: 90px; height: 120px;'></td>";
	         echo"<td>".$row['titre']."</td>";
	         echo"<td>".$row['genre']."</td>";
	         echo"<td>".$row['duree']."</td>";
	         echo"<td>".$row['datep']."</td>";
	         echo"<td>".$row['heurep']."</td>";
	         //echo"<td>".$rst['poster']."</td>";
	         
	         print"</tr>";
	         
	}
	  print'</table>';
  
  ?>
  <h3 >7 prochains jours :</h3>
	<?php 
  $qq=mysqli_query($conn,"SELECT * from film where datediff(datep,now())>1 and datediff(datep,now())<8 order by datep,heurep");
  print'<table border="1" class="tab"><tr><th>POSTER</th><th>TITRE</th><th>GENRE</th><th>DUREE</th><th>DATE</th><th>HEURE</th></tr>';
	while($row=mysqli_fetch_assoc($qq)){
	$file_field=$row['poster'];
	//$file_show="uploads/$file_field";
	 print"<tr>";
	 		 echo"<td><img src='css/poster/".$row['poster']."' alt='' style='width: 90px; height: 120px;'></td>";
	         echo"<td>".$row['titre']."</td>";
	         echo"<td>".$row['genre']."</td>";
	         echo"<td>".$row['duree']."</td>";
	         echo"<td>".$row['datep']."</td>";
	         echo"<td>".$row['heurep']."</td>";
	         //echo"<td>".$rst['poster']."</td>";
	         
	         print"</tr>";
	         
	}
	  print'</table>';
  
  ?>
	
	</div>
    <div style="height: 20px;"></div>

    <?php
    include('footer.php')
    ?>
</body>
</html>