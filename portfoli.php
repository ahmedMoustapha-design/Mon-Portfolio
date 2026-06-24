<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Ahmed Moustapha</title>
</head>
<style>
/* ═══════════════════════════════════════
   RESET & BASICS
═══════════════════════════════════════ */
body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    background-color: #f0f2f5;
    color: #333;
    padding-bottom: 50px; /* Espace en bas pour ne pas coller le bouton au bord de l'écran */
}

/* ═══════════════════════════════════════
   HEADER & CONFIGURATION DES IMAGES
═══════════════════════════════════════ */
header {
    background-color: #0a192f;
    color: white;
    text-align: center;
    padding: 50px 20px;
}

/* Conteneur Flexbox pour mettre les images côte à côte */
.photo-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px; /* Espace équilibré entre ta photo et le logo */
    margin-bottom: 20px;
}

/* Ta photo de profil : Parfaitement ronde */
.avatar-ahmed {
    width: 140px;
    height: 140px;
    border-radius: 50%; /* Rend l'image ronde */
    object-fit: cover;  /* Évite de déformer ton visage */
    border: 4px solid #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

/* Le logo de l'école : Redimensionné proprement */
.logo-iscae {
    height: 90px; /* Aligné sur la hauteur pour rester proportionnel */
    width: auto;
    object-fit: contain;
}

/* ═══════════════════════════════════════
   SECTIONS & CONTENU
═══════════════════════════════════════ */
section {
    max-width: 800px;
    margin: 30px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

h2 {
    color: #0a192f;
    margin-bottom: 15px;
    border-bottom: 2px solid #0a192f;
    display: inline-block;
    padding-bottom: 5px;
}

/* Compétences */
.skills {
    display: flex;
    flex-wrap: wrap;
    list-style: none;
    padding: 0;
}

.skills li {
    background-color: #0a192f;
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    margin: 5px;
    font-size: 14px;
}

/* Projets */
.projet {
    border-left: 5px solid #0a192f;
    padding: 15px;
    margin-top: 15px;
    background-color: #f9f9f9;
    border-radius: 10px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.projet:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

/* Liens généraux */
a {
    color: #0a192f;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

/* ═══════════════════════════════════════
   BOUTON RETOUR ACCUEIL (Nouveau style)
═══════════════════════════════════════ */
.container-retour {
    text-align: center;
    margin-top: 40px;
}

.btn-retour {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background-color: #0a192f; /* Même couleur bleu nuit */
    color: white !important; /* Force le texte en blanc */
    padding: 12px 28px;
    border-radius: 50px; /* Bouton arrondi style pilule */
    font-size: 15px;
    font-weight: 600;
    text-decoration: none !important;
    box-shadow: 0 4px 12px rgba(10, 25, 47, 0.2);
    transition: all 0.3s ease;
}

.btn-retour:hover {
    background-color: #2563eb; /* Change en bleu vif au survol */
    transform: translateY(-3px); /* Petit effet de surrélevage */
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.3);
}
</style>
<body>

    <header>
        <div class="photo-container">
            <img src="ahmed.png" alt="Photo Ahmed" class="avatar-ahmed">
        </div>
        <h1>Ahmed Moustapha</h1>
        <p>Étudiant en Réseaux Informatiques</p>
    </header>

    <section>
        <h2>À propos de moi</h2>
        <p>
            Je suis étudiant en DUT Réseaux Informatiques et Télécommunications.
            Passionné par les réseaux et le développement web.
        </p>
        <ul class="skills">
            <li>HTML</li>
            <li>CSS</li>
            <li>PHP</li>
            <li>Langage C</li>
            <li>Cisco Packet Tracer</li>
            <li>Maintenance PC</li>
            <li>Câblage réseau</li>
        </ul>
    </section>

    <section>
        <h2>Mes Projets</h2>
        <div class="projet">
            <p style="margin-bottom: 15px; color: #555; font-style: italic;">
                Stage de 3 mois au service informatique du Croissant Rouge de Djibouti.
                Participation à la maintenance des ordinateurs, à la configuration
                du réseau et à l’assistance technique.
            </p>
            <h3>Configuration Réseau</h3>
            <p>Création d'un réseau avec plusieurs switchs et routeurs sur Cisco Packet Tracer.</p>
        </div>
        <div class="projet">
            <h3>Installation VirtualBox</h3>
            <p>Installation et configuration de machines virtuelles pour les tests réseau.</p>
        </div>
    </section>

    <section>
        <h2>Contact</h2>
        <p>Email : <a href="mailto:ahmed@email.com">ahmed@email.com</a></p>
        <p>Téléphone : 77196702</p>
    </section>

    <div class="container-retour">
        <a href="index.php" class="btn-retour">
            ⬅️ Retour à la page d'accueil
        </a>
    </div>

</body>
</html>