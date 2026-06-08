<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Survey Form</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="assest/css/style1.css">

<style>
body {
  background-color: #f8f9fa;
}

.form-container {
  max-width: 600px;
  margin: auto;
  background: white;
  padding: 20px;
  border-radius: 10px;
}

img {
  max-width: 150px;
  display: block;
  margin: auto;
}
</style>

</head>

<body>

<div class="container my-5">
  <div class="form-container">

    <h3 class="text-center">Please Review Us!!</h3>
    <img src="assest/images/Logo.png">

    <p class="text-center">Please let us know how was the food and service..</p>

    <form method="post" action="review.php">

      <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
      </div>

      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>

      <div class="mb-3">
        <input type="tel" name="contact" class="form-control" placeholder="Phone Number" required>
      </div>

      <div class="mb-3">
        <label>How did you hear about us?</label>
        <select name="referrer" class="form-control">
          <option>Friends</option>
          <option>Family</option>
          <option>Advertisement</option>
          <option>Social Media</option>
          <option>Others</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control">
      </div>

      <div class="mb-3">
        <label>Type</label><br>
        <input type="radio" name="type" value="dine-in"> Dine In
        <input type="radio" name="type" value="take-out"> Take Out
      </div>

      <!-- Ratings -->
      <div class="mb-3">
        <label>Food Quality</label><br>
        <input type="radio" name="food" value="excellent"> Excellent
        <input type="radio" name="food" value="good"> Good
        <input type="radio" name="food" value="average"> Average
      </div>

      <div class="mb-3">
        <label>Service Quality</label><br>
        <input type="radio" name="service" value="excellent"> Excellent
        <input type="radio" name="service" value="good"> Good
        <input type="radio" name="service" value="average"> Average
      </div>

      <div class="mb-3">
        <label>Cleanliness</label><br>
        <input type="radio" name="clean" value="excellent"> Excellent
        <input type="radio" name="clean" value="good"> Good
        <input type="radio" name="clean" value="average"> Average
      </div>

      <div class="mb-3">
        <label>Overall Experience</label><br>
        <input type="radio" name="experience" value="excellent"> Excellent
        <input type="radio" name="experience" value="good"> Good
        <input type="radio" name="experience" value="average"> Average
      </div>

      <div class="mb-3">
        <textarea name="query" class="form-control" placeholder="Your feedback"></textarea>
      </div>

      <button type="submit" class="btn btn-success w-100">Submit</button>

    </form>

  </div>
</div>

</body>
</html>