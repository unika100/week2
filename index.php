
<?php

require_once 'functions.php';

// COURSE DATA
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Students learning with a laptop",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Python Programming",
        "description" => "Learn programming using Python.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code on a screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Database Management",
        "description" => "Understand databases and SQL.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database visualization",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Advanced Java",
        "description" => "Learn object-oriented programming.",
        "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600",
        "alt" => "Laptop showing programming code",
        "category" => [
            "Level" => "Advanced",
            "Length" => "4 weeks"
        ]
    ]
];

// TASK 3: BUILT-IN ARRAY FUNCTIONS

// 3.1 array_filter
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// 3.2 array_map
$courseSummaries = getCourseSummaries($featuredCourses);

// 3.3 array_reduce
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudySpace</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header>

        <div class="container">
            <section>
                <h1>StudySpace</h1>
                <p>Your Online Learning Platform</p>
            </section>
        </div>

        <!-- NAVIGATION -->
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#tutorials">Tutorials</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>

    </header>


    <!-- MAIN CONTENT AND SIDEBAR -->
    <div class="content-layout">

        <main>

            <!-- HOME -->
            <section id="home">
                <h2>Welcome to StudySpace</h2>

                <p>
                    Explore learning materials, improve your skills
                    and discover new opportunities with StudySpace.
                </p>
            </section>


            <!-- POPULAR COURSES -->
            <section id="courses">

                <h2>Popular Courses</h2>

                <?php foreach ($featuredCourses as $course): ?>

                    <article>

                        <img src="<?= $course["image"] ?>"
                             alt="<?= $course["alt"] ?>"
                             width="200">

                        <h3><?= $course["title"] ?></h3>

                        <p><?= $course["description"] ?></p>

                        <p>
                            Level: <?= $course["category"]["Level"] ?>
                        </p>

                        <p>
                            Duration:
                            <?= formatDuration((int) $course["category"]["Length"]) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </section>


            <!-- TASK 3.1 BEGINNER COURSES -->
            <section id="beginner">

                <h2>Beginner Courses</h2>

                <?php foreach ($beginnerCourses as $course): ?>

                    <article>

                        <h3><?= $course["title"] ?></h3>

                        <p><?= $course["description"] ?></p>

                        <p>
                            Duration:
                            <?= $course["category"]["Length"] ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </section>


            <!-- TASK 3.2 COURSE SUMMARIES -->
            <section id="summaries">

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?= $summary ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <!-- TASK 3.3 TOTAL STUDY TIME -->
            <section id="total">

                <h2>Total Study Time</h2>

                <p>
                    Total study time: <?= $totalWeeks ?> weeks
                </p>

            </section>


            <!-- RESOURCES -->
            <section id="resources">

                <h2>Study Resources</h2>

                <ul>
                    <li>Programming Notes</li>
                    <li>Lecture Materials</li>
                    <li>Practice Questions</li>
                    <li>Reference Books</li>
                </ul>

            </section>


            <!-- TUTORIALS -->
            <section id="tutorials">

                <h2>Learning Tutorials</h2>

                <p>
                    Explore tutorials to improve your knowledge.
                </p>

                <figure>

                    <img
                        src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600"
                        alt="Students learning with a laptop">

                    <figcaption>
                        Students learning and improving their digital skills.
                    </figcaption>

                </figure>

                <h3>Watch a Learning Video</h3>

                <video width="100%" height="300" controls>

                    <source
                        src="https://www.w3schools.com/html/mov_bbb.mp4"
                        type="video/mp4">

                    Your browser does not support video.

                </video>


                <h3>Listen to Audio</h3>

                <audio controls>

                    <source
                        src="https://www.w3schools.com/html/horse.mp3"
                        type="audio/mpeg">

                    Your browser does not support audio.

                </audio>

            </section>


            <!-- ABOUT -->
            <section id="about">

                <h2>About Us</h2>

                <p>
                    StudySpace helps students access useful learning resources.
                </p>

            </section>

        </main>


        <!-- SIDEBAR -->
        <aside>

            <h2>Study Tips</h2>

            <ul>
                <li>Make a daily study schedule.</li>
                <li>Take regular breaks.</li>
                <li>Practice what you learn.</li>
            </ul>

            <h2>Announcements</h2>

            <p>New learning materials are available!</p>

        </aside>

    </div>


    <!-- FOOTER -->
    <footer>

        <p>&copy; 2026 StudySpace. All rights reserved.</p>

        <p>Contact: studyspace@example.com</p>

    </footer>

</body>
</html>
