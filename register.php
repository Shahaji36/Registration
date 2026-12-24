
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Function to safely display user input
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

// Collect form data
$data = [
    "Full Name" => $_POST["name"] ?? "",
    "Email" => $_POST["email"] ?? "",
    "Mobile Number" => $_POST["phone"] ?? "",
    "Date of Birth" => $_POST["dob"] ?? "",
    "Gender" => $_POST["gender"] ?? "",
    "Course" => $_POST["course"] ?? "",
    "Year of Study" => $_POST["year"] ?? "",
    "College Name" => $_POST["college"] ?? "",
    "Previous Qualification" => $_POST["qualification"] ?? "",
    "Address" => $_POST["address"] ?? "",
    "City" => $_POST["city"] ?? "",
    "State" => $_POST["state"] ?? "",
    "PIN Code" => $_POST["pin"] ?? "",
    "Skills" => $_POST["skills"] ?? "",
    "Reason" => $_POST["reason"] ?? ""
];

$errors = [];

// Check required fields
$required = [
    "name", "email", "phone", "dob", "gender",
    "course", "year", "college", "qualification",
    "address", "city", "state", "pin"
];

foreach ($required as $field) {
    if (trim($_POST[$field] ?? "") === "") {
        $errors[] = ucfirst($field) . " is required.";
    }
}

// Validate email
if (!filter_var($data["Email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Validate mobile number
if (!preg_match("/^[0-9]{10}$/", $data["Mobile Number"])) {
    $errors[] = "Mobile number must contain 10 digits.";
}

// Validate PIN code
if (!preg_match("/^[0-9]{6}$/", $data["PIN Code"])) {
    $errors[] = "PIN code must contain 6 digits.";
}

// Check agreement
if (($_POST["agree"] ?? "") !== "Yes") {
    $errors[] = "Please confirm your information.";
}

// Check AJAX request
$ajax = isset($_SERVER["HTTP_X_REQUESTED_WITH"]);

if (!$ajax) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Application Result</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body><main>';
}

// Display errors
if (!empty($errors)) {

    echo '<div class="result error">
        <h2>Registration Failed</h2><ul>';

    foreach ($errors as $error) {
        echo "<li>" . clean($error) . "</li>";
    }

    echo '</ul></div>';

} else {

    // Generate application number
    $appNo = "STU-" . date("Y") . "-" . random_int(1000, 9999);

    echo '<div class="result success">';

    echo '<h2>Registration Successful!</h2>';

    echo '<p class="appno">Application Number: '
         . clean($appNo) . '</p>';

    echo '<p>Your application details are displayed below.</p>';

    echo '<h3>Student Information</h3>';

    echo '<table>';

    foreach ($data as $label => $value) {

        $value = trim($value);

        if ($value === "") {
            $value = "Not Provided";
        }

        echo '<tr>
            <th>' . clean($label) . '</th>
            <td>' . nl2br(clean($value)) . '</td>
        </tr>';
    }

    echo '</table>';

    echo '<button type="button" onclick="window.print()">
        Print Application
    </button>';

    echo '</div>';
}

if (!$ajax) {
    echo '<p><a href="index.html">Back to Registration Form</a></p>
    </main></body></html>';
}

?>
