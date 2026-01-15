<?php
require_once "db.php";

// Clear previous exams
$pdo->exec("DELETE FROM examens");

// Simple random scheduler
$groupes = query("SELECT * FROM groupes");
$modules = query("SELECT * FROM modules");
$profs = query("SELECT * FROM professeurs");
$salles = query("SELECT * FROM lieu_examen ORDER BY capacite DESC");
$creneaux = query("SELECT * FROM creneaux ORDER BY id");

$start_date = new DateTime('2025-01-10');
$nb_days = 20;

foreach ($groupes as $g) {
    $group_modules = array_filter($modules, fn($m) => $m['formation_id'] == $g['formation_id']);
    foreach ($group_modules as $m) {
        $placed = false;
        for ($d = 0; $d < $nb_days; $d++) {
            $date = $start_date->format('Y-m-d');
            shuffle($creneaux);
            shuffle($profs);
            shuffle($salles);
            $creneau = $creneaux[0];
            $prof = $profs[0];
            $salle = $salles[0];

            $stmt = $pdo->prepare("INSERT INTO examens (module_id,groupe_id,prof_id,salle_id,date_exam,creneau_id,duree_minutes)
                                   VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$m['id'], $g['id'], $prof['id'], $salle['id'], $date, $creneau['id'], 90]);
            $placed = true;
            break;
        }
        $start_date->modify('+1 day');
    }
}

header("Location: index.php?role=Administrateur examens");
exit;
