<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book A Table</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assest/css/style.css">

<style>

/* 🔥 NAVBAR SPACE FIX */
body {
  padding-top: 70px;
  background-color: #f8f9fa;
}

/* 🔥 FORM CARD */
.form-container {
  max-width: 500px;
  margin: auto;
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
}

/* 🔥 INPUT STYLE */
.form-control {
  border-radius: 8px;
}

/* 🔥 BUTTON */
button {
  border-radius: 8px;
  padding: 10px;
}

/* 🔥 MOBILE FIX */
@media (max-width: 768px) {
  .form-container {
    padding: 15px;
      max-width:400px;
      margin:auto;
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
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#food">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#food-menu">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="index2.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🔥 BOOKING FORM -->
<section class="container my-5">
  <div class="form-container">

    <h2 class="text-center mb-4 fw-bold">Book A Table</h2>

    <form action="info1.php" method="POST">

      <div class="mb-3">
        <label class="fw-bold">Name *</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Contact Number *</label>
        <input type="tel" name="contact" maxlength="10" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Date *</label>
        <input type="date" name="date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Time *</label>
        <input type="time" name="time" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Number of Guests *</label>
        <input type="number" name="guest" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="fw-bold">Purpose *</label>
        <select name="purpose" class="form-control" required>
          <option>Birthday</option>
          <option>Anniversary</option>
          <option>Kitty Party</option>
          <option>Business Meeting</option>
          <option>Other</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit</button>

    </form>

  </div>
</section>

<!-- 🔥 FOOTER -->
<footer class="bg-dark text-white text-center p-3">
  <p>Restaurant © 2026</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>