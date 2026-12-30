<?php
session_start();

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = htmlspecialchars($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "email" => $email
    ]);

  
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] === "admin") {
                header("Location: admin.php");
                exit;
            } else {
                header("Location: apprenant.php");
                exit;
            }

        } else {
            echo "Mot de passe incorrect";
        }

    } else {
        echo "Utilisateur introuvable";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest | Authentication</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="auth.php" class="text-2xl font-bold text-indigo-600">
                SkillNest
            </a>

            <a href="auth.php"
               class="text-slate-600 hover:text-indigo-600 transition">
                Retour à l'accueil
            </a>

        </div>
    </nav>

    <!-- Authentication -->
    <main class="min-h-[calc(100vh-72px)] flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <!-- Heading -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-slate-800">
                    Bienvenue sur SkillNest
                </h1>

                <p class="text-slate-500 mt-2">
                    Connectez-vous ou créez votre compte.
                </p>
            </div>

            <!-- Auth Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8">

                <!-- Radio inputs -->
                <input type="radio" name="authTab" id="login"
                       class="peer/login sr-only" checked>

                <input type="radio" name="authTab" id="register"
                       class="peer/register sr-only">

                <!-- Tabs -->
                

                <!-- Forms container -->
                <div class="has-[#login:checked]:[&_.login-form]:block
                            has-[#login:checked]:[&_.register-form]:hidden
                            has-[#register:checked]:[&_.login-form]:hidden
                            has-[#register:checked]:[&_.register-form]:block">

                    <!-- Login Form -->
                    <form action="auth.php" method="POST">

                        <h2 class="text-2xl font-bold text-slate-800 mb-2">
                            Se connecter
                        </h2>

                        <p class="text-slate-500 text-sm mb-6">
                            Accédez à votre espace personnel.
                        </p>

                        <div class="mb-5">
                            <label for="loginEmail"
                                   class="block text-sm font-medium text-slate-700 mb-2">
                                Adresse email
                            </label>

                            <input type="email" id="loginEmail" name="email"
                                   placeholder="exemple@email.com"
                                   required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="mb-6">
                            <label for="loginPassword"
                                   class="block text-sm font-medium text-slate-700 mb-2">
                                Mot de passe
                            </label>

                            <input type="password" id="loginPassword" name="password"
                                   placeholder="Votre mot de passe"
                                   required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <button type="submit"
                                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                            Se connecter
                        </button>

                    </form>

                    <!-- Register Form -->
                    <form method="POST" action="" class="register-form hidden">

                        <h2 class="text-2xl font-bold text-slate-800 mb-2">
                            Créer un compte
                        </h2>

                        <p class="text-slate-500 text-sm mb-6">
                            Rejoignez SkillNest dès maintenant.
                        </p>

                        <div class="mb-4">
                            <label for="registerName"
                                   class="block text-sm font-medium text-slate-700 mb-2">
                                Nom complet
                            </label>

                            <input type="text" id="registerName" name="nom"
                                   placeholder="Votre nom complet"
                                   required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="mb-4">
                            <label for="registerEmail"
                                   class="block text-sm font-medium text-slate-700 mb-2">
                                Adresse email
                            </label>

                            <input type="email" id="registerEmail" name="email"
                                   placeholder="exemple@email.com"
                                   required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="mb-4">
                            <label for="registerPassword"
                                   class="block text-sm font-medium text-slate-700 mb-2">
                                Mot de passe
                            </label>

                            <input type="password" id="registerPassword" name="password"
                                   placeholder="Créer un mot de passe"
                                   required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="mb-6">
                            <label for="confirmPassword"
                                   class="block text-sm font-medium text-slate-700 mb-2">
                                Confirmer le mot de passe
                            </label>

                            <input type="password" id="confirmPassword" name="confirm_password"
                                   placeholder="Confirmer votre mot de passe"
                                   required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <button type="submit"
                                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                            Créer mon compte
                        </button>

                    </form>

                </div>

            </div>

            <p class="text-center text-sm text-slate-500 mt-6">
                © 2026 SkillNest. Tous droits réservés.
            </p>

        </div>

    </main>

</body>
</html>
