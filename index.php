<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discussions</title>
    <?php include("./client/commonfiles.php") ?>

</head>

<body style="backgroung-color:white;">
    <?php
    session_start();
    ?>
    <?php include("./client/header.php") ?>

    <?php if (isset($_GET["signup"]) && !isset($_SESSION["user"]["email"])) {
        include("./client/signup.php");
    } else if (isset($_GET["login"]) && !isset($_SESSION["user"]["email"])) {
        include("./client/login.php");
    } else if (isset($_GET['logout'])) {
        session_destroy();
        session_unset();
        header("location:/PHPlearning/projects/discussion/");
    } else if (isset($_GET['ask'])) {
        include("./client/ask.php");
    } else if (isset($_GET['qs_id'])) {
        $id = $_GET['qs_id'];
        include("./client/qs-ans.php");
    } else if (isset($_GET['delete'])) {
        $q_id = $_GET['delete'];
        include('./server/requests.php');
    } else {
        include("./client/questions.php");
    }

    ?>

</body>

</html>