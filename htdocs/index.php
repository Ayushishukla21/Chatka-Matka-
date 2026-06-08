<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Chatka Matka</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assest/css/style.css">

<style>

/* 🔥 NAVBAR FIX */
body {
  padding-top: 70px;
}

/* 🔥 HERO */
.container_image img {
  width: 100%;
  height: 400px;
  object-fit: cover;
}

/* 🔥 BUTTON CENTER */
.container_image .btn {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
}

/* 🔥 MENU FIX */
.food-menu-item img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 10px;
}

/* 🔥 CARD EFFECT */
.food-menu-item {
  text-align: center;
  padding: 10px;
}

/* 🔥 SERVICES IMAGE */
#food img {
  height: 220px;
  object-fit: cover;
  border-radius: 10px;
}

/* 🔥 MOBILE FIX */
@media (max-width: 768px) {

  .container_image img {
    height: 250px;
  }

  h2 {
    font-size: 22px;
  }

}

</style>
</head>

<body>

<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">Chatka Matka</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#food">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#food-menu">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="index2.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="index1.php">Booking</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🔥 HERO -->
<div class="container_image position-relative">
  <img src="assest/images/Head.png" class="hero-img" >
  <a href="#food-menu">
    <button class="btn btn-warning">View Menu</button>
  </a>
</div>

<!-- 🔥 ABOUT -->
<section id="about" class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <h2>About Us</h2>
      <p>
        Chatka Matka is a perfect place for family, parties and delicious food.
        Enjoy amazing taste with great service and peaceful environment.
      </p>
    </div>
    <div class="col-md-6 text-center">
      <img src="assest/images/Logo.png" width="200">
    </div>
  </div>
</section>

<!-- 🔥 SERVICES -->
<section id="food" class="container my-5 text-center">
  <h2>Our Services</h2>

  <div class="row g-4">

    <div class="col-md-4">
      <img src="assest/images/fine dinning.jpg">
      <h4 class="mt-2">Fine Dining</h4>
    </div>

    <div class="col-md-4">
      <img src="assest/images/party.jpg">
      <h4 class="mt-2">Party</h4>
      <a href="index3.php" class="btn btn-primary">Book Now</a>
    </div>

    <div class="col-md-4">
      <img src="assest/images/delivery.jpg">
      <h4 class="mt-2">Online Delivery</h4>
      <a href="http://zoma.to/r/19143778" class="btn btn-success">Order</a>
    </div>

  </div>
</section>

<!-- 🔥 MENU -->
<section id="food-menu" class="container my-5">
  <h2 class="text-center">Food Menu</h2>

  <div class="row g-4">

    <div class="col-md-4 mb-4">
  <div class="card h-100 shadow-sm">
    
    <img src="assest/images/pasta.jpg" class="card-img-top">

    <div class="card-body text-center">
      <h5 class="card-title">Pasta</h5>
      <p class="card-text">₹160</p>
    </div>

  </div>
</div>

    <div class="col-md-4 mb-4">
  <div class="card h-100 shadow-sm">
    
    <img src="assest/images/pizza.jpg" class="card-img-top">

    <div class="card-body text-center">
      <h5 class="card-title">Pizza</h5>
      <p class="card-text">₹160</p>
    </div>

  </div>
</div>

    <div class="col-md-4 mb-4">
  <div class="card h-100 shadow-sm">
    
    <img src="assest/images/momos.jpg" class="card-img-top">

    <div class="card-body text-center">
      <h5 class="card-title">Momos</h5>
      <p class="card-text">₹60</p>
    </div>

  </div>
</div>
</section>

<!-- 🔥 REVIEW -->
<section class="container my-5 text-center">
  <h2>Customer Reviews</h2>
  <a href="survey.php" class="btn btn-warning">Give Review</a>
</section>

<!-- 🔥 FOOTER -->
<footer class="bg-dark text-white text-center p-3">
  <p>Chatka Matka © 2026</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>