<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Web Foundations: HTML & CSS",
      "description" => "Build responsive pages from scratch using semantic HTML, Flexbox and CSS Grid. Includes weekly workshops and a final project.",
      "image" => "images/web.svg",
      "alt" => "Browser window showing a simple web page layout",
      "category" => ["Level" => "Beginner", "Length" => "6 weeks", "Modules" => 6],
      "link" => "#resources",
      "link_text" => "View module notes"
    ],
    [
      "title" => "Cyber Security Basics",
      "description" => "Learn threats, networks and safe practice through guided labs.",
      "image" => "images/security.svg",
      "alt" => "Shield with a padlock representing cyber security",
      "category" => ["Level" => "Intermediate", "Length" => "8 weeks", "Modules" => 8],
      "link" => "#resources",
      "link_text" => "View module notes"
    ],
    [
      "title" => "Smart Study Skills",
      "description" => "Note-taking, time management and exam revision methods that work.",
      "image" => "images/study.svg",
      "alt" => "Open book resting on a desk",
      "category" => ["Level" => "Beginner", "Length" => "4 weeks", "Modules" => 4],
      "link" => "#schedule",
      "link_text" => "See the study plan"
    ],
    [
      "title" => "Linux Server Essentials",
      "description" => "Command line, users, permissions and running your first web server.",
      "image" => "images/linux.svg",
      "alt" => "Terminal window with a command prompt",
      "category" => ["Level" => "Intermediate", "Length" => "5 weeks", "Modules" => 5],
      "link" => "#resources",
      "link_text" => "View module notes"
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sikai – Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="#top" id="top">
      <span class="brand-mark" aria-hidden="true">सि</span>
      <span>
        <strong>Sikai</strong>
        <small>Learn together, study smarter</small>
      </span>
    </a>
    <nav aria-label="Main navigation">
      <ul class="nav-list">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Watch &amp; Listen</a></li>
        <li><a href="#schedule">Study Plan</a></li>
        <li><a href="#footer">Contact</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h1>Every lesson, note and past paper in one place.</h1>
      <p>Sikai gives students free access to course notes, video lessons, audio revision and study plans, built for college learners in Nepal.</p>
      <a class="btn" href="#courses">Browse courses</a>
      <a class="btn btn-light" href="#resources">Download notes</a>
    </div>
    <figure class="hero-fig">
      <img src="images/hero.svg" alt="Illustration of a school building in front of snowy Himalayan peaks">
      <figcaption>Learning at the foot of the Himalayas: Sikai is built for Nepali students.</figcaption>
    </figure>
  </section>

  <div class="layout">
    <main>
      <section id="courses">
        <h2>Featured courses</h2>
        <div class="card-grid">
          <?php foreach ($featuredCourses as $index => $course): ?>
          <article class="card<?= $index === 0 ? ' card-wide' : '' ?>">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <ul class="meta">
                <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
                <li><?= htmlspecialchars($course["category"]["Length"]) ?></li>
                <li><?= (int) $course["category"]["Modules"] ?> modules</li>
              </ul>
              <a href="<?= htmlspecialchars($course["link"]) ?>"><?= htmlspecialchars($course["link_text"]) ?></a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner courses</h2>
        <p>New to the subject? Start with these.</p>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <ul class="meta">
                <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
                <li><?= htmlspecialchars($course["category"]["Length"]) ?></li>
                <li><?= (int) $course["category"]["Modules"] ?> modules</li>
              </ul>
              <a href="<?= htmlspecialchars($course["link"]) ?>"><?= htmlspecialchars($course["link_text"]) ?></a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="resources">
        <h2>Study resources</h2>
        <p>Pick a resource type to get started. All materials are free to download.</p>
        <ul class="chips">
          <li><a href="#">Lecture notes</a></li>
          <li><a href="#">Past questions</a></li>
          <li><a href="#">Cheat sheets</a></li>
          <li><a href="#">Practice quizzes</a></li>
          <li><a href="#">Reading lists</a></li>
          <li><a href="#">Project templates</a></li>
        </ul>
        <h3>How to use a module</h3>
        <ol>
          <li>Read the lecture notes before class.</li>
          <li>Watch the matching video lesson.</li>
          <li>Attempt the practice quiz without looking at the answers.</li>
          <li>Review mistakes and add them to your cheat sheet.</li>
        </ol>
        <p>Need more? Visit the <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a> or the <a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools tutorials</a>.</p>
      </section>

      <section id="media">
        <h2>Watch and listen</h2>
        <div class="media-row">
          <figure>
            <video controls preload="metadata" width="640">
              <source src="media/sample-lesson.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <figcaption>Video lesson: Introduction to the CSS box model (sample clip).</figcaption>
          </figure>
          <div class="audio-box">
            <h3>Revision podcast</h3>
            <p>Listen to a short audio summary while you travel or take a break.</p>
            <audio controls preload="none">
              <source src="media/study-podcast.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <p class="small">Episode 1: Planning your first week of study.</p>
          </div>
        </div>
      </section>
    </main>

    <aside aria-label="Announcements and deadlines">
      <section class="panel">
        <h2>Announcements</h2>
        <article>
          <h3>New: CSS Grid workshop</h3>
          <p>Live lab this Friday in the main computer room.</p>
        </article>
        <article>
          <h3>Library hours extended</h3>
          <p>Open until 8 pm during exam weeks.</p>
        </article>
      </section>
      <section class="panel">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>
      <section class="panel" id="schedule">
        <h2>Study plan</h2>
        <ul>
          <li>Sun: Read new notes</li>
          <li>Mon: Video lesson</li>
          <li>Tue: Practice quiz</li>
          <li>Wed: Group study</li>
          <li>Thu: Lab project</li>
          <li>Fri: Revision</li>
        </ul>
      </section>
    </aside>
  </div>

  <footer id="footer">
    <div class="footer-grid">
      <section>
        <h2>Sikai</h2>
        <p>A free learning resource platform for students.</p>
      </section>
      <section>
        <h2>Quick links</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Watch &amp; Listen</a></li>
        </ul>
      </section>
      <section>
        <h2>Contact</h2>
        <p>Pepsicola, Kathmandu, Nepal<br>hello@sikai.example</p>
      </section>
      <p class="copy">&copy; 2026 Sikai. Built for the Week 2 PHP &amp; CSS workshop.</p>
    </div>
  </footer>
</body>
</html>
