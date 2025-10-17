<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Registration Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Lekton&display=swap" rel="stylesheet">
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/mystyles.css" rel="stylesheet" />
</head>
<body>
    <!-- Responsive navbar-->
    <?php 
        $navPath = __DIR__ . '/include/navigation.php';
        if (file_exists($navPath) && is_readable($navPath)){
            include $navPath;
        } else {
            echo 'Navigace neni dostupna.';
        }
    ?>
    
    <div class="container px-4 px-lg-5">
        <h2>Uložení slova do DB</h2>
        <form action="wordRegisterToDb.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="word" class="form-label">Slovo:*</label>
                <input type="text" class="form-control" id="word" name="word" required>
            </div>
            <div class="mb-3">
                <label for="definition" class="form-label">Definice:*</label>
                <input type="text" class="form-control" id="definition" name="definition" required>
            </div>
            <div class="mb-3">
                <label for="language" class="form-label">Jazyk:</label>
                <select class="form-select" id="language" name="language">
                    <option selected>Vyberte jeden jazyk</option>
                    <option value="english">Angličtina</option>
                    <option value="french">Francouzština</option>
                    <option value="german">Němčina</option>
                    <option value="czech">Čeština</option>
                    <option value="ukrainian">Ukrajinština</option>
                    <option value="japanese">Japonština</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Témata:</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="etymology" name="topics[]" value="etymology">
                    <label class="form-check-label" for="etymology">Etymologie</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="pronunciation" name="topics[]" value="pronunciation">
                    <label class="form-check-label" for="pronunciation">Vyslovnost</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="conjugation" name="topics[]" value="conjugation">
                    <label class="form-check-label" for="conjugation">Sklonování</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="reference" name="topics[]" value="reference">
                    <label class="form-check-label" for="reference">Reference</label>
                </div>
            </div>
            <div id="etymologySection" class="mb-3" style="display:none;">
                <label for="etymology" class="form-label">Etymologie:</label>
                <input type="text" class="form-control" id="etymology" name="etymology">
            </div>
            <div id="pronunciationSection" class="mb-3" style="display:none;">
                <label for="pronunciation" class="form-label">Vyslovnost:</label>
                <input type="text" class="form-control" id="pronunciation" name="pronunciation">
                <label for="pronunciationSound" class="form-label">Zvukový soubor:</label>
                <input class="form-control" type="file" id="pronunciationSound" name="pronunciationSound" accept="audio/*">
            </div>
            <div id="conjugationSection" class="mb-3" style="display:none;">
                    <label class="form-label">Typ slova:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" id="verb" name="wordType" value="verb">
                        <label class="form-check-label" for="verb">Sloveso</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" id="other" name="wordType" value="other">
                    <label class="form-check-label" for="other">Jiný (podstatné jméno, přídavné jméno)</label>
                </div>
                </div>
            <div id="verbConjugationSection" class="mb-3" style="display:none;">
                
                <label class="form-label">Sklonování (sloveso):</label>
                <div class="mb-3">
                    <label for="conjugation_singular_first" class="form-label">Jednotné číslo - 1. osoba:</label>
                    <input type="text" class="form-control" id="conjugation_singular_first" name="conjugation_singular_first">
                </div>
                <div class="mb-3">
                    <label for="conjugation_plural_first" class="form-label">Množné číslo - 1. osoba:</label>
                    <input type="text" class="form-control" id="conjugation_plural_first" name="conjugation_plural_first">
                </div>
                <div class="mb-3">
                    <label for="conjugation_singular_second" class="form-label">Jednotné číslo - 2. osoba:</label>
                    <input type="text" class="form-control" id="conjugation_singular_second" name="conjugation_singular_second">
                </div>
                <div class="mb-3">
                    <label for="conjugation_plural_second" class="form-label">Množné číslo - 2. osoba:</label>
                    <input type="text" class="form-control" id="conjugation_plural_second" name="conjugation_plural_second">
                </div>
                <div class="mb-3">
                    <label for="conjugation_singular_third" class="form-label">Jednotné číslo - 3. osoba:</label>
                    <input type="text" class="form-control" id="conjugation_singular_third" name="conjugation_singular_third">
                </div>
                <div class="mb-3">
                    <label for="conjugation_plural_third" class="form-label">Množné číslo - 3. osoba:</label>
                    <input type="text" class="form-control" id="conjugation_plural_third" name="conjugation_plural_third">
                </div>
            </div>
            <div id="otherConjugationSection" class="mb-3" style="display:none;">
                <label class="form-label">Sklonování (jiný):</label>
                <div class="mb-3">
                    <label for="conjugation_nominative" class="form-label">Nominativ:</label>
                    <input type="text" class="form-control" id="conjugation_nominative" name="conjugation_nominative">
                </div>
                <div class="mb-3">
                    <label for="conjugation_genitive" class="form-label">Genitiv:</label>
                    <input type="text" class="form-control" id="conjugation_genitive" name="conjugation_genitive">
                </div>
                <div class="mb-3">
                    <label for="conjugation_dative" class="form-label">Dativ:</label>
                    <input type="text" class="form-control" id="conjugation_dative" name="conjugation_dative">
                </div>
                <div class="mb-3">
                    <label for="conjugation_accusative" class="form-label">Akuzativ:</label>
                    <input type="text" class="form-control" id="conjugation_accusative" name="conjugation_accusative">
                </div>
                <div class="mb-3">
                    <label for="conjugation_instrumental" class="form-label">Instrumental:</label>
                    <input type="text" class="form-control" id="conjugation_instrumental" name="conjugation_instrumental">
                </div>
                <div class="mb-3">
                    <label for="conjugation_locative" class="form-label">Lokativ:</label>
                    <input type="text" class="form-control" id="conjugation_locative" name="conjugation_locative">
                </div>
                <div class="mb-3">
                    <label for="conjugation_vocative" class="form-label">Vokativ:</label>
                    <input type="text" class="form-control" id="conjugation_vocative" name="conjugation_vocative">
                </div>
            </div>
            <div id="referenceSection" class="mb-3" style="display:none;">
                <label for="reference" class="form-label">Reference:</label>
                <input type="text" class="form-control" id="reference" name="reference">
            </div>
            
            <button type="submit" class="btn btn-primary">Uložit</button>
        </form>
    </div>
     <!-- Footer-->
     <?php 
            $navPath = __DIR__ . '/include/footer.php';
            if (file_exists($navPath) && is_readable($navPath)){
                include $navPath;
            } else {
                echo 'Footer neni dostupny.';
            }
        ?>
    <script>
        function updateConjugationSection() {
            var conjugationChecked = document.getElementById('conjugation').checked;
            var wordType = document.querySelector('input[name="wordType"]:checked').value;
            var verbSection = document.getElementById('verbConjugationSection');
            var otherSection = document.getElementById('otherConjugationSection');

            if (conjugationChecked) {
                if (wordType === 'verb') {
                    verbSection.style.display = 'block';
                    otherSection.style.display = 'none';
                } else {
                    verbSection.style.display = 'none';
                    otherSection.style.display = 'block';
                }
            } else {
                verbSection.style.display = 'none';
                otherSection.style.display = 'none';
            }
        }

        document.querySelectorAll('input[name="topics[]"]').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                var sectionId = checkbox.value + 'Section';
                var section = document.getElementById(sectionId);
                if (checkbox.checked) {
                    section.style.display = 'block';
                } else {
                    section.style.display = 'none';
                }
                if (checkbox.id === 'conjugation') {
                    updateConjugationSection();
                }
            });
        });

        document.querySelectorAll('input[name="wordType"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                updateConjugationSection();
            });
        });

        // Trigger change event on page load to set correct initial state
        document.querySelector('input[name="wordType"]:checked').dispatchEvent(new Event('change'));
    </script>

</body>
</html>
