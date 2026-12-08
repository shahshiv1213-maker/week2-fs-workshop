
<?php

// Include reusable functions
require_once 'functions.php';


// COURSE DATA
$courses = [

    [
        "title" => "HTML Fundamentals",
        "description" => "Learn HTML elements, tags, forms and the structure of web pages.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800&q=85",
        "alt" => "Programming code on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "label" => "WEB DEVELOPMENT",
        "link" => "https://developer.mozilla.org/en-US/docs/Web/HTML"
    ],

    [
        "title" => "CSS Web Design",
        "description" => "Discover styling, layouts, colors and responsive website design.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&q=85",
        "alt" => "Programming code displayed on a monitor",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "label" => "WEB DESIGN",
        "link" => "https://developer.mozilla.org/en-US/docs/Web/CSS"
    ],

    [
        "title" => "Python Programming",
        "description" => "Start programming with Python and understand its fundamentals.",
        "image" => "https://images.unsplash.com/photo-1526379879527-8559ecfcaec0?w=800&q=85",
        "alt" => "Computer screen showing programming code",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "label" => "PROGRAMMING",
        "link" => "https://www.python.org/about/gettingstarted/"
    ]

];


// WEEK 2: BUILT-IN ARRAY FUNCTIONS

// 1. Filter beginner courses
$beginnerCourses = getCoursesByLevel($courses, "Beginner");


// 2. Create course summaries
$courseSummaries = getCourseSummaries($courses);


