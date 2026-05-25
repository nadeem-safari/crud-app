<?php
/**
 * delete.php
 * This page deletes a user.
 * It shows a confirmation before deleting the record.
 */

// Load the database connection.
require_once 'db.php';

// Read the user id and cast it to int.
$id = intval($_GET['id'] ?? 0);

// If id is invalid, go back to index.
if ($id === 0) {
    header('Location: index.php');
    exit;
}

// Load the user first so the page shows a clear confirmation.
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

// If the user does not exist, go back.
if (!$user) {
    header('Location: index.php');
    exit;
}

$errors = [];

// Delete only after a confirmed POST submit.
// POST is safer than deleting directly through GET links.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check the CSRF token to block forged submits.
    if (!csrf_is_valid($_POST['csrf_token'] ?? '')) {
        $errors[] = "Ongeldig formulier-token. Herlaad de pagina en probeer opnieuw.";
    }

    // Continue only when security checks passed.
    if (empty($errors)) {
        // Run delete only after CSRF validation succeeds.
        // Delete this specific user.
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);

        // Go back to the list page.
        // Success flag is displayed as an alert on index.php.
        header('Location: index.php?success=deleted');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Gebruiker verwijderen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/theme.css">
</head>
<body class="bg-light app-bg">
<div class="container py-4">
    <div class="card app-card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-1">Gebruiker verwijderen</h2>
            <p class="text-muted mb-3">Deze actie kan niet ongedaan worden gemaakt.</p>

            <?php if (!empty($errors)): ?>
                <!-- Show security-related or validation errors here. -->
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="alert alert-warning">
                Weet je zeker dat je <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong> wilt verwijderen? Dit kan niet ongedaan worden gemaakt.
            </div>

            <form method="POST" class="d-flex gap-2">
                <!-- Hidden CSRF token protects this delete action. -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                <button type="submit" class="btn btn-danger">Ja, verwijderen</button>
                <a href="index.php" class="btn btn-secondary">Annuleren</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>