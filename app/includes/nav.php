<?php require_once __DIR__ . '/../models/SectionVisibility.php'; ?>
<nav class="site-nav" aria-label="Main navigation">
    <div class="nav-inner">
        <a class="brand" href="index.php" aria-label="BBK home">
            <img src="assets/img/bbk_logo.png" alt="Bridging Borders Kigali logo">
            <span>Bridging Borders<br><strong>Kigali</strong></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-menu"><span></span><span></span><span></span><b class="sr-only">Open menu</b></button>
        <div class="nav-links" id="main-menu">
            <a href="index.php">Home</a>
            <?php if (SectionVisibility::isVisible('about')): ?><a href="about.php">Our story</a><?php endif; ?>
            <?php if (SectionVisibility::isVisible('where_we_work')): ?><a href="where-we-work.php">Where we work</a><?php endif; ?>
            <?php if (SectionVisibility::isVisible('methodology')): ?><a href="methodology.php">How it works</a><?php endif; ?>
            <?php if (SectionVisibility::isVisible('timeline')): ?><a href="timeline.php">Timeline</a><?php endif; ?>
            <?php if (SectionVisibility::isVisible('stories')): ?><a href="stories.php" class="nav-cta">Read stories</a><?php endif; ?>
        </div>
    </div>
</nav>
