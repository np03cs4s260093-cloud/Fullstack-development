<?php
require_once 'functions.php';


$courses = [
    [
        "title"       => "Web Design",
        "description" => "Learn HTML, CSS and how to build responsive websites.",
        "image"       => "https://picsum.photos/400/200?random=11",
        "alt"         => "Web page code on a laptop screen",
        "category"    => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title"       => "Computer Basics",
        "description" => "Start from the beginning with MS Office and the internet.",
        "image"       => "https://picsum.photos/400/200?random=12",
        "alt"         => "A student using a desktop computer",
        "category"    => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title"       => "English Speaking",
        "description" => "Improve your speaking, writing and confidence.",
        "image"       => "https://picsum.photos/400/200?random=13",
        "alt"         => "Students talking in a classroom",
        "category"    => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
        "title"       => "Graphic Design",
        "description" => "Create logos, posters and digital art with simple tools.",
        "image"       => "https://picsum.photos/400/200?random=14",
        "alt"         => "Colorful design sketches on a desk",
        "category"    => ["Level" => "Intermediate", "Length" => "5 weeks"]
    ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks      = getTotalWeeks($courses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bright Future Learning Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Bright Future Learning Center</h1>
        <p>Learn today, lead tomorrow</p>
    </header>

    <nav>
        <a href="#about">About</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner</a>
        <a href="#glance">At a Glance</a>
        <a href="#gallery">Gallery</a>
        <a href="#video">Video</a>
        <a href="#contact">Contact</a>
    </nav>

    <main>

        <section id="about">
            <h2>About Us</h2>
            <p>
                Bright Future Learning Center offers quality education for students of all ages.
                Our experienced teachers help you learn new skills and reach your goals.
            </p>
            <img src="https://picsum.photos/800/300?random=1" alt="Our learning center building">
        </section>

        <!-- All courses -->
        <section>
            <h2>Our Courses</h2>
            <div id="courses">
                <?php foreach ($courses as $course): ?>
                    <article>
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <p><strong><?= $course["category"]["Level"] ?></strong> | <?= $course["category"]["Length"] ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- array_filter: beginner courses only -->
        <section id="beginner">
            <h2>Beginner Courses</h2>
            <div id="courses">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article>
                        <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <p><strong><?= $course["category"]["Level"] ?></strong> | <?= $course["category"]["Length"] ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- array_map and array_reduce -->
        <section id="glance">
            <h2>Course at a Glance</h2>
            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= $summary ?></li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
        </section>

        <section id="gallery">
            <h2>Gallery</h2>
            <img src="https://picsum.photos/800/300?random=2" alt="Students studying in class">
        </section>

        <section id="video">
            <h2>Watch Our Video</h2>
            <video controls width="600">
                <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </section>

        <aside>
            <h2>Announcements</h2>
            <p>New batches start on the 1st of next month. Register now!</p>
        </aside>

    </main>

    <footer id="contact">
        <p>Email: info@brightfuture.com | Phone: +977-1-0000000</p>
        <p>&copy; 2026 Bright Future Learning Center</p>
    </footer>

</body>
</html>