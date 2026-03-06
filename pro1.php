<!DOCTYPE html>
<html lang="en">
<head>
	<title>HoneyByte</title>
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
        <img width="513" height="400" id="mainimg" alt="" src="pc4.jpeg">
<div class="group-imgs">
     <div class="img-col">
        <img src="https://computermania-bd.b-cdn.net/wp-content/uploads/px-4-3.jpg"  width="120" height="120" class="small-img" alt="">
     </div>
     <div class="img-col">
        <img src="https://media.ldlc.com/r1600/ld/products/00/05/99/59/LD0005995968.jpg" width="120" height="120" class="small-img" alt="">
     </div>
     <div class="img-col">
        <img src="https://i.gadgets360cdn.com/products/large/Inspiron-16-2-in-1-Laptop-709x800-1681220550.jpg"  width="120" height="120"class="small-img" alt="">
     </div>
     <div class="img-col">
        <img src="https://m.media-amazon.com/images/I/41g8eVtxMtL.jpg"width="120" height="120"class="small-img" alt="">
     </div>
</div>
    </div>
    <div class="sin-pd">
        <h5>Laptop / Dell</h5>
        <h4> Inspiron 16 2-in-1 Laptop </h4>
        <h3><del >$1,299</del>$999 <button>  Add to cart</button></h3>
        <p>
            <ol>
                <li>Processor</li>
                <ul>
                  <li> 12th Gen Intel &reg; Core&trade; i5-127500H(18MB cache, 12 cores, 16 threads,up to 4.50GHz Turbo)</li>
                </ul>
                <li>Hard Drive</li>
                <ul><li>512 GB, M.2, PCIe NVMe, SSD</li></ul>
                <li>Operating System</li>
                <ul>
                    <li>Windows 11 Pro,English</li>
                </ul>
                <li>Video card</li>
                <ul>
                    <li>Intel&reg; Iris&reg; Xe Graphics</li>
                </ul>
                <li>Display</li>
                <ul><li>15.6", FHD+ 1920 x 1200, 60Hz, Non-Touch, Anti-Glare, 500 nit, InfinityEdge</li></ul>
                <li>Memory</li>
                   <ul><li> Up to 64GB LPDDR5</li></ul>
                   <li>Storage</li>
                   <ul><li> Up to 2TB PCIe NVMe SSD Gen 4 Performance</li></ul>
                   <li>Dimensions & Weight</li>
                   <ul>
                    <li>Height : 0.73 in. (18.54 mm)</li>
                    <li>Width: 13.56 in. (344.40 mm)</li>
                    <li>Depth: 9.06 in. (230.10 mm) </li>
                   </ul>
            </ol>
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