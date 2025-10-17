<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Wordle Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Lekton&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/mystyles.css" rel="stylesheet" />
    <link href="css/wordle.css" rel="stylesheet" />
</head>
<body>
    <!-- Navigation-->
    <?php 
        $navPath = __DIR__ . '/include/navigation.php';
        if (file_exists($navPath) && is_readable($navPath)){
            include $navPath;
        } else {
            echo 'Navigace neni dostupna.';
        }
    ?>

    <!-- Game Board -->
    <div id="wordle-container">
        <div id="board">
            <!-- Dynamic game rows will be added here by JavaScript -->
        </div>
        <div id="keyboard">
            <!-- Dynamic keyboard will be added here by JavaScript -->
        </div>
    </div>

    <!-- Footer-->
    <?php 
        $footerPath = __DIR__ . '/include/footer.php';
        if (file_exists($footerPath) && is_readable($footerPath)){
            include $footerPath;
        } else {
            echo 'Footer neni dostupny.';
        }
    ?>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
    <!-- Wordle Game JS-->
    <script src="js/wordle.js"></script>
</body>
</html>
