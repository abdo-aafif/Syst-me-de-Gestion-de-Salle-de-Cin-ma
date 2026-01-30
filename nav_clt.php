<header>  
        <table width="100%" class="tabl">
            <tr>
                <th class="thht" style="width : 20%">
                    <a class="firstt" href="index.php">
                    <button class="rss" style="">
                    <svg height="16" width="16" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1024 1024"><path d="M874.690416 495.52477c0 11.2973-9.168824 20.466124-20.466124 20.466124l-604.773963 0 188.083679 188.083679c7.992021 7.992021 7.992021 20.947078 0 28.939099-4.001127 3.990894-9.240455 5.996574-14.46955 5.996574-5.239328 0-10.478655-1.995447-14.479783-5.996574l-223.00912-223.00912c-3.837398-3.837398-5.996574-9.046027-5.996574-14.46955 0-5.433756 2.159176-10.632151 5.996574-14.46955l223.019353-223.029586c7.992021-7.992021 20.957311-7.992021 28.949332 0 7.992021 8.002254 7.992021 20.957311 0 28.949332l-188.073446 188.073446 604.753497 0C865.521592 475.058646 874.690416 484.217237 874.690416 495.52477z"></path></svg>
                    <span>Déconnexion </span>
                    </button>
                    </a>
                </th>
                <th class="thht" style="width : 65%">
                    <button class="over"><a href="clt.php" class="">Aujourd'hui</a></button>
                    <button class="over"><a href="clt_de.php" class="">Demain</a></button>
                    <button class="over"><a href="clt_sem.php" class="">Cette Semain</a></button>
                </th>
                <th class="thht" style=" float: right; width : 20%"><div style="color: white;"><a href="clt_profil.php"><img src="./css/IMG/clt.ico" alt=""></a></div></th>
            </tr>
        </table>

</header>






















<style>
header {
    text-align: center;
    background-color: #333;
    align-items: center;
    top: 0;
    Left: 0;
    transition: 0.4s;
    padding: 1rem;
}
header ul li{
    list-style: none;
    color: #ffffff;
}
header ul li a{
    position: relative;
    text-decoration: none;
    letter-spacing: 2px;
    transition: 0.6s;
    color: #fff;
    padding-right: 2rem;
    display: inline-block; 
    margin-right: 20px; 
}
header ul{
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    justify-content: center;
    text-align: center;
}
.nav-items {
    list-style: none;
    padding: 0;
}
.nav-item {
    display: inline-block;
}


.over {
  font-size: 18px;
  color: #e1e1e1;
  font-family: inherit;
  cursor: pointer;
  position: relative;
  border: none;
  background: none;
  text-transform: uppercase;
  transition-timing-function: cubic-bezier(0.25, 0.8, 0.25, 1);
  transition-duration: 400ms;
  transition-property: color;
}
.over:focus,
.over:hover {
  color: #fff;
}
.over:focus:after,
.over:hover:after {
  width : 58%;
  left: 0%;
}
.over:after {
  content: "";
  pointer-events: none;
  bottom: -2px;
  left: 50%;
  position: absolute;
  width: 0%;
  height: 2px;
  background-color: #fff;
  transition-timing-function: cubic-bezier(0.25, 0.8, 0.25, 1);
  transition-duration: 400ms;
  transition-property: width, left;
} 
.h4{
    color: #ffffff;
    margin-left: 5rem;
    font-size : 25px;
    margin : 0;
}

.tabl .thht a{
    color: #fff;
}
.tabl {
    width: 100%;

}

.thht {
    text-align: center;
    
}

.thht button {
    display: inline-block;
}

.firstt {
    float: left;
}

.thht a {
    display: inline-block;
}
.rss {
    background-color: #5dbea3;
    color: #fff;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 20px;
    transition: background-color 0.3s ease;
}

.rss:hover{
    background-color: #ea7f5e;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.rss svg {
    fill: #fff;
    margin-right: 5px;
}
</style>