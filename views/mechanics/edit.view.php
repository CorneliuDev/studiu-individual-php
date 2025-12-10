<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editare Mecanic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <section class="py-5">
        <div class="container-lg">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h2 class="mb-0"><i class="bi bi-pencil-square"></i> Editare Mecanic</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="/mechanics/<?= $mechanic->id ?>/update">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nume Mecanic</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($mechanic->name) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="car_name" class="form-label">Mașină atribuită</label>
                            <?php if($mechanic->cars()->count()): ?>
                                <!-- dacă mecanicul are deja mașini, le afișăm -->
                                <ul class="mb-2">
                                    <?php foreach($mechanic->cars as $car): ?>
                                        <li><span class="badge bg-primary"><?= htmlspecialchars($car->name) ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <span class="text-muted"><em>Nicio mașină asociată</em></span>
                            <?php endif; ?>

                            <!-- câmp pentru adăugare/înlocuire mașină -->
                            <input type="text" class="form-control mt-2" id="car_name" name="car_name" 
                                   placeholder="Introdu numele unei mașini noi">
                            <small class="text-muted">Dacă introduci un nume, se va crea o mașină nouă pentru acest mecanic.</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/mechanics" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Înapoi
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizează
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . "/../components/footer.view.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
