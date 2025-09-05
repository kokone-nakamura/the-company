<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

</head>

<body class="bg-light">
    <form action="../actions/login.php" method="post" class="border rounded-3 w-25 mx-auto my-4 p-4 bg-white">
        <h1 class="display-6 text-center mb-5">LOGIN</h1>

        <input type="text" name="username" id="username" placeholder="USERNAME" required maxlength="50" class="form-control mb-2">
        <input type="password" name="password" id="password" placeholder="PASSWORD" required minlength="8" class="form-control mb-5">

        <button type="submit" class="btn btn-primary w-100 mb-3">Log in</button>
        <p class="text-center">
            <a href="register.php">Create Account</a>
        </p>

    </form>
    
</body>
</html>