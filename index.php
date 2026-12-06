<?php
require __DIR__ . "/classroom-data.php";

?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iskola</title>
    <style>
    #result {
        white-space: pre-line;
    }
</style>
</head>
<body>
    <h1>Osztálynapló</h1>
    <div id="selects">
    <select id="menu">
        <option value="">Válasszon egy osztályt</option>
        <option value="<?= htmlspecialchars("Iskola", ENT_QUOTES, "UTF-8") ?>">
            <?= htmlspecialchars("Iskola", ENT_QUOTES, "UTF-8") ?>
        </option>
        <?php foreach (DATA["classes"] as $class): ?>
            <option value="<?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>">
                <?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>
            </option>
        <?php endforeach; ?>
    </select>

    <div id="result"></div>

    <script src="script.js"></script>
</body>
</html>
