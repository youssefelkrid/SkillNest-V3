<?php
require_once("config.php");

if (isset($_POST["submit"])) {
    $nom = htmlspecialchars($_POST["nom"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    if ($password !== $confirm_password) {

        $message = "Les mots de passe ne correspondent pas.";

    } else {
        $sql = "SELECT id FROM users WHERE email = :email";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            "email" => $email
        ]);

        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

    }
    if ($existingUser) {

        $message = "Cet email est déjà utilisé.";

    } else {
       $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
       $sql = "INSERT INTO users (nom, email, password)
        VALUES (:nom, :email, :password)";
        $preparer = $pdo->prepare($sql);
        $preparer->execute  ([ 
            "nom" => $nom,
            "email"=> $email,
            "password"=> $hashedPassword, 
        ]);
        $message = "inscription rèussie";


    }

}
?>





<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillNest | Inscription</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="bg-slate-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="index.php" class="text-2xl font-bold text-indigo-600">
                SkillNest
            </a>

            <a href="auth.php" class="text-slate-600 hover:text-indigo-600 transition">
                Se connecter
            </a>

        </div>
    </nav>

    <!-- Inscription -->
    <main class="min-h-[calc(100vh-72px)] flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <!-- Heading -->
            <div class="text-center mb-8">

                <h1 class="text-3xl font-bold text-slate-800">
                    Créer un compte
                </h1>

                <p class="text-slate-500 mt-2">
                    Rejoignez SkillNest et commencez votre apprentissage.
                </p>

            </div>

            <!-- Register Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8">

                <form action="#" method="POST">

                    <!-- Nom -->
                    <div class="mb-5">

                        <label for="nom" class="block text-sm font-medium text-slate-700 mb-2">
                            Nom complet
                        </label>

                        <input type="text" id="nom" name="nom" placeholder="Votre nom complet" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">

                    </div>

                    <!-- Email -->
                    <div class="mb-5">

                        <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                            Adresse email
                        </label>

                        <input type="email" id="email" name="email" placeholder="exemple@email.com" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">

                    </div>

                    <!-- Password -->
                    <div class="mb-5">

                        <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                            Mot de passe
                        </label>

                        <input type="password" id="password" name="password" placeholder="Créer un mot de passe"
                            required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">

                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-6">

                        <label for="confirm_password" class="block text-sm font-medium text-slate-700 mb-2">
                            Confirmer le mot de passe
                        </label>

                        <input type="password" id="confirm_password" name="confirm_password"
                            placeholder="Confirmer votre mot de passe" required
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">

                    </div>

                    <!-- Button -->
                    <button type="submit" name="submit"
                        class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                        Créer mon compte
                    </button>

                </form>

                <!-- Login Link -->
                <p class="text-center text-sm text-slate-500 mt-6">

                    Vous avez déjà un compte ?

                    <a href="auth.php" class="text-indigo-600 font-semibold hover:underline">
                        Se connecter
                    </a>

                </p>

            </div>

            <p class="text-center text-sm text-slate-500 mt-6">
                © 2026 SkillNest. Tous droits réservés.
            </p>

        </div>

    </main>

</body>

</html>
```