<?php
require __DIR__ . "/classroom-data.php";
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Osztálynapló</title>
    <style>
        #result {
            white-space: pre-line;
            margin-top: 1rem;
        }

        #selects {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <h1>Osztálynapló</h1>

    <div id="selects">
        <select id="menu">
            <option value="">Válasszon egy osztályt</option>
            <option value="<?= htmlspecialchars("Iskola", ENT_QUOTES, "UTF-8") ?>">
                Iskola
            </option>

            <?php foreach (DATA["classes"] as $class): ?>
                <option value="<?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>">
                    <?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="studentMenu" disabled>
            <option value="">Először válasszon osztályt</option>
        </select>

        <select id="subjectMenu" disabled>
            <option value="">Először válasszon osztályt vagy iskolát</option>
        </select>
    </div>

    <div id="result"></div>

    <script src="script.js"></script>
</body>
</html>
