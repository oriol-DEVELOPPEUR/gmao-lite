
README 

1. Présentation

Ce projet est une application web développée avec CodeIgniter 4 permettant la gestion des demandes et des interventions (création, consultation, clôture).

NB: la base de données est fournie sans données afin de permettre des tests propres.

2. Prérequis
PHP 8.x
MySQL / MariaDB
Apache
phpMyAdmin
Environnement type XAMPP / WAMP / MAMP

3. Installation
Décompresser le fichier projet-competences.zip dans le dossier du serveur web.
Importer la base de données fournie dans le dossier db/.
Configurer la connexion à la base dans le fichier .env ( app.baseURL = 'http://projet-competences.local/').

4. URL du projet
Le projet est configuré pour fonctionner avec un VirtualHost Apache.
http://projet-competences.local/
Exemple de page : http://projet-competences.local/home

 Important
Si le VirtualHost n’est pas configuré, il est nécessaire d’adapter :
le baseURL dans le fichier .env
ou app/Config/App.php

5. Fonctionnalités
Liste des demandes
Clôture d’une demande
Création d’une intervention
Liaison demande / intervention
Gestion des statuts

6. Technologies utilisées
PHP 8
CodeIgniter 4
MySQL
HTML / CSS

projet-competences.zip
│
├── app/
├── public/
├── writable/
├── db/
│   └── test_comp_db.sql
├── .env
├── README.txt
└── INSTALL.txt

