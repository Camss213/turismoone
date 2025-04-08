# 🚗 TurismoOne

TurismoOne est une application web de location de voitures de sport. Elle permet aux propriétaires de proposer leurs véhicules à la location, et aux locataires de trouver facilement la voiture idéale selon leur localisation, leur budget ou le modèle souhaité.

## 🌐 Fonctionnalités principales

- Création de compte avec rôles (locataire / propriétaire)
- Authentification et sécurité (hashage des mots de passe, vérification, etc.)
- Ajout, modification et suppression de voitures (avec upload d’image)
- Recherche avancée de véhicules (filtrage par ville, prix, année, etc.)
- Réservation de véhicules
- Espace utilisateur (profil personnalisé)
- Effets visuels modernes (Chrome effect, background dynamique)
- 🎵 Option fun : bouton musique intégré sur la page d’accueil

## ⚙️ Technologies utilisées

- **Back-end** : Symfony 6, Doctrine ORM
- **Front-end** : Twig, HTML5, CSS3, JavaScript
- **Base de données** : PostgreSQL (ou MySQL)
- **Outils** : Composer, Symfony CLI, Git, Figma (maquette)

## 📁 Structure du projet

├── src/ │ ├── Controller/ │ ├── Entity/ │ ├── Form/ │ ├── Repository/ │ └── Security/ ├── templates/ │ ├── base.html.twig │ ├── home/ │ ├── registration/ │ ├── voiture/ │ └── profil/ ├── public/ │ ├── css/ │ ├── images/ │ └── audio/

## ✅ Installation

```bash
git clone https://gitlab.com/Cams213/turismoone.git
cd turismoOne
composer install
symfony server:start

## ⚠️ À venir

Paiement en ligne
Notation et avis des locataires
Système de messagerie entre utilisateurs

##👩‍💻 Développée par Difi Camélia
