<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ștergere Proprietar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <section class="py-5">
        <div class="container-lg">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h2 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Confirmare Ștergere</h2>
                </div>
                <div class="card-body">
                    <p class="lead">
                        Ești sigur că vrei să ștergi proprietarul 
                        <strong><?= htmlspecialchars($owner->name) ?></strong>?
                    </p>
                    <p>
                        <?php if($owner->car): ?>
                            Acest proprietar are asociată mașina: 
                            <span class="badge bg-primary"><?= htmlspecialchars($owner->car->name) ?></span>
                        <?php else: ?>
                            <span class="text-muted"><em>Nicio mașină asociată</em></span>
                        <?php endif; ?>
                    </p>

                    <form method="POST" action="/owners/<?= $owner->id ?>/delete" class="mt-4">
                        <div class="d-flex justify-content-between">
                            <a href="/owners" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Înapoi
                            </a>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Confirmă Ștergerea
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
