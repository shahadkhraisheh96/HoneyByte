<?php
require_once 'connection.php';

if(isset($_POST['order_btn'])){
    $first_name=$_POST['f_name'];
    $last_name=$_POST['l_name'];
    $phoneNumber=$_POST['phone_number'];
    $email=$_POST['email'];
    $cradNum=$_POST['card_num'];
    $expYear=$_POST['exp_year'];
    $expMonth=$_POST['exp_month'];
    $cvv=$_POST['cvv'];
    $city=$_POST['city'];
    $state=$_POST['state'];
    $address=$_POST['address'];
    $zip_code=$_POST['zip_code'];
    $cart_q=$pdo->query("SELECT * FROM cart");
    $price_total=0;
    $cart_item ;
    while($cart_item= $cart_q->fetch(PDO::FETCH_ASSOC)){
        $product_name[]=$cart_item['name'].'('.$cart_item['quantity'].')';
        $product_price[]=$cart_item['price']*(int)$cart_item['quantity'];
        $price_total=$price_total+$cart_item['price']*(int)$cart_item['quantity'];
        $product_id[]=$cart_item['id'];
       
    }
    $total_product=implode(',',$product_name);

    $oreder_details=$pdo->query("INSERT INTO orderr (Fname,Lname,phoneNum,email,card_num,exp_year,exp_month,cvv,city,state,address,zip_code)
         VALUES ('$first_name','$last_name','$phoneNumber','$email','$cradNum','$expYear','$expMonth','$cvv','$city','$state','$address','$zip_code')");
    if($cart_q && $oreder_details){
        echo"<div class='order-message-container'>
        <div class='massage-container'>
          <h3> thank you for shopping !</h3>
          <div class='oreder-detail'>
          <span>".$total_product."</span>
          <span class='total'> total : $".$price_total."</span>
          </div>
          <div class='customer-details'>
            <p> your name : <span>".$first_name.$last_name."</span></p>
            <p> your number : <span>".$phoneNumber."</span></p>
            <p> your email : <span>".$email."</span></p>
            <p> your address : <span>".$state.",".$city.",".$address."</span></p>
            <a href='cart.php?id='0' class='btn'> continue shopping</a>
         
          </div>
          </div>
        </div> ";
        
    
    }
         

}
   
?>
<button type='submit'></button>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>HoneyByte</title>
    <meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="cartcss.css">
<style>

</style>
<script src="jscript.js"></script>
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

<main>
    <section class="checkout-form">
     <br>
        <div class="display_order">
            <?php
             $select_order=$pdo->query("SELECT * FROM cart");
             $total=0;
             $grand_total=0;
             
             while ( $fetch_cart = $select_order->fetch(PDO::FETCH_ASSOC) ){
             $total_price=$fetch_cart['quantity']*$fetch_cart['price'];
             $grand_total=$total+=$total_price;
            ?>
            <span><?php echo $fetch_cart['name']; ?>(<?php echo $fetch_cart['quantity'];?>)</span>
            <?php
             }
            
            ?>
            <span class="grand-total">grand total : &dollar;<?php echo $grand_total;?> </span>
        </div>
        <form method="post">
            <div class="flex">
                <div class="inputbox">
                    <label>your first name
                        <input type="text" placeholder="enter your first name"name="f_name" required>
                    </label>
                </div>
                <div class="inputbox">
                    <label>your last name
                        <input type="text" placeholder="enter your last name"name="l_name" required>
                    </label>
                </div>
                <div class="inputbox">
                <label>your phone number
                        <input type="number" placeholder="enter your Phone number"name="phone_number" maxlength="10" required>
                </label>
                </div>
                <div class="inputbox">
                <label>your email
                        <input type="email" placeholder="enter your email"name="email" required>
                </label>
                </div>
                <div class="inputbox">
                <label>credit card number
                     <input type="number" name="card_num"placeholder="0000 0000 0000 0000" max="9999999999999999" required>
                </label>
                </div>
                <div class="inputbox">
                <label>expire year
                     <input type="number" name="exp_year"placeholder="25" maxlength="2" required>
                </label>
                </div>
                <div class="inputbox">
                <label>expire month
                     <input type="number" name="exp_month"placeholder="05" max="12" required>
                </label>
                </div>
                <div class="inputbox">
                <label>CVV
                     <input type="number" name="cvv"placeholder="000"required>
                </label>
                </div>
                <div class="inputbox">
                <label>state
                        <input type="text" placeholder="e.g. Jordan"name="state" required>
                </label>
                </div>
                <div class="inputbox">
                <label>city
                        <input type="text" placeholder="e.g. Amman"name="city" required>
                </label>
                </div>
                <div class="inputbox">
                <label>address line
                        <input type="text" placeholder="your address line"name="address" required>
                </label>
                </div>
                <div class="inputbox">
                <label>post/zip code
                        <input type="number" placeholder="e.g. 11183 "name="zip_code" required>
                </label>
                </div>
            
            
            <div class="inputbox">
            <input type="submit" value="order now" name="order_btn" id="order_now">   
            </div>
            </div>
        </form>
    </section>
</main>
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
</body>
</html>