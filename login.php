
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- link pemanggil css -->
     <link rel="stylesheet" href="login.css">
</head>
<body>

    <!--pembungkus from login -->
    <div class="login-container">
       <h2>login</h2>
       
       <form action="login_process.php" method="POST" class="login-form">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" placeholder="username" required>
        <label for="password">Passwowrd:</label>
        <input type="password" id="password" name="password" placeholder="password" required>
        <!-- tombol untuk login -->

        <button type="submit">masuk</button>
       </form>

    </div>
</body>