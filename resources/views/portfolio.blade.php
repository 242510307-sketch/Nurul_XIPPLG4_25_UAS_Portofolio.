<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Portofolio</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f6;
}

/* Navbar */
.navbar{
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.logo{
    font-size:32px;
    font-weight:bold;
    color:#5e4b7e;
}

/* Hero */
.hero{
    height:70vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.hero h1{
    font-size:60px;
    font-weight:700;
}

.hero span{
    background:linear-gradient(90deg,#3f2b96,#7d5fff);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.hero p{
    color:#6c757d;
    font-size:24px;
}

/* Button */
.btn-custom{
    background:linear-gradient(90deg,#6a5acd,#7d5fff);
    color:white;
    border:none;
    padding:12px 35px;
    border-radius:30px;
}

.btn-custom:hover{
    background:linear-gradient(90deg,#5b4dc9,#6a5acd);
    color:white;
}

/* Footer */
footer{
    background:#07142d;
    color:white;
    padding:20px;
    text-align:center;
}

</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand logo" href="#">
            Portfolio
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-2"><a href="#home" class="nav-link">Home</a></li>
                <li class="nav-item mx-2"><a href="#about" class="nav-link">About</a></li>
                <li class="nav-item mx-2"><a href="#skills" class="nav-link">Skills</a></li>
                <li class="nav-item mx-2"><a href="#experience" class="nav-link">Experience</a></li>
                <li class="nav-item mx-2"><a href="#projects" class="nav-link">Projects</a></li>
                <li class="nav-item mx-2"><a href="#contact" class="nav-link">Contact</a></li>
            </ul>
        </div>

    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero">

    <div>

        <h1>
            Hi, I'm <span>Nurul Kayla Ramadhani</span>
        </h1>

        <p>
            Web Developer | SMKN 4 Tasikmalaya
        </p>

        <a href="#" class="btn btn-custom mt-3">
            Contact Me
        </a>

    </div>

</section>

<!-- Footer -->
<footer>
    © 2024 Nurul Kayla Ramadhani. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>