<?php session_start();?>




<div class="navbar navbar-expand navbar-dark bg-dark mb-5">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand">
            <h1 class="h4">The Company</h1>
        </a>
        <div class="navbar-nav">
            <span class="navbar-text"><?= $_SESSION['full_name']?></span>
            <form action="../action/logout.php" method="post" class="d-flex ms-2">
                <button type="submit" class="bg-transparent text-danger border-0">Log out</button>
            </form>

        </div>
    </div>
</div>