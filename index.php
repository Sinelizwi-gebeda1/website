<!DOCTYPE html>
<html>
<head>
    <title>YTIP Programme</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
       <div class="nav-container">
            <div class="logo">YTIP</div>

            <div class="nav-right">
                <ul class="nav-links">
                    <li><a href="#">Home</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>

                <a href="#register" class="nav-btn">Apply Now</a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <div class="hero">
        <h1>Turn Your Tech Idea Into Reality</h1>
        <p>Join the Youth Technology Innovation Programme (YTIP)</p>
        <a href="#register" class="btn"><i class="fas fa-paper-plane"></i> Apply Now</a>
    </div>

    <!-- Innovation Section -->
    <div class="innovation">
        <div class="innovation-text">
            <h1>Innovate. <span style="color:#581c87;">Build.</span> Compete</h1>
            <p>Showcase your idea on a national stage</p>
            <a href="#register" class="btn"><i class="fas fa-paper-plane"></i> Get Started</a>
        </div>
        <div class="innovation-image">
            <img src="img/inno3.png" alt="Innovation Image">
        </div>
    </div>

    <!-- About Section -->
    <div class="about-section" id="about">
        <div class="section">
            <h2>About the Programme</h2>
            <p class="text">
                The Youth Technology Innovation Programme (YTIP) empowers young innovators 
                to transform their ideas into impactful solutions. Through mentorship, 
                funding opportunities, and competitions, participants gain real-world 
                experience in innovation and entrepreneurship.
            </p>
        </div>

        <!-- Who Can Apply -->
        <div class="section cards">
            <h2>Who Can Apply?</h2>
            <div class="card">
                <i class="fa-solid fa-graduation-cap"></i>
                <h3>University Students</h3>
                <p>Students currently enrolled in higher education institutions.</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-building-columns"></i>
                <h3>TVET Students</h3>
                <p>Students from Technical and Vocational Education and Training colleges.</p>
            </div>
            <div class="card">
                <i class="fa-regular fa-lightbulb"></i>
                <h3>Young Innovators</h3>
                <p>Anyone with a creative tech idea ready to be developed.</p>
            </div>
        </div>

        <!-- What You Get -->
        <div class="section cards">
            <h2>What You Get</h2>
            <div class="card">
                <i class="fa-solid fa-money-bill"></i>
                <h3>Funding</h3>
                <p>Access to funding opportunities to grow your innovation.</p>
            </div>
            <div class="card">
                <i class="fa-regular fa-handshake"></i>
                <h3>Mentorship</h3>
                <p>Guidance from industry experts and experienced mentors.</p>
            </div>
            <div class="card">
                <i class="fa-solid fa-trophy"></i>
                <h3>Competition</h3>
                <p>Showcase your idea at provincial and national level.</p>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="section" id="register">
        <div class="form-container">

            <!-- LEFT SIDE (TEXT + Countdown) -->
            <div class="form-left">
                

                <div id="countdown" class="countdown">

                    <div class="time-box">
                        <div class="flip" id="days">0</div>
                        <small>Days</small>
                    </div>

                    <div class="time-box">
                        <div class="flip" id="hours">0</div>
                        <small>Hours</small>
                    </div>

                    <div class="time-box">
                        <div class="flip" id="minutes">0</div>
                        <small>Minutes</small>
                    </div>

                    <div class="time-box">
                        <div class="flip" id="seconds">0</div>
                        <small>Seconds</small>
                    </div>

                </div>

                <h1>Step Up.<span style="color:#581c87;"> Stand Out. </span> Win</h1>
                <p>
                    This is more than just an application, it’s your chance to compete, grow, and be recognized. 
                    If you believe in your idea, now’s the time to show it.
                </p>
            </div>

            <!-- RIGHT SIDE (FORM) -->
            <div class="form-right">
                <form action="register.php" method="POST">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="text" name="institution" placeholder="Institution" required>
                    <input type="text" name="idea_title" placeholder="Idea Title" required>
                    <textarea name="idea_description" placeholder="Describe your idea"></textarea>
                    <button type="submit">Submit Application</button>
                </form>
            </div>

        </div>
    </div>

    <!-- FAQ -->
    <div class="section" id="faq">
        <h2>Frequently Asked Questions</h2>
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">Who can apply?</div>
                <div class="faq-answer">
                    <p>University and TVET students, as well as young innovators with tech ideas.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">How do I apply?</div>
                <div class="faq-answer">
                    <p>Complete the application form above and submit your idea.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Is it free?</div>
                <div class="faq-answer">
                    <p>Yes, participation in the programme is completely free.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        function updateFlip(id, value) {
            const el = document.getElementById(id);

            if (el.innerText != value) {
                el.classList.remove("animate");
                void el.offsetWidth;
                el.innerText = value;
                el.classList.add("animate");
            }
        }

        // Countdown Timer
        const countDownDate = new Date("April 3, 2026 23:59:59").getTime();

        const countdownFunction = setInterval(() => {
            const now = new Date().getTime();
            const distance = countDownDate - now;

            if (distance < 0) {
                clearInterval(countdownFunction);
                document.getElementById("countdown").innerHTML = "The competition is now closed!";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            updateFlip("days", days);
            updateFlip("hours", hours);
            updateFlip("minutes", minutes);
            updateFlip("seconds", seconds);

        }, 1000);

        // FAQ toggle (unchanged)
        const questions = document.querySelectorAll(".faq-question");
        questions.forEach(question => {
            question.addEventListener("click", () => {
                const answer = question.nextElementSibling;

                document.querySelectorAll(".faq-answer").forEach(a => {
                    if (a !== answer) {
                        a.style.maxHeight = null;
                        a.previousElementSibling.classList.remove("active");
                    }
                });

                if (answer.style.maxHeight) {
                    answer.style.maxHeight = null;
                    question.classList.remove("active");
                } else {
                    answer.style.maxHeight = answer.scrollHeight + "px";
                    question.classList.add("active");
                }
            });
        });
    </script>

</body>
</html>
