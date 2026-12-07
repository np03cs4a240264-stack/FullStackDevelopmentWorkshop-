
<?php

require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [

    [
        "title" => "HTML Fundamentals",
        "description" => "Learn the basic structure of websites using HTML.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600",
        "alt" => "Computer screen showing web development work",
        "category" => [
            "Type" => "Web Development",
            "Level" => "Beginner",
            "Length" => "4"
        ]
    ],

    [
        "title" => "CSS Styling",
        "description" => "Learn how to design beautiful websites using CSS.",
        "image" => "https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=600",
        "alt" => "Laptop displaying website design",
        "category" => [
            "Type" => "Web Design",
            "Level" => "Beginner",
            "Length" => "3"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Understand programming concepts and write Python programs.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code displayed on a monitor",
        "category" => [
            "Type" => "Programming",
            "Level" => "Intermediate",
            "Length" => "6"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Learn database concepts, SQL queries and data management.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database technology illustration",
        "category" => [
            "Type" => "Database",
            "Level" => "Advanced",
            "Length" => "6"
        ]
    ]

];

// Using reusable functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Header -->

    <header>

        <h2>LearnHub</h2>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#beginner">Beginner</a>
            <a href="#overview">Overview</a>
        </nav>

    </header>


    <!-- Hero Section -->

    <section class="hero" id="home">

        <h1>Welcome to LearnHub</h1>

        <p>
            Explore new skills, discover learning resources
            and build your future with us.
        </p>

    </section>


    <!-- Featured Courses -->

    <section class="container" id="courses">

        <h2>Our Featured Courses</h2>

        <div class="course-grid">

            <?php foreach ($featuredCourses as $course): ?>

                <article class="course-card">

                    <img
                        src="<?= htmlspecialchars($course['image']) ?>"
                        alt="<?= htmlspecialchars($course['alt']) ?>"
                    >

                    <div class="course-content">

                        <h3>
                            <?= htmlspecialchars($course['title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course['description']) ?>
                        </p>

                        <span class="category">
                            <?= htmlspecialchars($course['category']['Type']) ?>
                        </span>

                        <span class="level">
                            <?= htmlspecialchars($course['category']['Level']) ?>
                        </span>

                        <p>
                            <strong>Duration:</strong>
                            <?= formatDuration((int)$course['category']['Length']) ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- Beginner Courses -->

    <section class="container" id="beginner">

        <h2>Beginner Courses</h2>

        <div class="course-grid">

            <?php foreach ($beginnerCourses as $course): ?>

                <article class="course-card">

                    <img
                        src="<?= htmlspecialchars($course['image']) ?>"
                        alt="<?= htmlspecialchars($course['alt']) ?>"
                    >

                    <div class="course-content">

                        <h3>
                            <?= htmlspecialchars($course['title']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course['description']) ?>
                        </p>

                        <span class="category">
                            <?= htmlspecialchars($course['category']['Type']) ?>
                        </span>

                        <span class="level">
                            <?= htmlspecialchars($course['category']['Level']) ?>
                        </span>

                        <p>
                            <strong>Duration:</strong>
                            <?= formatDuration((int)$course['category']['Length']) ?>
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- Course at a Glance -->

    <section class="container" id="overview">

        <h2>Course at a Glance</h2>

        <div class="info-box">

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>


        <!-- Total Study Time -->

        <div class="total">

            <p>
                Total study time:
                <strong><?= $totalWeeks ?> weeks</strong>
            </p>

        </div>

    </section>


    <!-- Footer -->

    <footer>

        <p>
            © 2026 LearnHub - Student Learning Resource Platform
        </p>

        <p>Learn Today, Lead Tomorrow!</p>

    </footer>

</body>

</html>
