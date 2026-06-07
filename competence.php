<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compétences | Aminata Ndiaye</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="fixed w-full z-50 glass py-4">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="text-2xl font-bold text-cyan">Aminata Ndiaye</div>
            <div class="hidden md:flex space-x-8 font-medium">
                <a href="index.php" class="hover:text-cyan transition">Accueil</a>
                <a href="competence.php" class="hover:text-cyan transition">Compétence</a>
                <a href="projet.php" class="hover:text-cyan transition">Projet</a>
                <a href="contact.php" class="hover:text-cyan transition">Contact</a>
            </div>
            
        </div>
    </nav>
    <div class="header-section">
        <span class="badge">Compétences</span>
        <h1>Ce que je sais faire</h1>
        <p class="subtitle">Les technologies que j'apprends et maîtrise au fil de mes formations en Génie Logiciel et Administration Réseau.</p>
    </div>



    <section class="skills-grid">
        <!-- Langage C -->
        <div class="skill-card">
            <div class="skill-icon icon-c"><i class="fas fa-laptop-code"></i></div>
            <div class="skill-name">Langage C</div>
            <div class="skill-desc">Expérimenté —<br>Programmation système</div>
            <div class="progress-container">
                <div class="progress-bar" style="width: 75%;"></div>
            </div>
        </div>

        <!-- Python -->
        <div class="skill-card">
            <div class="skill-icon icon-python"><i class="fab fa-python"></i></div>
            <div class="skill-name">Python</div>
            <div class="skill-desc">Intermédiaire — Scripts<br>& automatisation</div>
            <div class="progress-container">
                <div class="progress-bar bar-cyan" style="width: 65%;"></div>
            </div>
        </div>

        <!-- PHP -->
        <div class="skill-card">
            <div class="skill-icon icon-php"><i class="fab fa-php"></i></div>
            <div class="skill-name">PHP</div>
            <div class="skill-desc">Débutant —<br>Développement back-end</div>
            <div class="progress-container">
                <div class="progress-bar" style="width: 40%;"></div>
            </div>
        </div>

        <!-- MySQL -->
        <div class="skill-card">
            <div class="skill-icon icon-mysql"><i class="fas fa-database"></i></div>
            <div class="skill-name">MySQL</div>
            <div class="skill-desc">Débutant — Bases de<br>données relationnelles</div>
            <div class="progress-container">
                <div class="progress-bar bar-cyan" style="width: 55%;"></div>
            </div>
        </div>

        <!-- GitHub -->
        <div class="skill-card">
            <div class="skill-icon icon-github"><i class="fab fa-github"></i></div>
            <div class="skill-name">GitHub</div>
            <div class="skill-desc">Intermédiaire —<br>Versioning & collaboration</div>
            <div class="progress-container">
                <div class="progress-bar" style="width: 70%;"></div>
            </div>
        </div>

        <!-- Arduino -->
        <div class="skill-card">
            <div class="skill-icon icon-arduino"><i class="fas fa-plug"></i></div>
            <div class="skill-name">Arduino / ESP32</div>
            <div class="skill-desc">Intermédiaire — IoT &<br>systèmes embarqués</div>
            <div class="progress-container">
                <div class="progress-bar bar-cyan" style="width: 80%;"></div>
            </div>
        </div>

        <!-- Java -->
        <div class="skill-card">
            <div class="skill-icon icon-java"><i class="fas fa-coffee"></i></div>
            <div class="skill-name">Java</div>
            <div class="skill-desc">Intermédiaire — POO &<br>héritage</div>
            <div class="progress-container">
                <div class="progress-bar" style="width: 60%;"></div>
            </div>
        </div>

        <!-- SQLite -->
        <div class="skill-card">
            <div class="skill-icon icon-sqlite"><i class="fas fa-server"></i></div>
            <div class="skill-name">SQLite</div>
            <div class="skill-desc">Intermédiaire — Bases<br>de données embarquées</div>
            <div class="progress-container">
                <div class="progress-bar bar-cyan" style="width: 65%;"></div>
            </div>
        </div>
    </section>

    <section class="navigation-footer-section">
    <div class="nav-footer-container">
        <h2 class="nav-footer-title">Navigation</h2>
        <div class="nav-footer-list">
            <a href="index.php" class="nav-footer-item">Accueil</a>
            <a href="competence.php" class="nav-footer-item">Compétence</a>
            <a href="projet.php" class="nav-footer-item">Projet</a>
            <a href="contact.php" class="nav-footer-item">Contact</a>
        </div>
    </div>
</section>


    <footer><p>&copy; 2024 Aminata Ndiaye • Étudiante GLAR</p></footer>
</body>
</html>