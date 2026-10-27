<?php
// Chapter 9: PHP Sessions and a Multi-Page Form
// Name:

// TODO: Start or resume the session.

session_start();


// TODO: Create an array containing the valid age choices.

$age_option = ['under 18', '18 - 29', '30 - 49', '50 - 65', 'over 65'];

// TODO: Process the form only when this page receives a POST request.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO: Retrieve the submitted age value.
    $age_choice = trim($_POST['age'] ?? '');

    // TODO: Validate the submitted age against the allowed choices.
    if (in_array($age_choice, $age_option,)) {
        $error = "Please select a valid age range.";
    } else {
        // TODO: Store the valid age in the session.
        session_regenerate_id();
        $_SESSION['age_option'] = $age_choice;
    }
    // TODO: Redirect to this page after successfully processing the POST request.
    header('Location: ');
    exit;
}



// TODO: Prevent this page from being viewed if the required response from the previous page is missing.
if (!isset($_SESSION['age_option'])) {
    header('Location: ');
    exit;
}

?>
<!doctype html>
<!-- Name: Hector Ramirez -->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anonymous Survey - Page 2</title>
    <link rel="stylesheet" href="survey.css">
</head>

<body>
    <div class="wrapper">

        <header>
            <h1>Anonymous Survey - Page 2</h1>

            <img class="survey-image"
                src="https://thewisconsinvegetablegardener.files.wordpress.com/2019/05/adm_survey_660x320.png?w=705"
                alt="Survey clipboard">
        </header>

        <main>
            <form action="survey3.php" method="post">

                <fieldset>
                    <legend>What is your highest level of education?</legend>

                    <div class="choice">
                        <input type="radio"
                            id="hs"
                            name="education"
                            value="High School"
                            required>
                        <label for="hs">High School</label>
                    </div>

                    <div class="choice">
                        <input type="radio"
                            id="associate"
                            name="education"
                            value="Associate Degree">
                        <label for="associate">Associate Degree</label>
                    </div>

                    <div class="choice">
                        <input type="radio"
                            id="bachelors"
                            name="education"
                            value="Bachelor's Degree">
                        <label for="bachelors">Bachelor's Degree</label>
                    </div>

                    <div class="choice">
                        <input type="radio"
                            id="masters"
                            name="education"
                            value="Master's Degree">
                        <label for="masters">Master's Degree</label>
                    </div>

                    <div class="choice">
                        <input type="radio"
                            id="doctoral"
                            name="education"
                            value="Doctoral Degree">
                        <label for="doctoral">Doctoral Degree</label>
                    </div>

                </fieldset>

                <button type="submit">Next &gt;&gt;</button>

            </form>
        </main>

    </div>
</body>

</html>