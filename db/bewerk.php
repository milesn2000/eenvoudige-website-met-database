<?php
// Connect to the database
require_once 'database.php';

// Delete a customer when the delete button is clicked
if (isset($_GET['delete']))
{
    $stmt = $connection->prepare('DELETE FROM gebruikers WHERE id = ?');
    $stmt->execute([(int) $_GET['delete']]);
    header('Location: bewerk.php');
    exit;
}

// Save changes when the edit form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) 
{
    // Update the customer in the database with the new values
    $stmt = $connection->prepare(
        'UPDATE gebruikers SET naam=?, achternaam=?, email=?, adress=?, woonplaats=? WHERE id=?'
    );
    $stmt->execute([
        htmlspecialchars($_POST['naam']),       // Clean the input to prevent attacks
        htmlspecialchars($_POST['achternaam']),
        htmlspecialchars($_POST['Email']),
        htmlspecialchars($_POST['adres']),
        htmlspecialchars($_POST['woonplaats']),
        (int) $_POST['edit_id'],                // The ID of the customer we are editing
    ]);
    // Go back to the page after saving
    header('Location: bewerk.php');
    exit;
}

// Check if we are editing a customer
$edit_id = isset($_GET['edit']) ? (int) $_GET['edit'] : -1;

// Get all customers from the database
$klanten = $connection->query('SELECT * FROM gebruikers')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Bewerk Klanten</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <body class="bg-light">
        <div class="container py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-2">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">← Terug</a>
                    <h5 class="mb-0 ms-2">Klantenbeheer</h5>
                    <!-- Show how many customers there are -->
                    <span class="badge bg-secondary"><?= count($klanten) ?></span>
                </div>
                <a href="index.php" class="btn btn-primary btn-sm">+ Klant toevoegen</a>
            </div>
            <!-- Show a message if there are no customers -->
            <?php if (empty($klanten)): ?>
                <div class="card shadow-sm">
                    <div class="card-body text-center text-muted py-5">
                        <p class="mb-2 fw-semibold">Geen klanten gevonden</p>
                        <a href="index.php" class="btn btn-primary btn-sm">Klant toevoegen</a>
                    </div>
                </div>
            <?php else: ?>
            <!-- Show the table if there are customers -->
            <div class="card shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Naam</th>
                                <th>Achternaam</th>
                                <th>E-mail</th>
                                <th>Adres</th>
                                <th>Woonplaats</th>
                                <th style="width:140px">Acties</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($klanten as $i => $k):
                            // Check if this row is the one being edited
                            $is_editing = ($k['id'] === $edit_id);
                        ?>
                            <?php if ($is_editing): ?>
                            <!-- Show input fields for the row that is being edited -->
                            <tr class="table-warning">
                                <form method="POST" action="bewerk.php">
                                    <!-- Send the customer ID so we know which one to update -->
                                    <input type="hidden" name="edit_id" value="<?= $k['id'] ?>">
                                    <td class="text-muted"><?= $i + 1 ?></td>
                                    <td><input type="text" class="form-control form-control-sm" name="naam" value="<?= htmlspecialchars($k['naam']) ?>" required></td>
                                    <td><input type="text" class="form-control form-control-sm" name="achternaam" value="<?= htmlspecialchars($k['achternaam']) ?>" required></td>
                                    <td><input type="email" class="form-control form-control-sm" name="Email" value="<?= htmlspecialchars($k['email']) ?>" required></td>
                                    <td><input type="text" class="form-control form-control-sm" name="adres" value="<?= htmlspecialchars($k['adress']) ?>" required></td>
                                    <td><input type="text" class="form-control form-control-sm" name="woonplaats" value="<?= htmlspecialchars($k['woonplaats']) ?>" required></td>
                                    <td>
                                        <button type="submit" class="btn btn-success btn-sm me-1">Opslaan</button>
                                        <!-- Cancel editing and go back to the normal view -->
                                        <a href="bewerk.php" class="btn btn-secondary btn-sm">✕</a>
                                    </td>
                                </form>
                            </tr>
                            <?php else: ?>
                            <!-- Show the normal row with edit and delete buttons -->
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($k['naam']) ?></td>
                                <td><?= htmlspecialchars($k['achternaam']) ?></td>
                                <td><?= htmlspecialchars($k['email']) ?></td>
                                <td><?= htmlspecialchars($k['adress']) ?></td>
                                <td><?= htmlspecialchars($k['woonplaats']) ?></td>
                                <td>
                                    <!-- Edit button: adds the customer ID to the URL -->
                                    <a href="bewerk.php?edit=<?= $k['id'] ?>" class="btn btn-outline-primary btn-sm me-1">Bewerk</a>
                                    <!-- Delete button: asks for confirmation before deleting -->
                                    <a href="bewerk.php?delete=<?= $k['id'] ?>" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Klant verwijderen?')">delete</a>
                                </td>
                            </tr>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </body>
</html>