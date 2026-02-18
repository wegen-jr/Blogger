<?php
    session_start();
    
include("database.php");

$error="";
if(isset($_SESSION['serverMessage'])){
  echo "<script>alert('" . addslashes($_SESSION['serverMessage']) . "');</script>";
  unset($_SESSION['serverMessage']);
}
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="select* from authentication where email='$email'";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0 ){
        $row=mysqli_fetch_assoc($result);
        $dbPass=$row['password'];
        if(password_verify($password,$dbPass)){
                $_SESSION['user_id']=$row['id'];
                $_SESSION['email']=$row['email'];
        header("Location: homePage.php");
        exit;
        }else{
            $error="password is incorrect";
        }

    }else{
        $error="No user found with this email";
        
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen">

  <!-- Login Card -->
  <div class="bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md p-8">
    
    <!-- Logo -->
    <div class="flex justify-center mb-6">
      <img src="assets/nLogo.png" alt="BLOG Logo" class="w-20 h-auto rounded-lg shadow-lg">
    </div>

    <!-- Welcome Text -->
    <h2 class="text-2xl text-white font-bold text-center mb-4">Welcome Back!</h2>
    <p class="text-gray-300 text-center mb-6">
      Log in to continue exploring stories, ideas, and insights.
    </p>
    <?php if(!empty($error)): ?>
        <span class="text-red-600 p-3  mb-4 text-center">
        <?php echo $error; ?>
    </span>
    <?php endif; ?> 
 <!-- Form -->
    <form class="space-y-5" action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
      <div>
        <label class="block text-gray-200 mb-1" for="email">Email</label>
        <input type="email" id="email" placeholder="you@example.com" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" name="email">
      </div>

      <div>
        <label class="block text-gray-200 mb-1" for="password">Password</label>
        <input type="password" id="password" placeholder="********" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" name="password">
      </div>

      <button type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition-colors duration-300" name="login">
        Login
      </button>
      <p class="text-center"><a href="passwordReset.php" class="text-blue-500 hover:text-blue-400 font-semibold">forgot password?</a></p>
    </form>

    <!-- Create Account Link -->
    <p class="text-gray-400 text-center mt-5">
      Don't have an account? 
      <a href="createAccount.php" class="text-blue-500 hover:text-blue-400 font-semibold">Create Account</a>
    </p>

    <!-- Divider -->
    <div class="flex items-center my-6">
      <hr class="flex-grow border-gray-700">
      <span class="mx-3 text-gray-500">or</span>
      <hr class="flex-grow border-gray-700">
    </div>

    <!-- Social Login Buttons (Optional) -->
    <div class="flex gap-4">
      <button class="flex-1 py-2 bg-red-600 hover:bg-red-700 rounded-lg text-white font-semibold transition-colors duration-300">
        Google
      </button>
      <button class="flex-1 py-2 bg-blue-800 hover:bg-blue-900 rounded-lg text-white font-semibold transition-colors duration-300">
        Facebook
      </button>
    </div>

  </div>
</body>
</html>