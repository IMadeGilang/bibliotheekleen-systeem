<?php
$conn = require_once "partials/dbconn.php";

if (isset($_GET["id"])) {

    $lening_id = $_GET["id"];

    $stmt = $conn->prepare("
        SELECT lening_datum, retour_datum, boek_id
        FROM lening
        WHERE lening_id = ?
    ");

    $stmt->bind_param("i", $lening_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        echo "u leent dit boek: (misschien straks voeg de titel van het boek hier toe)" .  htmlspecialchars($row["boek_id"]);
        echo "<br>";
        echo "Leen datum: " . htmlspecialchars($row["lening_datum"]);
        echo "<br>";

        echo "Retour datum: " . htmlspecialchars($row["retour_datum"]);

    } else {
        echo "Loan not found.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>resultaat</title>
</head>
<body>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
    </form>
</body>
</html>

<?php
// source testoverview.php
// now make a sql for showing the aantaal
?>