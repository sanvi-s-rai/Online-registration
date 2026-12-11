
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Online Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <h1>Student Registration Portal</h1>
    <p>Online Application Form</p>
</header>

<main class="container">
    <div class="form-heading">
        <span class="tag">ONLINE APPLICATION</span>
        <h2>Student Registration</h2>
        <p>Please complete all the required fields to submit your application.</p>
    </div>

    <form id="registrationForm" action="process.php" method="POST">

        <h3 class="section-title">Personal Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label for="fullname">Full Name *</label>
                <input type="text" id="fullname" name="fullname"
                       placeholder="Enter your full name" required
                       maxlength="80">
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth *</label>
                <input type="date" id="dob" name="dob" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" required>
                    <option value="">Select gender</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Other">Other</option>
                    <option value="Prefer not to say">Prefer not to say</option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email"
                       placeholder="example@gmail.com" required
                       maxlength="120">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone"
                       placeholder="Enter 10-digit mobile number"
                       pattern="[6-9][0-9]{9}" maxlength="10" required>
            </div>

            <div class="form-group">
                <label for="city">City *</label>
                <input type="text" id="city" name="city"
                       placeholder="Enter your city" required
                       maxlength="60">
            </div>
        </div>

        <div class="form-group full-width">
            <label for="address">Full Address *</label>
            <textarea id="address" name="address" rows="3"
                      placeholder="Enter your address"
                      maxlength="300" required></textarea>
        </div>

        <h3 class="section-title">Educational Information</h3>

        <div class="form-grid">
            <div class="form-group">
                <label for="qualification">Highest Qualification *</label>
                <select id="qualification" name="qualification" required>
                    <option value="">Select qualification</option>
                    <option value="SSLC">SSLC</option>
                    <option value="PUC">PUC</option>
                    <option value="Diploma">Diploma</option>
                    <option value="Undergraduate">Undergraduate</option>
                    <option value="Graduate">Graduate</option>
                    <option value="Postgraduate">Postgraduate</option>
                </select>
            </div>

            <div class="form-group">
                <label for="institution">Institution Name *</label>
                <input type="text" id="institution" name="institution"
                       placeholder="Enter institution name"
                       maxlength="120" required>
            </div>

            <div class="form-group">
                <label for="percentage">Percentage / CGPA *</label>
                <input type="text" id="percentage" name="percentage"
                       placeholder="Example: 85% or 8.5 CGPA"
                       maxlength="20" required>
            </div>

            <div class="form-group">
                <label for="year">Year of Completion *</label>
                <input type="number" id="year" name="year"
                       min="1990" max="2100"
                       placeholder="Example: 2026" required>
            </div>
        </div>

        <h3 class="section-title">Course Application</h3>

        <div class="form-grid">
            <div class="form-group">
                <label for="course">Select Course *</label>
                <select id="course" name="course" required>
                    <option value="">Choose a course</option>
                    <option value="Computer Science Engineering">
                        Computer Science Engineering
                    </option>
                    <option value="Information Science Engineering">
                        Information Science Engineering
                    </option>
                    <option value="Electronics and Communication Engineering">
                        Electronics and Communication Engineering
                    </option>
                    <option value="Artificial Intelligence and Data Science">
                        Artificial Intelligence and Data Science
                    </option>
                    <option value="Mechanical Engineering">
                        Mechanical Engineering
                    </option>
                    <option value="Civil Engineering">
                        Civil Engineering
                    </option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="mode">Application Type *</label>
                <select id="mode" name="mode" required>
                    <option value="">Select application type</option>
                    <option value="Regular">Regular</option>
                    <option value="Lateral Entry">Lateral Entry</option>
                </select>
            </div>
        </div>

        <div class="form-group full-width">
            <label for="message">Additional Information</label>
            <textarea id="message" name="message" rows="3"
                      placeholder="Enter any additional information (optional)"
                      maxlength="500"></textarea>
        </div>

        <div class="declaration">
            <input type="checkbox" id="declaration"
                   name="declaration" value="yes" required>
            <label for="declaration">
                I declare that the information provided above is true
                and correct to the best of my knowledge.
            </label>
        </div>

        <p id="formError" class="form-error" aria-live="polite"></p>

        <div class="button-group">
            <button type="submit" class="btn submit-btn">
                Submit Application
            </button>
            <button type="reset" class="btn reset-btn">
                Reset Form
            </button>
        </div>

        <p class="required-note">* Required fields</p>
    </form>
</main>

<footer>
    <p>© 2026 Student Registration Portal | All Rights Reserved</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
