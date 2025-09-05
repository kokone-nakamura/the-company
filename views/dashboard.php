<!doctype html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />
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
    $all_users = $obj->all();
    ?>

    <div class="container">
        <table class="table table-light w-50 mx-auto">
            <thead class="table-light">
                <tr>
                    <td></td>
                    <td>ID</td>
                    <td>First Name</td>
                    <td>Last Name</td>
                    <td>Username</td>
                    <td></td>
                </tr>
            </thead>
            <tbody>
                <?php while($user = $all_users->fetch_assoc()) {?>
                    <tr>
                        <!-- icon/photo -->
                        <td>
                            <?php if($user['photo']) { ?>
                                <img src="../assets/images/<?= $user['photo']?>" alt="" class="dashboard-photo">
                            <?php } else { ?>
                                <i class="fa-solid fa-user text-secondary dashboard-icon"></i>
                            <?php } ?>
                            
                        </td>

                        <!-- id, etc -->
                         <td><?= $user['id']?></td>
                         <td><?= $user['first_name']?></td>
                         <td><?= $user['last_name']?></td>
                         <td><?= $user['username']?></td>

                         <!-- buttons -->
                          <td>
                            <?php if($_SESSION['user_id'] == $user['id']) { ?>
                                <a href="edit.php?id=<?= $_SESSION['user_id']?>" class="btn btn-outline-warning">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>
                                <!-- edit.php?id=2 -->
                                <a href="delete.php" class="btn btn-outline-danger ms-1">
                                    <i class="fa-regular fa-trash-can"></i>
                                </a>
                            <?php } ?>
                          </td>

                    </tr>
                    
                <?php } ?>
            </tbody>
        </table>
    </div>










    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>
</html>