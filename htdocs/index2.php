<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="assest/css/style.css">

<style>
img {
  max-width: 100%;
  height: auto;
}

.logo {
  max-width: 120px;
}

.form-container {
  max-width: 500px;
  margin: auto;
}
</style>

</head>

<body>

<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Chatka Matka</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#food">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#food-menu">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="index1.php">Booking</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🔥 CONTACT SECTION -->
<section class="container my-5">
  <div class="row">

    <!-- 📍 MAP -->
    <div class="col-md-6 mb-4">
      <h4 class="text-center text-danger">Our Location</h4>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3558.2078976466914!2d75.7778290754389!3d26.896896376656546!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db502bb11fa81%3A0x47de637355ed57a5!2sChatka%20matka!5e0!3m2!1sen!2sin!4v1723095264817!5m2!1sen!2sin"
      width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>

    <!-- 📝 FORM -->
    <div class="col-md-6">
      <h2 class="text-center mb-4">Contact Us</h2>

      <form method="post" action="info3.php">

        <div class="mb-3">
          <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-3">
          <textarea name="comment" class="form-control" placeholder="Comment" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit</button>

      </form>
    </div>

  </div>
</section>

<!-- 🔥 FOOTER -->
<footer class="bg-dark text-white text-center p-3">
  <p>Restaurant © 2026</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>