<?php
require_once 'include/dbConnection.php';

// Fetch all words for the dropdown list
$query = "SELECT id, word FROM words";
$result = $conn->query($query);
$words = [];
while ($row = $result->fetch_assoc()) {
    $words[] = $row;
}

// Fetch the word details if an ID is provided
$wordDetails = [];
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM words WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $wordDetails = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Edit Word</title>
    <link href="https://fonts.googleapis.com/css2?family=Lekton&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/mystyles.css" rel="stylesheet" />
</head>
<body>
    <?php include 'include/navigation.php'; ?>

    <div class="container px-4 px-lg-5">
        <h2>Edit Word</h2>

        <!-- Word Selection -->
        <form id="wordSelectionForm" method="GET" action="wordEditForm.php">
            <div class="mb-3">
                <label for="wordSelect" class="form-label">Select Word:</label>
                <select class="form-select" id="wordSelect" name="id" onchange="document.getElementById('wordSelectionForm').submit();">
                    <option value="">-- Select a word --</option>
                    <?php foreach ($words as $word): ?>
                        <option value="<?php echo $word['id']; ?>" <?php echo (isset($wordDetails['id']) && $wordDetails['id'] == $word['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($word['word']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <?php if (!empty($wordDetails)): ?>
            <!-- Edit Form -->
            <form action="wordEditToDb.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $wordDetails['id']; ?>">
                
                <div class="mb-3">
                    <label for="word" class="form-label">Word:*</label>
                    <input type="text" class="form-control" id="word" name="word" value="<?php echo htmlspecialchars($wordDetails['word']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="definition" class="form-label">Definition:*</label>
                    <input type="text" class="form-control" id="definition" name="definition" value="<?php echo htmlspecialchars($wordDetails['definition']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="language" class="form-label">Language:</label>
                    <select class="form-select" id="language" name="language">
                        <option selected>Choose a language</option>
                        <option value="english" <?php echo ($wordDetails['language'] == 'english') ? 'selected' : ''; ?>>English</option>
                        <option value="french" <?php echo ($wordDetails['language'] == 'french') ? 'selected' : ''; ?>>French</option>
                        <option value="german" <?php echo ($wordDetails['language'] == 'german') ? 'selected' : ''; ?>>German</option>
                        <option value="czech" <?php echo ($wordDetails['language'] == 'czech') ? 'selected' : ''; ?>>Czech</option>
                        <option value="ukrainian" <?php echo ($wordDetails['language'] == 'ukrainian') ? 'selected' : ''; ?>>Ukrainian</option>
                        <option value="japanese" <?php echo ($wordDetails['language'] == 'japanese') ? 'selected' : ''; ?>>Japanese</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Topics:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="etymology" name="topics[]" value="etymology" <?php echo (strpos($wordDetails['topics'], 'etymology') !== false) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="etymology">Etymology</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="pronunciation" name="topics[]" value="pronunciation" <?php echo (strpos($wordDetails['topics'], 'pronunciation') !== false) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="pronunciation">Pronunciation</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="conjugation" name="topics[]" value="conjugation" <?php echo (strpos($wordDetails['topics'], 'conjugation') !== false) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="conjugation">Conjugation</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="reference" name="topics[]" value="reference" <?php echo (strpos($wordDetails['topics'], 'reference') !== false) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="reference">Reference</label>
                    </div>
                </div>

                <!-- Additional sections based on topics selected -->
                <div id="etymologySection" class="mb-3" style="<?php echo (strpos($wordDetails['topics'], 'etymology') !== false) ? 'display:block;' : 'display:none;'; ?>">
                    <label for="etymology" class="form-label">Etymology:</label>
                    <input type="text" class="form-control" id="etymology" name="etymology" value="<?php echo htmlspecialchars($wordDetails['etymologySection']); ?>">
                </div>
                <div id="pronunciationSection" class="mb-3" style="<?php echo (strpos($wordDetails['topics'], 'pronunciation') !== false) ? 'display:block;' : 'display:none;'; ?>">
                    <label for="pronunciation" class="form-label">Pronunciation:</label>
                    <input type="text" class="form-control" id="pronunciation" name="pronunciation" value="<?php echo htmlspecialchars($wordDetails['pronunciationSection']); ?>">
                    <label for="pronunciationSound" class="form-label">Pronunciation Sound:</label>
                    <input class="form-control" type="file" id="pronunciationSound" name="pronunciationSound" accept="audio/*">
                </div>
                <div id="conjugationSection" class="mb-3" style="<?php echo (strpos($wordDetails['topics'], 'conjugation') !== false) ? 'display:block;' : 'display:none;'; ?>">
                    <label class="form-label">Conjugation:</label>
                    <input type="text" class="form-control" id="conjugation" name="conjugation" value='<?php echo htmlspecialchars($wordDetails['conjugationSection']); ?>'>
                </div>
                <div id="referenceSection" class="mb-3" style="<?php echo (strpos($wordDetails['topics'], 'reference') !== false) ? 'display:block;' : 'display:none;'; ?>">
                    <label for="reference" class="form-label">Reference:</label>
                    <input type="text" class="form-control" id="reference" name="reference" value="<?php echo htmlspecialchars($wordDetails['referenceSection']); ?>">
                </div>
                
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="wordDelete.php?id=<?php echo $wordDetails['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this word?');">Delete Word</a>
            </form>
        <?php endif; ?>
    </div>
    <!-- footer -->
    <?php 
            $navPath = __DIR__ . '/include/footer.php';
            if (file_exists($navPath) && is_readable($navPath)){
                include $navPath;
            } else {
                echo 'Footer neni dostupny.';
            }
        ?>

    <script>
        document.querySelectorAll('input[name="topics[]"]').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const sectionId = checkbox.id + 'Section';
                document.getElementById(sectionId).style.display = checkbox.checked ? 'block' : 'none';
            });
        });
    </script>
</body>
</html>
