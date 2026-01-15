<?php
require_once "db.php"; // db.php must create $pdo = new PDO(...)

// ============================
// Fetch timetable grouped by Department → Formation
// ============================
$stmt = $pdo->query("SELECT * FROM departements");
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$all_data = [];

foreach ($departments as $dept) {
    // Fetch formations for this department
    $stmt2 = $pdo->prepare("SELECT * FROM formations WHERE dept_id = ?");
    $stmt2->execute([$dept['id']]);
    $formations = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    foreach ($formations as $form) {
        // Fetch exams for this formation
        $stmt3 = $pdo->prepare("
            SELECT e.id as exam_id, g.nom as groupe, m.nom as module, 
                   COALESCE(p.nom,'❌ Not scheduled') as prof,
                   COALESCE(s.nom,'❌ Not scheduled') as salle,
                   e.date_exam, e.creneau_id
            FROM examens e
            JOIN groupes g ON e.groupe_id = g.id
            JOIN modules m ON e.module_id = m.id
            LEFT JOIN professeurs p ON e.prof_id = p.id
            LEFT JOIN lieu_examen s ON e.salle_id = s.id
            WHERE g.formation_id = ?
            ORDER BY e.date_exam, e.creneau_id
        ");
        $stmt3->execute([$form['id']]);
        $examens = $stmt3->fetchAll(PDO::FETCH_ASSOC);

        $all_data[$dept['nom']][$form['nom']] = $examens;
    }
}

// ============================
// Handle CSV Export
// ============================
if (isset($_POST['export_csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=exam_timetable.csv');

    $output = fopen('php://output', 'w');

    // CSV Header
    fputcsv($output, ["Department", "Formation", "Exam ID", "Groupe", "Module", "Professor", "Room", "Date", "Timeslot"]);

    foreach ($all_data as $dept_name => $formations) {
        foreach ($formations as $form_name => $examens) {
            foreach ($examens as $e) {
                fputcsv($output, [
                    $dept_name,
                    $form_name,
                    $e['exam_id'],
                    $e['groupe'],
                    $e['module'],
                    $e['prof'],
                    $e['salle'],
                    $e['date_exam'],
                    $e['creneau_id']
                ]);
            }
        }
    }

    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Exam Timetable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">
    <div class="container">
        <h2 class="mb-4">Exam Timetable by Department & Formation</h2>

        <?php if (empty($all_data)): ?>
            <div class="alert alert-warning">No exams scheduled yet.</div>
        <?php else: ?>
            <?php foreach ($all_data as $dept_name => $formations): ?>
                <h3 class="mt-4"><?= htmlspecialchars($dept_name) ?></h3>
                <?php foreach ($formations as $form_name => $examens): ?>
                    <h5 class="mt-3"><?= htmlspecialchars($form_name) ?></h5>
                    <?php if (empty($examens)): ?>
                        <div class="alert alert-secondary">No exams scheduled for this formation.</div>
                    <?php else: ?>
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Exam ID</th>
                                    <th>Groupe</th>
                                    <th>Module</th>
                                    <th>Professor</th>
                                    <th>Room</th>
                                    <th>Date</th>
                                    <th>Timeslot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($examens as $r): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($r['exam_id']) ?></td>
                                        <td><?= htmlspecialchars($r['groupe']) ?></td>
                                        <td><?= htmlspecialchars($r['module']) ?></td>
                                        <td><?= htmlspecialchars($r['prof']) ?></td>
                                        <td><?= htmlspecialchars($r['salle']) ?></td>
                                        <td><?= htmlspecialchars($r['date_exam']) ?></td>
                                        <td><?= htmlspecialchars($r['creneau_id']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Export CSV Button -->
        <form method="post">
            <button type="submit" name="export_csv" class="btn btn-success mt-3">Export CSV</button>
        </form>

        <a href="index.php?role=Administrateur examens" class="btn btn-primary mt-3">Back</a>
    </div>
</body>

</html>