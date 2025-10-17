<?php
    session_start(); // Spusť session pro zjištění, zda je uživatel přihlášen

    // Zjisti, zda je uživatel přihlášen
    if (isset($_SESSION['user_nickname'])) {
        $user_display = $_SESSION['user_nickname'];
    } else {
        $user_display = 'nepřihlášen';
    }

    
?>

<nav class="navbar navbar-expand-lg navbar-orange bg-dark">
    <div class="container px-5">
        <div class="col-lg-1 form-check-inline"><img class="img-fluid rounded mb-5 mb-lg-0" src="favicon.ico" alt="..." /></div>
        <a class="navbar-brand" href="index.php">Mluvidlo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="dictionary.php">Dictionary</a></li>
                <li class="nav-item"><a class="nav-link" href="blog-post.php">Blog</a></li>
                <!-- <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdownBlog" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Blog</a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownBlog">
                        <li><a class="dropdown-item" href="blog-home.php">Blog Home</a></li>
                        <li><a class="dropdown-item" href="blog-post.php">Blog Post</a></li>       
                    </ul>
            -->
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdownPortfolio" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Register</a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownPortfolio">
                        <li><a  class="dropdown-item" href="userRegisterForm.php">Registration</a></li>
                        <li><a  class="dropdown-item" href="userLoginForm.php">Log in</a></li>
                        <li><a  class="dropdown-item" href="userLogout.php">Log out</a></li>
                    </ul>
                </li>
                <li class="nav-item"><span class="nav-link text-<?php echo isset($_SESSION['user_nickname']) ? 'success' : 'danger'; ?>"><?php echo $user_display; ?></span></li>
                
            </ul>

        </div>
    </div>
</nav>