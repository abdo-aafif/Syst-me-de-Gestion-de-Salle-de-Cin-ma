<?php
session_start();
include 'phpqrcode/qrlib.php';
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "projet";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} 
$id = @$_GET['id'];

if (!isset($_SESSION['clt_id'])) {
        header('Location: conn_admin.php');
        session_unset();
        session_destroy();
}

function genererCodeUnique() {
    $codeUnique = uniqid();
    return $codeUnique;
}

if(isset($_POST['buy'])){
    $FID=@$_POST['FID'];
    $CID=@$_POST['CID'];
    $date = @$_POST['date'];
    $heure = @$_POST['heure'];
    $prix = @$_POST['prix'];
    $codeTicket = genererCodeUnique();
    $nm = mysqli_real_escape_string($conn,@$_POST['nm']);
    $nb= mysqli_real_escape_string($conn,@$_POST['nb']);
    $exp = mysqli_real_escape_string($conn,@$_POST['exp']);
    $cvv = mysqli_real_escape_string($conn,@$_POST['cvv']);

    $rq=mysqli_query($conn,"UPDATE film SET numtickets = numtickets - 1 WHERE id = '$FID'");
    $rq=mysqli_query($conn,"INSERT into ticket(film_id,client_id,date,heure,prix,ticketcode) values('$FID','$CID','$date','$heure','$prix','$codeTicket')");

    $rq=mysqli_query($conn,"INSERT into payment(name,number,exp,cvv,client_id,ticketcode) values('$nm','$nb','$exp','$cvv','$CID','$codeTicket')");

    $nam = "C:\Users\Abdo\Downloads/{$codeTicket}.png";
    QRcode::png($codeTicket,$nam);

    echo '<script type="text/javascript">';
    echo "alert('Le ticket a été téléchargé : $codeTicket.png');";
    echo 'setTimeout(function() {';
    echo '  window.location.href = "clt_film.php?id=' . $FID . '";';
    echo '}, 0);'; 
    echo '</script>';
    //header('Location: clt_film.php?id=' . $FID);
    
}

?>
<!DOCTYPE html>
<html>
<head>
	<title><?php echo $_SESSION['clt']." ".$_SESSION['clt_p']; ?></title>
	<link rel="stylesheet" type="text/css" href="css/clt_ticket.css">
</head>
<body>
    
    <?php
    include('nav_clt.php');
    ?>
    <div align="center">  
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST" class="frm">
        <?php  
        //$id= $_GET['id'];
        $sql = "SELECT * from film where id = $id";
        $qq=mysqli_query($conn,$sql);
        while($row=mysqli_fetch_assoc($qq)){
            echo "<section style=''><img src='css/poster/".$row['poster']."' alt='' style='width: 200px; height: 300px; margin-left:20px; margin-right: 10px; border-radius:10px;'>
            <h1 style='font-size:18px;'>".$row['titre']."</h1>
            <p style=''>Prix :  ".$row['prix']."DH</p>
            <p>Stock :  ".$row['numtickets']." Ticket</p>
            <p>Date :  ".$row['datep']."</p>
            <p>Heure :  ".$row['heurep']."</p>

            </section>";
        }?>
        <div>
            <strong>Détails Des Paiements</strong>
            <input type='text' name='FID' class='champ' size='25' placeholder='N' value='<?php echo $id; ?>' required style='display: none;'>
            <input type='text' name='CID' class='champ' size='25' placeholder='N' value='<?php echo $_SESSION['clt_id']; ?>' required style='display: none;'>
            <?php  $sql = "SELECT * from film where id = $id";
                   $qq=mysqli_query($conn,$sql);
                   while($row=mysqli_fetch_assoc($qq)){
                        echo "
                        <input type='text' name='date' class='champ' size='25' placeholder='N' value='".$row['datep']."' required style='display: none;'>
                        <input type='text' name='heure' class='champ' size='25' placeholder='N' value='".$row['heurep']."' required style='display: none;'>
                        <input type='text' name='prix' class='champ' size='25' placeholder='N' value='".$row['prix']."' required style='display: none;'>
                        ";
                   }
            ?>
            <strong>Nom sur la Carte</strong>
            <input type="text" name="nm" class="champ" size="25" placeholder="xxx xxxx xxx" value="" required>
            <strong>Numero du Carte</strong>
            <input type="text" name="nb" class="champ" size="25" placeholder="1245 54688 16549" value="" required>
            <strong>Date d'Expiration</strong>
            <input type="text" name="exp" class="champ" size="25" placeholder="MM / YY" value="" required>
            <strong>CVV</strong>
            <input type="text" name="cvv" class="champ" size="25" placeholder="NNN" value="" required>

            <input type="submit" name="buy" value="Acheter" class="bouton">
        </div>
        </form>
    </div>
</body>
</html>

