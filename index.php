<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portail — Cours PHP POO</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <header class="bg-indigo-700 text-white">
        <div class="max-w-5xl mx-auto px-6 py-12">
            <p class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Cours de programmation orientée objet</p>
            <h1 class="text-3xl sm:text-4xl font-bold mt-2">PHP POO → Architecture type Laravel</h1>
            <p class="mt-3 text-indigo-100">24 ateliers pratiques guidés sur le thème de la bibliothèque numérique, un projet final (application web), une API REST, puis un parcours Laravel (pédagogie active) du débutant à l’avancé. Chaque atelier = un concept, des exemples exécutables, un exercice à faire.</p>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-10">
        <h2 class="text-xl font-bold text-slate-700 mb-6">Choisissez votre atelier</h2>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php
            $ateliers = [
                ['00', 'Mise en route', 'XAMPP, structure des dossiers, rappels PHP'],
                ['01', 'Classes et objets', 'class, new, ->, $this'],
                ['02', 'Constructeurs', '__construct, promotion de propriétés'],
                ['03', 'Encapsulation', 'visibilité, getters/setters, validation'],
                ['04', 'Héritage', 'extends, protected, réutilisation'],
                ['05', 'Polymorphisme', 'redéfinition, parent::'],
                ['06', 'Classes abstraites', 'abstract, méthode abstraite'],
                ['07', 'Interfaces', 'contrat, implements'],
                ['08', 'Exceptions', 'try/catch, exceptions métier'],
                ['09', 'Namespaces', 'namespace, use'],
                ['10', 'Autoloading', 'spl_autoload_register, PSR-4'],
                ['11', 'Sessions & Auth', 'session, hachage des mots de passe'],
                ['12', 'Rôles & Middleware', 'protection des pages'],
                ['13', 'Repository + PDO', 'accès MySQL propre'],
                ['14', 'Services', 'logique métier'],
                ['15', 'Injection de dépendances', 'dépendances par constructeur'],
                ['16', 'Container IoC', 'résolution automatique'],
                ['17', 'Architecture type Laravel', 'Router, Controllers, views'],
                ['18', 'Hachage des mots de passe', 'password_hash, password_verify, coût'],
                ['19', 'Génération tokens', 'random_bytes, empreinte SHA-256, cookie, se souvenir de moi'],
                ['20', 'Upload de fichiers', '$_FILES, finfo, move_uploaded_file'],
                ['21', 'Cloudinary', 'stockage distant, signature, cURL'],
                ['22', 'Routes web et API', 'pages PHP + JSON + fetch JavaScript'],
                ['23', 'Laravel débutant à avancé', 'pédagogie active : routes, Eloquent, auth, API Sanctum, tests'],
            ];
            foreach ($ateliers as [$num, $titre, $desc]) :
                $href = file_exists("atelier-$num-" . slug($titre)) ? "atelier-$num-" . slug($titre) . "/exemples/index.php" : "#";
            ?>
            <a href="<?= $href ?>" class="group bg-white rounded-xl shadow-sm border border-slate-200 p-5 hover:shadow-md hover:border-indigo-300 transition">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 font-bold text-sm"><?= $num ?></span>
                <h3 class="mt-3 font-semibold text-slate-800 group-hover:text-indigo-700"><?= htmlspecialchars($titre) ?></h3>
                <p class="mt-1 text-sm text-slate-500"><?= htmlspecialchars($desc) ?></p>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="mt-10 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-lg font-bold text-slate-700">🏛️ Projet final — Bibliothèque numérique</h2>
            <p class="mt-2 text-slate-600">L'application complète qui regroupe toutes les notions : authentification, rôles, middleware, CRUD, emprunts, statistiques, hachage des mots de passe, « se souvenir de moi », upload d'images et Cloudinary.</p>
            <a href="bibliotheque/public/index.php" class="mt-4 inline-block bg-indigo-600 text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition">Ouvrir la bibliothèque</a>
            <a href="bibliotheque/README.md" class="mt-4 ml-2 inline-block bg-slate-100 text-slate-700 font-semibold px-5 py-2.5 rounded-lg hover:bg-slate-200 transition">Voir la documentation</a>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h2 class="text-lg font-bold text-slate-700">🌐 API REST — Bibliothèque du Savoir</h2>
            <p class="mt-2 text-slate-600">La même application, exposée en JSON pour les applications mobiles et JavaScript : authentification par token Bearer (haché en SHA-256), lecture publique des livres et catégories, CRUD et emprunts protégés par rôles.</p>
            <a href="api/public/index.php" class="mt-4 inline-block bg-slate-800 text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-slate-900 transition">Ouvrir l'API</a>
            <a href="api/README.md" class="mt-4 ml-2 inline-block bg-slate-100 text-slate-700 font-semibold px-5 py-2.5 rounded-lg hover:bg-slate-200 transition">Voir la documentation</a>
        </div>

        <p class="mt-10 text-center text-sm text-slate-400">
            Installer la base de données : dans le dossier <code class="bg-slate-200 px-1.5 py-0.5 rounded">bibliotheque/</code>, lancez <code class="bg-slate-200 px-1.5 py-0.5 rounded">php database/seed.php</code>, puis dans <code class="bg-slate-200 px-1.5 py-0.5 rounded">api/</code>, lancez <code class="bg-slate-200 px-1.5 py-0.5 rounded">php database/seed.php</code>.
        </p>
    </main>

</body>
</html>
<?php
function slug(string $titre): string
{
    $slug = strtolower(trim($titre));
    $slug = str_replace(['é', 'è', 'ê', 'à', 'â', 'î', 'ï', 'ô', 'ù', 'û', 'ç'], ['e', 'e', 'e', 'a', 'a', 'i', 'i', 'o', 'u', 'u', 'c'], $slug);
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    return trim($slug, '-');
}
