<?php
// Chapter 9: PHP Sessions and a Multi-Page Form
// Name:

// TODO: Start or resume the session.

session_start();


// TODO: Create an array containing the valid income choices.
$income_choices = ["under $20,000", "$20,000 to $39,000", "$40,000 to $59,000", "$60,000 to $80,000", "over $80,000"];

// TODO: Process the form only when this page receives a POST request.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // TODO: Retrieve the submitted income value.
        $income_level = trim($_POST['income'] ?? '');

        // TODO: Validate the submitted income against the allowed choices.
        if (in_array($income_level, $income_choices)) {
                $error = "Please select a valid income level.";
        } else {
                // TODO: Store the valid income value in the session.
                session_regenerate_id();
                $_SESSION['income_choices'] = $income_level;
        }
        // TODO: Redirect to this page after successfully processing the POST request.
        header('Location: ');
        exit;
}
// TODO: Prevent this page from being viewed unless all three survey responses are available.
if (!isset($_SESSION['age_option'])) {
        header('Location: ');
        exit;
}

if (!isset($_SESSION['education_option'])) {
        header('Location: ');
        exit;
}

if (!isset($_SESSION['income_choices'])) {
        header('Location: ');
        exit;
}

// TODO: Retrieve the three stored session values so they can be displayed below.
$age = $_SESSION['age_option'];
$education = $_SESSION['education_option'];
$income = $_SESSION['income_choices'];

?>
<!doctype html>
<html lang="en">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Anonymous Survey Results</title>
        <link rel="stylesheet" href="survey.css">
</head>

<body>
        <div class="wrapper">
                <header>
                        <h1>Thank You for Taking Our Anonymous Survey</h1>

                        <img class="survey-image"
                                src="https://thewisconsinvegetablegardener.files.wordpress.com/2019/05/adm_survey_660x320.png?w=705"
                                alt="Survey clipboard">
                </header>

                <main>
                        <h2>Your Responses</h2>
                        <ul class="results">
                                <li><strong>Age: <?= htmlspecialchars($age) ?></strong> <!-- TODO: Safely display the age response. --></li>
                                <li><strong>Education: <?= htmlspecialchars($education) ?></strong> <!-- TODO: Safely display the education response. --></li>
                                <li><strong>Income: <?= htmlspecialchars($income) ?></strong> <!-- TODO: Safely display the income response. --></li>
                        </ul>
                        <p class="actions"><a class="button-link" href="survey.php">Take the Survey Again</a></p>
                </main>
        </div>
</body>

</html>