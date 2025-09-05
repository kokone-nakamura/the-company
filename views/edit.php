<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
    <?php
    include "nav.php";
    require "../classes/User.php";

    $obj = new User;
    $user = $obj->find($_GET['id'])



    ?>


    <div class="container">
        <div class="w-50 mx-auto">
            <form action="../actions/edit.php" method="post" enctype="multipart/form-data">
                <h2 class="h4 text-center mb-3">EDIT USER</h2>

                <!-- icon/phto -->
                <?php if($user['photo']) { ?>
                    <img src="../assets/images/<?= $user['photo']?>" alt="" class="edit-photo d-block mx-auto">
                <?php } else { ?>
                    <i class="fa-solid fa-user text-secondary d-block text-center edit-icon"></i>
                <?php } ?>

                <input type="file" name="photo" id="photo" class="form-control w-auto mb-3 mx-auto mt-2">

                <!-- first name -->
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" name="first_name" id="first_name" required maxlength="50" value="<?= $user['first_name'] ?>" class="form-control mb-3">

                <!-- last name -->
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" id="last_name" required maxlength="50" value="<?= $user['last_name'] ?>" class="form-control mb-3">

                <label for="username" class="form-label fw-bold">Username</label>
                <input type="text" name="username" id="username" required maxlength="50" value="<?= $user['username'] ?>" class="form-control mb-4">

                <div class="text-end">
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-warning px-5 ms-1">Save</button>

                </div>
                


            </form>
        </div>
    </div>






    
</body>
</html>