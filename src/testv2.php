<?php
require_once "partials/dbconn.php";

// Get all book names
$boeken = $conn->query("
    SELECT boek_id, boek_titel
    FROM boeken
");

$boekLijst = [];

while ($boek = $boeken->fetch_assoc()) {
    $boekLijst[] = $boek;
}

// Process form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $studentnummer = trim($_POST["student_nummer"]);
    $boektitel = trim($_POST["boek_titel"]);

    // Find book ID using the entered book name
    $stmt = $conn->prepare("
        SELECT boek_id
        FROM boeken
        WHERE boek_titel = ?
    ");

    $stmt->bind_param("s", $boektitel);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        $boekid = $row["boek_id"];

        // Insert loan
        $stmt = $conn->prepare("
            INSERT INTO lening
            (student_id, boek_id, lening_datum, retour_datum)
            VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 14 DAY))
        ");

        $stmt->bind_param("ss", $studentnummer, $boekid);
        $stmt->execute();

        $lening_id = $conn->insert_id;

        $stmt->close();

        header("Location: resultaatv2.php?id=" . $lening_id);
        exit;

    } else {
        $error = "Dit boek bestaat niet in de database.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Boek lenen</title>
</head>
<body>

    <h2>Bibliotheek-systeem</h2>

    <?php if (isset($error)) { ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <label>Student Nummer:</label><br>
        <input type="text" name="student_nummer" required>
        <br><br>

        <label>Boek naam:</label><br>

        <input type="text" name="boek_titel" list="boeken" required>

        <datalist id="boeken">
            <?php foreach ($boekLijst as $boek) { ?>
                <option value="<?php echo htmlspecialchars($boek["boek_titel"]); ?>">
            <?php } ?>
        </datalist>

        <br><br>

        <button type="submit">Boek lenen</button>

    </form>

</body>
</html>
