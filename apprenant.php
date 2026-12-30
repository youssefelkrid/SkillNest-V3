
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest | Espace Apprenant</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">

        <a href="apprenant.php" class="text-2xl font-bold text-indigo-600">
            SkillNest
        </a>

        <div class="flex items-center gap-4">
            <span class="hidden sm:block text-slate-600 font-medium">
                Espace Apprenant
            </span>

            <div class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold">
                A
            </div>

            <a href="auth.php" class="text-red-500 font-medium hover:text-red-700">
                Déconnexion
            </a>
        </div>

    </nav>

    <div class="flex">

        <!-- SIDEBAR -->
        <aside class="hidden md:block w-64 bg-slate-900 min-h-screen p-6 text-white">

            <p class="text-xs text-slate-400 mb-6">ESPACE APPRENANT</p>

            <nav class="space-y-3">

                <a href="#dashboard" class="block bg-indigo-600 px-4 py-3 rounded-lg">
                    Dashboard
                </a>

                <a href="#courses" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Mes cours
                </a>

                <a href="#progress" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Ma progression
                </a>

                <a href="#lessons" class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    Mes leçons
                </a>

            </nav>

        </aside>

        <!-- MAIN -->
        <main class="flex-1 p-6 md:p-10">

            <!-- HEADER -->
            <section id="dashboard" class="mb-8">

                <h1 class="text-3xl font-bold text-slate-800">
                    Bonjour Ahmed !
                </h1>

                <p class="text-slate-500 mt-2">
                    Continuez votre apprentissage et développez vos compétences.
                </p>

            </section>

            <!-- STATISTICS -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Mes cours</p>
                    <h2 class="text-3xl font-bold text-indigo-600 mt-3">4</h2>
                    <p class="text-sm text-slate-400 mt-2">Cours inscrits</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Leçons terminées</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-3">12</h2>
                    <p class="text-sm text-slate-400 mt-2">Leçons complétées</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-slate-500">Progression moyenne</p>
                    <h2 class="text-3xl font-bold text-orange-500 mt-3">65%</h2>
                    <p class="text-sm text-slate-400 mt-2">Votre progression</p>
                </div>

            </section>

            <!-- MY COURSES -->
            <section id="courses" class="mb-10">

                <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">
                            Mes cours
                        </h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Retrouvez les cours auxquels vous êtes inscrit.
                        </p>
                    </div>

                    <a href="index.php"
                       class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-semibold">
                        Découvrir les cours
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- COURSE 1 -->
                    <article class="bg-white rounded-xl shadow-sm overflow-hidden">

                        <div class="bg-indigo-100 p-6">
                            <span class="text-indigo-700 text-sm font-semibold">
                                Développement Web
                            </span>

                            <h3 class="text-2xl font-bold text-slate-800 mt-3">
                                HTML5
                            </h3>
                        </div>

                        <div class="p-6">

                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-slate-600">Votre progression</span>
                                <span class="font-bold text-indigo-600">75%</span>
                            </div>

                            <div class="w-full bg-slate-200 h-2 rounded-full">
                                <div class="bg-indigo-600 h-2 rounded-full w-3/4"></div>
                            </div>

                            <p class="text-sm text-slate-500 mt-4">
                                3 leçons disponibles
                            </p>

                            <a href="#lessons"
                               class="inline-block mt-5 text-indigo-600 font-semibold hover:text-indigo-800">
                                Continuer le cours →
                            </a>

                        </div>

                    </article>

                    <!-- COURSE 2 -->
                    <article class="bg-white rounded-xl shadow-sm overflow-hidden">

                        <div class="bg-yellow-100 p-6">
                            <span class="text-yellow-700 text-sm font-semibold">
                                Programmation
                            </span>

                            <h3 class="text-2xl font-bold text-slate-800 mt-3">
                                JavaScript
                            </h3>
                        </div>

                        <div class="p-6">

                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-slate-600">Votre progression</span>
                                <span class="font-bold text-indigo-600">40%</span>
                            </div>

                            <div class="w-full bg-slate-200 h-2 rounded-full">
                                <div class="bg-indigo-600 h-2 rounded-full w-2/5"></div>
                            </div>

                            <p class="text-sm text-slate-500 mt-4">
                                3 leçons disponibles
                            </p>

                            <a href="#lessons"
                               class="inline-block mt-5 text-indigo-600 font-semibold hover:text-indigo-800">
                                Continuer le cours →
                            </a>

                        </div>

                    </article>

                </div>

            </section>

            <!-- PROGRESS -->
            <section id="progress" class="bg-white rounded-xl shadow-sm p-6 mb-10">

                <h2 class="text-xl font-bold text-slate-800 mb-2">
                    Ma progression
                </h2>

                <p class="text-slate-500 mb-6">
                    Suivez votre évolution dans votre parcours d'apprentissage.
                </p>

                <div class="flex justify-between text-sm mb-2">
                    <span class="font-medium text-slate-700">Progression générale</span>
                    <span class="font-bold text-green-600">65%</span>
                </div>

                <div class="w-full bg-slate-200 h-3 rounded-full">
                    <div class="bg-green-500 h-3 rounded-full w-[65%]"></div>
                </div>

            </section>

            <!-- LESSONS -->
            <section id="lessons" class="bg-white rounded-xl shadow-sm p-6">

                <h2 class="text-xl font-bold text-slate-800 mb-2">
                    Mes leçons
                </h2>

                <p class="text-slate-500 mb-6">
                    Retrouvez les dernières leçons de vos cours.
                </p>

                <div class="space-y-4">

                    <div class="flex flex-wrap justify-between items-center gap-3 border-b border-slate-200 pb-4">

                        <div>
                            <h3 class="font-semibold text-slate-800">
                                Introduction au HTML
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Cours : HTML5
                            </p>
                        </div>

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                            Terminée
                        </span>

                    </div>

                    <div class="flex flex-wrap justify-between items-center gap-3 border-b border-slate-200 pb-4">

                        <div>
                            <h3 class="font-semibold text-slate-800">
                                Les variables en JavaScript
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Cours : JavaScript
                            </p>
                        </div>

                        <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-medium">
                            En cours
                        </span>

                    </div>

                    <div class="flex flex-wrap justify-between items-center gap-3">

                        <div>
                            <h3 class="font-semibold text-slate-800">
                                Les conditions
                            </h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Cours : PHP
                            </p>
                        </div>

                        <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-sm font-medium">
                            Non commencée
                        </span>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>
</html>
