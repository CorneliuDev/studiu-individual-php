<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adaugă Mașină</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <section class="py-5">
        <div class="container-lg">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h2 class="mb-0"><i class="bi bi-car-front"></i> Adaugă Mașină</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="/cars/store">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nume Mașină</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label for="mechanic_id" class="form-label">Mecanic atribuit</label>
                            <div class="mb-3">
                                <label for="mechanic_name" class="form-label">Nume Mecanic</label>
                                <input type="text" class="form-control" id="mechanic_name" name="mechanic_name">
                                <small class="text-muted">Poți lăsa gol dacă mașina nu are încă mecanic.</small>
                            </div>
                        <div class="d-flex justify-content-between">
                            <a href="/cars" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Înapoi
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Salvează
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
