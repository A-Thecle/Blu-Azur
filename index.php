<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blu Azur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <!--navbar -->
 <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Blu Azur</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#apropos">À propos</a></li>
                <li class="nav-item"><a class="nav-link" href="#localisation">Localisation</a></li>
                <li class="nav-item"><a class="nav-link" href="#activites">Activités</a></li>
                <li class="nav-item"><a class="nav-link" href="#reserve">Réserve</a></li>
            </ul>
            <i class="bi bi-list" style="color: white; font-size: 1.5rem; margin-left: 10px;"></i> 
        </div>
    </div>
</nav>

    <!-- Section Hero  -->
  <section id="apropos" class="hero">
    <div class="hero-content">
        <h1>Votre évasion sur la Côte d'Azur!</h1>
        <p>Blu Azur vous invite à découvrir la charmante ville de Saint-Raphaël, à quelques minutes seulement d'autres destinations prisées comme Saint-Tropez et Cannes, avec ses boutiques et restaurants. Profitez d’un séjour inoubliable et découvrez la beauté de la Côte d’Azur dans un cadre de ville animé.</p>
        <a href="#reserve" class="btn btn-reserve mt-3">Réserver dès maintenant</a>
    </div>
    
    
    <div class="hero-image">
        <img src='https://images.unsplash.com/photo-1519046904884-53103b34b206?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80' alt="Vue Côte d'Azur" class="img-fluid">
    </div>
</section>



<!-- Chambre -->
<section class="dining-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5>Le confort et la sérénité d’un appartement privé</H5>
                <p>Blu Azur vous propose des appartements élégants et spacieux, conçus pour accueillir de 2 à 6 personnes. Offrant un cadre confortable et moderne, ils sont parfaits pour une escapade détente ou un séjour prolongé.</p>
                <p><strong>Les inclusions :</strong></p>
                <ul>
                    <li>Stationnement privé</li>
                    <li>Piscine extérieure avec chaises longues</li>
                    <li>Linge de lit et serviettes</li>
                    <li>Télévision, téléphone et Wi-Fi (accès au salon)</li>
                    <li>Réfrigérateur, cuisinière, lave-vaisselle, vaisselle</li>
                    <li>Kit bébé: comprend un lit parapluie avec un vrai matelas et une chaise haute</li>
                    <li>Autres commodités en prêt à la réception: jeux de société, livres, raquettes et balles de ping-pong, sèche-cheveux, fer et planche à repasser, adaptateur pour les prises étrangères et cache-prises pour les enfants.</li>
                </ul>
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Salle à manger" class="img-fluid">
            </div>
        </div>
    </div>
</section>


   <!-- Section activities -->
<section id="activites" class="section-activities">
    <h2>Saint Raphaël, l'endroit parfait pour vivre la Côte d'Azur</h2>
    <p>À seulement 300 mètres des plages dorées, Saint-Raphaël est une destination idéale pour les amateurs de soleil et les amateurs d’évasion. Profitez d’un séjour unique et riche en expériences avec une ville qui s’anime dès que le jour se lève pour vous détendre et vous amuser.</p>
    
    <div class="row justify-content-center mt-4">
        <div class="col-md-2">
            <div class="circle"><i class="fas fa-swimmer"></i></div>
            <p>Sports, plongée, voile</p>
        </div>
        <div class="col-md-2">
            <div class="circle"><i class="fas fa-hiking"></i></div>
            <p>Randonnées et vélo dans l'Estérel</p>
        </div>
        <div class="col-md-2">
            <div class="circle"><i class="fas fa-dice"></i></div>
            <p>Casino et vie nocturne aimée</p>
        </div>
        <div class="col-md-2">
            <div class="circle"><i class="fas fa-store"></i></div>
            <p>Villages perchés  et marchés provencaux</p>
        </div>
        <div class="col-md-2">
            <div class="circle"><i class="fas fa-golf-ball"></i></div>
            <p>Un paradis pour les golfeurs</p>
        </div>
        <div class="col-md-2">
            <div class="circle"><i class="fas fa-bicycle"></i></div>
            <p>Montagne et vélo de route</p>
        </div>


    </div>
</section>


   
   <!-- Section Map  -->
