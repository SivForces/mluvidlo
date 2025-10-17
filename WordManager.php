<?php
require_once 'include/dbConnection.php'; // Připojení k souboru s třídou pro práci s databází

class WordManager {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function getWord($word) {
        // Ochrana před SQL injection útoky
        $word = $this->db->getConnection()->real_escape_string($word);

        // Dotaz na databázi pro získání slova
        $query = "SELECT * FROM words WHERE word='$word'";
        $result = $this->db->getConnection()->query($query);

        if ($result->num_rows == 1) {
            // Slovo nalezeno
            return $result->fetch_assoc();
        } else {
            // Slovo nenalezeno
            return null;
        }
    }

    public function getAllWords() {
        // Dotaz na databázi pro získání všech slov
        $query = "SELECT * FROM words";
        $result = $this->db->getConnection()->query($query);

        if ($result->num_rows > 0) {
            // Slova nalezena
            $words = [];
            while ($row = $result->fetch_assoc()) {
                $words[] = $row;
            }
            return $words;
        } else {
            // Žádná slova nenalezena
            return [];
        }
    }
}
?>
