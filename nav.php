<header> 
<h4 class="h4">MY CINEMA</h4>
        <!-- <div class="logo">
            <h4>MY CINEMA</h4>
        </div>     -->
        <ul class="nav-items ">
            <li class="nav-item">
                <button class="over">
                    <a href="conn_admin.php" class="">Connexion</a>
                </button>
            </li>
        </ul>   
</header>
<style>
    header{        
    top: 0;
    Left: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.4s;
    /* padding: 20px 80px; */
    background-color: #333;
}

/* header .logo{
     position: relative; 
     display: flex; 
    
    text-decoration: none;
    
     align-items: center; 
    text-transform: uppercase; 
    letter-spacing: 2px; 
    transition: 0.6s;
    color: #ffffff;
}
header .logo h4{
    padding-left: 0rem;
   
} */
.h4{
    color: #ffffff;
    margin-left: 5rem;
    font-size : 25px
}
header ul{
     position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    right: 0;
}
header ul li{
    position: relative;
    list-style: none;
}
 header ul li a{
    position: relative;
    
    text-decoration: none;
    letter-spacing: 2px;
    transition: 0.6s;
    color: #fff;
    padding-right: 5rem;
}
.over {
  font-size: 18px;
  color: #e1e1e1;
  font-family: inherit;
  /* font-weight: 800; */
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
  /* width: 100%; */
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



</style>