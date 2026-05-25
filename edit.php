<?php
/**
 * edit.php
 * This page edits an existing user.
 * It loads current data in the form and updates after submit.
 */

// Load the database connection.
require_once 'db.php';

// Read the user id from the URL and cast it to int.
$id = intval($_GET['id'] ?? 0);

// If id is invalid, go back to the list.
if ($id === 0) {
    header('Location: index.php');
    exit;
}

// Load current user data.
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

// If the user is not found, go back.
if (!$user) {
    header('Location: index.php');
    exit;
}

// Store validation errors.
$errors = [];

// GET: fill form with current values. POST: validate and update.

// Handle form submit.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check the CSRF token to block forged submits.
    if (!csrf_is_valid($_POST['csrf_token'] ?? '')) {
        $errors[] = "Ongeldig formulier-token. Herlaad de pagina en probeer opnieuw.";
    }

    // Read values and trim spaces.
    $first_name   = trim($_POST['first_name']);
    $last_name    = trim($_POST['last_name']);
    $street       = trim($_POST['street']);
    $house_number = trim($_POST['house_number']);
    $postal_code  = strtoupper(trim($_POST['postal_code']));
    $city         = trim($_POST['city']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone']);

    // Check required fields.
    if (empty($first_name))   $errors[] = "Voornaam is verplicht.";
    if (empty($last_name))    $errors[] = "Achternaam is verplicht.";
    if (empty($street))       $errors[] = "Straat is verplicht.";
    if (empty($house_number)) $errors[] = "Huisnummer is verplicht.";
    if (empty($city))         $errors[] = "Stad is verplicht.";

    // Check Dutch postal code format.
    if (!preg_match('/^[1-9][0-9]{3}\s?[A-Z]{2}$/i', $postal_code)) {
        $errors[] = "Postcode is niet geldig (bijv. 1234AB).";
    }

    // Check email format.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "E-mailadres is niet geldig.";
    }

    // Only run the UPDATE query when all checks pass.
    if (empty($errors)) {
        try {
            // Update only this user.
            $sql = "UPDATE users SET
                        first_name   = :first_name,
                        last_name    = :last_name,
                        street       = :street,
                        house_number = :house_number,
                        postal_code  = :postal_code,
                        city         = :city,
                        email        = :email,
                        phone        = :phone
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            // Execute with named placeholders to keep input handling safe.
            $stmt->execute([
                ':first_name'   => $first_name,
                ':last_name'    => $last_name,
                ':street'       => $street,
                ':house_number' => $house_number,
                ':postal_code'  => $postal_code,
                ':city'         => $city,
                ':email'        => $email,
                ':phone'        => !empty($phone) ? $phone : null,
                ':id'           => $id,
            ]);

            // Redirect after update to prevent duplicate form submit.
            // Success flag is displayed on the index page.
            header('Location: index.php?success=updated');
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = "Dit e-mailadres bestaat al.";
            } else {
                $errors[] = "Er ging iets mis. Probeer het opnieuw.";
            }
        }
    }
} else {
    // On first load, fill the form with existing values.
    $first_name   = $user['first_name'];
    $last_name    = $user['last_name'];
    $street       = $user['street'];
    $house_number = $user['house_number'];
    $postal_code  = $user['postal_code'];
    $city         = $user['city'];
    $email        = $user['email'];
    $phone        = $user['phone'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Gebruiker bewerken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/theme.css">
</head>
<body class="bg-light app-bg">
<div class="container py-4">
    <div class="card app-card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-1">Gebruiker bewerken</h2>
            <p class="text-muted mb-3">Pas de gegevens aan en klik op Opslaan.</p>

            <div class="alert alert-info">
                We verwerken alleen gegevens die nodig zijn voor contactbeheer.
            </div>

            <?php if (!empty($errors)): ?>
                <!-- Show all server-side errors above the form. -->
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" class="row g-3">
                <!-- Hidden CSRF token protects this form submission. -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                <div class="col-md-6">
                    <label for="first_name" class="form-label fw-semibold">Voornaam</label>
                    <input id="first_name" type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($first_name) ?>" maxlength="100" required>
                </div>
                <div class="col-md-6">
                    <label for="last_name" class="form-label fw-semibold">Achternaam</label>
                    <input id="last_name" type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($last_name) ?>" maxlength="100" required>
                </div>
                <div class="col-md-8">
                    <label for="street" class="form-label fw-semibold">Straat</label>
                    <input id="street" type="text" name="street" class="form-control" value="<?= htmlspecialchars($street) ?>" maxlength="150" required>
                </div>
                <div class="col-md-4">
                    <label for="house_number" class="form-label fw-semibold">Huisnummer</label>
                    <input id="house_number" type="text" name="house_number" class="form-control" value="<?= htmlspecialchars($house_number) ?>" maxlength="10" required>
                </div>
                <div class="col-md-4">
                    <label for="postal_code" class="form-label fw-semibold">Postcode</label>
                    <input id="postal_code" type="text" name="postal_code" class="form-control" value="<?= htmlspecialchars($postal_code) ?>" maxlength="7" required>
                </div>
                <div class="col-md-8">
                    <label for="city" class="form-label fw-semibold">Stad</label>
                    <input id="city" type="text" name="city" class="form-control" value="<?= htmlspecialchars($city) ?>" maxlength="100" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">E-mailadres</label>
                    <input id="email" type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" maxlength="150" required>
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold">Telefoonnummer <span class="text-muted">(optioneel)</span></label>
                    <input id="phone" type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>" maxlength="20">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Opslaan</button>
                    <a href="index.php" class="btn btn-secondary">Annuleren</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>