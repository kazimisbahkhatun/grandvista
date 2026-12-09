
<?php

// Database Configuration
require 'config.php';

// Page Title
$pageTitle = 'Home';

// Fetch Latest 3 Services
$services = $pdo->query(
    "SELECT * FROM services
     ORDER BY service_id DESC
     LIMIT 3"
)->fetchAll();

// Fetch 3 Wedding Packages
$packages = $pdo->query(
    "SELECT * FROM wedding_planner
     ORDER BY price ASC
     LIMIT 3"
)->fetchAll();

// Include Header
require 'includes/header.php';

?>


<!-- =============================== -->
<!--          HERO SECTION           -->
<!-- =============================== -->

<section class="hero">

    <div class="hero-inner">

        <span class="eyebrow">
            Every moment deserves a beautiful story
        </span>

        <h1>
            Crafting Unforgettable Celebrations
        </h1>

        <p>
            From intimate gatherings to grand occasions,
            we bring your vision to life with thoughtful
            planning and timeless details.
        </p>

        <a class="btn" href="contact.php">
            Start Planning
        </a>

        &nbsp;

        <a
            class="btn"
            href="services.php"
            style="background: transparent; border: 1px solid white;"
        >
            Explore Services
        </a>

    </div>

</section>


<!-- =============================== -->
<!--         SERVICES SECTION        -->
<!-- =============================== -->

<section class="section">

    <div class="section-head">

        <span class="eyebrow">
            What we do
        </span>

        <h2>
            Celebrations, thoughtfully planned
        </h2>

        <p>
            Tell us what you are celebrating.
            We will help you plan the details,
            coordinate the day and enjoy the
            moments that matter.
        </p>

    </div>


    <!-- Services Grid -->

    <div class="grid">

        <?php foreach ($services as $s): ?>

            <article class="card">

                <!-- Service Image -->

                <img
                    src="<?= e($s['image'] ?: 'assets/logo.jpeg') ?>"
                    alt="<?= e($s['service_name']) ?>"
                >


                <!-- Service Details -->

                <div class="card-body">

                    <h3>
                        <?= e($s['service_name']) ?>
                    </h3>

                    <p>
                        <?= e($s['description']) ?>
                    </p>


                    <!-- Service Price -->

                    <div class="price">
                        <?= money($s['price']) ?>
                    </div>


                    <!-- Enquiry Button -->

                    <a
                        class="btn"
                        href="contact.php?event=<?= urlencode($s['service_name']) ?>"
                    >
                        Enquire Now
                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </div>


    <!-- View All Services Button -->

    <p style="text-align: center; margin-top: 30px;">

        <a class="btn" href="services.php">
            View All Services
        </a>

    </p>

</section>


<!-- =============================== -->
<!--      WEDDING PLANNER SECTION    -->
<!-- =============================== -->

<section
    class="section"
    style="background: #fff7e9; max-width: none;"
>

    <div class="split">

        <!-- Wedding Content -->

        <div>

            <span class="eyebrow">
                Your day, your way
            </span>

            <h2 style="font-size: 40px;">
                A wedding that feels like you
            </h2>

            <p class="muted">
                From choosing a package to coordinating
                the final details, our wedding planning
                service helps keep your celebration
                personal, organised and memorable.
            </p>

            <a class="btn" href="wedding.php">
                Explore Wedding Packages
            </a>

        </div>


        <!-- Wedding Image -->

        <img
            src="https://tse1.mm.bing.net/th/id/OIP.aYLxzxUovn1KIu5NNdqargHaE8?r=0&pid=Api&h=220&P=0"
            alt="Wedding setup"
        >

    </div>

</section>


<!-- =============================== -->
<!--        OUR APPROACH SECTION     -->
<!-- =============================== -->

<section class="section">

    <div class="section-head">

        <span class="eyebrow">
            Our approach
        </span>

        <h2>
            Good planning. Beautiful memories.
        </h2>

    </div>


    <!-- Planning Steps -->

    <div class="stats">

        <div class="stat">

            <b>01</b>

            Listen to your ideas

        </div>


        <div class="stat">

            <b>02</b>

            Plan every detail

        </div>


        <div class="stat">

            <b>03</b>

            Celebrate with confidence

        </div>

    </div>

</section>


<!-- =============================== -->
<!--             FOOTER              -->
<!-- =============================== -->

<?php

require 'includes/footer.php';

?>
