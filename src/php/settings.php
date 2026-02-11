<?php
include "includes/functions.php";
$config = loadConfig();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($config as $series => $values) {
        foreach ($values as $key => $val) {
            $config[$series][$key] = $_POST[$series][$key];
        }
    }
    saveConfig($config);
    header("Location: settings.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3>Edit Model Series Settings</h3>

        <form method="POST">
            <?php foreach ($config as $series => $values): ?>
                <h5 class="mt-4"><?= $series ?></h5>
                <table class="table table-bordered">
                    <tbody>
                        <?php foreach ($values as $key => $val): ?>
                            <tr>
                                <td><?= ucwords(str_replace("_", " ", $key)) ?></td>
                                <td>
                                    <input type="text" 
                                           name="<?= $series ?>[<?= $key ?>]" 
                                           value="<?= $val ?>" 
                                           class="form-control">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-primary">Save Settings</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>

    </div>
</div>

</body>
</html>
