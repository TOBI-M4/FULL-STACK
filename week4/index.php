<?php

// Database connection and helpers
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/course-helpers.php';

// Include functions.php
require_once __DIR__ . '/function.php';

// Include again to demonstrate require_once
require_once __DIR__ . '/function.php';


// Search, filter and pagination (all values come from the URL)
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
if (!in_array($filter, COURSE_LEVELS, true)) {
    $filter = '';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($filter !== '') {
    $where[] = 'CourseLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT ' . COURSE_COLUMNS
     . $fromSql . $whereSql
     . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

// Popular Courses: the current page of results
$featuredCourses = array_map('mapCourseRow', $stmt->fetchAll());

// All courses, for the Beginner / Glance / Total sections below
$allStmt = $pdo->prepare('SELECT ' . COURSE_COLUMNS . ' FROM Course ORDER BY CourseID DESC');
$allStmt->execute();
$allCourses = array_map('mapCourseRow', $allStmt->fetchAll());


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
$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");

$courseSummaries = getCourseSummaries($allCourses);

$totalWeeks = getTotalWeeks($allCourses);

$pageTitle = 'LearnSpace - Student Learning Platform';
require __DIR__ . '/header.php';
?>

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

                <form method="get" action="index.php#courses" class="search-form">
                    <input type="search" name="q" placeholder="Search courses"
                           value="<?= htmlspecialchars($search) ?>">

                    <select name="filter">
                        <option value="">All levels</option>
                        <?php foreach (COURSE_LEVELS as $lvl): ?>
                            <option value="<?= htmlspecialchars($lvl) ?>"
                                <?= $filter === $lvl ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lvl) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php#courses">Reset</a>
                </form>

                <p class="results-info">
                    <?= (int) $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?> found
                    (page <?= (int) $page ?> of <?= (int) $totalPages ?>)
                </p>

                <div class="course-container">

                    <?php if (!$featuredCourses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">

                            <?php if ($course["image"] !== ''): ?>
                                <img
                                    src="<?php echo htmlspecialchars($course["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($course["alt"]); ?>">
                            <?php endif; ?>

                            <h3><?php echo htmlspecialchars($course["title"]); ?></h3>

                            <p><?php echo htmlspecialchars($course["description"]); ?></p>

                            <p>
                                <strong>Category:</strong>
                                <?php echo htmlspecialchars($course["category"]["Name"]); ?>
                            </p>

                            <p>
                                <strong>Level:</strong>
                                <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?php echo formatDuration($course["category"]["Length"]); ?>
                            </p>

                            <?php if ($course["link"] !== ''): ?>
                                <a href="<?php echo htmlspecialchars($course["link"]); ?>" target="_blank">
                                    Learn More
                                </a>
                            <?php endif; ?>

                            <p class="card-actions">
                                <a href="edit.php?id=<?= (int) $course['id'] ?>">Edit</a>
                                <a class="danger" href="delete.php?id=<?= (int) $course['id'] ?>">Delete</a>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="pagination">
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }
                        $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                        $class = $i === $page ? ' class="current"' : '';
                        echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
                    }
                    ?>
                    </nav>
                <?php endif; ?>

            </section>


            <!-- Beginner Courses -->
            <section>

                <h2>Beginner Courses</h2>

                <div class="course-container">

                    <?php if (!$beginnerCourses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <?php if ($course["image"] !== ''): ?>
                                <img
                                    src="<?php echo htmlspecialchars($course["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($course["alt"]); ?>">
                            <?php endif; ?>

                            <h3><?php echo htmlspecialchars($course["title"]); ?></h3>

                            <p><?php echo htmlspecialchars($course["description"]); ?></p>

                            <p>
                                <strong>Category:</strong>
                                <?php echo htmlspecialchars($course["category"]["Name"]); ?>
                            </p>

                            <p>
                                <strong>Level:</strong>
                                <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                            </p>

                            <p>
                                <strong>Duration:</strong>
                                <?php echo formatDuration($course["category"]["Length"]); ?>
                            </p>

                            <?php if ($course["link"] !== ''): ?>
                                <a href="<?php echo htmlspecialchars($course["link"]); ?>" target="_blank">
                                    Learn More
                                </a>
                            <?php endif; ?>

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

<?php require __DIR__ . '/footer.php'; ?>
