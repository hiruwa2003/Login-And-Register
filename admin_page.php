<?php
session_start();
if(!isset($_SESSION['email'])) {
     header("Location : index.php");
     exit();
}


if (file_exists(__DIR__ . '/config.php')) {
	require_once __DIR__ . '/config.php';
}


if (empty($_SESSION['email'])) {
	header('Location: index.php');
	exit();
}


$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
?>


<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<title>Admin Page</title>
		<link rel="stylesheet" href="style.css" />

	</head>
	<body style="background: #fff;">
  
      <div class="box">
		 <h1>Welcome, <span><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></span></h1>
         <p>This is an <span>admin</span> page</p>
         <button onclick = "window.location.href='logout.php'">Logout</button>
      </div>
     
</body>
</html>