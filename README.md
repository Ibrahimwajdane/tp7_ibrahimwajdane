# TP7 - CRUD multi-entités (Centre de formation)

## Installation
1. Copier le dossier `tp7-crud` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL dans XAMPP.
3. phpMyAdmin > Importer > choisir `database/tp7_crud.sql` (ou onglet SQL, coller le contenu).
4. Ouvrir http://localhost/tp7-crud/

## Modèle de données
- formation (id_formation PK, titre, niveau, duree_heures, description)
- etudiant  (id_etudiant PK, nom, prenom, email, date_naissance, id_formation FK)
- module    (id_module PK, intitule, volume_horaire, coefficient, id_formation FK)

Relations : formation 1 --- N etudiant ; formation 1 --- N module.
Une formation ne peut pas être supprimée tant qu'elle a des étudiants ou modules (ON DELETE RESTRICT).
