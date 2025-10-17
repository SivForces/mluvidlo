<?php
require_once 'WordManager.php';

if (isset($_GET['id'])) {
    $wordId = $_GET['id'];
    $wordManager = new WordManager(new Database());
    $wordInfo = $wordManager->getWordInfo($wordId);

    if ($wordInfo) {
        echo json_encode($wordInfo);
    } else {
        echo json_encode([]);
    }
} else {
    echo json_encode([]);
}
?>
