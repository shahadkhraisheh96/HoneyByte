
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="sty.css">
    
</head>
<body>
<header style="z-index:999;position: sticky;top:0;left:0;"> 
       <nav class="navbar">
         <div class="nav">
           <p style="font-weight: bolder;font-size: larger;text-shadow: 4px 4px 6px lightslategrey;color: lightpink;">HoneyByte</p>
            <div class="nav-items">
                <div class="search">
                    <input type="text" class="search-box" placeholder="What are you looking for...">
                    <button class="search-btn">search</button>
                </div>
                <a href="user.php"><img src="user.png" alt=""></a>
                <a href="cart.php"><img src="cart2.png" alt=""></a>
                <a href="userinfo.php"><?php if(empty($_SESSION['userName'])) echo" ";
                 else echo  $_SESSION['userName'];
                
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
</body>
</html>