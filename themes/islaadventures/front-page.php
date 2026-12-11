<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!--Hämtar titeln-->
    <title>Home</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link rel="stylesheet" href="CSS/styles.css" />
    <script
        src="https://kit.fontawesome.com/b5ebcdff90.js"
        crossorigin="anonymous"></script>
    <script src="js/hamburger.js" defer></script>
</head>

<body>
    <header class="site-header">
        <a href="index.html"><img
                src="/images/logo.svg"
                class="logo"
                alt="Isla Adventures logotype" /></a>
        <button
            class="menu-toggle"
            aria-label="Open menu"
            aria-expanded="false"
            aria-controls="nav-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <span class="menu-label">Menu</span>

        <nav id="mainnav" class="main-nav">
            <ul>
                <li><a href="index.html" class="active">Home</a></li>
                <li><a href="news.html">News</a></li>
                <li><a href="products.html">Experiences</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="ai.html">AI</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <!--Herobild-->
        <section
            class="hero"
            style="
          background-image:
            linear-gradient(
              90deg,
              rgba(20, 45, 43, 0.55),
              rgba(20, 45, 43, 0.05)
            ),
            url('images/hero-image.jpg'); 
        ">
            <div class="hero-content">
                <span class="hero-label">DISCOVER FUERTEVENTURA</span>

                <h1>
                    Adventure.<br />
                    Relax. Explore.
                </h1>

                <p>
                    Discover unforgettable experiences on the island of Fuerteventura.
                </p>

                <a href="products.html" class="hero-button">
                    Explore experiences <span>→</span>
                </a>
            </div>

            <div class="hero-bottom">
                <span>45° N · 14° W</span>
                <span>LIVE IT UP!</span>
            </div>
        </section>
        <!--Huvudinnehåll-->
        <div class="page-content">
            <div>
                <section id="welcomeSection">
                    <h1>Welcome to Isla Adventures</h1>
                    <p>
                        Isla Adventures is a fictional, family-run experience company
                        based on the beautiful island of Fuerteventura. Created with a
                        love for the island and a passion for bringing people together, we
                        imagine and create memorable events and experiences for visitors
                        and locals alike.
                    </p>

                    <p>
                        From lively local fiestas to unique island adventures, we believe
                        the best memories are made when people come together. Think of us
                        as your local family, here to help you discover, celebrate and
                        enjoy everything Fuerteventura has to offer!
                    </p>
                    <p class="tagline">Come as a guest, leave as a friend.</p>
                </section>
                <!--Widget-->
                <section id="start-widget" class="widget">
                    <h2>Open house with live music</h2>
                    <p>
                        On wednesday evening the 16 of december we're welcoming you to
                        visit our office and get to know us! If you live on the island or
                        if you are here on vacation you are more than welcome to join us
                        for an evening with drinks, snacks and live music. Tell a friend
                        to tell a friend and see you there!
                        <br>
                        The event starts at 8pm
                    </p>
                </section>
            </div>
        </div>
        <!--Nyhetspuffar-->
        <div id="news-puff-wrapper">
            <section id="news-puffs">
                <h2>Latest News</h2>
                <article>
                    <h3>Fiesta de l'agua</h3>
                    <div class="image-wrapper-newspuff">
                        <img
                            src="/images/fiesta.jpg"
                            alt="crowd in front of stage in Cotillo" />
                    </div>
                    <p>
                        Fiesta de l’agua in Cotillo was a real success this year! Many
                        people of all ages visited the festival which is held in the
                        harbour of the town. For those who are unfamiliar to this event,
                        during fiesta de l’agua the visitors are having a big water fight.
                        <a href="fiesta.html" class="read-more">Read more <i class="fa-solid fa-arrow-right"></i></a>
                    </p>
                </article>
                <article>
                    <h3>The cat Maya</h3>
                    <div class="image-wrapper-newspuff">
                        <img src="/images/katt-maya.jpg" alt="black and white kitten" />
                    </div>
                    <p>
                        The stray cat Maya comes by the office every morning to get some
                        snacks and cuddles. She loves our customers since she is a very
                        sociable cat. She is the star of the neighborhood and visits all
                        the stores during her day.
                        <a href="catMaya.html" class="read-more">Read more <i class="fa-solid fa-arrow-right"></i></a>
                    </p>
                </article>
                <article>
                    <h3>A new windsurfing club</h3>
                    <div class="image-wrapper-newspuff">
                        <img
                            src="/images/windsurf.jpg"
                            alt="two men windsurfing in the ocean" />
                    </div>
                    <p>
                        The island has gotten a new windsurfing club close to Costa Calma.
                        It is held by the young and motivated Paula who has been
                        passionated about windsurfing since an early age.
                        <a href="windsurf.html" class="read-more">Read more <i class="fa-solid fa-arrow-right"></i></a>
                    </p>
                </article>
            </section>
        </div>
    </main>
    <footer>
        <div class="footer-container">
            <div>
                <a class="site-brand" href="index.html"> Isla Adventures </a>
            </div>

            <div class="footer-widget">
                <p class="footer-bold">Find us at</p>

                <p>
                    36510 Calle de la mar<br />
                    <br />
                    Fuerteventura
                    <a href="mailto:isla@adventures.com"> isla@adventures.com </a>
                </p>
            </div>
        </div>
    </footer>
</body>

</html>