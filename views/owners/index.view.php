<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem de Management al Flotei - Owners</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <!-- Owners Section -->
    <section class="py-5">
        <div class="container-lg">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Lista proprietarilor din sistem</h2>
                    <a href="/owners/create" class="btn btn-success">
                        <i class="bi bi-person-plus"></i> Adaugă Proprietar
                    </a>
                </div>
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nume</th>
                                <th>Mașină</th>
                                <th>Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; ?>
                            <?php foreach($owners as $owner): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($owner->name) ?></td>
                                <td>
                                    <?php if($owner->car): ?>
                                        <span class="badge bg-primary"><?= htmlspecialchars($owner->car->name) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted"><em>Nicio mașină asociată</em></span>
                                    <?php endif; ?>
                                </td>
                                
                                    <td>
                                        <a href="/owners/<?= $owner->id ?>/edit" class="btn btn-sm btn-warning me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                            <a href="/owners/<?= $owner->id ?>/delete" class="btn btn-sm btn-danger">
                                                 <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . "/../components/footer.view.php"; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
