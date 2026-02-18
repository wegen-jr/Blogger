<?php
    session_start();
    include "database.php";
    if (!isset($_SESSION['user_id'])) {
    
    // 3. If missing, kick them out to the login page
    header("Location: loginForm.php"); 
    
    // 4. CRITICAL: Stop the script immediately!
    exit(); 
}
if(isset($_POST['logout'])){
   echo" <script> alert('are you sure you want to log out?'); </script>";
    session_destroy();
    header("Location: loginForm.php");
    exit;
}
if(isset($_POST['searchBtn'])){
$search = $_POST['search'] ?? "";
}
$sql = "SELECT p.fullname 
        FROM profiles p
        JOIN authentication a ON p.email = a.email
        WHERE a.email = ?";
try{
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $_SESSION['email']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $fullname = $row['fullname']; 
} else {
   echo "<script>alert('User profile not found');</script>";
}
$stmt->close();
}catch(mysqli_sql_exception $e){
    echo "<script>alert('" . addslashes($e->getMessage()) . "');</script>";
}
$sql2="select profile_picture,bio from profiles where email=?";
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

        // bio (with default fallback)
    $bio = !empty($row2['bio'])? $row2['bio'] : "No bio yet";
  $stmt2->close();
    } else {
    $profilePicture = "assets/account.svg";
}
}catch(mysqli_sql_exception $e){
    echo "<script>alert('" . addslashes($e->getMessage()) . "');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900">
    <div class="bg-blue-900 grid grid-cols-2 items-center justify-center h-16 w-full px-8 shadow-lg sticky top-0">
         <div class="flex items-center">
            <img src="assets/pageLogo.png" alt="" class="w-12 h-12 rounded-lg">
            <form action="<?php echo $_SERVER['PHP_SELF']?> " method="post" class="flex items-center">
              <input type="text" name="search" placeholder="Search Bloger..." class="ml-4 px-3 py-1 rounded-lg bg-blue-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <button type="submit" name="searchBtn" ><img src="assets/search-svgrepo-com.svg" alt="search icon" class="w-8 h-8 shadow-lg mx-2 my-2 rounded-full "></button>
            </form>
         </div>
       <div class="flex gap-20 items-center justify-end">
             <div><a href="homePage.php"><img src="assets/home-svgrepo-com.svg" alt="" class="w-8 rounded-lg"></a></div>
            <div><a href="post.php"><img src="assets/blogger-svgrepo-com.svg" alt="" class="w-8 rounded-lg"></a></div>
            <div><a href="account.php"><img src="<?php echo"$profilePicture"  ?>" alt="" class="w-12 h-12 rounded-full"></a></div>
       </div> 
    </div>
    <div class="flex justify-end ">
       <div class="border-r-4 border-solid border-blue-900 p-5 w-1/4 flex flex-col items-center fixed top-16 left-0 h-full">
          <div class="border border-solid flex flex-col items-center justify-center p-5 rounded-lg w-full mt-20"> 
             <div>
                <img src="<?php echo"$profilePicture"  ?>" alt="profile picture" class="w-48 h-48 rounded-full object-cover shadow-lg">
            </div> 
            <div class="mt-4 ">
                <h2 class="text-white text-lg font-semibold capitalize"><?php echo $fullname; ?></h2>
                <p class="text-gray-400 capitalize"><?php echo $bio; ?></p>  
            </div>
            <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post"       onsubmit="return confirm('Are you sure you want to log out?');">
             <button type="submit" name="logout" class="px-3 text-white font-bold bg-blue-600 rounded rounded-lg shadow-lg shadow-blue-500/50  transition delay-150 duration-300 ease-in-out hover:-translate-x-1 hover:scale-110 hover:bg-blue-700 my-8">Log out</button>
            </form> 
          </div>  
       </div>
       <div class="flex flex-col items-center w-3/4">
            <div class="max-w-sm bg-gray-900 rounded-lg shadow-lg overflow-hidden">
  
<div class="flex flex-col items-center mt-10 gap-6">

<?php
if(!empty($search)){

    // Search similar names
    $searchTerm = "%" . $search . "%";

    $sql = "SELECT posts.*, profiles.fullname
            FROM posts
            JOIN profiles ON posts.email = profiles.email
            WHERE profiles.fullname LIKE ?
            ORDER BY posts.id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $searchTerm);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

} else {

    // Show all posts if no search
    $sql = "SELECT posts.*, profiles.fullname
            FROM posts
            JOIN profiles ON posts.email = profiles.email
            ORDER BY posts.id DESC";

    $result = $conn->query($sql);
}

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
?>
    <div class="p-4 rounded-lg w-96 shadow-lg text-gray-300 font-medium ">
        <div class="bg-gray-800 w-full h-64 rounded-lg">

          <img src="<?php echo $row['image']; ?>" class="w-full h-64 rounded mb-3">              
        </div>
       
             <div class="bg-black text-white p-3 rounded-lg mt-2 font-bold overflow-hidden break-words whitespace-normal">
                 <p class="text-sm text-gray-500 mb-2">
                  <?php echo $row['captionText']; ?>
                </p>  
                   <p class="capitalize"><?php echo $row['fullname']; ?></p>
             </div>
    </div>
<?php
    }
} else {
    echo "No posts yet.";
}
?>

</div>

</div>
       </div>
    </div>
</body>
    <script src="upload.js" ></script>
</html>