<?php
require_once "db.php";

// GROUP CONFLICTS
$group_conflicts = query("
    SELECT g.nom AS groupe, m.nom AS module, p.nom AS prof, s.nom AS salle, e.date_exam, e.creneau_id, COUNT(*) as cnt
    FROM examens e
    JOIN groupes g ON e.groupe_id = g.id
    JOIN modules m ON e.module_id = m.id
    LEFT JOIN professeurs p ON e.prof_id = p.id
    LEFT JOIN lieu_examen s ON e.salle_id = s.id
    WHERE e.groupe_id IS NOT NULL AND e.date_exam IS NOT NULL
    GROUP BY e.groupe_id, e.date_exam, e.creneau_id
    HAVING COUNT(*) > 1
");

// PROFESSOR CONFLICTS
$prof_conflicts = query("
    SELECT p.nom AS prof, m.nom AS module, g.nom AS groupe, s.nom AS salle, e.date_exam, e.creneau_id, COUNT(*) as cnt
    FROM examens e
    JOIN professeurs p ON e.prof_id = p.id
    JOIN groupes g ON e.groupe_id = g.id
    JOIN modules m ON e.module_id = m.id
    LEFT JOIN lieu_examen s ON e.salle_id = s.id
    WHERE e.prof_id IS NOT NULL AND e.date_exam IS NOT NULL
    GROUP BY e.prof_id, e.date_exam, e.creneau_id
    HAVING COUNT(*) > 1
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Conflict Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">
    <div class="container">

        <h2 class="mb-3">Group Conflicts</h2>
        <?php if (empty($group_conflicts)): ?>
            <div class="alert alert-success">✅ No group conflicts detected.</div>
        <?php else: ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Groupe</th>
                        <th>Module</th>
                        <th>Professor</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Number of Exams</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($group_conflicts as $conflict): ?>
                        <tr>
                            <td><?= htmlspecialchars($conflict['groupe']) ?></td>
                            <td><?= htmlspecialchars($conflict['module']) ?></td>
                            <td><?= htmlspecialchars($conflict['prof']) ?></td>
                            <td><?= htmlspecialchars($conflict['salle']) ?></td>
                            <td><?= htmlspecialchars($conflict['date_exam']) ?></td>
                            <td><?= htmlspecialchars($conflict['creneau_id']) ?></td>
                            <td><?= $conflict['cnt'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <h2 class="mb-3 mt-5">Professor Conflicts</h2>
        <?php if (empty($prof_conflicts)): ?>
            <div class="alert alert-success">✅ No professor conflicts detected.</div>
        <?php else: ?>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Professor</th>
                        <th>Module</th>
                        <th>Group</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Number of Exams</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prof_conflicts as $conflict): ?>
                        <tr>
                            <td><?= htmlspecialchars($conflict['prof']) ?></td>
                            <td><?= htmlspecialchars($conflict['module']) ?></td>
                            <td><?= htmlspecialchars($conflict['groupe']) ?></td>
                            <td><?= htmlspecialchars($conflict['salle']) ?></td>
                            <td><?= htmlspecialchars($conflict['date_exam']) ?></td>
                            <td><?= htmlspecialchars($conflict['creneau_id']) ?></td>
                            <td><?= $conflict['cnt'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="index.php?role=Administrateur examens" class="btn btn-primary mt-4">Back</a>
    </div>
</body>

</html>