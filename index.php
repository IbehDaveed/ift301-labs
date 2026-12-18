<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IFT 301 - Server-Side Processing Lab</title>
<style>
body {
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
background-color: #f4f4f9;
color: #333;
display: flex;
justify-content: center;
align-items: center;
height: 100vh;
margin: 0;
}

.container {
background: #ffffff;
padding: 30px;
border-radius: 8px;
box-shadow: 0 4px 12px rgba(0,0,0,0.1);
width: 100%;
max-width: 450px;
}
h2 {
color: #003366;
margin-top: 0;
text-align: center;
}
.form-group {
margin-bottom: 15px;
}
label {
display: block;
font-weight: bold;
margin-bottom: 5px;
color: #003366;
}
input[type="text"],
input[type="email"],
select {
width: 100%;

padding: 10px;
border: 1px solid #ccc;
border-radius: 4px;
box-sizing: border-box;
font-size: 1rem;
}
button {
width: 100%;
padding: 12px;
background-color: #003366;
color: white;
border: none;
border-radius: 4px;
font-weight: bold;
font-size: 1rem;
cursor: pointer;
transition: background 0.3s ease;
}
button:hover {
background-color: #00509e;
}
/* Dynamic Server Feedback Box */
.feedback {
margin-bottom: 20px;
padding: 12px;
border-radius: 4px;

font-size: 0.95rem;
display: <?php echo empty($message) ? 'none' : 'block'; ?>;
}
.success {
background-color: #d4edda;
color: #155724;
border: 1px solid #c3e6cb;
}
.error {
background-color: #f8d7da;
color: #721c24;
border: 1px solid #f5c6cb;
}
</style>
</head>
<body>

<div class="container">
<h2>Student Admissions Portal</h2>

<!-- Server feedback renders dynamically using PHP -->
<div class="feedback <?php echo $messageType; ?>">
<?php echo $message; ?>
</div>

<!-- HTML Form submitting data securely via POST to itself -->

<form method="POST" action="">
<div class="form-group">
<label for="fullName">Full Name:</label>
<input type="text" id="fullName" name="fullName" placeholder="Enter full name">
</div>

<div class="form-group">
<label for="email">Email Address:</label>
<input type="email" id="email" name="email"
placeholder="student@babcock.edu.ng">
</div>

<div class="form-group">
<label for="department">Department:</label>
<select id="department" name="department">
<option value="">Select department...</option>
<option value="Information Technology">Information Technology</option>
<option value="Computer Science">Computer Science</option>
<option value="Software Engineering">Software Engineering</option>
</select>
</div>

<button type="submit">Submit to Server</button>
</form>
</div>

</body>

</html>