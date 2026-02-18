<?php
session_start();
include("database.php");

if(isset($_POST['signUp'])){

    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $date = $_POST['birthDate'];
    $sex = $_POST['sex'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // check password match
    if($password != $confirmPassword){
        echo "<script>alert('Password mismatch');</script>";
        exit;
    }

    // check existing email
    $sql = "SELECT * FROM profiles WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        echo "<script>alert('User already exists with this email');</script>";
        exit;
    }

    // hash password
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    // insert user
    $sql1 = "INSERT INTO profiles(fullname,email,birthDate,gender)
             VALUES('$name','$email','$date','$sex')";

    $sql2 = "INSERT INTO authentication(email,password)
             VALUES('$email','$hashed')";

    if(mysqli_query($conn,$sql1) && mysqli_query($conn,$sql2)){
        echo "<script>alert('Account created successfully! please login');</script>";
        header("Location: loginForm.php");
        exit;
    } else {
        echo "<script>alert('Something went wrong');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Create Account</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen">

  <!-- Create Account Card -->
  <div class="bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md p-8">
    
    <!-- Logo -->
    <div class="flex justify-center mb-6">
      <img src="assets/nLogo.png" alt="BLOG Logo" class="w-20 h-auto">
    </div>

    <!-- Welcome Text -->
    <h2 class="text-2xl text-white font-bold text-center mb-4">Create Your Account</h2>
    <p class="text-gray-300 text-center mb-6">
      Join our community to start sharing your ideas and stories.
    </p>

    <!-- Form -->
    <form action="<?php echo $_SERVER['PHP_SELF']  ?>" method="post" class="space-y-5">
      <div>
        <label class="block text-gray-200 mb-1" for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" placeholder="Your Name" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-200 mb-1" for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label class="block text-gray-200 mb-1" for="birthDate">Birth Date</label>
        <input type="date" id="date" name="birthDate" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label class="block text-gray-200 mb-1" for="email">Gender</label>
           <span class=" text-gray-200 mb-3">  Male: </span>
        <input type="radio" id="sex" name="sex" value="male" required>
             <span class=" text-gray-200 mb-3">Female: </span>       
        <input type="radio" id="sex" name="sex" value="female" required>
      <div>
        <label class="block text-gray-200 mb-1" for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="********" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-200 mb-1" for="confirm-password">Confirm Password</label>
        <input type="password" id="confirm-password" name="confirmPassword" placeholder="********" required
               class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <button type="submit" name="signUp"
              class="w-full bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 rounded-lg transition-colors duration-300 my-3">
        Create Account
      </button>
    </form>

    <!-- Login Link -->
    <p class="text-gray-400 text-center mt-5">
      Already have an account? 
      <a href="loginForm.php" class="text-blue-500 hover:text-blue-400 font-semibold">Log In</a>
    </p>

  </div>

</body>
</html>