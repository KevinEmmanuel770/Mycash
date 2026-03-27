<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Assets/css/bootstrap/css/bootstrap.min.css">
    <title>MyCash</title>
</head>
<body>
<!-- Navigation-->
   <nav class="navbar navbar-expand-sm navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand" href="#">MyCash</a>
            <div class="d-flex justify-content-between">
                <a class="btn btn-primary m-2" href="#">Planifier mes économies</a>
                <a class="btn btn-success m-2" href="#">Ajouter une transaction</a>
            </div>
        </div>
    </nav>

<!-- en-tete du dashboard -->
<div class="container mt-1 ">
    <div class="row justify-content-center">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <div class="card p-1">
                <h2 class="text-right mb-2">Bonjour Kevin</h2>
                <p class="text-right">Ici, vous pouvez gérer vos finances, suivre vos dépenses et revenus, et planifier votre budget mensuel.</p>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>

<!-- section des revenus -->
    <div class="row mt-2">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <div class="card p-3">
                <h4 class="mb-3">BALANCE MENSUELLE </h4>
                <!-- Graphique à insérer ici -->
                <div class="bg-light p-5 text-center">[Graphique de la balance]</div>

                <div class="d-flex justify-content-end">
                    <a class="btn btn-success m-2" href="#">Objectifs</a>
                    <a class="btn btn-primary m-2" href="#">Détails</a>  
                </div>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>

<!-- section des depenses -->
    <div class="row mt-2 mb-5">

        <div class="col-md-1"></div>

        <div class="col-md-5">
            <div class="card p-3">
                <h4 class="mb-3">Suivre mes dépenses </h4>
                <!-- Graphique à insérer ici -->
                <div class="bg-light p-5 text-center">[Graphique des depenses ]</div>
                
                <div class="d-flex justify-content-end">
                    <a class="btn btn-danger m-2" href="#">Ajouter</a>
                    <a class="btn btn-primary m-2" href="#">Détails</a>  
                </div>
            </div>

        </div>

        <div class="col-md-5">
            <div class="card p-3">
                <h4 class="mb-3">Suivre mes revenus </h4>
                <!-- Graphique à insérer ici -->
                <div class="bg-light p-5 text-center">[Graphique des revenus]</div>

                <div class="d-flex justify-content-end">
                    <a class="btn btn-success m-2" href="#">Ajouter</a>
                    <a class="btn btn-primary m-2" href="#">Détails</a>  
                </div>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>
</div>
<footer class="bg-dark text-white mt-5 pt-4">
    <div class="container-fluid">
        <div class="row text-center text-md-start">
            
    </div>

    <hr class="border-light">

    <div class="text-center small">
      © 2026 FinTrack - Tous droits réservés
    </div>
    </div>
</footer>
<!-- Bootstrap JS -->
<script src="../Assets/css/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>