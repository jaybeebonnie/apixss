<?php
$input = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = $_POST["user_input"];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Feedback</title>
</head>
<body>

<h2>Feedback Form</h2>

<form method="POST">
    <label>Enter your message:</label><br>
    <input type="text" name="user_input" required>
    <button type="submit">Submit</button>
</form>

<hr>

<h3>Your Input:</h3>
<p><?php echo htmlspecialchars($input, ENT_QUOTES, 'UTF-8'); ?></p>

</body>
</html>