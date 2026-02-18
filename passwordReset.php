<?php
session_start();
include("database.php");
$error="";
if(isset($_POST['reset'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirmPassword=$_POST['confirmPassword'];

    if($password !== $confirmPassword){

        $error = "Passwords do not match";
    } else {
        $sql="SELECT * FROM authentication WHERE email='$email'";
        $result=mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0 ){
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $updateSql = "UPDATE authentication SET password='$hashedPassword' WHERE email='$email'";
            if(mysqli_query($conn, $updateSql)){
                $_SESSION['serverMessage'] = 'Password reset successfully!';
                header("Location: loginForm.php");
                exit;
            } else {
                $error = "Error updating password: " . mysqli_error($conn);
            }
        } else {
            $error = "No user found with this email";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reset password</title>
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
    <?php if(!empty($error)): ?>
        <span class="text-red-600 p-3  mb-4 text-center">
        <?php echo $error;?>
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
        <label class="block text-gray-200 mb-1" for="password">New Password</label>
        <input type="password" id="password" placeholder="********" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" name="password">
      </div>
      <div>
        <label class="block text-gray-200 mb-1" for="password">Confirm Password</label>
        <input type="password" id="password" placeholder="********" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" name="confirmPassword">
      </div>
      
      <button type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition-colors duration-300" name="reset">
        reset
      </button>
    </form>

    <!-- Create Account Link -->
    <p class="text-gray-400 text-center mt-5">
      Don't have an account? 
      <a href="createAccount.php" class="text-blue-500 hover:text-blue-400 font-semibold">Create Account</a>
    </p>
  </div>
</body>
    <script>
        window.serverErrors = <?php echo json_encode($serverErrors ?? []); ?>;
        window.serverMessages = <?php echo json_encode($serverMessages ?? []); ?>;
    </script>
    <script src="upload.js"> </script>
</html>