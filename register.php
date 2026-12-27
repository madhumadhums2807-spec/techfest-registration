<?php
$errors = [];
$submitted = false;
$regId = "";

$formData = [
    "fullname" => "",
    "usn"      => "",
    "email"    => "",
    "phone"    => "",
    "branch"   => "",
    "event"    => "",
    "mode"     => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($formData as $key => $val) {
        $formData[$key] = trim($_POST[$key] ?? "");
    }

    if ($formData["fullname"] === "") {
        $errors[] = "Full Name is required.";
    }
    if (!preg_match('/^[1-4][A-Z]{2}[0-9]{2}[A-Z]{2,3}[0-9]{3}$/i', $formData["usn"])) {
        $errors[] = "Enter a valid VTU USN (e.g., 1MV24CS097).";
    }
    if (!filter_var($formData["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (!preg_match('/^[6-9][0-9]{9}$/', $formData["phone"])) {
        $errors[] = "Enter a valid 10-digit Indian mobile number.";
    }
    if ($formData["branch"] === "" || $formData["event"] === "" || $formData["mode"] === "") {
        $errors[] = "Please select Branch, Event Track, and Participation Mode.";
    }

    if (empty($errors)) {
        $submitted = true;
        $regId = "TECH-" . rand(1000, 9999);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechFest 2026 | Online Registration</title>
  <script src="https://jquery.com"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #eef2ff;
      margin: 0;
      padding: 24px;
      color: #1e293b;
    }
    .wrapper {
      max-width: 540px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(55, 48, 163, 0.12);
      overflow: hidden;
    }
    .banner {
      background: #3730a3;
      color: #ffffff;
      padding: 20px 24px;
      text-align: center;
    }
    .banner h2 { margin: 0; font-size: 1.4rem; }
    .banner p { margin: 4px 0 0; font-size: 0.9rem; color: #c7d2fe; }
    .form-body { padding: 24px; }
    label {
      display: block;
      font-weight: 600;
      margin-bottom: 5px;
      font-size: 0.92rem;
    }
    input[type="text"], input[type="email"], input[type="tel"], select {
      width: 100%;
      padding: 10px;
      margin-bottom: 14px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 0.95rem;
    }
    .radio-group {
      display: flex;
      gap: 20px;
      margin-bottom: 16px;
    }
    .radio-group label { font-weight: normal; display: flex; align-items: center; gap: 6px; }
    button {
      width: 100%;
      background: #4f46e5;
      color: #fff;
      border: none;
      padding: 12px;
      font-size: 1rem;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover { background: #3730a3; }
    .error-box {
      background: #fee2e2;
      color: #991b1b;
      padding: 10px 14px;
      border-radius: 6px;
      margin-bottom: 16px;
      font-size: 0.9rem;
    }
    .receipt-table {
      width: 100%;
      border-collapse: collapse;
      margin: 16px 0;
    }
    .receipt-table th, .receipt-table td {
      padding: 10px;
      border: 1px solid #cbd5e1;
      text-align: left;
    }
    .receipt-table th { background: #eef2ff; width: 40%; color: #3730a3; }
    .badge {
      display: inline-block;
      background: #dcfce7;
      color: #166534;
      padding: 4px 10px;
      border-radius: 20px;
      font-weight: bold;
      font-size: 0.85rem;
    }
    .back-link {
      display: inline-block;
      margin-top: 10px;
      color: #4f46e5;
      text-decoration: none;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="wrapper">
  <div class="banner">
    <h2>SIR MVIT TechFest 2026</h2>
    <p>Department of Computer Science & Engineering</p>
  </div>

  <div class="form-body">
    <?php if ($submitted): ?>
      <div style="text-align:center; margin-bottom:12px;">
        <span class="badge">Registration Confirmed</span>
        <h3 style="margin:8px 0 0; color:#3730a3;">Pass ID: <?= $regId ?></h3>
      </div>

      <table class="receipt-table">
        <tr><th>Participant Name</th><td><?= htmlspecialchars($formData["fullname"]) ?></td></tr>
        <tr><th>USN</th><td><?= strtoupper(htmlspecialchars($formData["usn"])) ?></td></tr>
        <tr><th>Email ID</th><td><?= htmlspecialchars($formData["email"]) ?></td></tr>
        <tr><th>Mobile Number</th><td><?= htmlspecialchars($formData["phone"]) ?></td></tr>
        <tr><th>Department</th><td><?= htmlspecialchars($formData["branch"]) ?></td></tr>
        <tr><th>Selected Event</th><td><?= htmlspecialchars($formData["event"]) ?></td></tr>
        <tr><th>Participation Mode</th><td><?= htmlspecialchars($formData["mode"]) ?></td></tr>
      </table>

      <a href="register.php" class="back-link">&larr; Submit Another Registration</a>

    <?php else: ?>
      <?php if (!empty($errors)): ?>
        <div class="error-box">
          <?php foreach ($errors as $err): ?>
            <div>• <?= htmlspecialchars($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div id="clientError" class="error-box" style="display:none;"></div>

      <form id="techForm" method="POST" action="">
        <label for="fullname">Participant Full Name</label>
        <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" value="<?= htmlspecialchars($formData["fullname"]) ?>" required>

        <label for="usn">University Seat Number (USN)</label>
        <input type="text" id="usn" name="usn" placeholder="e.g., 1MV24CS097" value="<?= htmlspecialchars($formData["usn"]) ?>" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="student@example.com" value="<?= htmlspecialchars($formData["email"]) ?>" required>

        <label for="phone">Mobile Number</label>
        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" value="<?= htmlspecialchars($formData["phone"]) ?>" required>

        <label for="branch">Department / Branch</label>
        <select id="branch" name="branch" required>
          <option value="">-- Select Branch --</option>
          <option value="CSE">Computer Science & Engineering (CSE)</option>
          <option value="ISE">Information Science & Engineering (ISE)</option>
          <option value="AIML">Artificial Intelligence & ML (AIML)</option>
          <option value="ECE">Electronics & Communication (ECE)</option>
        </select>

        <label for="event">Technical Event Track</label>
        <select id="event" name="event" required>
          <option value="">-- Select Event --</option>
          <option value="Full-Stack Hackathon">24-Hour Full-Stack Hackathon</option>
          <option value="UI/UX Design Sprint">UI/UX Web Design Sprint</option>
          <option value="Competitive Coding">CodeRush Competitive Programming</option>
          <option value="Paper Presentation">IEEE Technical Paper Presentation</option>
        </select>

        <label>Participation Mode</label>
        <div class="radio-group">
          <label><input type="radio" name="mode" value="Individual" required> Individual</label>
          <label><input type="radio" name="mode" value="Team (2-4 Members)"> Team (2–4 Members)</label>
        </div>

        <button type="submit">Complete Registration</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<script>
$(document).ready(function () {
  $("#techForm").on("submit", function (e) {
    const usn = $("#usn").val().trim();
    const phone = $("#phone").val().trim();
    const usnRegex = /^[1-4][A-Za-z]{2}[0-9]{2}[A-Za-z]{2,3}[0-9]{3}$/;
    const phoneRegex = /^[6-9][0-9]{9}$/;

    if (!usnRegex.test(usn)) {
      $("#clientError").text("Invalid USN format. Example: 1MV24CS097").show();
      e.preventDefault();
      return;
    }

    if (!phoneRegex.test(phone)) {
      $("#clientError").text("Please enter a valid 10-digit mobile number.").show();
      e.preventDefault();
      return;
    }

    $("#clientError").hide();
  });
});
</script>

</body>
</html>
