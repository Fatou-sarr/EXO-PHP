<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
// Initialisation du tableau des tâches
session_start();

if (!isset($_SESSION['taches'])) {
    $_SESSION['taches'] = [];
}

// AJOUT TÂCHE
if (isset($_POST['ajouter'])) {
    $tache = [
        'titre' => $_POST['titre'],
        'description' => $_POST['description'],
        'statut' => $_POST['statut']
    ];
    $_SESSION['taches'][] = $tache;
}

// SUPPRESSION
if (isset($_GET['supprimer'])) {
    $i = $_GET['supprimer'];
    unset($_SESSION['taches'][$i]);
    $_SESSION['taches'] = array_values($_SESSION['taches']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Tâches</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    <h2 class="text-center mb-4">Gestion des Tâches</h2>

    <!-- FORMULAIRE -->
    <div class="card mx-auto mb-4" style="max-width:600px;">
        <div class="card-header bg-primary text-white">
            Ajouter une tâche
        </div>
        <div class="card-body">
            <form method="post">
                <label class="form-label">Titre</label>
                <input type="text" name="titre" class="form-control mb-2" required>

                <label class="form-label">Description</label>
                <textarea name="description" class="form-control mb-2" rows="3"></textarea>

                <label class="form-label">Statut</label>
                <select name="statut" class="form-select mb-3">
                    <option>En cours</option>
                    <option>Terminée</option>
                </select>

                <button name="ajouter" class="btn btn-success">Ajouter la tâche</button>
            </form>
        </div>
    </div>

    <!-- LISTE DES TÂCHES -->
    <h4 class="mb-3">Liste des tâches</h4>

    <div class="row">
        <?php foreach ($_SESSION['taches'] as $i => $t) { ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5><?= $t['titre'] ?></h5>
                    <p><?= $t['description'] ?></p>

                    <?php if ($t['statut'] == "Terminée") { ?>
                        <span class="badge bg-success">Terminée</span>
                    <?php } else { ?>
                        <span class="badge bg-warning text-dark">En cours</span>
                    <?php } ?>
                </div>

                <div class="card-footer text-end">
                    <a href="#" class="btn btn-primary btn-sm">Modifier</a>
                    <a href="?supprimer=<?= $i ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>

</body>
</html>