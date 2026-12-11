
<?php
function clean($value) {
    return trim($value ?? "");
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$fields = [
    "fullname", "dob", "gender", "email", "phone",
    "city", "address", "qualification", "institution",
    "percentage", "year", "course", "mode", "message"
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? "");
}

$errors = [];

foreach ($fields as $field) {
    if ($field !== "message" && $data[$field] === "") {
        $errors[] = "Please complete all required fields.";
        break;
    }
}

if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[6-9][0-9]{9}$/", $data["phone"])) {
    $errors[] = "Please enter a valid 10-digit Indian mobile number.";
}

if (!preg_match("/^[a-zA-Z ]{2,80}$/", $data["fullname"])) {
    $errors[] = "Please enter a valid full name.";
}

$date = DateTime::createFromFormat("Y-m-d", $data["dob"]);
if (!$date || $date->format("Y-m-d") !== $data["dob"]
    || $date > new DateTime("today")) {
    $errors[] = "Please enter a valid date of birth.";
}

if (!ctype_digit($data["year"])
    || (int)$data["year"] < 1990
    || (int)$data["year"] > 2100) {
    $errors[] = "Please enter a valid year of completion.";
}

if (!isset($_POST["declaration"]) || $_POST["declaration"] !== "yes") {
    $errors[] = "Please accept the declaration before submitting.";
}

if (!in_array($data["gender"], [
    "Female", "Male", "Other", "Prefer not to say"
], true)) {
    $errors[] = "Please select a valid gender.";
}

if (!in_array($data["qualification"], [
    "SSLC", "PUC", "Diploma", "Undergraduate",
    "Graduate", "Postgraduate"
], true)) {
    $errors[] = "Please select a valid qualification.";
}

if (!in_array($data["course"], [
    "Computer Science Engineering",
    "Information Science Engineering",
    "Electronics and Communication Engineering",
    "Artificial Intelligence and Data Science",
    "Mechanical Engineering",
    "Civil Engineering",
    "Other"
], true)) {
    $errors[] = "Please select a valid course.";
}

if (!in_array($data["mode"], ["Regular", "Lateral Entry"], true)) {
    $errors[] = "Please select a valid application type.";
}

if (strlen($data["fullname"]) > 80 ||
    strlen($data["email"]) > 120 ||
    strlen($data["address"]) > 300 ||
    strlen($data["message"]) > 500) {
    $errors[] = "One or more fields exceed the allowed length.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if (!empty($errors)): ?>

    <main class="result-container">
        <div class="result-card error-card">
            <div class="result-icon">!</div>
            <h1>Application Not Submitted</h1>
            <p>Please correct the following errors:</p>

            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo escape($error); ?></li>
                <?php endforeach; ?>
            </ul>

            <a href="index.php" class="btn">Return to Form</a>
        </div>
    </main>

<?php else: ?>

    <main class="result-container">
        <div class="result-card">
            <div class="success-icon">✓</div>

            <p class="tag">APPLICATION RECEIVED</p>
            <h1>Registration Successful!</h1>

            <p class="success-message">
                Thank you, <?php echo escape($data["fullname"]); ?>.
                Your application has been submitted successfully.
            </p>

            <div class="registration-number">
                <span>APPLICATION STATUS</span>
                <strong>SUBMITTED</strong>
            </div>

            <h2 class="result-heading">Submitted Information</h2>

            <div class="result-table">
                <div><strong>Full Name</strong>
                    <span><?php echo escape($data["fullname"]); ?></span></div>
                <div><strong>Date of Birth</strong>
                    <span><?php echo escape($data["dob"]); ?></span></div>
                <div><strong>Gender</strong>
                    <span><?php echo escape($data["gender"]); ?></span></div>
                <div><strong>Email</strong>
                    <span><?php echo escape($data["email"]); ?></span></div>
                <div><strong>Phone</strong>
                    <span><?php echo escape($data["phone"]); ?></span></div>
                <div><strong>City</strong>
                    <span><?php echo escape($data["city"]); ?></span></div>
                <div><strong>Address</strong>
                    <span><?php echo escape($data["address"]); ?></span></div>
                <div><strong>Qualification</strong>
                    <span><?php echo escape($data["qualification"]); ?></span></div>
                <div><strong>Institution</strong>
                    <span><?php echo escape($data["institution"]); ?></span></div>
                <div><strong>Percentage / CGPA</strong>
                    <span><?php echo escape($data["percentage"]); ?></span></div>
                <div><strong>Completion Year</strong>
                    <span><?php echo escape($data["year"]); ?></span></div>
                <div><strong>Selected Course</strong>
                    <span><?php echo escape($data["course"]); ?></span></div>
                <div><strong>Application Type</strong>
                    <span><?php echo escape($data["mode"]); ?></span></div>

                <?php if ($data["message"] !== ""): ?>
                <div><strong>Additional Information</strong>
                    <span><?php echo nl2br(escape($data["message"])); ?></span></div>
                <?php endif; ?>
            </div>

            <div class="result-actions">
                <button class="btn" onclick="window.print()">
                    Print Application
                </button>
                <a href="index.php" class="btn btn-outline">
                    New Registration
                </a>
            </div>

            <p class="disclaimer">
                This is a demonstration registration application.
                The submitted information is displayed for this request
                and is not saved to a database.
            </p>
        </div>
    </main>

<?php endif; ?>

<footer>
    <p>© 2026 Student Registration Portal</p>
</footer>

</body>
</html>
