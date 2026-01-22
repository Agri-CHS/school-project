<?php
// Include the top navigation bar
include 'topnav.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Egerton University | Department of Crops, Horticulture & Soil Science</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<!-- HERO SECTION -->
<section class="hero">
    <img src="images/hero.jpg" alt="Hero Image" class="hero-bg">
    <div class="hero-overlay"></div>
    <h1 class="hero-title">Department of Crops, Horticulture & Soil Science</h1>
    <p class="hero-sub">Advancing Sustainable Agriculture, Research & Innovation</p>
</section>

<!-- ABOUT SECTION -->
<section class="about">
    <h2>About the Department</h2>
    <p>
        The Department of Crops, Horticulture & Soil Science at Egerton University is dedicated to excellence in teaching,
        research, and innovation. We focus on sustainable crop production, modern horticultural practices, soil fertility,
        and environmental conservation.
    </p>
</section>

<!-- KEY FOCUS AREAS -->
<section class="focus-areas">
    <h2>Our Key Focus Areas</h2>

    <div class="cards">
        <div class="card">
            <img src="images/crop.jpg" alt="Crop Science">
            <h3>Crop Science</h3>
            <p>Improving crop varieties and enhancing food security through research.</p>
            <a href="#" class="btn">Read More</a>
        </div>

        <div class="card">
            <img src="images/hort.jpg" alt="Horticulture">
            <h3>Horticulture</h3>
            <p>Modern production techniques for fruits, vegetables and flowers.</p>
            <a href="#" class="btn">Read More</a>
        </div>

        <div class="card">
            <img src="images/soil.jpg" alt="Soil Science">
            <h3>Soil Science</h3>
            <p>Soil fertility, land management and environmental conservation.</p>
            <a href="#" class="btn">Read More</a>
        </div>
    </div>
</section>

<!-- RESEARCH PROJECTS -->
<section class="projects">
    <h2>Major Research Projects</h2>

    <div class="cards">
        <div class="card">
            <img src="images/tagdev.jpg" alt="TAGDEV Program">
            <h3>TAGDEV Program</h3>
            <p>A capacity-building project preparing future agricultural leaders.</p>
            <a href="#" class="btn">View Details</a>
        </div>

        <div class="card">
            <img src="images/agra.jpg" alt="Agra Initiative">
            <h3>AGRA-KSPI Initiative</h3>
            <p>Supporting agricultural knowledge sharing and youth involvement.</p>
            <a href="#" class="btn">View Details</a>
        </div>
    </div>
</section>

<?php
// FOOTER INCLUDE (optional)
// include 'footer.php';
?>

</body>
</html>