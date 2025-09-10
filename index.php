<?php require_once'db_connect.php';
session_start();
 
 $sql = "SELECT DISTINCT cidade FROM eventos ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<header>
    <?php include'block/header.php' ?>
</header>
    <div>
        <label for="cidade">Cidade</label>
    <select id="cidade" name="cidade">
        <?php while ($row = $result->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($row['cidade']) ?>">
                <?= htmlspecialchars($row['cidade']) ?>
            </option>
        <?php endwhile; ?>
    </select>
</div>
    <?php include'block/cardGrid.php'?>
</body>
</html>