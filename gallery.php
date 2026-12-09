<?php
require 'config.php';

$pageTitle = 'Gallery';

$items = $pdo->query(
    "SELECT * FROM gallery ORDER BY gallery_id DESC"
)->fetchAll();

require 'includes/header.php';
?>

<style>
/* BASIC */
* {
    box-sizing: border-box;
}

.gallery-page {
    font-family: Georgia, serif;
    color: #333;
    background: #fffaf3;
}

.gallery-page .page-hero {
    min-height: 440px;
    padding: 80px 20px;
    background:
        linear-gradient(rgba(25, 18, 12, .48),
                        rgba(25, 18, 12, .62)),
        url("https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=2000&q=90");
    background-size: cover;
    background-position: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: white;
}

.gallery-page .eyebrow {
    color: #f5d76e;
    text-transform: uppercase;
    letter-spacing: 4px;
    font-size: 14px;
    margin-bottom: 15px;
}

.gallery-page .page-hero h1 {
    color: #f5d76e;
    font-size: clamp(42px, 6vw, 68px);
    margin: 0 0 18px;
    text-shadow: 0 3px 12px #0008;
}

.gallery-page .page-hero p {
    font-size: 18px;
    max-width: 650px;
    line-height: 1.7;
}

/* CATEGORY NAVIGATION */
.gallery-categories {
    padding: 35px 5%;
    text-align: center;
    background: white;
    box-shadow: 0 4px 16px #0000000d;
}

.gallery-categories h2 {
    color: #a87808;
    margin: 0 0 22px;
    font-size: 30px;
}

.category-buttons {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
}

.category-buttons a {
    text-decoration: none;
    color: white;
    background: linear-gradient(135deg, #a87808, #d4af37);
    padding: 12px 22px;
    border-radius: 30px;
    font-weight: bold;
    transition: .3s;
}

.category-buttons a:hover {
    transform: translateY(-4px);
    box-shadow: 0 7px 18px #b8860b55;
}

/* GALLERY SECTIONS */
.gallery-section {
    padding: 65px 6%;
    scroll-margin-top: 100px;
}

.gallery-heading {
    text-align: center;
    margin-bottom: 32px;
}

.gallery-heading h2 {
    color: #a87808;
    font-size: clamp(28px, 4vw, 40px);
    margin: 0 0 12px;
}

.gallery-heading p {
    color: #777;
    font-size: 16px;
    line-height: 1.7;
}

/* IMAGE GRID */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 23px;
}

.gallery-grid figure {
    position: relative;
    margin: 0;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 6px 20px #00000014;
    transition: transform .35s, box-shadow .35s;
}

.gallery-grid figure:hover {
    transform: translateY(-7px);
    box-shadow: 0 14px 30px #00000025;
}

.gallery-grid figure a {
    display: block;
    position: relative;
    overflow: hidden;
}

.gallery-grid figure img {
    width: 100%;
    height: 270px;
    display: block;
    object-fit: cover;
    transition: transform .5s;
}

.gallery-grid figure:hover img {
    transform: scale(1.07);
}

.gallery-grid figure a::after {
    content: "View Photo ↗";
    position: absolute;
    inset: 0;
    background: #0006;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
    opacity: 0;
    transition: opacity .3s;
}

.gallery-grid figure:hover a::after {
    opacity: 1;
}

.gallery-grid figcaption {
    padding: 16px 17px 19px;
    line-height: 1.6;
}

.gallery-grid figcaption b {
    color: #966b08;
    font-size: 18px;
}

.gallery-grid .muted {
    color: #777;
    font-size: 14px;
    margin-top: 4px;
}

.gallery-page .empty {
    grid-column: 1 / -1;
    text-align: center;
    color: #777;
    padding: 20px;
}

/* FOOTER */
.gallery-page .gallery-footer {
    background: #222;
    color: white;
    text-align: center;
    padding: 27px 15px;
}

.gallery-page .gallery-footer span {
    color: #f5d76e;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .gallery-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .gallery-section {
        padding: 50px 4%;
    }
}