// 3. Calculate total study weeks
$totalWeeks = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnHub | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <!-- HEADER -->
    <header>

        <h1>Learn<span>Hub.</span></h1>

        <p>Your Gateway to Knowledge</p>

    </header>


    <!-- NAVIGATION -->
    <nav>

        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#tutorials">Tutorials</a>
        <a href="#contact">Contact</a>

    </nav>


    <!-- MAIN CONTENT -->
    <main id="home">


        <!-- WELCOME SECTION -->
        <section class="welcome">

            <div class="welcome-content">

                <span class="welcome-tag">WELCOME TO LEARNHUB</span>

                <h2>
                    Learn New Skills.<br>
                    <span>Build Your Future.</span>
                </h2>

                <p>
                    Explore quality courses, programming tutorials
                    and useful learning resources. Start your learning
                    journey and turn your ideas into reality.
                </p>

                <a href="#courses" class="primary-btn">
                    Explore Courses →
                </a>

            </div>

        </section>



        <!-- MAIN LAYOUT -->
        <div class="layout">


            <!-- MAIN CONTENT -->
            <div class="content">


                <!-- FEATURED COURSES -->
                <section id="courses">

                    <span class="section-tag">START LEARNING</span>

                    <h2>Featured Courses</h2>


                    <div class="course-container">

                        <!-- Display courses using foreach -->
                        <?php foreach ($courses as $course): ?>

                            <article class="course">

                                <img
                                    src="<?php echo htmlspecialchars($course["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($course["alt"]); ?>"
                                    loading="lazy"
                                >

                                <div class="course-info">

                                    <span class="course-category">
                                        <?php echo htmlspecialchars($course["label"]); ?>
                                    </span>

                                    <h3>
                                        <?php echo htmlspecialchars($course["title"]); ?>
                                    </h3>

                                    <p>
                                        <?php echo htmlspecialchars($course["description"]); ?>
                                    </p>

                                    <a
                                        href="<?php echo htmlspecialchars($course["link"]); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Explore Course →
                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>



                <!-- BEGINNER COURSES -->
                <section id="beginner-courses">

                    <span class="section-tag">START WITH THE BASICS</span>

                    <h2>Beginner Courses</h2>

                    <div class="course-container">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="course">

                                <img
                                    src="<?php echo htmlspecialchars($course["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($course["alt"]); ?>"
                                    loading="lazy"
                                >

                                <div class="course-info">

                                    <span class="course-category">
                                        <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                                    </span>

                                    <h3>
                                        <?php echo htmlspecialchars($course["title"]); ?>
                                    </h3>

                                    <p>
                                        <?php echo htmlspecialchars($course["description"]); ?>
                                    </p>

                                    <span>
                                        <?php echo htmlspecialchars($course["category"]["Length"]); ?>
                                    </span>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>



                <!-- COURSE SUMMARY -->
                <section id="course-summary">

                    <span class="section-tag">COURSE OVERVIEW</span>

                    <h2>Course at a Glance</h2>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li>
                                <?php echo htmlspecialchars($summary); ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </section>



                <!-- TOTAL STUDY TIME -->
                <section id="total-study-time">

                    <span class="section-tag">YOUR LEARNING JOURNEY</span>

                    <h2>Total Study Time</h2>

                    <p>
                        Total study time:
                        <strong>
                            <?php echo htmlspecialchars(formatDuration($totalWeeks)); ?>
                        </strong>
                    </p>

                </section>



                <!-- LEARNING RESOURCES -->
                <section id="resources">

                    <span class="section-tag">LEARNING MATERIAL</span>

                    <h2>Learning Resources</h2>

                    <p class="section-description">
                        Access useful documentation and beginner-friendly
                        guides to improve your programming knowledge.
                    </p>


                    <div class="resource-list">


                        <a
                            href="https://developer.mozilla.org/en-US/docs/Web/HTML"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="resource-item"
                        >

                            <div class="resource-icon html-icon">H</div>

                            <div>
                                <h3>HTML Learning Guide</h3>
                                <p>Learn the structure of web pages.</p>
                            </div>

                            <span class="resource-arrow">→</span>

                        </a>



                        <a
                            href="https://developer.mozilla.org/en-US/docs/Web/CSS"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="resource-item"
                        >

                            <div class="resource-icon css-icon">C</div>

                            <div>
                                <h3>CSS Documentation</h3>
                                <p>Learn website styling and layouts.</p>
                            </div>

                            <span class="resource-arrow">→</span>

                        </a>



                        <a
                            href="https://www.python.org/about/gettingstarted/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="resource-item"
                        >

                            <div class="resource-icon python-icon">Py</div>

                            <div>
                                <h3>Python Beginner Guide</h3>
                                <p>Understand programming with Python.</p>
                            </div>

                            <span class="resource-arrow">→</span>

                        </a>


                    </div>

                </section>



                <!-- VIDEO TUTORIAL -->
                <section id="tutorials">

                    <span class="section-tag">WATCH AND LEARN</span>

                    <h2>Video Tutorial</h2>

                    <p class="section-description">
                        Improve your web development skills with
                        this beginner-friendly HTML tutorial.
                    </p>


                    <div class="video-container">

                        <video controls preload="metadata" width="100%">

                            <source
                                src="./media/html-tutorial.mp4"
                                type="video/mp4"
                            >

                            Sorry, your browser cannot play this video.

                        </video>

                    </div>


                    <p class="video-caption">
                        Learn HTML - Beginner Video Tutorial
                    </p>

                </section>


            </div>



            <!-- SIDEBAR -->
            <aside>


                <!-- ANNOUNCEMENTS -->
                <div class="sidebar-section">

                    <span class="section-tag">WHAT'S NEW</span>

                    <h2>Latest Announcements</h2>

                    <ul class="announcement-list">

                        <li>
                            <span class="announcement-dot"></span>
                            Welcome to LearnHub!
                        </li>

                        <li>
                            <span class="announcement-dot"></span>
                            New HTML course available.
                        </li>

                        <li>
                            <span class="announcement-dot"></span>
                            Weekly study materials uploaded.
                        </li>

                    </ul>

                </div>


                <div class="sidebar-divider"></div>



                <!-- STUDY TIPS -->
                <div class="sidebar-section">

                    <span class="section-tag">STUDY SMARTER</span>

                    <h2>Study Tips</h2>

                    <ol class="tips-list">

                        <li>Study consistently every day.</li>

                        <li>Practice coding regularly.</li>

                        <li>Take regular breaks.</li>

                        <li>Review your notes frequently.</li>

                    </ol>

                </div>



                <!-- STUDY IMAGE -->
                <figure class="study-image">

                    <img
                        src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800&q=85"
                        alt="Study materials and books on a desk"
                        loading="lazy"
                    >

                    <figcaption>
                        Small steps lead to big achievements!
                    </figcaption>

                </figure>



                <!-- MOTIVATION -->
                <div class="motivation-box">

                    <h3>Keep Growing!</h3>

                    <p>
                        Every expert was once a beginner.
                        Keep learning and never give up.
                    </p>

                </div>


            </aside>


        </div>

    </main>



    <!-- FOOTER -->
    <footer id="contact">

        <h2>Learn<span>Hub.</span></h2>

        <p>Learn Today, Lead Tomorrow.</p>


        <div class="footer-links">

            <a href="#home">Home</a>

            <a href="#courses">Courses</a>

            <a href="#resources">Resources</a>

            <a href="#tutorials">Tutorials</a>

        </div>


        <p class="copyright">

            &copy; 2026 LearnHub. All rights reserved.

        </p>

    </footer>


</body>

</html>
