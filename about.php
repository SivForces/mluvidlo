<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>About Mluvidlo</title>
        <link href="https://fonts.googleapis.com/css2?family=Lekton&display=swap" rel="stylesheet">

        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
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
            <!-- Header-->
            <header class="py-5">
                <div class="container px-5">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-xxl-6">
                            <div class="text-center my-5">
                                <h1 class="fw-bolder mb-3">Slovník není jen seznam slov a jejich překladů, ale také způsob, jak porozumět jazyku z různých úhlů pohledu.</h1>
                                <a class="btn btn-primary btn-lg" href="#scroll-target">Jakým způsobem?</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- About section one-->
            <section class="py-5 bg-light" id="scroll-target">
                <div class="container px-5 my-5">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-6"><img class="img-fluid rounded mb-5 mb-lg-0" src="about1.png" alt="..." /></div>
                        <div class="col-lg-6">
                            <h2 class="fw-bolder">Používání slovníka</h2>
                            <p class="lead fw-normal text-muted mb-0">Používání našeho slovníku umožňuje nejen vidět překlad slova, ale i jeho další aspekty: transkripci, zvuk a faktické použití.</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- About section two-->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row gx-5 align-items-center">
                        <div class="col-lg-6 order-first order-lg-last"><img class="img-fluid rounded mb-5 mb-lg-0" src="about2.png" alt="..." /></div>
                        <div class="col-lg-6">
                            <h2 class="fw-bolder">Komunikace a komunita</h2>
                            <p class="lead fw-normal text-muted mb-0">Kromě používání slovníku k jeho původnímu účelu se každý může zapojit do zlepšování jeho fungování a výuky ostatních. Uživatelé mohou přidávat a upravovat slova, diskutovat(add_comment.php není) a hledat nové způsoby, jak se učit požadovaný jazyk.</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Team members section-->
            <section class="py-5 bg-light">
    <div class="container px-5 my-3">
        <div class="text-center">
            <h2 class="fw-bolder">Hlavní pro slovník</h2>
            <!-- <p class="lead fw-normal text-muted mb-5">Dedicated to quality and your success</p> -->
        </div>
        <div class="row gx-5 row-cols-1 row-cols-sm-2 row-cols-xl-4 justify-content-center">
            <div class="col mb-5 mb-5 mb-xl-0">
                <div class="text-center">
                    <div class="feature bg-dark bg-gradient text-white rounded-circle mb-4 d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                        <i class="bi bi-sort-alpha-down" style="font-size: 2rem;"></i>
                    </div>
                    <!-- <h5 class="fw-bolder">Ibbie Eckart</h5>
                    <div class="fst-italic text-muted">Founder &amp; CEO</div> -->
                </div>
            </div>
            <div class="col mb-5 mb-5 mb-xl-0">
                <div class="text-center">
                    <div class="feature bg-dark bg-gradient text-white rounded-circle mb-4 d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                        <i class="bi bi-soundwave" style="font-size: 2rem;"></i>
                    </div>
                    <!-- <h5 class="fw-bolder">Arden Vasek</h5>
                    <div class="fst-italic text-muted">CFO</div> -->
                </div>
            </div>
            <div class="col mb-5 mb-5 mb-sm-0">
                <div class="text-center">
                    <div class="feature bg-dark bg-gradient text-white rounded-circle mb-4 d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                        <i class="bi bi-spellcheck" style="font-size: 2rem;"></i>
                    </div>
                    <!-- <h5 class="fw-bolder">Toribio Nerthus</h5>
                    <div class="fst-italic text-muted">Operations Manager</div> -->
                </div>
            </div>
            <div class="col mb-5">
                <div class="text-center">
                    <div class="feature bg-dark bg-gradient text-white rounded-circle mb-4 d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                        <i class="bi bi-hand-index-thumb" style="font-size: 2rem;"></i>
                    </div>
                    <!-- <h5 class="fw-bolder">Malvina Cilla</h5>
                    <div class="fst-italic text-muted">CTO</div> -->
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
