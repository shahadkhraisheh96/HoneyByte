<?php
        require_once("connection.php");
        if(isset($_POST['logout'])){
            $sql = $pdo->query("DELETE FROM cart ");
            session_destroy();
            header("location:index.php");
        }
        if(isset($_POST['co_shopping'])){
           
            header("location:index.php");
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
	<title>HoneyByte</title>
    
	<link rel="stylesheet" type="text/css" href="cartcss.css">
</head>
<body id="body">
<header style="z-index:999;position: sticky;top:0;left:0;"> <nav class="navbar">
        <div class="nav">
           <p style="font-weight: bolder;font-size: larger;text-shadow: 4px 4px 6px lightslategrey;color: lightpink;">HoneyByte</p>
            <div class="nav-items">
                <div class="search">
                    <input type="text" class="search-box" placeholder="What are you looking for...">
                    <button class="search-btn">search</button>
                </div>
                <a href="user.php"><img src="user.png" alt=""></a>
                <a href="cart.php"><img src="cart2.png" alt=""></a>
                <a href="userinfo.php"><?php echo  $_SESSION['userName'];
                ?></a>
            </div>
        </div>
        <ul class="links-container">
            <li class="link-item"><a href="index.php" class="link">main</a></li>
            <li class="link-item"><a href="laptops.php" class="link">laptops</a></li>
            <li class="link-item"><a href="pc.php" class="link">pc</a></li>
            <li class="link-item"><a href="acc.php" class="link">accessories</a></li>
        </ul>
        </nav>
   </header>
   <main>
  <div class="conrainer">
    <div class="row">
    <div class="form-div login"> 
    <div class=alert-success>
        You are logged in!
    </div>
   
    <h3>Welcome,<?php echo  $_SESSION['userName'];?></h3>
    <form method="post">
    <div class="form-group">
    <button type="submit"  name="logout"  class="sign-btn" class="logout">logout</a></button>
    <button type="submit"  name="co_shopping"  class="sign-btn">continue shopping</a></button>
    </div>
    <div class="alert-warning">
    </div>
    </div>
    </div>
  </div>
  </div>
   
  </main>
  <footer style="bottom:0;">
        <div class="footer-content">
            <p ><span style="font-weight: bolder;font-size: larger;text-shadow: 4px 4px 6px lightslategrey;color: lightpink; left:20px;"> HoneyByte</span>
                <nav class="ss">social media
                    <ul>
                        <li><a href="https://www.facebook.com">facebook</a></li>
                        <li><a href="https://www.instagram.com">instgram</a></li>
                        <li><a href="https://www.youtube.com">youtube</a></li>
                    </ul>
                </nav>
            </p>
            
            <div class="footer-em">
               <p>for any question send it to us in our <a href="mailto:email@gmail.com" style="text-decoration: none;color: lightpink;" >email</a></p>
                    
            
            </div>
        </div>
    </footer>   
</body>
</html>