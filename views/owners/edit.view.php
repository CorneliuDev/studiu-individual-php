<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editare Proprietar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <section class="py-5">
        <div class="container-lg">
            <h2 class="mb-4">Editare Proprietar</h2>

            <form method="POST" action="/owners/<?= $owner->id ?>/update" class="card shadow-sm p-4">
                <div class="mb-3">
                    <label for="name" class="form-label">Nume Proprietar</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?= htmlspecialchars($owner->name) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="car_id" class="form-label">Mașină Asociată</label>
                    <select class="form-select" id="car_id" name="car_id">
                        <option value="">-- Selectează o mașină --</option>
                        <?php foreach($cars as $car): ?>
                            <option value="<?= $car->id ?>" 
                                <?= $owner->car_id == $car->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($car->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/owners" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Înapoi
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Salvează
                    </button>
                </div>
            </form>
        </div>
    </section>

    <?php include __DIR__ . "/../components/footer.view.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