<section id="localisation" class="map-section">
    <div class="map-content">
        <h2>Où se trouve Blu Azur ?</h2>
        <p>
            Blu Azur est idéalement situé entre <strong>Saint-Tropez</strong> et <strong>Cannes</strong>, 
            au cœur de l’une des plus belles stations balnéaires de France. 
            Nos appartements se trouvent dans un domaine privé sécurisé, entouré de verdure, 
            à quelques minutes à pied de la plage sablonneuse de Santa Lucia et de la marina.
        </p>
        <p>
            Proche du centre-ville de <strong>Saint-Raphaël</strong>, la résidence permet un accès facile 
            aux boutiques, restaurants et animations locales. Une station d’arrêt d’autobus est située 
            à la sortie du site, facilitant les déplacements, et une boulangerie à proximité vous offre 
            du pain frais chaque matin pour bien commencer la journée.
        </p>
        <p class="mt-3">
            Comment s'y rendre ? 
            <a href="https://www.google.com/maps/dir//Santa+Lucia,+Saint-Rapha%C3%ABl" target="_blank">(cliquez ici)</a>
        </p>
    </div>

    <div class="map-placeholder">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2889.0250663574024!2d6.763147915498212!3d43.42346227912978!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12cc29e08a6c35d5%3A0x40819a5fd970220!2sSanta%20Lucia%2C%20Saint-Rapha%C3%ABl!5e0!3m2!1sfr!2sfr!4v1695481234567!5m2!1sfr!2sfr"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>


 <!-- Section discovery-->
    <section class="discovery-section">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-md-6 p-0">
                    <div class="photo-gallery">
                        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Photo 1" class="photo-large">
                         <img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Photo 2" class="photo-small">
                        <img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Photo 3" class="photo-small">
                       <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Photo 4" class="photo-large">
                    </div>
                </div>
                <div class="col-md-6 p-0">
                    <div class="discovery-content">
                        <h2>Un point de départ idéal pour découvrir la Côte d'Azur</h2>
                        <p>Blu Azur vous propose un emplacement stratégique pour explorer les merveilles de la Côte d'Azur, des plages de Saint-Tropez aux marchés colorés de Cannes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


<!-- experiences -->
<section class="experience-section">
    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-12 p-0">
                <div class="card-container">
                    <div class="card top-card">
                        <div class="card-body">
                            <h5 class="card-title">Plages de Saint-Tropez</h5>
                            <p class="card-text">Détendez-vous sur les plages emblématiques.Détendez vous sur les plages emblématiques</p>
                              <a href="#">Voir plus</a>
                        </div>
                    </div>
                    <div class="card top-card">
                        <div class="card-body">
                            <h5 class="card-title">Marchés de Cannes</h5>
                            <p class="card-text">Découvrez les saveurs locales.Découvrez les saveurs locales.</p>
                              <a href="#">Voir plus</a>
                        </div>
                    </div>
                    <div class="card bottom-card">
                        <div class="card-body">
                            <h5 class="card-title">Randonnées dans l'Estérel</h5>
                            <p class="card-text">Explorez les sentiers magnifiques.xplorez les sentiers magnifiques.</p>
                              <a href="#">Voir plus</a>
                        </div>
                    </div>
                    <div class="card bottom-card">
                        <div class="card-body">
                            <h5 class="card-title">Casino de Saint-Raphaël</h5>
                            <p class="card-text">Une soirée de divertissement.Une soirée de divertissement.</p>
                              <a href="#">Voir plus</a>
                        </div>
                    </div>
                    <div class="card bottom-card">
                        <div class="card-body">
                            <h5 class="card-title">Golfe de Fréjus</h5>
                            <p class="card-text">Admirez les vues panoramiques.Admirez les vues panoramiques.</p>
                              <a href="#">Voir plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Section reservation -->
    <section id="reserve" class="reservation-section">
        <h2>Le confort et la sérénité d’un appartement privé</h2>
        <p>Blu Azur vous propose des appartements élégants et spacieux, conçus pour accueillir de 2 à 6 personnes. Offrant un décor contemporain et une vue imprenable sur la mer, cet appartement est parfait pour une escapade détente ou un séjour prolongé.</p>
        <p>Les inclusions :</p>
        <ul class="list-unstyled">
            <li><i class="bi bi-check-circle"></i> Stationnement privé</li>
            <li><i class="bi bi-check-circle"></i> Piscine extérieure avec longues vues</li>
            <li><i class="bi bi-check-circle"></i> Linge de lit, serviettes, cuisine équipée, salle de bain</li>
            <li><i class="bi bi-check-circle"></i> Balcon/terrasse, climatisation, Wi-Fi</li>
            <li><i class="bi bi-check-circle"></i> Autres commodités en lit ou bicyclette, lave-linge, sèche-linge et les prix les plus avantageux cache chéri pour une expérience adaptée pour</li>
        </ul>
        <a href="#" class="btn btn-reserve mt-3">Réservez maintenant votre séjour</a>
    </section>


    <!-- Section Contact -->
<section class="contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <h1 class="brand-title">Blu Azur</h1>
            </div>
            <div class="col-md-6 text-center">
                <p><b>Contactez-nous</b></p>
                <p><i class="bi bi-envelope-fill"></i> Email: info@bluazur.com</p>
                <p><i class="bi bi-telephone-fill"></i> Téléphone: +1 555 555-555</p>
                <p><i class="bi bi-facebook"></i> Facebook: <a href="https://facebook.com/bluazur" target="_blank"> @ BLU Azur</a></p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container text-center">
        <p>Tous droits réservés à Blu Azur</p>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
</body>
</html>