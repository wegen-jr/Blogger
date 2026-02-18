<?php 
    session_start();
    if (!isset($_SESSION['user_id'])) {  
        // 3. If missing, kick them out to the login page
        header("Location: loginForm.php"); 
        // 4. CRITICAL: Stop the script immediately!
        exit(); 
    }
include "database.php";

// server->client messaging
$serverErrors = [];
$serverMessages = [];

// Error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
  $caption = $_POST["caption"] ?? "";

    $email = $_SESSION['email'];
    $file     = $_FILES["image"];
    $fileName = $file["name"];
    $tempName = $file["tmp_name"];
    $fileSize = $file["size"];
    $fileError = $file["error"];

    // collect validation errors instead of dying
    $errors = [];

    if ($fileError !== UPLOAD_ERR_OK) {
        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
            UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds the MAX_FILE_SIZE directive specified in the HTML form.',
            UPLOAD_ERR_PARTIAL     => 'The uploaded file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE     => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR  => 'Missing a temporary folder.',
            UPLOAD_ERR_CANT_WRITE  => 'Failed to write file to disk.',
            UPLOAD_ERR_EXTENSION   => 'A PHP extension stopped the file upload.'
        ];
        $errors[] = isset($uploadErrors[$fileError]) ? $uploadErrors[$fileError] : 'Unknown upload error.';
    }

    // Validate file type
    $allowed = ["jpg", "jpeg", "png", "gif"];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        $errors[] = 'Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.';
    }

    // Validate size (10 MB max)
    if ($fileSize > 10000000) {
        $errors[] = 'File too large. Maximum size is 10 MB.';
    }

    $targetDir = __DIR__ . '/uploads/';
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

    $newName = uniqid() . '.' . $ext;

  $fullPath = $targetDir . $newName;  // absolute path for moving
  $dbPath = "uploads/" . $newName;    // relative path for database and HTML

    // if there were validation errors, push to serverErrors and skip moving/DB
    if (!empty($errors)) {
        $serverErrors = array_merge($serverErrors, $errors);
    } else {
        if (move_uploaded_file($tempName, $fullPath)) {
          $sql="INSERT INTO posts (email, image, captionText) VALUES (?, ?, ?)";
          try{
            $stmt = mysqli_prepare($conn,$sql);
            mysqli_stmt_bind_param($stmt, "sss", $email, $dbPath, $caption);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $serverMessages[] = 'Post created successfully!';
          } catch(mysqli_sql_exception $e){
              $serverErrors[] = $e->getMessage();
          }
        } else {
          $serverErrors[] = 'Failed to move uploaded file.';
        }
    }
}
$sql2="select profile_picture from profiles where email=?";
try{
  $stmt2 = mysqli_prepare($conn, $sql2);
  mysqli_stmt_bind_param($stmt2, "s", $_SESSION['email']);
  mysqli_stmt_execute($stmt2);
  $result2 = mysqli_stmt_get_result($stmt2);
  if ($result2 && mysqli_num_rows($result2) > 0) {
    $row2 = mysqli_fetch_assoc($result2);

    if (!empty($row2['profile_picture'])) {
        $profilePicture = $row2['profile_picture'];
    } else {
        $profilePicture = "assets/account.svg"; // default
    }
  $stmt2->close();
    } else {
    $profilePicture = "assets/account.svg";
}
}catch(mysqli_sql_exception $e){
  $serverErrors[] = $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

<!-- Navbar -->
    <div class="bg-blue-900 grid grid-cols-2 items-center justify-center h-16 w-full px-8 shadow-lg sticky top-0">
         <div >
            <img src="assets/pageLogo.png" alt="" class="w-12 h-12 rounded-lg">
         </div>
       <div class="flex gap-20 items-center justify-end">
             <div><a href="homePage.php"><img src="assets/home-svgrepo-com.svg" alt="" class="w-8 rounded-lg"></a></div>
            <div><a href="post.php"><img src="assets/blogger-svgrepo-com.svg" alt="" class="w-8 rounded-lg"></a></div>
            <div><a href="account.php"><img src="<?php echo"$profilePicture"  ?>" alt="" class="w-12 h-12 rounded-full"></a></div>
       </div> 
    </div>

<!-- Create Post Card -->
<div class="flex justify-center mt-10">
  <div class="bg-gray-800 p-6 rounded-lg overflow-hidden shadow-lg w-96">

    <h2 class="text-lg font-bold mb-4">Create Post</h2>

    <form action="post.php" method="POST" enctype="multipart/form-data">
      <img id="preview" class="rounded-lg  mb-4">
    <label class="block mb-2 bg-blue-500 rounded p-2 hover:bg-blue-700 shadow-lg shadow-blue-500/50 cursor-pointer ">
      <input type="file" name="image"
      accept="image/*"
      onchange="previewImage(event)"
      width="360" height="240"
      multiple
      class="block mb-4 hidden">
      Select an image to post
    </label>

      <textarea name="caption"
      placeholder="Write a caption..."
      class="w-full p-3 rounded bg-gray-700 mb-4"></textarea>

      <button type="submit"
      class="bg-blue-600 w-full py-2 rounded hover:bg-blue-700 font-fold rounded-lg shadow-lg shadow-blue-500/50 font-bold">
        Post
      </button>

    </form>

  </div>
</div>
</body>
  <script>
    window.serverErrors = <?php echo json_encode($serverErrors ?? []); ?>;
    window.serverMessages = <?php echo json_encode($serverMessages ?? []); ?>;
  </script>
   <script src="upload.js"> </script>
</html>