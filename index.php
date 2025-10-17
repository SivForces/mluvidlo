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
    <header class="bg-background py-5">
                <div class="container px-5">
                    <div class="row gx-5 align-items-center justify-content-center">
                        <div class="col-lg-8 col-xl-7 col-xxl-6">
                            <div class="my-5 text-center text-xl-start">
                                
                                <h1 class="display-5 fw-bolder text-white mb-2">Průvodce k vašim jazykovým znalostem</h1>
                                <p class="lead fw-normal text-white-50 mb-4">Mluvidlo nejenom fyzický</p>
                                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-xl-start">
                                    <a class="btn btn-primary btn-lg px-4 me-sm-3" href="#features">Get Started</a>
                                    <a class="btn btn-outline-light btn-lg px-4" href="about.php">Learn More</a>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-xxl-6 d-none d-xl-block text-center"><img class="img-fluid rounded-3 my-5" src="index.png" alt="..." /></div>
                    </div>
                </div>
            </header>
            <!-- Features section-->
            <section class="py-5" id="features">
                <div class="container px-5 my-0">
                    <div class="row gx-3">
                        <div class="col-lg-12 mb-5 mb-lg-3 text-center"><h2 class="fw-bolder mb-0">A better way to start learning.</h2></div>
                        <div class="col-lg-12">
                            <div class="row gx-5 row-cols-1 row-cols-md-2">
                                <div class="col mb-5 h-100">
                                    <div class="feature bg-dark bg-gradient text-white rounded-5 mb-3"><i class="bi bi-sort-alpha-down"></i></div>
                                    <h2 class="h5">Dictionary</h2>
                                    <p class="mb-0">Use several dictionary resources with more deep "word-knowledge".</p>
                                </div>
                                <div class="col mb-5 h-100">
                                    <div class="feature bg-dark bg-gradient text-white rounded-5 mb-3"><i class="bi bi-soundwave"></i></div>
                                    <h2 class="h5">Listening</h2>
                                    <p class="mb-0">Listen to the sounds directly, so you can improve your understanding and pronounciation.</p>
                                </div>
                                <div class="col mb-5 mb-md-0 h-100">
                                    <div class="feature bg-dark bg-gradient text-white rounded-5 mb-3"><i class="bi bi-spellcheck"></i></div>
                                    <h2 class="h5">Spelling</h2>
                                    <p class="mb-0">Correct your spelling with exercises.</p>
                                </div>
                                <div class="col h-100">
                                    <div class="feature bg-dark bg-gradient text-white rounded-5 mb-3"><i class="bi bi-hand-index-thumb"></i></div>
                                    <h2 class="h5">Sign language</h2>
                                    <p class="mb-0">Give a try to different way to speak without your mouth.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Testimonial section-->
            <div class="py-5 bg-light">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-10 col-xl-7">
                            <div class="text-center">
                                <div class="fs-4 mb-4 fst-italic">"Pro studium jazyka je mnohem důležitější volná zvědavost než hrozivá nutnost"</div>
                                <div class="d-flex align-items-center justify-content-center">
                                    <!-- <img class="rounded-circle me-3" src="https://dummyimage.com/40x40/ced4da/6c757d" alt="..." /> -->
                                    <div class="fw-bold">
                                    Svatý Augustin
                                     
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Blog preview section-->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-8 col-xl-6">
                            <div class="text-center">
                                <h2 class="fw-bolder">Novíny</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row gx-5">
                        <div class="col-lg-4 mb-5">
                            <div class="card h-100 shadow border-0">
                                <img class="card-img-top" src="index1.png" alt="..." />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">News</div>
                                    <a class="text-decoration-none link-dark stretched-link" href="#!"><h5 class="card-title mb-3">Duolingo a umělá inteligence.</h5></a>
                                    <p class="card-text mb-0">Duolingo propouští 10 % kontraktorů a nahrazuje je umělou inteligencí.</p>
                                </div>
                                <!-- <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="https://dummyimage.com/40x40/ced4da/6c757d" alt="..." />
                                            <div class="small">
                                                <div class="fw-bold">Kelly Rowan</div>
                                                <div class="text-muted">March 12, 2023 &middot; 6 min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                        <div class="col-lg-4 mb-5">
                            <div class="card h-100 shadow border-0">
                                <img class="card-img-top" src="index2.png" alt="..." />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">Politika</div>
                                    <a class="text-decoration-none link-dark stretched-link" href="#!"><h5 class="card-title mb-3">Pas Français</h5></a>
                                    <p class="card-text mb-0">Burkina Faso opouští francouzštinu jako úřední jazyk.</p>
                                </div>
                                <!-- <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="https://dummyimage.com/40x40/ced4da/6c757d" alt="..." />
                                            <div class="small">
                                                <div class="fw-bold">Josiah Barclay</div>
                                                <div class="text-muted">March 23, 2023 &middot; 4 min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                        <div class="col-lg-4 mb-5">
                            <div class="card h-100 shadow border-0">
                                <img class="card-img-top" src="index3.png" alt="..." />
                                <div class="card-body p-4">
                                    <div class="badge bg-primary bg-gradient rounded-pill mb-2">News</div>
                                    <a class="text-decoration-none link-dark stretched-link" href="#!"><h5 class="card-title mb-3">"Top programming language"</h5></a>
                                    <p class="card-text mb-0">Seznam nejlepších programovacích jazyků k učení právě dnes</p>
                                </div>
                                <!-- <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                    <div class="d-flex align-items-end justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle me-3" src="https://dummyimage.com/40x40/ced4da/6c757d" alt="..." />
                                            <div class="small">
                                                <div class="fw-bold">Evelyn Martinez</div>
                                                <div class="text-muted">April 2, 2023 &middot; 10 min read</div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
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
