<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aminata Ndiaye | Portfolio GLAR</title>
    <!-- Tailwind CSS (Version CSS uniquement) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    
    
        
</head>
<body>


    <!-- Navigation -->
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

            <div class="md:hidden text-cyan">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>

    <!-- Accueil -->
    <section id="accueil" class="hero-section">
        <div class="max-w-4xl px-4">
            <h1 class="hero-title">
                BIENVENUE SUR<br>MON PORTFOLIO
            </h1>
            
            <p class="text-lg md:text-2xl text-white font-light mb-6">
                Étudiante passionnée par le <span class="text-cyan font-semibold">développement web</span> et la <span class="text-cyan font-semibold">cybersécurité</span>.
            </p>
            
            <p class="text-gray-400 text-sm md:text-lg max-w-2xl mx-auto mb-4 leading-relaxed">
                Découvrez ici mon univers, mes projets académiques et les compétences techniques que je développe au quotidien.
            </p>

            <a href="#realisations" class="btn-action">
                Voir mes réalisations
            </a>
        </div>
    </section>

    <!-- Présentation -->
    <section id="presentation" class="py-24 bg-[#0a0a0a]">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="w-full md:w-1/3 flex justify-center">
                    <div class="relative w-64 h-64 rounded-full overflow-hidden border-2 border-cyan/30 bg-gray-900 flex items-center justify-center">
                        <img src="image/WhatsApp Image 2026-04-02 at 20.54.46.jpeg" alt="Aminata Ndiaye" class="w-full h-full object-cover">
                        <i class="fas fa-user-astronaut text-7xl text-gray-800"></i>
                    </div>
                </div>
                <div class="w-full md:w-2/3 text-center md:text-left">
                    <h2 class="text-3xl font-extrabold mb-6">Qui suis-je ?</h2>
                    
                    <p class="text-gray-300 text-lg leading-relaxed mb-8">
                        Actuellement étudiante en <strong>Génie Logiciel et Administration Réseau (GLAR)</strong>, je me spécialise dans la création de solutions numériques sécurisées et performantes.
                    </p>
                    <div class="flex flex-wrap justify-center md:justify-start gap-3">
                        <span class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-cyan uppercase tracking-wider">Curieuse</span>
                        <span class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-cyan uppercase tracking-wider">Rigoureuse</span>
                        <span class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-cyan uppercase tracking-wider">Analytique</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Parcours -->
    <section id="parcours" class="py-24 bg-black">
        <div class="container mx-auto px-6 max-w-4xl">
            <h2 class="text-3xl font-extrabold mb-16 text-center">Mon Parcours</h2>
            
            <div class="timeline-item">
                <span class="text-cyan font-bold text-xs">2024 - PRÉSENT</span>
                <h3 class="text-xl font-bold mt-1">Génie Logiciel & Administration Réseau</h3>
                <p class="text-gray-500 text-sm">Formation d'Ingénierie</p>
            </div>

            <div class="timeline-item">
                <span class="text-gray-400 font-bold text-xs uppercase">2022 - 2023</span>
                <h3 class="text-xl font-bold mt-1">Informatique & Réseaux</h3>
                <p class="text-gray-500 text-sm">Cycle Préparatoire</p>
            </div>

            <div class="timeline-item">
                <span class="text-gray-500 font-bold text-sm">PRÉCÉDEMMENT</span>
                <h3 class="text-xl font-bold mt-1">Baccalauréat Littéraire</h3>
                <p class="text-gray-300 mt-4 leading-relaxed">
                    Obtention du baccalauréat avec une base solide en mathématiques et sciences physiques, ouvrant la voie vers les métiers technologiques.
                </p>
            </div>
        </div>
    </section>

    <!-- Réalisations -->
    <section id="realisations" class="py-24 bg-[#0a0a0a]">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-extrabold mb-16 text-center">Mes Réalisations</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Projet 1 -->
                <div class="card-glass">
                    <div class="project-img" style="background-image: url('https://images.unsplash.com/photo-1557821552-17105176677c?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Plateforme E-commerce</h3>
                        <p class="text-gray-400 text-sm mb-4">Conception d'une boutique en ligne complète avec gestion des stocks et paiements sécurisés.</p>
                        <div class="flex gap-2">
                            <span class="text-[10px] bg-cyan/10 text-cyan px-2 py-1 rounded border border-cyan/20">PHP</span>
                            <span class="text-[10px] bg-cyan/10 text-cyan px-2 py-1 rounded border border-cyan/20">MySQL</span>
                        </div>
                    </div>
                </div>

                <!-- Projet 2 -->
                <div class="card-glass">
                    <div class="project-img" style="background-image: url('https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Monitor Réseau</h3>
                        <p class="text-gray-400 text-sm mb-4">Outil d'analyse et de surveillance du trafic réseau pour détecter les anomalies de sécurité.</p>
                        <div class="flex gap-2">
                            <span class="text-[10px] bg-cyan/10 text-cyan px-2 py-1 rounded border border-cyan/20">Python</span>
                            <span class="text-[10px] bg-cyan/10 text-cyan px-2 py-1 rounded border border-cyan/20">Linux</span>
                        </div>
                    </div>
                </div>

                <!-- Projet 3 -->
                <div class="card-glass">
                    <div class="project-img" style="background-image: url('https://images.unsplash.com/photo-1551288049-bbbda536339a?auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">App de Gestion RH</h3>
                        <p class="text-gray-400 text-sm mb-4">Application web de centralisation des données employés et gestion des congés.</p>
                        <div class="flex gap-2">
                            <span class="text-[10px] bg-cyan/10 text-cyan px-2 py-1 rounded border border-cyan/20">HTML/CSS</span>
                            <span class="text-[10px] bg-cyan/10 text-cyan px-2 py-1 rounded border border-cyan/20">JavaScript</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Compétences -->
    <section id="competences" class="py-24 bg-black">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="card-glass p-8">
                    <i class="fas fa-laptop-code text-2xl text-cyan mb-4"></i>
                    <h4 class="font-bold mb-2">Web Dev</h4>
                    <p class="text-gray-500 text-sm">HTML, CSS, PHP, JS.</p>
                </div>
                <div class="card-glass p-8">
                    <i class="fas fa-server text-2xl text-cyan mb-4"></i>
                    <h4 class="font-bold mb-2">Réseaux</h4>
                    <p class="text-gray-500 text-sm">Linux, VLAN, Routage.</p>
                </div>
                <div class="card-glass p-8">
                    <i class="fas fa-user-shield text-2xl text-cyan mb-4"></i>
                    <h4 class="font-bold mb-2">Sécurité</h4>
                    <p class="text-gray-500 text-sm">Protocoles, Firewall.</p>
                </div>
                <div class="card-glass p-8">
                    <i class="fas fa-microchip text-2xl text-cyan mb-4"></i>
                    <h4 class="font-bold mb-2">Systèmes</h4>
                    <p class="text-gray-500 text-sm">Embarqué, Automation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CV (Boutons harmonisés) -->