@media (max-width: 580px) {
    .gallery-grid {
        grid-template-columns: 1fr;
    }

    .gallery-grid figure img {
        height: 250px;
    }

    .gallery-page .page-hero {
        min-height: 340px;
        padding: 55px 18px;
    }

    .gallery-page .page-hero p {
        font-size: 16px;
    }

    .gallery-categories h2 {
        font-size: 25px;
    }
}
</style>

<div class="gallery-page">

<!-- HERO / TITLE BACKGROUND -->
<section class="page-hero">
    <span class="eyebrow">A little inspiration</span>
    <h1>Our Gallery</h1>
    <p>
        Beautiful Moments • Elegant Celebrations •
        Unforgettable Memories
    </p>
</section>

<!-- CATEGORY BUTTONS -->
<section class="gallery-categories">
    <h2>Explore Our Events</h2>

    <div class="category-buttons">
        <a href="#birthday">🎂 Birthday</a>
        <a href="#wedding">💍 Wedding</a>
        <a href="#engagement">💎 Engagement</a>
        <a href="#corporate">💼 Corporate</a>
        <a href="#party">🎉 Party</a>
    </div>
</section>

<?php
/*
 * Default photos are displayed along with database photos.
 * These are image URLs; an internet connection is required.
 */
$sections = [

    'birthday' => [
        'title' => '🎂 Birthday Celebrations',
        'description' => 'Beautiful birthday parties and magical moments.',
        'photos' => [
            ['Luxury Birthday Decor',
             'https://img.freepik.com/premium-photo/luxurious-birthday-party-decoration-setup-with-golden-balloons-sparkling-confetti-elegant-floral-arrangements_35691-67683.jpg?w=1800'],
            ['Birthday Cake',
             'https://m.media-amazon.com/images/I/71iP4QQOgwL.jpg'],
            ['Birthday Celebration',
             'https://i.pinimg.com/736x/82/75/88/8275883bc5ef3fe300a3b9cb1221c3ce.jpg'],
            ['Party Decorations',
             'https://tse2.mm.bing.net/th/id/OIP.OkojTmVwLYC-8mos0wXq3QHaHa?r=0&pid=Api&h=220&P=0'],
            ['Birthday Table',
             'https://tse2.mm.bing.net/th/id/OIP.lbohWG_LmjWIW7PC0lY9SQHaH8?r=0&pid=Api&h=220&P=0'],
            ['Special Birthday Moments',
             'https://tse4.mm.bing.net/th/id/OIP.zm04uE-hBvXE8qg_rtYU8gHaHa?r=0&pid=Api&h=220&P=0']
        ]
    ],

    'wedding' => [
        'title' => '💍 Wedding Celebrations',
        'description' => 'Elegant decorations for your once-in-a-lifetime day.',
        'photos' => [
            ['Elegant Wedding Venue',
             'https://tse1.mm.bing.net/th/id/OIP.bQiloC6VbVeYZKEY0jLzYQHaEK?r=0&pid=Api&h=220&P=0'],
            ['Wedding Table Decor',
             'https://png.pngtree.com/thumb_back/fw800/background/20240913/pngtree-grand-wedding-table-decoration-image_16180929.jpg'],
            ['Romantic Wedding Setup',
             'https://wp-media-partyslate.imgix.net/2024/01/breathtaking-and-extravagant-white-wedding_2512169.jpg?auto=compress%2Cformat&ixlib=php-3.3.1'],
            ['Wedding Flowers',
             'https://i.pinimg.com/originals/be/9d/1d/be9d1d4166a621768b1ed3388e7c3dc6.jpg'],
            ['Wedding Celebration',
             'https://i.pinimg.com/originals/c2/84/f3/c284f31c1ef366bd377fda0139502f97.jpg'],
            ['Beautiful Wedding Details',
             'https://cms.interiorcompany.com/wp-content/uploads/2022/11/wedding-hall-decoration-for-indian-wedding-function.png']
        ]
    ],

    'engagement' => [
        'title' => '💎 Engagement Ceremony',
        'description' => 'Romantic setups to celebrate a beautiful beginning.',
        'photos' => [
            ['Engagement Decor',
             'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=900&q=85'],
            ['Romantic Celebration',
             'https://images.unsplash.com/photo-1529636798458-92182e662485?auto=format&fit=crop&w=900&q=85'],
            ['Floral Event Setup',
             'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=900&q=85'],
            ['Elegant Venue',
             'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=900&q=85'],
            ['Celebration Details',
             'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=900&q=85'],
            ['Special Moments',
             'https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=900&q=85']
        ]
    ],

    'corporate' => [
        'title' => '💼 Corporate Events',
        'description' => 'Professional gatherings, conferences and celebrations.',
        'photos' => [
            ['Corporate Conference',
             'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=900&q=85'],
            ['Business Meeting',
             'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=900&q=85'],
            ['Professional Event',
             'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=85'],
            ['Corporate Gathering',
             'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=85'],
            ['Team Event',
             'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=900&q=85'],
            ['Conference Presentation',
             'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=900&q=85']
        ]
    ],

    'party' => [
        'title' => '🎉 Parties & Special Events',
        'description' => 'Stylish parties, music, lights and unforgettable celebrations.',
        'photos' => [
            ['Party Celebration',
             'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85'],
            ['Music Event',
             'https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=900&q=85'],
            ['Party Lights',
             'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=900&q=85'],
            ['Dance Celebration',
             'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=900&q=85'],
            ['Special Event',
             'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&w=900&q=85'],
            ['Evening Celebration',
             'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=85']
        ]
    ]
];

