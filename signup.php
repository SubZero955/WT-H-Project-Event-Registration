<?php
session_start();
// Login processing
if ($_POST && isset($_POST['username']) && isset($_POST['password'])) {
$username = $_POST['username'];
$password = $_POST['password'];
// Simple validation (in real app, check against database)
if ($username === 'admin' && $password === 'password123') {
$_SESSION['logged_in'] = true;
$_SESSION['username'] = $username;
$_SESSION['login_time'] = date('Y-m-d H:i:s');
header('Location: dashboard.php');
exit();
} else {
$error = "Invalid username or password";
}
}
?>
<!DOCTYPE html>

<html>
    <head>
        <link rel="stylesheet" type="text/css" href="Mid Task.css">
        <title>Event reg</title>
    </head>
    <body>
        <div class="signup">
        <form>

            <h1>Event Registration</h1>
            <h2>Sign up</h2>

            <label for="full-name">Full Name *</label><br>
            <input type="text" id="full-name" name="full-name" required><br><br>

            <label for="username">User Name *</label><br>
            <input type="username" id="username" name="username" required><br><br>

            <label for="email">Email *</label><br>
            <input type="email" id="email" name="email" required><br><br>

            <label for="phoneno">Phone No:</label><br>
            <input type="text" id="phone-no" name="phone-no" required maxlength="11"><br><br>

            
            <label for="password">Password *</label><br>
            <input type="password" id="password" name="password" required><br><br>

            <label for="event-selection">Event Select *</label><br>
            <select id="event-selection" name="event-selection" required>
              <option value="seminar">Seminar</option>
              <option value="concert">Concert</option>
              <option value="workshop">Workshop</option>
              <option value="conferance">Conferance</option>
            </select><br><br>          
        
            <button type="submit">Register</button>

   
          </form>

          <script src="Mid Task.js"></script>


    </body>
    <table>

    </table>
</html>