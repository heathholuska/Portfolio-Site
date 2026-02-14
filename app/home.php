<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($profile['name']) ?> - Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <h1 class="logo"><?= htmlspecialchars($profile['name']) ?></h1>
        <ul>
            <li><a href="#about">About</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#experience">Experience</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <h2><?= htmlspecialchars($profile['tagline']) ?></h2>
            <button id="cta-btn">View My Work</button>
        </div>
    </header>

    <section id="about" class="container">
        <h2>About Me</h2>
        <p class="summary"><?= htmlspecialchars($profile['summary']) ?></p>
    </section>

    <section id="projects" class="container bg-light">
        <h2>Software Development Projects</h2>
        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
                <div class="project-card">
                    <h3><?= htmlspecialchars($project['title']) ?></h3>
                    <div class="tech-stack">
                        <?php foreach ($project['technologies'] as $tech): ?>
                            <span class="tech-tag"><?= htmlspecialchars($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <p><?= htmlspecialchars($project['description']) ?></p>
                    <a href="<?= htmlspecialchars($project['link']) ?>" class="project-link" target="_blank">View Code &rarr;</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="experience" class="container">
        <h2>Professional Experience</h2>
        <div class="timeline">
            <?php foreach ($experience as $job): ?>
                <div class="job-card">
                    <h3><?= htmlspecialchars($job['title']) ?></h3>
                    <h4><?= htmlspecialchars($job['company']) ?> | <?= htmlspecialchars($job['location']) ?></h4>
                    <span class="date-badge"><?= htmlspecialchars($job['dates']) ?></span>
                    <p><?= htmlspecialchars($job['description']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="skills" class="container bg-light">
        <h2>Technical Skills</h2>
        <div class="skills-grid">
            <?php foreach ($skills as $category => $skillList): ?>
                <div class="skill-category">
                    <h3><?= htmlspecialchars($category) ?></h3>
                    <ul>
                        <?php foreach ($skillList as $skill): ?>
                            <li><?= htmlspecialchars($skill) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="contact" class="container">
        <h2>Get In Touch</h2>
        <p class="summary">Email: <a href="mailto:<?= htmlspecialchars($profile['email']) ?>"><?= htmlspecialchars($profile['email']) ?></a></p>
        <p class="summary">Phone: <?= htmlspecialchars($profile['phone']) ?></p>

        <div class="contact-form-container">
            <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
                <p class="success-msg">Thank you! Your message has been sent successfully.</p>
            <?php elseif (isset($_GET['status']) && $_GET['status'] === 'error'): ?>
                <p class="error-msg">Please fill out all fields with a valid email address.</p>
            <?php endif; ?>

            <form action="index.php?action=submitContact" method="POST" class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email Address" required>
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit" id="submit-btn">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($profile['name']) ?>. All rights reserved.</p>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>