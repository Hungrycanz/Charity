<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);
$conn=new mysqli("localhost", "root", "","charity");
if($conn->connect_error){
  die("connection failed". $conn->connect_error);
}

if($_SERVER['REQUEST_METHOD']==='POST'){

if(isset($_POST['signin'])){
  $email=$_POST['email'];
  $password=$_POST['password'];
  $mt=$conn->prepare(query: 'SELECT id, name, password, role FROM donors WHERE email=?');
  $mt->bind_param('s', $email);
  $mt->execute();
  $mt->bind_result($id, $name, $hashed_password, $role);
  if($mt->fetch() && password_verify($password, $hashed_password)){
    //echo "Login successful";
   $_SESSION['id']=$id;
   $_SESSION['role']=$role;
   $_SESSION['name']=$name;
   header("Location: charity.php");
   exit;
    
}
else{
  echo "Login failed";
}
$mt->close();

}

elseif(isset($_POST['register'])){
    $name=trim($_POST['name']??'');
    $email=$_POST['email'];
    $password0=$_POST['password'];
    $password1=$_POST['confirm_password'];

    if($password0!==$password1){
      header("Location: form.php?error=passwordnomatch#register");
      exit();
    }

    $password=password_hash($password0, PASSWORD_DEFAULT);

    $role=$_POST['role'];

    if(empty($name)){
      die("Full name cannot be empty.");
    }

    $mt=$conn->prepare('INSERT INTO donors(name,email,password,role) VALUES(?,?,?,?)');
    $mt->bind_param('ssss', $name, $email, $password, $role);
    if($mt->execute()){
      //echo "registration successful";
       echo "<script>alert('Registration successful. Please sign in.');
      window.location.href='form.php';
      </script>";
    }else{ 
      
      if($conn->errno==1062){
      echo "<script>alert('Username already exists!'); window.location.href='form.php#';</script>";
    }
      else {echo "<script>alert('Something went wrong');</script>";
      
    }
    }

    $mt->close();
  } 
}

$conn->close()
?>