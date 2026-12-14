<?php

$conn = require_once "partials/dbconn.php";

if (isset($_GET["id"])) {

    $lening_id = $_GET["id"];

    $stmt = $conn->prepare("
        SELECT
            lening.lening_datum,
            lening.retour_datum,
            boeken.boek_titel
        FROM lening
        INNER JOIN boeken
            ON lening.boek_id = boeken.boek_id
        WHERE lening.lening_id = ?
    ");

    $stmt->bind_param("i", $lening_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        echo "U leent dit boek: " .
             htmlspecialchars($row["boek_titel"]);

        echo "<br>";

        echo "Leen datum: " .
             htmlspecialchars($row["lening_datum"]);

        echo "<br>";

        echo "Retour datum: " .
             htmlspecialchars($row["retour_datum"]);

    } else {
        echo "Loan not found.";
    }

    $stmt->close();
}

$conn->close();

?>
