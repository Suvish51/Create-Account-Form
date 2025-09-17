<!DOCTYPE html>
<?php
include'Connection.php';
if(isset($_POST['signup_btn'])){
    $username=mysqli_real_escape_string($con,$_POST['username']);
    $email=mysqli_real_escape_string($con,$_POST['email']);
    $password=mysqli_real_escape_string($con,$_POST['password']);
    $repassword=mysqli_real_escape_string($con,$_POST['repassword']);
    if(empty($username))
      {
        $error="username field is required";
    }
    elseif(empty($email))
      {
                $error="email field is required";
    }
    elseif(empty($password))
      {
                      $error="password field is required";


    }
    elseif(($password!=$repassword))
      {
                      $error="password not match";

    }
    elseif(strlen($username) < 3 || strlen($username) > 30) {
    $error = "Username must be between 3 to 30 characters";
} elseif(strlen($password)<6 ){
    $error = "password must be 8 characters";
}
else{
  $check_email="SELECT * from student WHERE email='$email'";
  $data=mysqli_query($con,$check_email);
  $result=mysqli_fetch_array($data);
  if($result>0){
    $error="Email alredy exist";
  }
  else{
    $pass=md5($password);
    $insert="INSERT INTO student(username,email,password) Values('$username','$email','$pass')";
    $q=mysqli_query($con,$insert);
    if($q){
      $success="your acount has been created successfully";

    }
  }
}

}

// <----HTML Part----->


?>
<html>
<head>
   
    <title>signup</title>
    <meta name="description" content=" Ragister your account">
    <link rel= "stylesheet" type="text/css" href="style.css">
    <meta name="viewport" content="width=device-width,intial-scale=1.0">
</head>
<body>
    <div class="signup">
    
        <form action=""  method="post">
          <p style="color:red">
    <?php
    if(isset($error))
        echo"$error";
    ?>
    </p>
     <p style="color:green">
    <?php
    if(isset($success))
        echo"$success";
    ?>
    </p>
    <h3>Create Account</h3>
            <input type="text" name="username" placeholder="Enter Your username" value="<?php 
            if(isset($error))
              {
                echo $username;
              }?>">
            <input type="email" name="email" placeholder="Enter Your email"value="<?php 
            if(isset($error))
              {
                echo $email;
              }?>">
            
            <input type="password" name="password" placeholder=" Enter Your password" >
              
            <input type="password" name="repassword" placeholder="Enter re-password">
            
            <input type="submit" name="signup_btn" value="signup">



        </form>
    </div>
    
</body>
</html>