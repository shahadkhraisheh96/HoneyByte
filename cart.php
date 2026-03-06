<?php
        require_once('connection.php');  
        if(isset($_POST['update_btn'])) {
            $update_value=$_POST['update_qty'];
            $update_id=$_POST['update_qty_id'];
            $update_qty_query=$pdo->query("UPDATE cart SET quantity='$update_value' WHERE id='$update_id'");
            if( $update_qty_query){
                header('location:cart.php');
            }
        }  
        if(isset($_GET['remove'])){
           $remove_id= $_GET['remove'];
           $sql = $pdo->query("DELETE FROM cart WHERE id = $remove_id");
           header('location:cart.php');
        }
        if(isset($_GET['delete_all'])){
            $sql = $pdo->query("DELETE FROM cart ");
            header('location:cart.php');
        }
        if(isset($_GET['id'])){
            $sql = $pdo->query("DELETE FROM cart ");
            header('location:index.php');
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>HoneyByte</title>
    <meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="cartcss.css">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
            <li class="link-item"><a href="pc.php" class="link">pc</a></li>
            <li class="link-item"><a href="acc.php" class="link">accessories</a></li>
        </ul>
        </nav>
   </header>

   <section class="shopping-cart">
      <table>
        
         <thead>
            <th>image</th>
            <th>product</th>
            <th>price</th>
            <th>quantity</th>
            <th>total price</th>
            <th>remove</th>
         </thead>
         <tbody>
            <?php
           
           
            $select_cart=$pdo->query("SELECT * FROM cart");
            $grand_total=0;
            while ( $row = $select_cart->fetch(PDO::FETCH_ASSOC) ){
            
            ?>
            <tr>
               <td><img src=<?php echo"\"{$row['image']}\"";?> width="150" height="100"></td>
               <td><?php echo $row['name'];?></td>
               <td>&dollar;<?php echo $row['price'];?></td>
              <td>
               <form method="post" action="">
               <input type="hidden" name="update_qty_id"  value="<?php echo $row['id'];?>"> 
               <input type="number" name="update_qty" min="1" max="10" value="<?php echo $row['quantity'];?>">
                  <input type="submit" value="update" name="update_btn">
               </form>
              </td>
              <td>&dollar;<?php echo $sub_total=$row['price']*(int)$row['quantity'] ;?></td>
              <td><a href="cart.php?remove=<?php echo $row['id'];?>" onclick="return confirm('remove item from cart?')" class="delete-btn"><i class="fas fa-trash"></i>remove</a></td>
            </tr>
            <?php
             $grand_total+=$sub_total;   
         } 
         ?>
            <tr class="table-bottom">
               <td><a href="index.php" class="option-btn"style="margin-top:0;">continue shopping</a></td>
               <td colspan="3">grand total</td>
               <td>&dollar;<?php echo $grand_total;?></td>
               <td><a href="cart.php?delete_all" onclick="return confirm('are you sure you want to delete all?;')"class="delete-btn"><i class="fas fa-trash"></i>delete all</a></td>
            </tr>
         </tbody>
      </table>
      <div class="checkout-btn">
       <button> <a href="checkout.php" class="btn <?=($grand_total>1)?'':'disabled';?>">checkout</a></button>
      </div>
   </section>

   

<footer style="bottom:auto;">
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