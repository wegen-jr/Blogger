<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in page</title>
    <link rel="stylesheet" href="style.css">
    <script  src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class=" bg-gray-900"> 
    <div id="login-container"class=" grid grid-cols-2 items-center justify-center h-screen w-full">
            <div>
                <h1 class="text-4xl tracking-widest text-9xl text-white font-bold text-center py-4 font-serif shadow-lg">BLOGGER</h1>
            </div>
    <div id="image-container" class="w-128 h-64 ">

            <img src="assets/loginImage.jpg" alt="blog image" class="w-full h-full rounded-lg shadow-lg text-white">
             <p class="text-gray-300 py-4 font-serif ">Welcome back! Log in or create account to continue exploring stories, ideas, and insights.</p>
            <div class="flex items-center justify-center ">
                <button class="bg-blue-600 text-white font-bold font-serif w-28 h-10 rounded-lg mx-5">
                    <a href="loginForm.php">Login</a>
                </button>
                <button class="bg-blue-600 text-white font-bold font-serif w-28 h-10 rounded-lg mx-5">
                    <a href="createAccount.php">create account</a>
                </button>
            </div>
         </div>
    </div>
</body>
</html>