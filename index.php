<?php
// Point de départ du fichier PHP
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Site dédié à l'agriculture et l'élevage : guides, produits et pratiques durables.">
    <title>AgriÉlevage - Accueil</title>
    lin


    <style>
        /* Réinitialisation */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Navigation */
        header {
            background: #2C5E2E; /* Vert forêt */
            color: #fff;
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 40px; /* Taille du logo */
            margin-right: 10px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 25px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 8px 12px;
            transition: all 0.3s ease; /* Animation douce pour le hover */
        }

        nav ul li a:hover {
            background: #D4A017; /* Jaune agricole */
            border-radius: 5px;
            color: #fff;
            transform: scale(1.05); /* Légère mise à l'échelle */
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-image: url('https://images.unsplash.com/photo-1500595046743-ddf4d3d753fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 50, 0, 0.5); /* Vert sombre pour contraste */
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 20px;
            max-width: 800px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        .cta-button {
            display: inline-block;
            padding: 10px 20px;
            background: #D4A017; /* Jaune agricole */
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .cta-button:hover {
            background: #b58900; /* Jaune plus sombre au survol */
        }

        /* Responsivité */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            .hero-content p {
                font-size: 1.2rem;
            }
            nav ul {
                flex-direction: column;
                gap: 10px; /* Moins d'espace sur mobile */
            }
        }

        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            .hero-content p {
                font-size: 1rem;
            }
            .logo {
                font-size: 1.5rem;
            }
            .logo img {
                height: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- En-tête avec navigation -->
    <header>
        <nav>
            <div class="logo">
                <img src="logo-placeholder.png" alt="Logo AgriÉlevage">
                AgriÉlevage
            </div>
            <ul>
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#cultures">Cultures</a></li>
                <li><a href="#elevage">Élevage</a></li>
                <li><a href="#boutique">Boutique</a></li>
                <li><a href="#ressources">Ressources</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Section Héro -->
    <main class="hero-section" id="accueil">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1>Bienvenue sur notre site d'Agriculture et Élevage</h1>
            <p>Découvrez nos produits, nos pratiques et nos valeurs</p>
            <a href="#ressources" class="cta-button">En savoir plus</a>
        </div>
    </main>
</body>
</html>
<?php
// Ajoute ici toute logique PHP future (ex. connexion à une base de données)
?>