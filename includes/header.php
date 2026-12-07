<?php
/**
 * Κοινή κεφαλίδα των σελίδων μετά τη σύνδεση.
 * Πριν από το require ορίζεται η μεταβλητή $pageTitle.
 */
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= APP_PATH ?>assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main>