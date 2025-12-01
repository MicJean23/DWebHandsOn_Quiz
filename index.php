<?php
$username = 'Cookie Monsters';
$greeting = 'Hello! Welcome';
$usual_price = 85;
$offer_price = 75;
?>

<?php include 'includes/header.php'; ?>

<DOCTYPE html>
<html>
    <head>
        <title>Hands On Test 1</title>
        <link rel = "stylesheet" href = "css/styles.css">
    </head>
    <body>
        <h1><?php echo $username; ?>, <?php echo $greeting; ?> </h1>
        <h2>Smores Cookie</h2>
        <p><strong>Buy 5 medium cookie!</strong> For Php400</p>
    </body>
    <table>

    </table>
</html>

<?php include 'includes/footer.php'; ?>