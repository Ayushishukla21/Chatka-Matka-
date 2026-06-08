<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Party Booking</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assest/css/style.css">

<style>

/* 🔥 NAVBAR FIX */
body {
  padding-top: 70px;
  background-color: #f8f9fa;
}

/* 🔥 FORM CARD */
.party-card {
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
}

/* 🔥 HEADING STYLE */
.party-title {
  background: #dc3545;
  color: white;
  text-align: center;
  padding: 10px;
  border-radius: 8px;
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
  .party-card {
    padding: 15px;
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
        <li class="nav-item"><a class="nav-link" href="index1.php">Booking</a></li>
        <li class="nav-item"><a class="nav-link" href="index2.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- 🔥 PARTY FORM -->
<section class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="party-card">

        <h2 class="party-title mb-4">Book A Party</h2>

        <form method="post" action="info2.php">

          <div class="mb-3">
            <label class="fw-bold">Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="fw-bold">Contact Number</label>
            <input type="tel" name="contact" maxlength="10" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="fw-bold">Date of Event</label>
            <input type="date" name="date" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="fw-bold">Time of Event</label>
            <input type="time" name="time" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="fw-bold">Number of Members</label>
            <input type="number" name="members" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="fw-bold">Purpose</label>
            <select name="purpose" class="form-control" required>
              <option value="">Select Purpose</option>
              <option value="birthday">Birthday</option>
              <option value="anniversary">Anniversary</option>
              <option value="business">Business Meet</option>
              <option value="other">Other</option>
            </select>
          </div>

          <button type="submit" class="btn btn-danger w-100">Submit</button>

        </form>

      </div>

    </div>
  </div>
</section>

<!-- 🔥 FOOTER -->
<footer class="bg-dark text-white text-center p-3">
  <p>Chatka Matka © 2026</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>