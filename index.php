<?php

require "db_connect.php";

$sql = "SELECT * FROM profile WHERE id = 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$skills_sql = "SELECT * FROM skills";
$skills_result = mysqli_query($conn, $skills_sql);

$projects_sql = "SELECT * FROM projects ORDER BY id";
$projects_result = mysqli_query($conn, $projects_sql);

$projects = [];

while ($project = mysqli_fetch_assoc($projects_result)) {
    $projects[] = $project;
}

$project_count = count($projects);

$highlights_sql = "SELECT * FROM highlights ORDER BY id";
$highlights_result = mysqli_query($conn, $highlights_sql);

$cert_sql = "SELECT * FROM certifications";
$cert_result = mysqli_query($conn, $cert_sql);

$certificates = [];

while ($certificate = mysqli_fetch_assoc($cert_result)) {
    $certificates[] = $certificate;
}

$full_name = trim($row["name"] . " " . $row["last_name"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($full_name); ?> | Software Engineering</title>

    <meta name="description"
          content="<?php echo htmlspecialchars($row["headline"]); ?>">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($full_name); ?> | Software Engineering">
    <meta property="og:description" content="<?php echo htmlspecialchars($row["headline"]); ?>">
    <meta property="og:url" content="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/">
    <meta property="og:image" content="https://<?php echo htmlspecialchars($_SERVER["HTTP_HOST"]); ?>/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Familjen+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap">

    <link rel="stylesheet" href="style.css?v=14">

    <link rel="icon" href="favicon.svg">
</head>

<body>

    <header class="bar">
        <div class="wrap bar-inner">

            <a class="tile tile-sm" href="#top">Sd</a>

            <nav class="menu">
                <a href="#work">Work</a>
                <a href="#about">About</a>
                <a class="menu-extra" href="#certifications">Certifications</a>
                <a href="#contact">Contact</a>
                <a class="menu-cv"
                   href="<?php echo htmlspecialchars($row["cv_file"]); ?>"
                   target="_blank"
                   rel="noopener">
                    View CV
                </a>
            </nav>

        </div>
    </header>

    <main id="top">

        <section class="hero wrap">

            <div class="hero-copy">

                <h1 class="hero-name">
                    <span><?php echo htmlspecialchars($row["name"]); ?></span>
                    <span class="hero-last"><?php echo htmlspecialchars($row["last_name"]); ?></span>
                </h1>

                <p class="hero-pitch">
                    <?php echo htmlspecialchars($row["headline"]); ?>
                </p>

                <div class="hero-actions">

                    <a href="#work" class="btn btn-main">
                        See my work
                    </a>

                    <a href="<?php echo htmlspecialchars($row["cv_file"]); ?>"
                       class="btn btn-line"
                       download>
                        Download CV
                    </a>

                </div>

            </div>

            <div class="hero-side">

                <div class="tile tile-lg">
                    <span>Sd</span>
                </div>

                <ul class="hero-facts">

                    <li><?php echo htmlspecialchars($row["specialization"]); ?></li>

                    <?php
                    foreach ($certificates as $certificate) {
                    ?>

                        <li><?php echo htmlspecialchars($certificate["title"]); ?></li>

                    <?php
                    }
                    ?>

                </ul>

            </div>

        </section>

        <section class="work wrap" id="work">

            <div class="work-head">

                <h2 class="title">Selected work</h2>

                <?php
                if ($project_count > 1) {
                ?>

                    <div class="slider-controls">

                        <span class="slider-count">
                            <span id="slide-now">01</span> / <?php echo str_pad($project_count, 2, "0", STR_PAD_LEFT); ?>
                        </span>

                        <button class="slider-btn" id="slide-prev" type="button">
                            &larr;
                        </button>

                        <button class="slider-btn" id="slide-next" type="button">
                            &rarr;
                        </button>

                    </div>

                <?php
                }
                ?>

            </div>

            <div class="slider" id="slider">

                <?php
                foreach ($projects as $project) {
                ?>

                    <article class="slide">

                        <?php
                        if (!empty($project["image"]) && !empty($project["github_url"])) {
                        ?>

                            <a class="window"
                               href="<?php echo htmlspecialchars($project["github_url"]); ?>"
                               target="_blank"
                               rel="noopener noreferrer">

                                <span class="window-bar">
                                    <i></i><i></i><i></i>
                                </span>

                                <img src="<?php echo htmlspecialchars($project["image"]); ?>"
                                     alt="<?php echo htmlspecialchars($project["title"]); ?> screenshot"
                                     loading="lazy">

                            </a>

                        <?php
                        } elseif (!empty($project["image"])) {
                        ?>

                            <div class="window">

                                <span class="window-bar">
                                    <i></i><i></i><i></i>
                                </span>

                                <img src="<?php echo htmlspecialchars($project["image"]); ?>"
                                     alt="<?php echo htmlspecialchars($project["title"]); ?> screenshot"
                                     loading="lazy">

                            </div>

                        <?php
                        } else {
                        ?>

                            <div class="window window-empty">

                                <span class="window-bar">
                                    <i></i><i></i><i></i>
                                </span>

                                <span class="window-title">
                                    <?php echo htmlspecialchars($project["title"]); ?>
                                </span>

                            </div>

                        <?php
                        }
                        ?>

                        <div class="feature-copy">

                            <h3>
                                <?php echo htmlspecialchars($project["title"]); ?>
                            </h3>

                            <p class="stack">
                                <?php echo htmlspecialchars($project["tech"]); ?>
                            </p>

                            <p class="feature-desc">
                                <?php echo htmlspecialchars($project["description"]); ?>
                            </p>

                            <?php
                            if (!empty($project["github_url"])) {
                            ?>

                                <a class="go"
                                   href="<?php echo htmlspecialchars($project["github_url"]); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    View on GitHub <span>&rarr;</span>
                                </a>

                            <?php
                            }
                            ?>

                        </div>

                    </article>

                <?php
                }
                ?>

            </div>

            <?php
            if ($project_count > 1) {
            ?>

                <div class="slider-dots" id="slider-dots">

                    <?php
                    foreach ($projects as $number => $project) {
                    ?>

                        <button class="dot <?php if ($number == 0) { echo "dot-active"; } ?>"
                                type="button"
                                data-slide="<?php echo $number; ?>">
                        </button>

                    <?php
                    }
                    ?>

                </div>

            <?php
            }
            ?>

        </section>

        <section class="about wrap" id="about">

            <div class="about-head">

                <div class="about-side">

                    <h2 class="title">About</h2>

                    <dl class="facts">

                        <?php
                        while ($highlight = mysqli_fetch_assoc($highlights_result)) {
                        ?>

                            <div class="fact">
                                <dt><?php echo htmlspecialchars($highlight["label"]); ?></dt>
                                <dd><?php echo htmlspecialchars($highlight["value"]); ?></dd>
                            </div>

                        <?php
                        }
                        ?>

                    </dl>

                </div>

                <div class="about-text">

                    <p class="about-big">
                        <?php echo htmlspecialchars($row["about_lead"]); ?>
                    </p>

                    <p class="about-lead">
                        <?php echo htmlspecialchars($row["bio"]); ?>
                    </p>

                </div>

            </div>

            <div class="skills">

                <?php
                while ($skill = mysqli_fetch_assoc($skills_result)) {
                ?>

                    <div class="skill">

                        <h3>
                            <?php echo htmlspecialchars($skill["title"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($skill["description"]); ?>
                        </p>

                    </div>

                <?php
                }
                ?>

            </div>

        </section>

        <section class="certs wrap" id="certifications">

            <h2 class="title">Certifications</h2>

            <div class="cert-grid">

                <?php
                foreach ($certificates as $certificate) {
                ?>

                    <article class="cert">

                        <img src="<?php echo htmlspecialchars($certificate["image"]); ?>"
                             alt="<?php echo htmlspecialchars($certificate["title"]); ?>"
                             width="72"
                             height="72">

                        <p>
                            <strong><?php echo htmlspecialchars($certificate["title"]); ?></strong>
                            <span><?php echo htmlspecialchars($certificate["issuer"]); ?></span>
                        </p>

                        <a class="go"
                           href="<?php echo htmlspecialchars($certificate["verify_url"]); ?>"
                           target="_blank"
                           rel="noopener noreferrer">
                            Verify credential <span>&rarr;</span>
                        </a>

                    </article>

                <?php
                }
                ?>

            </div>

        </section>

        <section class="contact wrap" id="contact">

            <div class="contact-head">

                <h2 class="title">Let's connect</h2>

                <p class="contact-text">
                    <?php echo htmlspecialchars($row["contact_text"]); ?>
                </p>

            </div>

            <div class="contact-body">

                <a class="mail" href="mailto:<?php echo htmlspecialchars($row["email"]); ?>">
                    <?php echo htmlspecialchars($row["email"]); ?>
                </a>

                <div class="contact-links">

                    <a href="<?php echo htmlspecialchars($row["linkedin"]); ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        LinkedIn <span>&nearr;</span>
                    </a>

                    <a href="<?php echo htmlspecialchars($row["github"]); ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        GitHub <span>&nearr;</span>
                    </a>

                    <a href="<?php echo htmlspecialchars($row["cv_file"]); ?>"
                       target="_blank"
                       rel="noopener">
                        CV <span>&nearr;</span>
                    </a>

                </div>

            </div>

        </section>

    </main>

    <footer class="foot wrap">

        <span class="foot-sign">
            <span class="tile tile-xs">Sd</span>
            <span><?php echo htmlspecialchars($full_name); ?></span>
        </span>

        <span>Designed and built by <?php echo htmlspecialchars($full_name); ?>, 2026</span>

        <a href="#top">Back to top</a>

    </footer>

    <script src="script.js?v=3"></script>

</body>
</html>
