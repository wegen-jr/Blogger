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
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_SESSION['email'];
    $bio = $_POST["bio"] ?? "";
    $fullname = $_POST["fullname"] ?? "";
    $imageUploaded = isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK;

    // collect errors instead of killing the script
    $errors = [];

    // require at least one of image or bio
    if (!$imageUploaded && empty($bio) && empty($fullname)) {
        $errors[] = 'Please provide either image or bio or fullname to update.';
    }

    $dbPath = null;

    // ======================
    // HANDLE IMAGE (if uploaded)
    // ======================
    if ($imageUploaded) {

        $file = $_FILES["image"];
        $fileName = $file["name"];
        $tempName = $file["tmp_name"];
        $fileSize = $file["size"];

        // validate type
        $allowed = ["jpg", "jpeg", "png"];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = 'Invalid file type. Only JPG, JPEG, PNG allowed.';
            $imageUploaded = false;
        }

        if ($fileSize > 10000000) {
            $errors[] = 'File too large. Max 10MB.';
            $imageUploaded = false;
        }

        $targetDir = __DIR__ . '/profiles/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        $newName = uniqid() . '.' . $ext;

        $fullPath = $targetDir . $newName; // server path
        $dbPath = "profiles/" . $newName;  // store in DB

        if ($imageUploaded && !move_uploaded_file($tempName, $fullPath)) {
            $errors[] = 'Failed to upload image.';
            $imageUploaded = false;
        }
    }

    // move validation errors into $serverErrors and only run DB update when there are none
    $serverErrors = array_merge($serverErrors, $errors);
    if (empty($serverErrors)) {
        // ======================
        // UPDATE DATABASE (only changed fields)
        // ======================
        try {

            if ($imageUploaded && !empty($bio)) {
                $sql = "UPDATE profiles SET profile_picture=?, bio=? WHERE email=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "sss", $dbPath, $bio, $email);

            } elseif ($imageUploaded) {
                $sql = "UPDATE profiles SET profile_picture=? WHERE email=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $dbPath, $email);

            } elseif (!empty($bio)) {
                $sql = "UPDATE profiles SET bio=? WHERE email=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $bio, $email);
            }
            elseif (!empty($fullname)) {
                $sql = "UPDATE profiles SET fullname=? WHERE email=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $fullname, $email);
            }
            if (isset($stmt)) {
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $serverMessages[] = 'Profile updated successfully!';
            }

        } catch(mysqli_sql_exception $e) {
            $serverErrors[] = $e->getMessage();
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
    <title>Acoount</title>
     <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900">
    <div>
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
        <div class="flex flex-col items-center justify-center mt-10 text-white ">
           <form action="<?php echo $_SERVER['PHP_SELF']?>" method="POST" enctype="multipart/form-data">
                  <img id="profile_preview" class="rounded-lg  mb-4 w-64 h-40">
                  <label class="bg-blue-600 text-white px-4 py-2 rounded cursor-pointer mb-4 hover:bg-blue-700 shadow-lg shadow-blue-500/50 overflow-hidden">
                    <input type="file" name="image"
                    accept="image/*"
                    onchange="previewProfileImage(event)"
                    class="block mb-4 hidden">
                     Upload Profile Picture
                  </label>
                <div class="my-5">
                 <label class="block text-gray-200 mb-1" for="fullname">Full Name</label>
                 <input type="text" id="fullname" name="fullname" placeholder="Your Name" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>            
                  <textarea name="bio"
                    placeholder="Write some bio"
                     class="w-full p-3 rounded bg-gray-800 mb-4 mt-4"></textarea>
             <button type="submit"
              class="bg-blue-600 w-full py-2 font-bold rounded hover:bg-blue-700 rounded-lg shadow-lg shadow-blue-500/50">
               Update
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