foreach ($sections as $id => $section):
?>

<section class="gallery-section" id="<?= e($id) ?>">

    <div class="gallery-heading">
        <h2><?= e($section['title']) ?></h2>
        <p><?= e($section['description']) ?></p>
    </div>

    <div class="gallery-grid">

        <?php
        $number = 1;

        foreach ($section['photos'] as $photo):
        ?>

        <figure>
            <a href="<?= e($photo[1]) ?>"
               target="_blank"
               rel="noopener noreferrer">

                <img
                    src="<?= e($photo[1]) ?>"
                    alt="<?= e($photo[0]) ?>"
                    loading="lazy"
                >
            </a>

            <figcaption>
                <b><?= e($photo[0]) ?></b>
                <div class="muted">
                    Grand Vista Events
                </div>
            </figcaption>
        </figure>

        <?php
        $number++;
        endforeach;
        ?>

    </div>

</section>

<?php endforeach; ?>


<!-- DATABASE GALLERY -->
<?php if (!empty($items)): ?>

<section class="gallery-section" id="our-work">

    <div class="gallery-heading">
        <h2>✨ More Moments from Our Gallery</h2>
        <p>More memories and celebrations added to our collection.</p>
    </div>

    <div class="gallery-grid">

        <?php foreach ($items as $g): ?>

        <figure>
            <a href="<?= e($g['image_path']) ?>"
               target="_blank"
               rel="noopener noreferrer">

                <img
                    src="https://tse3.mm.bing.net/th/id/OIP.qdIANFwWvSHybXGs6LyjdgHaFZ?r=0&pid=Api&h=220&P=0"
                    alt="<?= e($g['image_title']) ?>"
                    
                >
            </a>

            <figcaption>
                <b><?= e($g['image_title']) ?></b>

                <div class="muted">
                    <?= e($g['category']) ?>

                    <?php if (!empty($g['description'])): ?>
                        · <?= e($g['description']) ?>
                    <?php endif; ?>
                </div>
            </figcaption>
        </figure>

        <?php endforeach; ?>

    </div>

</section>

<?php endif; ?>


<footer class="gallery-footer">
    <p>
        © 2026 <span>Grand Vista Events</span> |
        All Rights Reserved
    </p>
</footer>

</div>

<?php require 'includes/footer.php'; ?>