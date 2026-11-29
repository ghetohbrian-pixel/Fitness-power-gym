<?php
require_once 'db.php';
$loggedIn = !empty($_SESSION['member_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FITNESS POWER GYM | Build Your Confidence</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">FITNESS <span>POWER</span> GYM</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation">☰</button>
    <nav id="mainNav">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#plans">Membership</a>
        <a href="#contact">Contact</a>
        <?php if ($loggedIn): ?>
            <a class="nav-button" href="dashboard.php">My account</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a class="nav-button" href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<main>
<section class="hero" id="home">
    <div class="hero-content">
        <p class="eyebrow">WELCOME TO FITNESS POWER GYM</p>
        <h1>BUILD <span>YOUR </span>BODY.<br><span>BUILD </span>YOUR<span> CONFIDENCE.</span></h1>
        <p><i>Train stronger, feel healthier and become the best version of yourself.</i></p>
        <div class="hero-actions">
            <a class="button" href="register.php">Become a member</a>
            <a class="button button-outline" href="#services">Explore services</a>
        </div>
    </div>
</section>

<section class="section" id="about">
    <div class="section-heading">
        <p class="eyebrow">WHO WE ARE</p>
        <h2>ABOUT <span>OUR </span>GYM</span></h2>
    </div>
     <hr>
    <div class="about-grid">
        <div>
            <h3>Your fitness journey starts here</h3>
            <p><i>FITNESS POWER GYM is a place to work towards your fitness goals in a supportive environment. Whether you are a beginner or an experienced athlete, you can build healthy habits at your own pace.</p>
            <p>Our goal is to help members improve strength, fitness and confidence through regular exercise.</i></p>
            <a class="text-link" href="register.php">Join our gym →</a>
        </div>
        <div class="about-panel">
            <strong>STRONGER EVERY DAY</strong>
            <span>Consistency • Discipline • Results</span>
        </div>
    </div>
</section>

<section class="section section-dark" id="services">
    <div class="section-heading">
        <p class="eyebrow">WHAT WE OFFER</p><hr>
        <h2>OUR <span>SERVICES</span></h2>
    </div>
    <div class="card-grid">
        <article class="service-card"><div class="service-icon"><img src="brian.jpg" ></div><h3>Strength Training</h3><p>Build strength using gym equipment and structured workouts.</p></article>
        <article class="service-card"><div class="service-icon"><img src="brian2.jpg"></div><h3>Cardio Training</h3><p>Improve endurance and heart health through cardio exercise.</p></article>
        <article class="service-card"><div class="service-icon"><img src="brian3.jpg"></div><h3>Group Fitness</h3><p>Stay motivated while exercising alongside other members.</p></article>
        
    </div>
</section>
    <div class="section-heading">
    <h2 > Make Practice from the Videos<span> For extra Flexibility.</span></h2> </div>
    <div class="card-video">
      
     <article class="service-card"><div class="service-icon"><video src="v1/video1.mp4"></div><h3>Morning Run</h3><p>Start Morning run with other members.</p></article><control/>
     <article class="service-card"><div class="service-icon"><video src="v1/video1.mp4"></div><h3>Boxing Training</h3><p>Build your strength and start training boxing.</p></article><control/>
       <!--article class="service-card"><div class="service-icon"><video src="v1/video.mp4"></div><h3>Boxing Training</h3><p>Build your strength and start training boxing.</p></article><control/-->
     </div>

<section class="section" id="plans">
    <div class="section-heading">
        <p class="eyebrow">CHOOSE YOUR PLAN</p> 
        <h2>MEMBERSHIP <span>PLANS</span></h2><hr>
        <p><b>Select a plan when you register. Start your GYM Exercise.</p>
    </div>
    <div class="card-grid plans-grid">
        <article class="plan-card featured"><h3>Monthly</h3><p class="price">KSh 2,000 <small>/ month</small></p><p>Access to gym training for one month.</p><a class="button" href="register.php?plan=monthly">Choose plan</a></article>
        <article class="plan-card featured"><p class="plan-tag">POPULAR</p><h3>Quarterly</h3><p class="price">KSh 5,000 <small>/ 3 months</small></p><p>Three months of gym training.</p><a class="button" href="register.php?plan=quarterly">Choose plan</a></article>
        <article class="plan-card featured"><h3>Yearly</h3><p class="price">KSh 25,000 <small>/ year</small></p><p>A full year of gym training.</p><a class="button" href="register.php?plan=yearly">Choose plan</a></article>
    </div>
</section>

<section class="section section-dark" id="contact">
    <div class="section-heading">
        <p class="eyebrow">GET IN TOUCH</p>
        <h2>CONTACT <span>US</span></h2><hr>
    </div>
    <div class="contact-box">
        <div><h3>Ready to get started?</h3><p><i>Send us a message and our team will get back to you.</i></p><p><strong>Phone:</strong> Add your gym phone number</p><p><strong>Email:</strong> Add your gym email address</p><p><strong>Location:</strong> Add your gym location</p></div>
        <form action="contact.php" method="post" class="form-card">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Your name<input type="text" name="full_name" required maxlength="100"></label>
            <label>Email address<input type="email" name="email" required maxlength="150"></label>
            <label>Message<textarea name="message" rows="4" required maxlength="2000"></textarea></label>
            <button class="button" type="submit">Send message</button>
        </form>
    </div>
</section>
</main><hr>
<footer class="footer"><p>© <?= date('Y') ?> FITNESS POWER GYM. All rights reserved.</p>
<p>BUILD YOUR BODY, BUILD YOUR CONFIDENCE!</p>
<p>Created by kiriinyabrian67@gmail.com.</p>
<p>Tel_NO 0769545713 or 0119975810.</p>
</footer>
</body>
</html>
