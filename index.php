<?php 
require_once"config.php";
$sql = "SELECT titre, formateur,niveau, langue,prix,note, nombre_inscrits,date_publication FROM coursees ORDER BY id ASC ";
$stmt = $pdo->query($sql);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest | Accueil</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="bg-slate-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="index.php" class="text-2xl font-bold text-indigo-600">
                SkillNest
            </a>

            <div class="hidden md:flex gap-8 text-slate-600">
                <a href="index.php" class="hover:text-indigo-600">Accueil</a>
                <a href="#cours" class="hover:text-indigo-600">Cours</a>
                <a href="#about" class="hover:text-indigo-600">À propos</a>
            </div>

            <div class="flex gap-3">
                <a href="auth.php"
                   class="px-5 py-2 text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-50">
                    Connexion
                </a>

                <a href="inscription.php"
                   class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Inscription
                </a>
            </div>

        </div>
    </nav>


    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center">

        <div>
            <span class="text-indigo-600 font-semibold">
                Bienvenue sur SkillNest
            </span>

            <h1 class="text-5xl font-bold text-slate-800 mt-4 leading-tight">
                Apprenez sans limites et développez vos compétences.
            </h1>

            <p class="text-slate-500 mt-6 text-lg">
                Accédez à des formations de qualité et apprenez
                à votre rythme avec SkillNest.
            </p>

            <div class="flex gap-4 mt-8">

                <a href="inscription.php"
                   class="bg-indigo-600 text-white px-7 py-3 rounded-lg font-semibold hover:bg-indigo-700">
                    Commencer maintenant
                </a>

                <a href="#cours"
                   class="border border-slate-300 px-7 py-3 rounded-lg font-semibold hover:bg-slate-100">
                    Découvrir les cours
                </a>

            </div>
        </div>

        <div>
            <img
                src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=900"
                alt="Apprentissage en ligne"
                class="rounded-2xl shadow-xl w-full">
        </div>

    </section>


    <!-- Statistics -->
    <section class="bg-indigo-600 py-12">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-3 text-center text-white">

            <div>
                <h2 class="text-3xl font-bold">25+</h2>
                <p class="mt-2 text-indigo-100">Cours disponibles</p>
            </div>

            <div>
                <h2 class="text-3xl font-bold">500+</h2>
                <p class="mt-2 text-indigo-100">Apprenants</p>
            </div>

            <div>
                <h2 class="text-3xl font-bold">8+</h2>
                <p class="mt-2 text-indigo-100">Formateurs</p>
            </div>

        </div>
    </section>


   
<!-- Courses -->
<section id="cours" class="max-w-7xl mx-auto px-6 py-20">

    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-slate-800">
            Nos formations
        </h2>

        <p class="text-slate-500 mt-3">
            Découvrez nos formations disponibles sur SkillNest.
        </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

        <?php foreach($courses as $course): ?>

        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition">

            <div class="flex justify-between items-center mb-4">
                <div class="text-4xl">💻</div>

                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                    <?= $course["prix"] == 0 ? "Gratuit" : $course["prix"] . " DH" ?>
                </span>
            </div>

            <h3 class="text-xl font-bold text-slate-800 mb-4">
                <?= htmlspecialchars($course["titre"]) ?>
            </h3>

            <div class="space-y-3 text-sm text-slate-600">

                <p>👨‍🏫 <strong>Formateur :</strong>
                    <?= htmlspecialchars($course["formateur"]) ?>
                </p>

                <p>📊 <strong>Niveau :</strong>
                    <?= htmlspecialchars($course["niveau"]) ?>
                </p>

                <p>🌐 <strong>Langue :</strong>
                    <?= htmlspecialchars($course["langue"]) ?>
                </p>

                <p>💰 <strong>Prix :</strong>
                    <?= $course["prix"] ?> DH
                </p>

                <p>⭐ <strong>Note :</strong>
                    <?= $course["note"] ?>
                </p>

                <p>👥 <strong>Inscriptions :</strong>
                    <?= $course["nombre_inscrits"] ?>
                </p>

                <p>📅 <strong>Publication :</strong>
                    <?= $course["date_publication"] ?>
                </p>

            </div>

            <a href="inscription.php"
               class="block text-center bg-indigo-600 text-white py-3 rounded-lg mt-6 hover:bg-indigo-700 font-semibold">
                S'inscrire
            </a>

        </div>

        <?php endforeach; ?>

    </div>

</section>



    <!-- About -->
    <section id="about" class="bg-white py-16 text-center px-6">

        <h2 class="text-3xl font-bold text-slate-800">
            Pourquoi choisir SkillNest ?
        </h2>

        <p class="max-w-2xl mx-auto text-slate-500 mt-5">
            SkillNest vous accompagne dans votre parcours
            d'apprentissage avec des formations accessibles
            et adaptées à vos objectifs.
        </p>

    </section>


    <!-- Footer -->
    <footer class="bg-slate-900 text-white text-center py-6">
        © 2026 SkillNest. Tous droits réservés.
    </footer>

</body>
</html>
