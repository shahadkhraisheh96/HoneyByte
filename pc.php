<?php
        require_once("connection.php");
    
        if(isset($_POST['add_cart'])){
           $product_id=(int)$_POST['product_id'];
           $product_qty=(int)$_POST['qty'];
          $stmt=$pdo->query("SELECT brandName,details,price,img FROM products WHERE id=$product_id");
         while($select_cart = $stmt->fetch(PDO::FETCH_ASSOC)){
         $product_name=$select_cart['brandName'].$select_cart['details'];
         $product_price=$select_cart['price'];
         $product_image=$select_cart['img'];
         }
        
         $stmt=$pdo->query("INSERT INTO cart (name,price,image,quantity)
         VALUES ('$product_name','$product_price','$product_image','$product_qty')");
         
         
        }
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>HoneyByte</title>
    <meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="sty.css">
<style>  
</style>
</head>
<body>
   <header> <nav class="navbar">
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
            <li class="link-item"><a href="pc.php" class="link">pc</a>
                <div class="brand">
                    <ul>
                        <li><a href="#skytech">skytech</a></li>
                        <li><a href="#dellpc">Dell</a></li>
                        <li><a href="#lenpc">Lenovo</a></li>
                       
                    </ul>
                </div>
            </li>
            <li class="link-item"><a href="acc.php" class="link">accessories</a></li>
        </ul>
        </nav>
   </header>
      <main>
       
        <section id="pro-1" class="sec-p1">
            <div class="pro-con" id="skytech">
                <?php
                 
                    $stmt = $pdo->query("SELECT * FROM products WHERE type='pc' AND brandName='skytech'");
                    while ( $row = $stmt->fetch(PDO::FETCH_ASSOC) ){?>
                           <div class="pro">
                           <input type="hidden" name="product_id" value="<?= $row['id'];?>" >  
                           <img src=<?php echo"\"{$row['img']}\"";?> width="500" height="250">
                           <div class="des">
                           <span><?php echo $row['brandName'];?></span>
                           <h5 > <?php echo $row['details'];?> </h5>
                            <h4 >&dollar;<?php echo (float)$row['price'];?></h4>
                            <form method="post" action="">
                            <input type="number" name="qty" maxlength="2"min="1"value="1" max="10" required>
                            <input type="hidden" name="product_id" value=<?php echo"\"{$row['id']}\"";?> > 
                    </div>
                            <button type="submit" name="add_cart" class="btn btn-primary shop-item-button"><img src="cart2.png"></button>
                            </form>
                            </div>
                    <?php
                     }
                    ?>
                
    
            </div>
            <div class="pro-con" id="dellpc">
            <?php
                  
                    $stmt = $pdo->query("SELECT * FROM products WHERE type='pc' AND brandName='dell'");
                    while ( $row = $stmt->fetch(PDO::FETCH_ASSOC) ){?>
                           <div class="pro">
                           <input type="hidden" name="product_id" value="<?= $row['id'];?>" >  
                           <img src=<?php echo"\"{$row['img']}\"";?> width="500" height="250">
                           <div class="des">
                           <span><?php echo $row['brandName'];?></span>
                           <h5 > <?php echo $row['details'];?> </h5>
                           <h4 >&dollar;<?php echo $row['price'];?></h4>
                           <form method="post" action="">
                            <input type="number" name="qty" maxlength="2"min="1"value="1" max="10" required>
                            <input type="hidden" name="product_id" value=<?php echo"\"{$row['id']}\"";?> > 
                    </div>
                            <button type="submit" name="add_cart" class="btn btn-primary shop-item-button"><img src="cart2.png"></button>
                            </form>
                            </div>
                    <?php
                     }
                    ?>
            </div>
            <div class="pro-con" id="lenpc">
            <?php
                  
                    $stmt = $pdo->query("SELECT * FROM products WHERE type='pc' AND brandName='lenovo'");
                    while ( $row = $stmt->fetch(PDO::FETCH_ASSOC) ){?>
                           <div class="pro">
                           <img src=<?php echo"\"{$row['img']}\"";?> width="500" height="250">
                           <input type="hidden" name="product_id" value="<?= $row['id'];?>" >  
                           <div class="des">
                           <span><?php echo $row['brandName'];?></span>
                           <h5 > <?php echo $row['details'];?> </h5>
                           <h4 >&dollar;<?php echo $row['price'];?></h4>
                           <form method="post" action="">
                            <input type="number" name="qty" maxlength="2"min="1"value="1" max="10" required>
                            <input type="hidden" name="product_id" value=<?php echo"\"{$row['id']}\"";?> > 
                    </div>
                            <button type="submit" name="add_cart" class="btn btn-primary shop-item-button"><img src="cart2.png"></button>
                            </form>
                            </div>
                    <?php
                     }
                    ?>
            </div>
         </section>

      </main>
      <?php require_once('footer.php');?>
    <script src="jscript.js"></script>
</body>
</html>