<?php
include "includes/functions.php";
$config = loadConfig();
$seriesList = array_keys($config);
$files = glob("generated/*.nc");
?>

<!DOCTYPE html>
<html>
<head>
    <title>G-Code Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row">
        
        <!-- Left Side -->
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <h3>Select Model Series</h3>

                <form method="POST" action="generate.php">
                    <div class="mb-3">
                        <select name="series" class="form-select">
                            <?php foreach ($seriesList as $series): ?>
                                <option value="<?= $series ?>"><?= $series ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Generate G-Code File
                    </button>
                    <a href="settings.php" class="btn btn-secondary">
                        Edit Settings
                    </a>
                </form>
            </div>
        </div>

        <!-- Right Side -->
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <h3>Generated Files</h3>
                <ul class="list-group">
                    <?php foreach ($files as $file): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <?= basename($file) ?>
                            <a href="<?= $file ?>" class="btn btn-sm btn-success" download>Download</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

    </div>
</div>

</body>
</html>
