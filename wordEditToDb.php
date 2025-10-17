<?php
require_once 'include/dbConnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $word = $_POST['word'];
    $definition = $_POST['definition'];
    $language = $_POST['language'];
    $topics = isset($_POST['topics']) ? implode(',', $_POST['topics']) : '';

    // Update the main word information
    $query = "UPDATE words SET word = ?, definition = ?, language = ?, topics = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssssi', $word, $definition, $language, $topics, $id);
    $stmt->execute();

    // Handle optional sections based on topics
    if (strpos($topics, 'etymology') !== false) {
        $etymology = $_POST['etymology'];
        $query = "UPDATE words SET etymologySection = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $etymology, $id);
        $stmt->execute();
    } else {
        $query = "UPDATE words SET etymologySection = NULL WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    if (strpos($topics, 'pronunciation') !== false) {
        $pronunciation = $_POST['pronunciation'];
        $query = "UPDATE words SET pronunciationSection = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $pronunciation, $id);
        $stmt->execute();

        if (isset($_FILES['pronunciationSound']) && $_FILES['pronunciationSound']['error'] == 0) {
            $pronunciationSound = 'uploads/' . basename($_FILES['pronunciationSound']['name']);
            move_uploaded_file($_FILES['pronunciationSound']['tmp_name'], $pronunciationSound);
            $query = "UPDATE words SET pronunciationSound = ? WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('si', $pronunciationSound, $id);
            $stmt->execute();
        }
    } else {
        $query = "UPDATE words SET pronunciationSection = NULL, pronunciationSound = NULL WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    if (strpos($topics, 'conjugation') !== false) {
        $conjugation = $_POST['conjugation'];
        $query = "UPDATE words SET conjugationSection = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $conjugation, $id);
        $stmt->execute();
    } else {
        $query = "UPDATE words SET conjugationSection = NULL WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    if (strpos($topics, 'reference') !== false) {
        $reference = $_POST['reference'];
        $query = "UPDATE words SET referenceSection = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $reference, $id);
        $stmt->execute();
    } else {
        $query = "UPDATE words SET referenceSection = NULL WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    header("Location: success.php");
    exit();
}
?>

<?php 
            $navPath = __DIR__ . '/include/footer.php';
            if (file_exists($navPath) && is_readable($navPath)){
                include $navPath;
            } else {
                echo 'Footer neni dostupny.';
            }
        ?>
