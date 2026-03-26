<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Assets/css/bootstrap/css/bootstrap.min.css">
    <title>MyCash</title>
</head>
<body>
   <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
        <div class="container-fluid">
            <!-- Logo -->
             <a class="navbar-brand" href="#">MyCash</a>
             <div class="d-flex justify-content-between">
                <a href="" class="btn btn-primary ms-auto">Se connecter</a>
             </div>
            
        </div>
    </nav>


    <!-- Page d'accueil du logi -->
    <div class="container mt-5 pt-2">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 shadow">
                    <h2 class="text-center mb-4">Bienvenue sur FinTrack</h2>
                    <form>
                        <div class="mb-2">
                            <label for="Nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="Nom" placeholder="Entrez votre nom">
                        </div>
                        <div class="mb-2">
                            <label for="Prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="Prenom" placeholder="Entrez votre prénom">
                        </div>
                        <div class="mb-2">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Entrez votre email">
                        </div>
                        <div class="mb-2">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" placeholder="Entrez votre mot de passe">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-5 mt-2">Se connecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
 <!-- Footer -->
<footer class="bg-dark text-white mt-5 pt-4">
    <div class="container-fluid">
        <div class="row text-center text-md-start">
            <!-- Logo / Description -->
            <div class="col-md-4 mb-3"></div>
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">FinTrack</h5>
                <p class="small">
                Gérez vos finances facilement : revenus, dépenses et budget mensuel.
                </p>
            </div>
            <!-- Contact -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Contact</h5>
                <p class="small mb-1">Email : support@fintrack.com</p>
                <p class="small">Tel : +230 5485-5938</p>
            </div>
        <div class="col-md-4 mb-3"></div>
    </div>

    <hr class="border-light">

    <!-- Bas -->
    <div class="text-center small">
      © 2026 FinTrack - Tous droits réservés
    </div>
    </div>
</footer>
<!-- Bootstrap JS -->
<script src="../Assets/css/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>