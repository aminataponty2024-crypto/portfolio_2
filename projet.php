<?php
require __DIR__ . '/fonctions.php';

$projets = [
    [
        'titre'        => 'Poubelle Intelligente',
        'description'  => 'Système autonome d\'ouverture de couvercle par détection de mouvement (capteur ultrason) avec Arduino.',
        'technologies' => ['Arduino', 'C++', 'IoT'],
        'image'        => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&q=80&w=500',
        'categorie'    => 'Arduino/IoT',
    ],
    [
        'titre'        => 'Répertoire Téléphonique',
        'description'  => 'Gestionnaire de contacts développé en langage C permettant le stockage persistant dans des fichiers.',
        'technologies' => ['Langage C', 'Structures', 'Gestion Fichiers'],
        'image'        => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=500',
        'categorie'    => 'Langage C',
    ],
    [
        'titre'        => 'Mon E-Portfolio',
        'description'  => 'Site vitrine personnel présentant mes compétences en développement web et cybersécurité.',
        'technologies' => ['HTML5', 'CSS3', 'Responsive'],
        'image'        => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=500',
        'categorie'    => 'HTML/CSS',
    ],
];

$mot_cle   = nettoyer($_GET['q']         ?? '');
$categorie = nettoyer($_GET['categorie'] ?? '');

$resultats = array_filter($projets, function($projet) use ($mot_cle, $categorie) {
    $correspond_mot = ($mot_cle === '') ||
        stripos($projet['titre'],       $mot_cle) !== false ||
        stripos($projet['description'], $mot_cle) !== false;

    $correspond_cat = ($categorie === '' || $categorie === 'Tous') ||
        $projet['categorie'] === $categorie;

    return $correspond_mot && $correspond_cat;
});

$categories = ['Tous', 'Langage C', 'PHP', 'HTML/CSS', 'Cybersécurité', 'Arduino/IoT'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets | Aminata Ndiaye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require __DIR__ . '/composants/navigation.php'; ?>

<header class="header-section">
    <span class="badge">Mes Réalisations</span>
    <h1>Mes projets</h1>
    <p class="subtitle">Des projets réalisés à l'ESTM. Chaque projet représente une étape de mon apprentissage.</p>
</header>

<!-- Recherche et filtres -->
<section class="search-section">
    <div class="search-title">🔍 Rechercher un projet</div>
    <form method="GET" action="projet.php">
        <div class="search-container">
            <input type="text" name="q" class="search-input" placeholder="Ex : Arduino, PHP, C..." value="<?= htmlspecialchars($mot_cle) ?>">
            <button type="submit" class="btn-search">Rechercher</button>
        </div>
        <div class="filter-tags">
            <?php foreach ($categories as $cat): ?>
                <a href="projet.php?q=<?= urlencode($mot_cle) ?>&categorie=<?= urlencode($cat) ?>"
                   class="tag <?= ($categorie === $cat || ($cat === 'Tous' && $categorie === '')) ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </form>
</section>

<!-- Grille des projets -->
<section class="projects-grid">
    <?php if (empty($resultats)): ?>
        <p>Aucun projet ne correspond à ta recherche.</p>
    <?php else: ?>
        <?php foreach ($resultats as $projet): ?>
            <article class="project-card">
                <div class="project-img">
                    <img src="<?= htmlspecialchars($projet['image']) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
                </div>
                <div class="project-content">
                    <span class="project-category"><?= htmlspecialchars($projet['categorie']) ?></span>
                    <h3 class="project-title"><?= htmlspecialchars($projet['titre']) ?></h3>
                    <p class="project-desc"><?= htmlspecialchars($projet['description']) ?></p>
                    <div class="tech-stack">
                        <?php foreach ($projet['technologies'] as $tech): ?>
                            <span class="tech-badge"><?= htmlspecialchars($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/composants/pied-de-page.php'; ?>

</body>
</html>