<!DOCTYPE html>
<html lang="en">
<head>
	<title>HoneyByte</title>
	<link rel="stylesheet" type="text/css" href="sty.css">
    <meta charset="utf-8">
<style>
    #hero h1{font-weight: bolder;
        font-size:70px;
        text-shadow: 4px 4px 6px lightslategrey;
        color: lightpink;}
   #hero button{
    background-color: darkgray;
    color: lightpink;
    border: 0;
    width: 10%;
    font-size:15px;
    font-style: italic;

   }
   @media print{

   }
</style>
<script src="jscript.js" async></script>
<script>
    window.alert("Welcome to HoneyByte");
</script>
</head>
<body>
   <?php include "header.php";?>
      <section id="hero" >
        <h3>Welcome to</h3>
        <h1 >HoneyByte</h1>
        <p>Best computers in Jordan</p>
      <button value="shop">shop now</button>
      </section>
     <section id="feature" class="sec-p1">
        <div class="fe-box">
            <img src="f1.png">
            <h6>Free shipping</h6>
        </div>
        <div class="fe-box">
            <img src="f2.png">
            <h6>online Order</h6>
        </div>
        <div class="fe-box">
            <img src="f3.png">
            <h6>Save Money</h6>
        </div>
        <div class="fe-box">
            <img src="f4.png">
            <h6>Promotions</h6>
        </div>
        <div class="fe-box">
            <img src="f5.png">
            <h6>Happy Sell</h6>
        </div>
        <div class="fe-box">
            <img src="f6.png">
            <h6>F24/7 Support</h6>
        </div>
        

     </section>
     <section id="pro-1" class="sec-p1">
        <h2>The Best seller in <span style="font-weight: bolder;font-size: larger;text-shadow: 4px 4px 6px lightslategrey;color: lightpink;">HoneyByte</span></h2>
        <div class="pro-con">
            <div class="pro" >
               <a href="pro1.php"><img src="pc4.jpeg"></a>
                <div class="des">
                    <span >Dell</span>
                    <h5 > Inspiron 16 2-in-1 Laptop </h5>
                    <h4  ><del style="color: lavender;text-align: start; font-size: 15px;">$1,299</del>  $999</h4>
                </div>
                <a href="#"><img src="cart2.png" class="cart"></a>
            </div>
            <div class="pro">
              <a href="pro2.php"> <img src="https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8MjQ1NzE1fGltYWdlL3BuZ3xoOGMvaDRmLzE2OTM2MTU2MzMyMDYyLnBuZ3w3NGZlYzZhZDgxZTUwNjQ0MGFkYjg3YTIwOTFiOGM3NmY3MGQ1MGI0OTMzYTFlMGUwOGU0OWI2MmRjZDZjYjQ2"></a>
                <div class="des">
                    <span >lenovo</span>
                    <h5 >ThinkPad X1 Carbon Gen 11<br> (14, Intel)</h5>
                    <h4><del style="color: lavender;text-align: start; font-size:15px;">$799</del>  $499</h4>
                </div>
                <a href="#" ><img src="cart2.png" class="cart"></a>
            </div>
            <div class="pro">
              <a href="pro3.php"> <img src="pc3.jpeg"></a>
                <div class="des">
                    <span >Dell</span>
                    <h5 class="model"> OptiPlex 7000 Tower</h5>
                    <h4  class="price" ><del style="color: lavender;text-align: start; font-size:15px;">$899</del>  $699</h4>
                </div>
                <a href="#" ><img src="cart2.png" class="cart"></a>
            </div>
            <div class="pro">
               <a href="pro4.php" ><img src="https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8NzQ2MDE2fGltYWdlL3BuZ3xoMGQvaDRjLzEzNDYyOTgyMDk4OTc0LnBuZ3xhYWI0NDQyMTMzYTA5YzZiNTQ0Yzk0ZGRjMWNkOWM2NDMzZjcwYTRjZDE3YmQ5Mzk1MTI3Mzg1ZjQzNDJkZmRh"></a>
                <div class="des"><br>
                    <span >lenovo</span>
                    <h5 >Legion Tower 5i Gen 7 (Intel)</h5>
                    <h4 ><del style="color: lavender;text-align: start; font-size:15px;">$999</del>  $799</h4>
                </div>
                <a href="#" ><img src="cart2.png" class="cart" ></a>
            </div>
            

        </div>
     </section>

      
      <?php require_once('footer.php');?>
</body>
</html>


