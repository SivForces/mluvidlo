<?php
require_once 'include/dbConnection.php';

class Word {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function registerWord($word, $definition, $language, $topics, $etymology, $pronunciation, $pronunciationSound, $conjugation, $reference) {
        $query = "INSERT INTO words (word, definition, language, topics, etymologySection, pronunciationSection, pronunciationSound, conjugationSection, referenceSection) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssssssss", $word, $definition, $language, $topics, $etymology, $pronunciation, $pronunciationSound, $conjugation, $reference);

        return $stmt->execute();
    }
}

$word = new Word($conn);
$registrationMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $wordInput = htmlspecialchars($_POST['word']);
    $definition = htmlspecialchars($_POST['definition']);
    $language = htmlspecialchars($_POST['language']);
    $topics = isset($_POST['topics']) ? implode(", ", $_POST['topics']) : '';
    $etymology = !empty($_POST['etymology']) ? htmlspecialchars($_POST['etymology']) : null;
    $pronunciation = !empty($_POST['pronunciation']) ? htmlspecialchars($_POST['pronunciation']) : null;
    $reference = !empty($_POST['reference']) ? htmlspecialchars($_POST['reference']) : null;

    $pronunciationSound = null;
    if (!empty($_FILES['pronunciationSound']['name'])) {
        $targetDir = "uploads/";
        $pronunciationSound = $targetDir . basename($_FILES['pronunciationSound']['name']);
        move_uploaded_file($_FILES['pronunciationSound']['tmp_name'], $pronunciationSound);
    }

    $conjugation = null;
    if (!empty($_POST['conjugation_singular_first']) || !empty($_POST['conjugation_plural_first']) || !empty($_POST['conjugation_singular_second']) || !empty($_POST['conjugation_plural_second']) || !empty($_POST['conjugation_singular_third']) || !empty($_POST['conjugation_plural_third'])) {
        $conjugation = json_encode([
            'singular_first' => htmlspecialchars($_POST['conjugation_singular_first']),
            'plural_first' => htmlspecialchars($_POST['conjugation_plural_first']),
            'singular_second' => htmlspecialchars($_POST['conjugation_singular_second']),
            'plural_second' => htmlspecialchars($_POST['conjugation_plural_second']),
            'singular_third' => htmlspecialchars($_POST['conjugation_singular_third']),
            'plural_third' => htmlspecialchars($_POST['conjugation_plural_third']),
        ]);
    }

    if ($word->registerWord($wordInput, $definition, $language, $topics, $etymology, $pronunciation, $pronunciationSound, $conjugation, $reference)) {
        $registrationMessage = "Slovo bylo úspěšně registrováno";
    } else {
        $registrationMessage = "Registrace selhala";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Výsledek registrace slova</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="css/mystyles.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Lekton&display=swap" rel="stylesheet">
</head>
<body>
    <?php
    $navPath = __DIR__ . '/include/navigation.php';
    if (file_exists($navPath) && is_readable($navPath)) {
        include $navPath;
    } else {
        echo 'Navigace není dostupná.';
    }
    ?>
    <div class="container px-4 px-lg-5">
        <h2>Uložení slova do DB</h2>
        <?php if (!empty($registrationMessage)): ?>
            <div class="alert alert-info">
                <?php echo $registrationMessage; ?>
            </div>
        <?php endif; ?>
        <div class="text-center mb-5">
                    <?php 
                    if (isset($_SESSION['user_nickname'])) { 
                    ?>
                        <button id="add-word-btn" class="btn btn-primary" onclick="window.location.href='wordRegisterForm.php'">Přidat slovo</button>
                    <?php 
                    } else { 
                    ?>
                        <button id="add-word-btn" class="btn btn-secondary" disabled>    Přidat nové slovo    </button>
                    <?php 
                    } 
                    ?>
                </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const topics = document.querySelectorAll('input[name="topics[]"]');
            topics.forEach(topic => {
                topic.addEventListener('change', function() {
                    const sectionId = this.id + 'Section';
                    const section = document.getElementById(sectionId);
                    if (this.checked) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
