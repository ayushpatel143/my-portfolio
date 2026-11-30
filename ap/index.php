<?php require_once "functions.php";
$projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC")->fetchAll(); ?><!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ayush Patel | Web Designer & Developer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700&family=Outfit:wght@600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">AYUSH<span>.</span></a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">☰</button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto gap-lg-3">
                    <li><a class="nav-link" href="#home">Home</a></li>
                    <li><a class="nav-link" href="#about">About</a></li>
                    <li><a class="nav-link" href="#services">Services</a></li>
                    <li><a class="nav-link" href="#skills">Skills</a></li>
                    <li><a class="nav-link" href="#projects">Projects</a></li>
                    <li><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7"><small class="eyebrow">WEB DESIGNER • WEB DEVELOPER</small>
                    <div class="job-badge">● OPEN TO WEB DESIGN / WEB DEVELOPMENT JOB OPPORTUNITIES</div>
                    <h1>Web Designer & Developer<br><span>Ready for My Next Opportunity.</span></h1>
                    <p>Hi, I'm Ayush Patel. I'm actively looking for a Web Designer / Web Developer job where I can
                        contribute my skills, learn from an experienced team and build real-world websites.</p>
                    <a class="btn-main" href="#projects">View My Work ↗</a><a class="btn-outline" href="#contact">Hire /
                        Contact Me</a>
                    <div class="stats"><b>HTML<br><small>Structure</small></b><b>CSS<br><small>UI
                                Design</small></b><b>JS<br><small>Interactive</small></b><b>PHP<br><small>Backend</small></b>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="portrait-wrap"><img src="assets/my.jpeg.jfif" class="portrait" alt="Ayush Patel">
                        <div class="float one"><b>01</b>Creative<br>Developer</div>
                        <div class="float two"><b>24/7</b>Available<br>for projects</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="about" class="section">
        <div class="container"><small class="eyebrow">01 / ABOUT</small>
            <h2>Ready to <br><em>grow with your team.</em></h2>
            <div class="row g-5 mt-3">
                <div class="col-lg-5">
                    <div class="about-box"><strong>A</strong>
                        <p>My goal is simple: create websites that look professional, work smoothly and feel great on
                            every screen.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <p class="lead">I'm a Web Designer & Web Developer focused on HTML, CSS, Bootstrap, JavaScript, PHP
                        and MySQL.</p>
                    <p>I enjoy converting design ideas into real working websites, building clean interfaces and
                        connecting websites to databases.</p>
                    <div class="pills"><span>Responsive Design</span><span>UI Design</span><span>PHP +
                            MySQL</span><span>Bootstrap</span></div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section soft">
        <div class="container"><small class="eyebrow">02 / SERVICES</small>
            <h2>What I can<br><em>contribute at work.</em></h2>
            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-3">
                    <article><i>01</i>
                        <h3>Web Design</h3>
                        <p>Modern layouts, typography, colors and polished user interfaces.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3">
                    <article><i>02</i>
                        <h3>Web Development</h3>
                        <p>Responsive websites using HTML, CSS, JavaScript and Bootstrap.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3">
                    <article><i>03</i>
                        <h3>PHP & MySQL</h3>
                        <p>Login systems, admin panels, forms, databases and dynamic features.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3">
                    <article><i>04</i>
                        <h3>UI / UX</h3>
                        <p>Simple user journeys and interfaces designed around real users.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="section">
        <div class="container"><small class="eyebrow">03 / SKILLS</small>
            <h2>Tools I use to<br><em>make things work.</em></h2>
            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="skill">HTML / CSS <span>90%</span><b style="width:90%"></b></div>
                    <div class="skill">Bootstrap <span>88%</span><b style="width:88%"></b></div>
                    <div class="skill">JavaScript <span>78%</span><b style="width:78%"></b></div>
                </div>
                <div class="col-md-6">
                    <div class="skill">PHP <span>80%</span><b style="width:80%"></b></div>
                    <div class="skill">MySQL <span>78%</span><b style="width:78%"></b></div>
                    <div class="skill">Responsive Design <span>92%</span><b style="width:92%"></b></div>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="section soft">
        <div class="container">
            <small class="eyebrow">04 / PROJECTS</small>
            <h2>Projects That <em>Show My Skills.</em></h2>
            <p class="project-intro">A selection of websites I have designed and developed. These projects demonstrate
                responsive UI, frontend development, PHP/MySQL and practical website functionality.</p>
            <div class="row g-4 mt-4">
                <div class="col-md-6">
                    <article class="project">
                        <div class="art orange">AP <span>CAR</span></div>
                        <div><small>PHP • MYSQL • BOOTSTRAP</small>
                            <h3>AP Car Rental</h3>
                            <p>Responsive car rental website with listings, admin management and database-driven
                                content.</p>
                            <div class="project-actions"><a class="project-link" href="projects/ap-car-rental/"
                                    target="_blank">OPEN PROJECT ↗</a><a class="project-link secondary"
                                    href="projects/ap-car-rental/" target="_blank">VIEW DEMO ↗</a></div>
                        </div>
                    </article>
                </div>
                <div class="col-md-6">
                    <article class="project">
                        <div class="art dark">NOVA <span>NEWS</span></div>
                        <div><small>PHP • MYSQL • JAVASCRIPT</small>
                            <h3>NOVA News</h3>
                            <p>News platform with categories, articles, database integration and admin control.</p>
                            <div class="project-actions"><a class="project-link" href="projects/nova-news/"
                                    target="_blank">OPEN PROJECT ↗</a><a class="project-link secondary"
                                    href="projects/nova-news/" target="_blank">VIEW DEMO ↗</a></div>
                        </div>
                    </article>
                </div>
                <div class="col-md-6">
                    <article class="project">
                        <div class="art yellow">CRICKET <span>BOX</span></div>
                        <div><small>HTML • CSS • JAVASCRIPT</small>
                            <h3>Cricket Box Booking</h3>
                            <p>Responsive sports booking interface with interactive UI and booking flow.</p>
                            <div class="project-actions"><a class="project-link" href="projects/cricket-box/"
                                    target="_blank">OPEN PROJECT ↗</a><a class="project-link secondary"
                                    href="projects/cricket-box/" target="_blank">VIEW DEMO ↗</a></div>
                        </div>
                    </article>
                </div>
                <div class="col-md-6">
                    <article class="project">
                        <div class="art purple">NOVA <span>AI</span></div>
                        <div><small>PHP • JAVASCRIPT • MYSQL</small>
                            <h3>NOVA AI Voice Assistant</h3>
                            <p>Futuristic assistant interface with authentication and database-backed features.</p>
                            <div class="project-actions"><a class="project-link" href="projects/nova-ai/"
                                    target="_blank">OPEN PROJECT ↗</a><a class="project-link secondary"
                                    href="projects/nova-ai/" target="_blank">VIEW DEMO ↗</a></div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container text-center"><small>LOOKING FOR A WEB DEVELOPER?</small>
            <h2>I'm Ready for My Next<br><em>Career Opportunity.</em></h2><a class="btn-main" href="#contact">Start a
                Project ↗</a>
        </div>
    </section>

    <section id="contact" class="section contact contact-unique">
        <div class="container">
            <div class="contact-head">
                <div><small class="eyebrow">05 / LET'S CONNECT</small>
                    <h2>Have an idea?<br><em>Let's make it real.</em></h2>
                </div>
                <div class="availability"><span></span>
                    <div><strong>AVAILABLE FOR WORK</strong><small>Usually replies within 24 hours</small></div>
                </div>
            </div>
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-intro"><span class="contact-number">01</span>
                        <p>Tell me what you are building. I create clean, responsive and modern websites for businesses,
                            brands and personal projects.</p>
                    </div>
                    <a class="contact-card" href="mailto:your-email@gmail.com"><span
                            class="contact-icon">@</span><span><small>EMAIL</small><strong>your-email@gmail.com</strong></span><span
                            class="arrow">↗</span></a>
                    <div class="contact-card"><span class="contact-icon">⌖</span><span><small>BASED
                                IN</small><strong>Gujarat, India</strong></span></div>
                    <div class="contact-card"><span
                            class="contact-icon">↗</span><span><small>PROJECTS</small><strong>Web Design · Development ·
                                PHP</strong></span></div>
                    <div class="contact-socials"><span>FOLLOW</span><a href="#" aria-label="Instagram">IG</a><a href="#"
                            aria-label="LinkedIn">LI</a><a href="#" aria-label="GitHub">GH</a></div>
                </div>
                <div class="contact-form-wrap">
                    <div class="form-top"><span>START A CONVERSATION</span><span>FORM / 01</span></div>
                    <form id="form">
                        <div class="field-row"><label><span>01 / NAME</span><input name="name" placeholder="Your name"
                                    required></label><label><span>02 / EMAIL</span><input name="email" type="email"
                                    placeholder="you@example.com" required></label></div><label><span>03 /
                                SUBJECT</span><input name="subject" placeholder="What can I build for you?"
                                required></label><label><span>04 / MESSAGE</span><textarea name="message" rows="6"
                                placeholder="Tell me about your idea, budget or timeline..."
                                required></textarea></label>
                        <div class="form-bottom"><small>By sending this form, you agree to be contacted about your
                                project.</small><button class="btn-main border-0" type="submit">SEND MESSAGE
                                <b>↗</b></button></div>
                        <div id="msg"></div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="container">© 2026 AYUSH PATEL — WEB DESIGNER / DEVELOPER</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>

</html>