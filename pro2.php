<!DOCTYPE html>
<html lang="en">
<head>
	<title>HoneyByte</title>
    <meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="sty.css">
<style>
   ul li{
    color:palevioletred;
    }
</style>
</head>
<body>
<?php require_once('header.php');?>
      <main>
<section id="pro-d" class="sec-p1">
    <div class="single-p1">
        <img width="513" height="400" id="mainimg" alt="" src="https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8MjQ1NzE1fGltYWdlL3BuZ3xoOGMvaDRmLzE2OTM2MTU2MzMyMDYyLnBuZ3w3NGZlYzZhZDgxZTUwNjQ0MGFkYjg3YTIwOTFiOGM3NmY3MGQ1MGI0OTMzYTFlMGUwOGU0OWI2MmRjZDZjYjQ2">
<div class="group-imgs">
     <div class="img-col">
        <img src="https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8MTEwNTQwfGltYWdlL3BuZ3xoNjkvaGQ0LzE2OTM0MTIzMjA4NzM0LmpwZ3wzNDBmZjVjODAxNDc3YmJkNzYyMjk5MTA0ZmNkNDY1OTVmYmQ5ZmY2M2Q4NzI4YTUxNGMwMDRjY2EwNjJkNDU3" width="120" height="120" class="small-img" alt="">
     </div>
     <div class="img-col">
        <img src="https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8MTk0NDg4fGltYWdlL3BuZ3xoZGQvaGUxLzE2OTM0MTIzNzMzMDIyLmpwZ3w5NzAyYmNmMmMxYjFkMTZhZjQyOGY3MjBmYjExYjE5ZDBjMDE0NDViZmI3N2JkMzk2MjY4MDc3N2YzMDc3Zjdk" width="120" height="120" class="small-img" alt="">
     </div>
     <div class="img-col">
        <img src="https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8MTg0NzY0fGltYWdlL3BuZ3xoNmEvaDBkLzE2OTM2MTU2MTM1NDU0LmpwZ3w4MmUyMzIxYTYxMzEzYjY5NTE3OWEyMjk0NjljNWEwOGM4ZDZmNzA5OWJiNDBlZDMwMmEwMzE0MGU2MDFiNDVm" width="120" height="120" class="small-img" alt="">
     </div>
     <div class="img-col">
        <img src="https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8MTAwMjg0fGltYWdlL3BuZ3xoOWYvaDVkLzE2OTM0MTIzNjAxOTUwLmpwZ3wwNDQyNDM5N2I5ZWFlOThhY2RlNjVhYTU4OTNhYmZmOGViMjY2MDg3MDg0ZTg0ZDEyYmJhNmRmOTM5MTZhN2Iz" width="120" height="120" class="small-img" alt="">
     </div>
</div>
    </div>
    <div class="sin-pd">
        <h5>Laptop / lenovo</h5>
        <h4>ThinkPad X1 Carbon Gen 11 (14, Intel)</h4>
        <h3><del >$799</del>  $499  <button>  Add to cart</button></h3>
     <p>
        <ol>
            <li>Processor</li>
            <ul>
              <li> Up to Intel vPro®, an Intel® Evo™ Design with 13th Gen Intel® Core™ i7 processor</li>
            </ul>
            <li>Operating System</li>
            <ul>
                <li>Up to Windows 11 Pro</li>
              <li>Linux® (Ubuntu)</li>
              <li>Linux (Fedora)</li>
            </ul>
            <li>Battery</li>
            <ul>
                <li>57Whr battery</li>
               <li> Rapid Charge (60 minutes = 80% runtime), requires 65W or higher adapter</li>
            </ul>
            <li>Display</li>
            <ul>
               <li>14″ 2.8K OLED (2880 x 1800) 400 nits, 100% DCI P3, Eyesafe® certified low blue light, antiglare, antireflective, antismudge</li>
              <li> 14″ 2.2K (2240 x 1400) IPS, 300 nits, 100% sRGB, antiglare</li>
              <li>14″ WUXGA (1920 x 1200) IPS, low power, PrivacyGuard* touchscreen, 500 nits, antiglare, TÜV ePrivacy certified</li>
            </ul>
            <li>Memory</li>
               <ul><li> Up to 64GB LPDDR5</li></ul>
               <li>Storage</li>
               <ul><li> Up to 2TB PCIe NVMe SSD Gen 4 Performance</li></ul>
        </ol>
     </p>
    </div>
</section>
      </main>
      <?php require_once('footer.php');?>
    <script>
        var mainimg=document.getElementById("mainimg");
        var smallimg=document.getElementsByClassName("small-img");

        smallimg[0].onclick=function(){
            mainimg.src=smallimg[0].src;
        }
        
        smallimg[1].onclick=function(){
            mainimg.src=smallimg[1].src;
            
        }
        
        smallimg[2].onclick=function(){
            mainimg.src=smallimg[2].src;
            
        }
        
        smallimg[3].onclick=function(){
            mainimg.src=smallimg[3].src;
            
        }
        </script>
</body>
</html>