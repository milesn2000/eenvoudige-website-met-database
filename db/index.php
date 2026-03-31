<?php
// Connect to the database
require_once 'database.php';

// Get all customers from the database to show in the table
$klanten = $connection->query('SELECT * FROM gebruikers')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Form</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">Add Customer</h3>
                        <!-- The form sends the data to verzend.php when submitted -->
                        <form method="POST" action="verzend.php">
                            <div class="mb-3">
                                <label for="naam" class="form-label">Naam</label>
                                <input type="text" class="form-control" id="naam" name="naam" placeholder="Je voornaam" required>
                            </div>
                            <div class="mb-3">
                                <label for="achternaam" class="form-label">Achternaam</label>
                                <input type="text" class="form-control" id="achternaam" name="achternaam" placeholder="Je achternaam" required>
                            </div>
                            <div class="mb-3">
                                <label for="Email" class="form-label">E-mailadres</label>
                                <input type="email" class="form-control" id="Email" name="Email" placeholder="naam@voorbeeld.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="adres" class="form-label">Adres</label>
                                <input type="text" class="form-control" id="adres" name="adres" placeholder="Straat + huisnummer" required>
                            </div>
                            <div class="mb-3">
                                <label for="woonplaats" class="form-label">Woonplaats</label>
                                <input type="text" class="form-control" id="woonplaats" name="woonplaats" placeholder="Plaatsnaam" required>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <button type="submit" class="btn btn-primary px-4">Versturen</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        //Only show the table if there are customers in the database
        <?php if (!empty($klanten)): ?>
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10">
                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            //Show the total number of customers next to the title
                            <h4 class="mb-0">Klanten
                                <span class="badge bg-primary ms-2"><?= count($klanten) ?></span>
                            </h4>
                            <a href="bewerk.php" class="btn btn-sm btn-outline-primary">Beheren</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Naam</th>
                                        <th>Achternaam</th>
                                        <th>E-mail</th>
                                        <th>Adres</th>
                                        <th>Woonplaats</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    //Loop through each customer and show a row
                                    <?php foreach ($klanten as $i => $k): ?>
                                    <tr>
                                        <td class="text-muted"><?= $i + 1 ?></td>
                                        <!-- htmlspecialchars makes sure special characters are displayed safely -->
                                        <td><?= htmlspecialchars($k['naam']) ?></td>
                                        <td><?= htmlspecialchars($k['achternaam']) ?></td>
                                        <td><?= htmlspecialchars($k['email']) ?></td>
                                        <td><?= htmlspecialchars($k['adress']) ?></td>
                                        <td><?= htmlspecialchars($k['woonplaats']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>