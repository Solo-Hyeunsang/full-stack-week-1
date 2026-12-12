<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Build semantic HTML5 pages and responsive Flexbox and CSS Grid layouts.",
        "image" => "assets/web-notes.svg",
        "alt" => "Diagram showing HTML structure and CSS layout blocks",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "HTML & CSS Practice",
        "description" => "Hands-on exercises for navigation bars, cards, and mobile breakpoints.",
        "image" => "assets/study-workspace.svg",
        "alt" => "Illustration of a clean digital study workspace with three module cards",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ]
    ],
    [
        "title" => "Database Design Notes",
        "description" => "Summary of primary keys, foreign keys, and 1NF-3NF normalization examples.",
        "image" => "assets/db-diagram.svg",
        "alt" => "Entity diagram linking Students and Courses tables",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "PHP Fundamentals",
        "description" => "Store repeated data in arrays, process lists, and reuse helper functions.",
        "image" => "assets/web-notes.svg",
        "alt" => "Diagram showing HTML structure and CSS layout blocks",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudyHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <!-- Header with branding and navigation menu -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="#overview" class="brand">StudyHub</a>
      <nav aria-label="Main navigation">
        <ul class="nav-list">
          <li><a href="#overview">Overview</a></li>
          <li><a href="#resources">Courses</a></li>
          <li><a href="#beginner-courses">Beginner</a></li>
          <li><a href="#course-summary">Summary</a></li>
          <li><a href="#media">Multimedia</a></li>
          <li><a href="#announcements">Updates</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- CSS Grid page layout: Main Content + Sidebar -->
  <div class="container page-layout">
    <main>

      <!-- Section 1: Overview & Figure -->
      <section id="overview" class="card-box">
        <h1>CS Student Learning Platform</h1>
        <p class="lead">
          A minimal hub for second-year Computer Science notes, lab guides, and multimedia tutorials.
        </p>

        <figure>
          <img src="assets/study-workspace.svg" alt="Illustration of a clean digital study workspace with three module cards">
          <figcaption>Figure 1: Organized weekly study workspace for 5CS045 Full Stack Web Development.</figcaption>
        </figure>
      </section>

      <!-- Section 2: Featured Courses (Rendered with foreach) -->
      <section id="resources" class="card-box">
        <h2>Featured Courses</h2>
        <p>All courses below are stored in a single PHP array and printed with a loop.</p>

        <div class="resource-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="resource-card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <span class="course-meta">
                <?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= htmlspecialchars($course["category"]["Length"]) ?>
              </span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Section 3: Beginner Courses (Filtered with array_filter via getCoursesByLevel) -->
      <section id="beginner-courses" class="card-box">
        <h2>Beginner Courses</h2>
        <p>Showing only courses where the level is Beginner.</p>

        <div class="resource-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="resource-card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <span class="course-meta">
                <?= htmlspecialchars($course["category"]["Level"]) ?> &middot; <?= htmlspecialchars($course["category"]["Length"]) ?>
              </span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Section 4: Course at a Glance & Total Study Time -->
      <section id="course-summary" class="card-box">
        <h2>Course at a Glance</h2>
        <ul class="simple-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="summary-total">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>
      </section>

      <!-- Section 5: Multimedia Learning (Video & Audio) -->
      <section id="media" class="card-box">
        <h2>Multimedia Study Corner</h2>
        <p>Review short lecture clips and audio recaps directly in your browser.</p>

        <div class="media-grid">
          <article class="media-item">
            <h3>Week 1 Video Walkthrough</h3>
            <video controls width="640">
              <source src="assets/lecture-intro.mp4" type="video/mp4">
              Your browser does not support HTML5 video.
            </video>
            <p class="caption">4-second sample lecture slide demonstrating HTML5 video controls.</p>
          </article>

          <article class="media-item">
            <h3>Quick Audio Recap</h3>
            <audio controls>
              <source src="assets/study-audio.mp3" type="audio/mpeg">
              Your browser does not support HTML5 audio.
            </audio>
            <p class="caption">Short audio check clip for listening on mobile or desktop.</p>
          </article>
        </div>
      </section>

    </main>

    <!-- Sidebar: Secondary Academic Info -->
    <aside id="announcements" class="sidebar">
      <section class="card-box">
        <h2>Announcements</h2>
        <ul class="simple-list">
          <li><strong>Week 2 Lab:</strong> Use PHP arrays, array functions, and <code>functions.php</code>.</li>
          <li><strong>Study Group:</strong> Friday 2:00 PM in Lab 3.</li>
          <li><strong>Tip:</strong> Test your PHP page on <code>localhost:8000</code> or the BIC server.</li>
        </ul>
      </section>

      <section class="card-box">
        <h2>Weekly Study Checklist</h2>
        <ol class="simple-list">
          <li>Store repeated cards in a PHP array</li>
          <li>Filter, map, and reduce course data</li>
          <li>Move helpers into <code>functions.php</code></li>
          <li>Deploy to <code>~/workshops/week2/</code></li>
        </ol>
      </section>

      <section class="card-box">
        <h2>Helpful Links</h2>
        <ul class="simple-list">
          <li><a href="https://www.w3schools.com/html/default.asp" target="_blank" rel="noopener">W3Schools HTML Tutorial</a></li>
          <li><a href="https://www.w3schools.com/css/css3_flexbox.asp" target="_blank" rel="noopener">W3Schools Flexbox Guide</a></li>
          <li><a href="https://www.w3schools.com/css/css_grid.asp" target="_blank" rel="noopener">W3Schools CSS Grid Guide</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <a href="#overview">Back to top &uarr;</a>
    </div>
  </footer>

</body>
</html>
