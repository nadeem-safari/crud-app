<?php
// Load the database connection.
require_once 'db.php';

// Read the search text from the URL.
$search = trim($_GET['search'] ?? '');

// Get users, with a search filter when needed.
if (!empty($search)) {
    // Search by first name, last name, or city.
    // LIMIT keeps the page fast even when the table grows.
    $sql = "SELECT * FROM users 
            WHERE first_name LIKE :search 
            OR last_name LIKE :search 
            OR city LIKE :search 
            ORDER BY last_name ASC 
            LIMIT 25";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':search' => '%' . $search . '%']);
} else {
    // Without search, show users ordered by last name.
    $sql = "SELECT * FROM users ORDER BY last_name ASC LIMIT 25";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

$users = $stmt->fetchAll();
$resultCount = count($users);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Klantenbeheer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/theme.css">
</head>
<body class="bg-light app-bg">
<div class="container py-4">
    <div class="card app-card shadow-sm overflow-hidden">
    <div class="top-accent"></div>
    <div class="card-body">

    <!-- Show the top bar with the page title and add button. -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-3">
            <img src="uploads/barbershop-helvoirt-299x300.webp"
                 alt="Logo"
                 class="rounded border"
                 style="width: 58px; height: 58px; object-fit: cover;">
            <div>
            <div class="fw-semibold text-primary">Barbershop Helvoirt</div>
            <h2 class="h4 mb-1">Klantenbeheer</h2>
            <p class="text-muted mb-0">Overzicht van contactgegevens</p>
            </div>
        </div>
        <a href="create.php" class="btn btn-primary">Gebruiker toevoegen</a>
    </div>

    <!-- Quick summary badges for visible rows and active filter. -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <span class="badge text-bg-light border">Totaal zichtbaar: <?= $resultCount ?></span>
        <?php if (!empty($search)): ?>
            <span class="badge text-bg-info">Filter actief: <?= htmlspecialchars($search) ?></span>
        <?php endif; ?>
    </div>

    <!-- Keep the search input after submit. -->
    <form method="GET" class="mb-3 p-3 bg-light border rounded">
        <label for="search" class="form-label fw-semibold">Zoeken in klantenbestand</label>
        <div class="input-group">
            <input id="search" type="text" name="search" class="form-control"
                   placeholder="Zoek op naam of stad..."
                   value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary">Zoeken</button>
            <?php if (!empty($search)): ?>
                <!-- Clear the active filter quickly. -->
                <a href="index.php" class="btn btn-secondary">Wissen</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Show feedback after create, edit, or delete. -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php if ($_GET['success'] === 'created') echo 'Gebruiker succesvol toegevoegd.'; ?>
            <?php if ($_GET['success'] === 'updated') echo 'Gebruiker succesvol bijgewerkt.'; ?>
            <?php if ($_GET['success'] === 'deleted') echo 'Gebruiker succesvol verwijderd.'; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Show the users table. -->
    <div class="table-responsive border rounded">
    <table class="table table-striped table-hover table-bordered align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>Naam</th>
                <th>Adres</th>
                <th>Postcode</th>
                <th>Stad</th>
                <th>E-mail</th>
                <th>Telefoon</th>
                <th class="text-nowrap">Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <!-- Show an empty state when no rows return. -->
                <tr>
                    <td colspan="7" class="text-center">Geen gebruikers gevonden.</td>
                </tr>
            <?php else: ?>
                <!-- Loop through users and show one row per person. -->
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                        <td><?= htmlspecialchars($user['street'] . ' ' . $user['house_number']) ?></td>
                        <td><?= htmlspecialchars($user['postal_code']) ?></td>
                        <td><?= htmlspecialchars($user['city']) ?></td>
                        <td><a href="mailto:<?= htmlspecialchars($user['email']) ?>"><?= htmlspecialchars($user['email']) ?></a></td>
                        <td><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                        <td>
                            <!-- Small action group keeps both row actions together. -->
                            <div class="btn-group btn-group-sm" role="group" aria-label="Acties voor gebruiker">
                                <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-warning">Bewerken</a>
                                <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-danger">Verwijderen</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
        </div>
    </div>

<footer class="map-footer mt-4 border rounded overflow-hidden" aria-label="Locatie van Barbershop Helvoirt">
    <!-- Footer with quick map access for the shop location. -->
    <div class="map-footer-head d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2">
        <div>
            <div class="fw-semibold">Barbershop Helvoirt</div>
            <small class="opacity-75">Vind ons direct via Google Maps</small>
        </div>
        <a href="https://www.google.com/maps/search/?api=1&query=Barbershop+Helvoirt"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-sm btn-light">
            Open in Google Maps
        </a>
    </div>
    <div class="ratio ratio-21x9 map-frame-wrap">
        <iframe
            title="Google Maps locatie van Barbershop Helvoirt"
            src="https://www.google.com/maps?q=Barbershop+Helvoirt&output=embed"
            style="border:0;"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen>
        </iframe>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>