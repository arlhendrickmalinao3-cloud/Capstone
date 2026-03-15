<?php
session_start();

$errors = ['login' => $_SESSION['login_error'] ?? ''];

$active_form = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error){
    return !empty($error) ? "<p class='error-message'>$error</p>" : "";
}
function isActiveForm($formName,$activeForm){
    return $formName === $activeForm ? "active" : "";
}
?>

<!DOCTYPE html>   
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

</head>
<body> 
    <div class="wrapper">
<div class="form-box <?=isActiveForm('login', $active_form)?>" id="login-form">
    <form action="login.php" method="post">
        <h2>Login</h2>
        <?=showError($errors['login'])?>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>

         
    </form>
        
       
    </div>
<script src="script.js"></script>
    
</body>
</html>