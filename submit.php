php
// Basic server-side sanitizer helper
function h($s){ return htmlspecialchars(trim($s)); }

// Accept POST data
\$fullname = isset(\$_POST['fullname']) ? h(\$_POST['fullname']) : '';
\$email = isset(\$_POST['email']) ? h(\$_POST['email']) : '';
\$phone = isset(\$_POST['phone']) ? h(\$_POST['phone']) : '';
\$dob = isset(\$_POST['dob']) ? h(\$_POST['dob']) : '';
\$gender = isset(\$_POST['gender']) ? h(\$_POST['gender']) : '';
\$address = isset(\$_POST['address']) ? nl2br(h(\$_POST['address'])) : '';
\$course = isset(\$_POST['course']) ? h(\$_POST['course']) : '';
\$message = isset(\$_POST['message']) ? nl2br(h(\$_POST['message'])) : '';

// Minimal server-side validation
if(empty(\$fullname) || empty(\$email)){
  // If a POST without required fields, redirect back or show an error
  header('HTTP/1.1 400 Bad Request');
  echo "<p>Missing required fields. Please go back and fill required fields.</p>";
  exit;
}

// Render a simple HTML result (styled with the same CSS file)
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Application Submitted — <?= \$fullname ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Application Submitted</h1>

    <div class="result-card">
      <h2>Applicant: <?= \$fullname ?></h2>
      <p>Thank you — your application has been received. Below is a summary of the data you submitted.</p>

      <div class="result-grid" style="margin-top:16px">
        <div class="result-row">
          <div class="result-label">Full Name</div>
          <div class="result-value"><?= \$fullname ?></div>
        </div>

        <div class="result-row">
          <div class="result-label">Email</div>
          <div class="result-value"><?= \$email ?></div>
        </div>

        <div class="result-row">
          <div class="result-label">Phone</div>
          <div class="result-value"><?= \$phone ?></div>
        </div>

        <div class="result-row">
          <div class="result-label">Date of Birth</div>
          <div class="result-value"><?= \$dob ?></div>
        </div>

        <div class="result-row">
          <div class="result-label">Gender</div>
          <div class="result-value"><?= \$gender ?></div>
        </div>

        <div class="result-row">
          <div class="result-label">Course Applying For</div>
          <div class="result-value"><?= \$course ?></div>
        </div>

        <div style="grid-column:1 / -1; margin-top:8px">
          <div class="result-label">Address</div>
          <div class="result-value"><?= \$address ?></div>
        </div>

        <div style="grid-column:1 / -1; margin-top:8px">
          <div class="result-label">Additional Info</div>
          <div class="result-value"><?= \$message ?></div>
        </div>

      </div>

      <p style="margin-top:14px;font-size:13px;color:#4b5563">You may press the browser back button to submit another application.</p>
    </div>

  </div>
</body>
</html>