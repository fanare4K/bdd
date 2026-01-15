<?php
require_once "load_data.php";

// Role selection
$roles = [
    "Vice-doyen et doyen",
    "Administrateur examens",
    "Chef de département",
    "Étudiants / Professeurs"
];
$role = $_GET['role'] ?? $roles[0];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Exam Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">
        <h1 class="mb-4">Exam Dashboard</h1>

        <!-- Role selection -->
        <form method="get" class="mb-4">
            <select name="role" class="form-select w-50" onchange="this.form.submit()">
                <?php foreach ($roles as $r): ?>
                    <option value="<?= $r ?>" <?= $role == $r ? 'selected' : '' ?>><?= $r ?></option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if ($role == "Administrateur examens"): ?>
            <h3>Exam Schedule</h3>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Groupe</th>
                        <th>Module</th>
                        <th>Prof</th>
                        <th>Salle</th>
                        <th>Date</th>
                        <th>Creneau</th>
                        <th>Formation</th>
                        <th>Departement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($examens as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['groupe']) ?></td>
                            <td><?= htmlspecialchars($e['module']) ?></td>
                            <td><?= htmlspecialchars($e['prof']) ?></td>
                            <td><?= htmlspecialchars($e['salle']) ?></td>
                            <td><?= htmlspecialchars($e['date_exam']) ?></td>
                            <td><?= htmlspecialchars($e['creneau']) ?></td>
                            <td><?= htmlspecialchars($e['formation']) ?></td>
                            <td><?= htmlspecialchars($e['departement']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="mt-3">
                <a href="generate_timetable.php" class="btn btn-primary">Generate Timetable</a>
                <a href="detect_conflicts.php" class="btn btn-warning">Detect Conflicts</a>
                <a href="export_csv.php" class="btn btn-success">Export CSV</a>
            </div>

        <?php else: ?>
            <p>Other roles views can be implemented similarly.</p>
        <?php endif; ?>
    </div>
</body>

</html>