<section id="cv" class="py-24 bg-[#0a0a0a]">
    <div class="container mx-auto px-6 text-center">
        <div class="max-w-3xl mx-auto card-glass p-10">
            <h2 class="text-3xl font-black mb-6">Mon CV</h2>
            <p class="text-gray-400 mb-10">Consultez mon parcours détaillé en téléchargeant mon Curriculum Vitae.</p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                
                <!-- 1. MODIFICATION ICI : Le lien vers votre fichier PDF -->
                <a href="Dossier/CV Aminata Ndiaye.pdf" download class="btn-cv-size bg-cyan text-black hover:opacity-90">
                    Télécharger PDF
                </a>
                
                <!-- 2. MODIFICATION ICI : Le lien pour ouvrir le PDF dans le navigateur -->
                <a href="Dossier/CV Aminata Ndiaye.pdf" target="_blank" class="btn-cv-size border border-cyan text-cyan hover:bg-cyan/10">
                    Voir en ligne
                </a>

            </div>
        </div>
    </div>
</section>
    
       <section class="navigation-footer-section">
    <div class="nav-footer-container">
        <h2 class="nav-footer-title">Navigation</h2>
        <div class="nav-footer-list">
            <a href="index.php" class="nav-footer-item">Accueil</a>
            <a href="competence.php" class="nav-footer-item">competence</a>
            <a href="projet.php" class="nav-footer-item">Projet</a>
            <a href="contact.php" class="nav-footer-item">Contact</a>
        </div>
    </div>
</section>


    <!-- Footer -->
    <footer class="py-16 text-center bg-black">
        <div class="container mx-auto px-6">
            <div class="text-2xl font-black text-cyan mb-6">Aminata Ndiaye</div>
            <div class="flex justify-center space-x-8 mb-10">
                <a href="#" class="text-gray-600 hover:text-cyan"><i class="fab fa-linkedin-in text-xl"></i></a>
                <a href="#" class="text-gray-600 hover:text-cyan"><i class="fab fa-github text-xl"></i></a>
                <a href="mailto:contact@aminata.com" class="text-gray-600 hover:text-cyan"><i class="far fa-envelope text-xl"></i></a>
            </div>
            <p class="text-gray-700 text-[10px] uppercase tracking-[0.4em] font-bold">&copy; 2024 Aminata Ndiaye</p>
        </div>
    </footer>

</body>
</html>