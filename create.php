<?php
/**
 * create.php
 * This page adds a new user.
 * It shows a form and saves the user after submit.
 */

// Load the database connection.
require_once 'db.php';

// Store form values and validation errors.
$errors = [];
$first_name = $last_name = $street = $house_number = $postal_code = $city = $email = $phone = '';

// GET: show empty form. POST: validate input and try to insert.

// Handle this only when the form submits.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check the CSRF token to block forged submits.
    if (!csrf_is_valid($_POST['csrf_token'] ?? '')) {
        $errors[] = "Ongeldig formulier-token. Herlaad de pagina en probeer opnieuw.";
    }

    // Read form values and trim extra spaces.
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

    // Check Dutch postal code format (1234AB or 1234 AB).
    if (!preg_match('/^[1-9][0-9]{3}\s?[A-Z]{2}$/i', $postal_code)) {
        $errors[] = "Postcode is niet geldig (bijv. 1234AB).";
    }

    // Check email format.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "E-mailadres is niet geldig.";
    }

    // Continue to database insert only when validation passes.
    if (empty($errors)) {
        try {
            // Use a prepared statement to prevent SQL injection.
            $sql = "INSERT INTO users 
                    (first_name, last_name, street, house_number, postal_code, city, email, phone) 
                    VALUES 
                    (:first_name, :last_name, :street, :house_number, :postal_code, :city, :email, :phone)";

            $stmt = $pdo->prepare($sql);
            // Bind all user input through execute parameters.
            $stmt->execute([
                ':first_name'   => $first_name,
                ':last_name'    => $last_name,
                ':street'       => $street,
                ':house_number' => $house_number,
                ':postal_code'  => $postal_code,
                ':city'         => $city,
                ':email'        => $email,
                // Save NULL when phone is empty.
                ':phone'        => !empty($phone) ? $phone : null,
            ]);

            // Redirect so refresh does not submit again.
            // Success flag is displayed as an alert on index.php.
            header('Location: index.php?success=created');
            exit;

        } catch (PDOException $e) {
            // Most common issue here is a duplicate unique value (email).
            // Error code 23000 usually means a duplicate value.
            if ($e->getCode() === '23000') {
                $errors[] = "Dit e-mailadres bestaat al.";
            } else {
                $errors[] = "Er ging iets mis. Probeer het opnieuw.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Gebruiker toevoegen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/theme.css">
</head>
<body class="bg-light app-bg">
<div class="container py-4">
    <div class="card app-card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-1">Gebruiker toevoegen</h2>
            <p class="text-muted mb-3">Vul de gegevens in en klik op Opslaan.</p>

            <div class="alert alert-info">
                We vragen alleen gegevens die nodig zijn voor klantenbeheer. Telefoonnummer is optioneel.
            </div>

            <?php if (!empty($errors)): ?>
                <!-- Show all server-side validation messages in one place. -->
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