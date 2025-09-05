<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

     <!-- Bootstrap CSS v5.2.1 -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

</head>

<body class="bg-light">
    <form action="../actions/register.php" method="post" class="border rounded-3 w-25 mx-auto my-4 p-5 bg-white">
        <h1 class="display-6 text-center mb-5">REGISTER</h1>

        <!-- first name -->
         <label for="firs_name" class="form-label">Frist name</label>
         <input type="text" name="first_name" id="first_name" required maxlength="50" class="form-control mb-3">

         <!-- last name -->
         <label for="last_name" class="form-label">Last name</label>
         <input type="text" name="last_name" id="last_name" required maxlength="50" class="form-control mb-3">

         <!-- username -->
         <label for="username" class="form-label fw-bold">Username</label>
         <input type="text" name="username" id="username" required maxlength="50" class="form-control mb-3">

         <!-- password -->
         <label for="password" class="form-label fw-bold">Password</label>
         <input type="password" name="password" id="password" required minlength="8" maxlength="50" class="form-control mb-3">

         <p class="form-text">
            Password must be at least 8 characters long.
         </p>

         <button type="submit" class="btn btn-success w-100">Register</button>
         <p class="mb-0 text-center mt-3">
            Register already? <a href="index.php">Log in</a>.
         </p>
    </form>

    
</body>
</html>