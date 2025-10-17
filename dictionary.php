<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Modern Business - Start Bootstrap Template</title>
    <!-- Favicon-->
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
                    <h1 class="fw-bolder">Slovník nejen na čtení</h1>
                </div>
                <div class="text-center mb-4">
                    <form id="search-form" class="d-flex justify-content-center" method="GET" action="search.php">
                        <input type="text" name="word" id="search-input" class="form-control me-2" placeholder="Enter word..." />
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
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
                    <hr>
                    <h3 class="fw-bolder">...nebo použijte jiný slovník</h3>
                    <p class="lead fw-normal text-muted mb-0">Choose from the languages</p>
                </div>
                
                <div class="text-center mb-5">
                    <div id="search-result" class="fw-bold"></div>
                </div>
                <div class="row gx-5 justify-content-center">
                    <!-- French-->
                    <div class="col-lg-6 col-xl-4">
                        <div class="card mb-5 mb-xl-0">
                            <div class="card-body p-5">
                                <div class="small text-uppercase fw-bold text-muted">Francouzština</div>
                                <div class="mb-1">
                                    <span class="display-6 fw-bold">&#127467;&#127479; Français</span>
                                    <span class="text-muted"></span>
                                </div>
                                <div class="d-grid"><a class="btn btn-outline-orange" href="https://www.larousse.fr/">Přejít</a></div>
                            </div>
                        </div>
                    </div>
                    <!-- English-->
                    <div class="col-lg-6 col-xl-4">
                        <div class="card mb-5 mb-xl-0">
                            <div class="card-body p-5">
                                <div class="small text-uppercase fw-bold text-muted">Angličtina</div>
                                <div class="mb-1">
                                    <span class="display-6 fw-bold">&#127468;&#127463; English</span>
                                    <span class="text-muted"></span>
                                </div>
                                <div class="d-grid"><a class="btn btn-outline-orange" href="https://dictionary.cambridge.org/">Přejít</a></div>
                            </div>
                        </div>
                    </div>
                    <!-- German-->
                    <div class="col-lg-6 col-xl-4">
                        <div class="card mb-5 mb-xl-0">
                            <div class="card-body p-5">
                                <div class="small text-uppercase fw-bold text-muted">Němčina</div>
                                <div class="mb-1">
                                    <span class="display-6 fw-bold"> &#127465;&#127466; Deutsch</span>
                                    <span class="text-muted"></span>
                                </div>
                                <div class="d-grid"><a class="btn btn-outline-orange" href="https://de.langenscheidt.com/">Přejít</a></div>
                            </div>
                        </div>
                    </div>
                    <!-- Ukrainian-->
                    <div class="col-lg-6 col-xl-4">
                        <div class="card mb-5 mb-xl-0">
                            <div class="card-body p-5">
                                <div class="small text-uppercase fw-bold text-muted">Ukrajinština</div>
                                <div class="mb-1">
                                    <span class="display-6 fw-bold"> &#127482;&#127462; Українська</span>
                                    <span class="text-muted"></span>
                                </div>
                                <div class="d-grid"><a class="btn btn-outline-orange" href="https://goroh.pp.ua/">Přejít</a></div>
                            </div>
                        </div>
                    </div>
                    <!-- Czech-->
                    <div class="col-lg-6 col-xl-4">
                        <div class="card mb-5 mb-xl-0">
                            <div class="card-body p-5">
                                <div class="small text-uppercase fw-bold text-muted">Čeština</div>
                                <div class="mb-1">
                                    <span class="display-6 fw-bold"> &#127464;&#127487; Čeština</span>
                                    <span class="text-muted"></span>
                                </div>
                                <div class="d-grid"><a class="btn btn-outline-orange" href="https://slovnik.seznam.cz/">Přejít</a></div>
                            </div>
                        </div>
                    </div>
                    <!-- Japanese-->
                    <div class="col-lg-6 col-xl-4">
                        <div class="card mb-5 mb-xl-0">
                            <div class="card-body p-5">
                                <div class="small text-uppercase fw-bold text-muted">Japonština</div>
                                <div class="mb-1">
                                    <span class="display-6 fw-bold"> &#127471;&#127477; 日本語</span>
                                    <span class="text-muted"></span>
                                </div>
                                <div class="d-grid"><a class="btn btn-outline-orange" href="https://www.japandict.com/">Přejít</a></div>
                            </div>
                        </div>
                    </div>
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
    <!-- Additional JS for search functionality -->
    <script>
    function editWord() {
        const searchInput = document.getElementById('search-input').value;
        window.location.href = `wordEditForm.php?word=${encodeURIComponent(searchInput)}`;
    }
    </script>
</body>
</html>
