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

            
            <!-- Page Content-->
            <section class="py-5">
                <div class="container px-5 my-5">
                    <div class="row gx-5">
                        <div class="col-lg-3">
                            <div class="d-flex align-items-center mt-lg-5 mb-4">
                                <img class="img-fluid rounded-circle" src="vl.png" alt="..." />
                                <div class="ms-3">
                                    <a class="link-dark small" href="https://gitlab.tul.cz/vitalii.levda/language-portal">Vitalii Levda</a>
                                    <div class="text-muted">WA-Skupina A</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <!-- Post content-->
                            <article>
                                <!-- Post header-->
                                <header class="mb-4">
                                    <!-- Post title-->
                                    <h1 class="fw-bolder mb-1">Jak studium cizích jazyků ovlivňuje schopnost programovat?</h1>
                                    <!-- Post meta content-->
                                    <div class="text-muted fst-italic mb-2">May 31, 2024</div>
                                    <!-- Post categories-->
                                    <a class="badge bg-secondary text-decoration-none link-light" href="#!">Language</a>
                                    <a class="badge bg-secondary text-decoration-none link-light" href="#!">Programming</a>
                                </header>
                                <!-- Preview image figure-->
                                <figure class="mb-4"><img class="img-fluid rounded" src="blog.png" alt="..." /></figure>
                                <!-- Post content-->
                                <section class="mb-5">
                                    <p class="fs-5 mb-4">Každý v našem moderním světě se setkal s cizím jazykem ve svém prostředí : ať už je to reklama na ulici, etiketa na nějakém z produktů v obchodě nebo cizinec-turista, který se vás ptal, kde se nachází ta či ona památka ve vašem městě.</p>
                                    <p class="fs-5 mb-4">Kvůli obecné globalizaci a digitalizaci světa je stále snazší najít kontakt s člověkem, který mluví jiným jazykem. Ale i přes to se často podaří najít spojení díky znalostem mezinárodního jazyka, kterým je v současnosti angličtina. Angličtina, která stejně tak je jazykem, jenž fakticky spojuje nejen lidi z různých koutů světa mezi sebou, ale i každého z nás s tím, co člověk vytvořil vlastním rozumem a rukama: počítači.</p>
                                    <p class="fs-5 mb-4">Převážná většina programovacích jazyků je založena právě na angličtině, což často překvapí ty, kdo již anglicky umí, ale teprve začínají svou cestu programováním. Když náhle při čtení kódu znalec angličtiny vidí pro něj známá slova jako "return", "string", "while" a podobně. I když často tato slova nedávají smysl při čtení kódu z hlediska mluveného jazyka.</p>
                                    <p class="fs-5 mb-4">Ale jak může studium cizího jazyka ovlivnit lepší porozumění programovacímu jazyku, když i při znalosti angličtiny jen stěží vyjde pochopit smysl napsaného programu?</p>
                                    <p class="fs-5 mb-4">Pojďme se podívat na několik případů, ve kterých studium cizího jazyka může pomoci ve vaší cestě do světa programování:</p>
                                    <p class="fs-3 mb-4">1. Angličtina: </p>
                                    <p class="fs-5 mb-5"> Angličtina, jak již bylo zmíněno, je jazykem, který se stal základem programovacích jazyků, právě z angličtiny byla převzata jména pro mnoho proměnných, funkcí a datových typů. Proto studium a znalost angličtiny, pokud nepomůže s úplným porozuměním kódu, alespoň umožní lépe pochopit podstatu napsaného a urychlí osvojování nového pohledu na jazyk.</p>
                                    <p class="fs-3 mb-5">2. Latina : </p>
                                    <p class="fs-5 mb-4"> Latina, přes svou starobylost a faktickou nepřítomnost v živé mluvě, se stále udržuje v mnoha profesích: medicína, právo, biologie. Nicméně i pro informační technologie latina našla své místo v moderním světě. Latina je poměrně podobná programovacím jazykům z logického hlediska. Systém, podle kterého se tvoří věty v latinském jazyce, poměrně dobře odpovídá tomu, jak se tvoří řádky v programovacím jazyce, což je významnou výhodou i mezi ostatními jazyky.</p>
                                    <p class="fs-3 mb-5">3. Jakýkoli jiný: </p>
                                    <p class="fs-5 mb-4"> Studium jakéhokoli jazyka rozvíjí logické dovednosti člověka. To umožňuje nejen mluvit jazykem, ale také poskytuje možnost rozumět jazyku, analyzovat, jak funguje a podle jakých pravidel se zakládá. Studium programovacího jazyka či živého jazyka je především osobní rozvoj, který v každém případě přinese pokud ne podstatné výhody, tak alespoň uspokojení.</p>
                                </section>
                            </article>
                            <!-- Comments section-->
                            <section>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <!-- Comment form-->
                                        <form class="mb-4"><textarea class="form-control" rows="3" placeholder="Join the discussion and leave a comment!"></textarea></form>
                                        <!-- Comment with nested comments-->
                                        <div class="d-flex mb-4">
                                            <!-- Parent comment-->
                                            <div class="flex-shrink-0"><img class="rounded-circle" src="https://dummyimage.com/50x50/ced4da/6c757d.jpg" alt="..." /></div>
                                            <div class="ms-3">
                                                <div class="fw-bold">Commenter Name</div>
                                                If you're going to lead a space frontier, it has to be government; it'll never be private enterprise. Because the space frontier is dangerous, and it's expensive, and it has unquantified risks.
                                                <!-- Child comment 1-->
                                                <div class="d-flex mt-4">
                                                    <div class="flex-shrink-0"><img class="rounded-circle" src="https://dummyimage.com/50x50/ced4da/6c757d.jpg" alt="..." /></div>
                                                    <div class="ms-3">
                                                        <div class="fw-bold">Commenter Name</div>
                                                        And under those conditions, you cannot establish a capital-market evaluation of that enterprise. You can't get investors.
                                                    </div>
                                                </div>
                                                <!-- Child comment 2-->
                                                <div class="d-flex mt-4">
                                                    <div class="flex-shrink-0"><img class="rounded-circle" src="https://dummyimage.com/50x50/ced4da/6c757d.jpg" alt="..." /></div>
                                                    <div class="ms-3">
                                                        <div class="fw-bold">Commenter Name</div>
                                                        When you put money directly to a problem, it makes a good headline.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Single comment-->
                                        <div class="d-flex">
                                            <div class="flex-shrink-0"><img class="rounded-circle" src="https://dummyimage.com/50x50/ced4da/6c757d.jpg" alt="..." /></div>
                                            <div class="ms-3">
                                                <div class="fw-bold">Commenter Name</div>
                                                When I look at the universe and all the ways the universe wants to kill us, I find it hard to reconcile that with statements of beneficence.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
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
