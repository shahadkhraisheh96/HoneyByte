<?php 
        require_once("connection.php");
        
        if(isset($_POST['signup-btn'])){
           $userName=$_POST['username'];
           $_SESSION['userName']=$userName;
           $password=$_POST['password'];
           $email=$_POST['email'];
            $pdoQuery="INSERT INTO useri_info( user_name,user_email,user_pass) 
            VALUES (:uname, :em,:passW)";
            $pdoResult=$pdo->prepare($pdoQuery);
            $pdoExec=$pdoResult->execute(array(
            ':uname'=>$_POST['username'],
            ':em'=>$_POST['email'],
            ':passW'=>$_POST['password']));
        
            if($_POST['password']==$_POST['con-password']){
                header('location:userinfo.php');
            }
            else{
                echo "<script>window.alert('Your Password is incorrect');</script>";
        
            }}
        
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
    <?php require_once 'header.php'?>
  
   <main>
  <div class="conrainer">
    <div class="row">
    <div class="col-md-4 offset-md-4 form-div"> 

    <form method="post" action="user.php">
   <h3 class="text-center">Register</h3>
   <div class="form-group">
    <label>Username
        <input type="text"name="username" class="form-control-lg" required>
    </label>
   </div>
   <div class="form-group">
    <label>Email
        <input type="email"name="email" class="form-control-lg" required>
    </label>
   </div>
   <div class="form-group">
    <label>Password
        <input type="password"name="password" class="form-control-lg" required>
    </label>
   </div>
   <div class="form-group">
    <label>confirm Password
        <input type="password"name="con-password" class="form-control-lg" required>
    </label>
   </div>
   <div class="form-group">
        <button type="submit"name="signup-btn" class="sign-btn">sign up</button>
   </div>
  
  </form>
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