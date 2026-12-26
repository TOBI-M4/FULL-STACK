
<?php

// Include functions.php
require_once __DIR__ . '/function.php';

// Include again to demonstrate require_once
require_once __DIR__ . '/function.php';


// Featured Courses
$featuredCourses = [

    [
        "title" => "Programming",
        "description" => "Learn HTML, CSS, Java and Python programming.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500",
        "alt" => "Programming course",
        "link" => "https://www.w3schools.com/",
        "category" => [
            "Name" => "Computer Science",
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "Mathematics",
        "description" => "Improve your mathematical and problem-solving skills.",
        "image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=500",
        "alt" => "Mathematics study",
        "link" => "https://www.khanacademy.org/",
        "category" => [
            "Name" => "Mathematics",
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],

    [
        "title" => "English",
        "description" => "Develop your English writing and communication skills.",
        "image" => "https://images.unsplash.com/photo-1455390582262-044cdead277a?w=500",
        "alt" => "Writing and communication",
        "link" => "https://www.bbc.co.uk/learningenglish",
        "category" => [
            "Name" => "Language",
            "Level" => "Beginner",
            "Length" => 5
        ]
    ],

    [
        "title" => "Web Development",
        "description" => "Learn how to create modern and responsive websites.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=500",
        "alt" => "Web development",
        "link" => "https://www.w3schools.com/",
        "category" => [
            "Name" => "Computer Science",
            "Level" => "Beginner",
            "Length" => 4
        ]
    ]

];


// Learning Resources
$resources = [

    [
        "title" => "Study Notes",
        "description" => "Find useful notes and study materials for your subjects.",
        "link" => "https://www.khanacademy.org/"
    ],

    [
        "title" => "Online Tutorials",
        "description" => "Learn new skills through online tutorials and lessons.",
        "link" => "https://www.w3schools.com/"
    ],

    [
        "title" => "Research Materials",
        "description" => "Explore academic articles and research information.",
        "link" => "https://scholar.google.com/"
    ]

];


// Multimedia
$mediaItems = [

    [
        "title" => "Learning Video",
        "type" => "video",
        "source" => "https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4",
        "format" => "video/mp4"
    ],

    [
        "title" => "Learning Audio",
        "type" => "audio",
        "source" => "https://www.w3schools.com/html/horse.mp3",
        "format" => "audio/mpeg"
    ]

];


// Announcements
$announcements = [

    "New learning resources are available this week.",
    "Stay updated with upcoming courses and tutorials."

];


// Calling the functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnSpace - Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>

        <h1>LearnSpace</h1>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#media">Media</a>
            <a href="#about">About</a>
        </nav>

    </header>


    <!-- Hero Section -->
    <section class="hero" id="home">

        <div>
            <h2>Welcome to LearnSpace</h2>

            <p>
                Your journey towards knowledge and success starts here.
            </p>

            <a href="#courses" class="btn">Explore Courses</a>
        </div>

        <figure>
            <img
                src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800"
                alt="Students learning together">

            <figcaption>Learn, Grow and Succeed</figcaption>
        </figure>

    </section>


    <!-- Main Layout -->
    <main class="layout">

        <div class="content">

            <!-- Popular Courses -->
            <section id="courses">

                <h2>Popular Courses</h2>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <?php
                        $title = $course["title"];
                        $description = $course["description"];
                        $image = $course["image"];
                        $alt = $course["alt"];
                        $category = $course["category"]["Name"];
                        $level = $course["category"]["Level"];
                        $length = $course["category"]["Length"];
                        $link = $course["link"];
                        ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($image); ?>"
                                alt="<?php echo htmlspecialchars($alt); ?>">

                            <h3><?php echo htmlspecialchars($title); ?></h3>

                            <p><?php echo htmlspecialchars($description); ?></p>

                            <p>
                                <strong>Category:</strong>
                                <?php echo htmlspecialchars($category); ?>
                            </p>

                            <p>
                                <strong>Level:</strong>
                                <?php echo htmlspecialchars($level); ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?php echo formatDuration($length); ?>
                            </p>

                            <a href="<?php echo htmlspecialchars($link); ?>" target="_blank">
                                Learn More
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Beginner Courses -->
            <section>

                <h2>Beginner Courses</h2>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <?php
                        $title = $course["title"];
                        $description = $course["description"];
                        $image = $course["image"];
                        $alt = $course["alt"];
                        $category = $course["category"]["Name"];
                        $level = $course["category"]["Level"];
                        $length = $course["category"]["Length"];
                        $link = $course["link"];
                        ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($image); ?>"
                                alt="<?php echo htmlspecialchars($alt); ?>">

                            <h3><?php echo htmlspecialchars($title); ?></h3>

                            <p><?php echo htmlspecialchars($description); ?></p>

                            <p>
                                <strong>Category:</strong>
                                <?php echo htmlspecialchars($category); ?>
                            </p>

                            <p>
                                <strong>Level:</strong>
                                <?php echo htmlspecialchars($level); ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?php echo formatDuration($length); ?>
                            </p>

                            <a href="<?php echo htmlspecialchars($link); ?>" target="_blank">
                                Learn More
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Course Summaries -->
            <section>

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?php echo htmlspecialchars($summary); ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>


            <!-- Total Study Time -->
            <section>

                <h2>Total Study Time</h2>

                <p>
                    Total duration of all courses:

                    <strong>
                        <?php echo formatDuration($totalWeeks); ?>
                    </strong>
                </p>

            </section>


            <!-- Learning Resources -->
            <section id="resources">

                <h2>Learning Resources</h2>

                <?php foreach ($resources as $resource): ?>

                    <?php
                    $title = $resource["title"];
                    $description = $resource["description"];
                    $link = $resource["link"];
                    ?>

                    <article class="resource">

                        <h3><?php echo htmlspecialchars($title); ?></h3>

                        <p><?php echo htmlspecialchars($description); ?></p>

                        <a href="<?php echo htmlspecialchars($link); ?>" target="_blank">
                            Visit Resource
                        </a>

                    </article>

                <?php endforeach; ?>

            </section>


            <!-- Multimedia -->
            <section id="media">

                <h2>Multimedia Learning</h2>

                <div class="media-container">

                    <?php foreach ($mediaItems as $media): ?>

                        <?php
                        $title = $media["title"];
                        $type = $media["type"];
                        $source = $media["source"];
                        $format = $media["format"];
                        ?>

                        <article>

                            <h3><?php echo htmlspecialchars($title); ?></h3>

                            <?php if ($type == "video"): ?>

                                <video width="100%" controls>
                                    <source
                                        src="<?php echo htmlspecialchars($source); ?>"
                                        type="<?php echo htmlspecialchars($format); ?>">

                                    Your browser does not support video.
                                </video>

                            <?php elseif ($type == "audio"): ?>

                                <audio controls>
                                    <source
                                        src="<?php echo htmlspecialchars($source); ?>"
                                        type="<?php echo htmlspecialchars($format); ?>">

                                    Your browser does not support audio.
                                </audio>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

        </div>


        <!-- Sidebar -->
        <aside id="about">

            <h2>Study Tips</h2>

            <ul>
                <li>Manage your time effectively.</li>
                <li>Take regular breaks.</li>
                <li>Practice what you learn.</li>
                <li>Stay consistent with your studies.</li>
            </ul>


            <h2>Announcements</h2>

            <?php foreach ($announcements as $announcement): ?>

                <?php
                $message = $announcement;
                ?>

                <article class="resource">

                    <p><?php echo htmlspecialchars($message); ?></p>

                </article>

            <?php endforeach; ?>

        </aside>

    </main>


    <!-- Footer -->
    <footer>

        <h3>LearnSpace</h3>

        <p>Your online student learning platform</p>

        <p>&copy; 2026 LearnSpace. All Rights Reserved.</p>

    </footer>

</body>
</html>
