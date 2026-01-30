# 🎬 MY CINEMA - Système de Gestion de Salle de Cinéma

**MY CINEMA** est une application web dynamique développée en **PHP**. Elle permet aux cinéphiles de consulter les films, voir les horaires de diffusion et acheter des tickets en ligne, tout en offrant une interface d'administration complète pour la gestion du catalogue.

---

## ✨ Fonctionnalités

### 👤 Côté Client
* **Consultation :** Parcourir les films par date de diffusion (Aujourd'hui, Demain, Cette semaine).
* **Gestion de Profil :** Modification des informations personnelles.
* **Achat de Tickets :** Système d'achat intégré.
* **Ticket Numérique :** Génération automatique d'un **Code QR (PNG)** après l'achat pour l'accès à la salle.

### 🔑 Côté Administrateur
* **Gestion des Films :** Ajouter (titre, genre, synopsis, durée, poster), modifier ou supprimer des films.
* **Programmation :** Planification des séances (Date, Heure, Prix, Nombre total de tickets).
* **Tableau de Bord :** Interface efficace pour la maintenance et la gestion des données.

---

## 🛠️ Stack Technique

* **Backend :** PHP
* **Frontend :** HTML5, CSS3, JavaScript
* **Base de données :** MySQL
* **Génération QR :** Bibliothèque PHP QR Code

---

## 📊 Structure de la Base de Données

L'application repose sur une architecture relationnelle avec les tables suivantes :
* `Admin` : Gestion des accès administratifs.
* `Client` : Informations utilisateurs.
* `Film` : Catalogue des films et détails techniques.
* `Ticket` : Liaison entre le client, le film et le code unique.
* `Payment` : Suivi des transactions (Nom, Card Number, etc.).

---