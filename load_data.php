<?php
require_once "db.php";

$examens = query("
    SELECT g.nom AS groupe,
           m.nom AS module,
           COALESCE(p.nom, '❌ Not scheduled') AS prof,
           COALESCE(s.nom, '❌ Not scheduled') AS salle,
           COALESCE(e.date_exam, '❌ Not scheduled') AS date_exam,
           COALESCE(e.creneau_id, '❌ Not scheduled') AS creneau,
           f.nom AS formation,
           d.nom AS departement
    FROM groupes g
    JOIN modules m ON m.formation_id = g.formation_id
    JOIN formations f ON g.formation_id = f.id
    JOIN departements d ON f.dept_id = d.id
    LEFT JOIN examens e ON e.groupe_id = g.id AND e.module_id = m.id
    LEFT JOIN professeurs p ON e.prof_id = p.id
    LEFT JOIN lieu_examen s ON s.id = e.salle_id
");

$departements = query("SELECT * FROM departements");
$formations = query("SELECT * FROM formations");
$groupes = query("SELECT * FROM groupes");
$profs = query("SELECT * FROM professeurs");
$salles = query("SELECT * FROM lieu_examen ORDER BY capacite DESC");
$creneaux = query("SELECT * FROM creneaux ORDER BY id");
