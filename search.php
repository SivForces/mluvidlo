<?php
require_once 'include/dbConnection.php';

$searchResults = [];
$searchQuery = '';

// Handle the search form submission
if (isset($_GET['word'])) { // changed 'search' to 'word' to match the form in dictionary.php
    $searchQuery = trim($_GET['word']);
    
    if (!empty($searchQuery)) {
        $query = "SELECT * FROM words WHERE word LIKE ? OR definition LIKE ?";
        $stmt = $conn->prepare($query);
        $likeSearchQuery = '%' . $searchQuery . '%';
        $stmt->bind_param('ss', $likeSearchQuery, $likeSearchQuery);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $searchResults[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Search Results - Your Dictionary</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://fonts.googleapis.com/css2?family=Lekton&display=swap" rel="stylesheet">
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/mystyles.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column">
    <main class="flex-shrink-0">
        <!-- Navigation-->
        <?php 
        $navPath = __DIR__ . '/include/navigation.php';
        if (file_exists($navPath) && is_readable($navPath)){
            include $navPath;
        } else {
            echo 'Navigace neni dostupna.';
        }
        ?>

        <!-- Language section-->
        <section class="bg-light py-5">
            <div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h1 class="fw-bolder">Search Results</h1>
                </div>
                <div class="text-center mb-4">
                    <form id="search-form" class="d-flex justify-content-center" method="GET" action="search.php">
                        <input type="text" name="word" id="search-input" class="form-control me-2" placeholder="Enter word..." value="<?php echo htmlspecialchars($searchQuery); ?>" />
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
                <!--Buttons -->
                <div class="text-center mb-7">
                    <?php 
                    if (isset($_SESSION['user_nickname'])) { 
                    ?>
                        <button id="add-word-btn" class="btn btn-orange" onclick="window.location.href='wordRegisterForm.php'">Přidat slovo</button>
                        <button id="edit-word-btn" class="btn btn-orange" onclick="editWord()">Upravit slovo</button>
                    <?php 
                    } else { 
                    ?>
                        <button id="add-word-btn" class="btn btn-secondary" disabled>Přidat slovo</button>
                        <button id="edit-word-btn" class="btn btn-secondary" disabled>Upravit slovo</button>
                    <?php 
                    } 
                    ?>
                </div>
                <div class="text-center mb-5">
                    <div id="search-result" class="fw-bold">
                        <?php
                        if (!empty($searchQuery)) {
                            if (!empty($searchResults)) {
                                echo "Search results for: <strong>" . htmlspecialchars($searchQuery) . "</strong>";
                            } else {
                                echo "No results found for: <strong>" . htmlspecialchars($searchQuery) . "</strong>";
                            }
                        } else {
                            echo "No search term entered.";
                        }
                        ?>
                    </div>
                </div>
                <div class="list-group">
                    <?php foreach ($searchResults as $wordDetails): ?>
                        <div class="list-group-item">
                            <h4><?php echo htmlspecialchars($wordDetails['word']); ?></h4>
                            <p><strong>Definition:</strong> <?php echo htmlspecialchars($wordDetails['definition']); ?></p>
                            <p><strong>Language:</strong> <?php echo htmlspecialchars($wordDetails['language']); ?></p>
                            <p><strong>Topics:</strong> <?php echo htmlspecialchars($wordDetails['topics']); ?></p>
                            <?php if (strpos($wordDetails['topics'], 'etymology') !== false): ?>
                                <p><strong>Etymology:</strong> <?php echo htmlspecialchars($wordDetails['etymologySection']); ?></p>
                            <?php endif; ?>
                            <?php if (strpos($wordDetails['topics'], 'pronunciation') !== false): ?>
                                <p><strong>Pronunciation:</strong> <?php echo htmlspecialchars($wordDetails['pronunciationSection']); ?></p>
                                <?php if (!empty($wordDetails['pronunciationSound'])): ?>
                                    <p><strong>Pronunciation Sound:</strong> <audio controls src="<?php echo htmlspecialchars($wordDetails['pronunciationSound']); ?>"></audio></p>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (strpos($wordDetails['topics'], 'conjugation') !== false): ?>
                                <p><strong>Conjugation:</strong> <?php echo htmlspecialchars($wordDetails['conjugationSection']); ?></p>
                            <?php endif; ?>
                            <?php if (strpos($wordDetails['topics'], 'reference') !== false): ?>
                                <p><strong>Reference:</strong> <?php echo htmlspecialchars($wordDetails['referenceSection']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer-->
    <?php 
            $navPath = __DIR__ . '/include/footer.php';
            if (file_exists($navPath) && is_readable($navPath)){
                include $navPath;
            } else {
                echo 'Footer neni dostupny.';
            }
        ?>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
</body>
</html>
