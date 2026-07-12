# BankPro - Application de Gestion Bancaire

## 📋 Description
BankPro est une application web PHP/MySQL permettant de gérer les clients, les comptes bancaires et les opérations de transactions dans un établissement bancaire.

## ✨ Fonctionnalités
- **Gestion des clients** - Ajouter, modifier, supprimer des clients
- **Gestion des comptes** - Créer et gérer les comptes bancaires
- **Transactions** - Enregistrer les dépôts et retraits
- **Tableau de bord** - Statistiques en temps réel (clients, comptes actifs, encours total, etc.)
- **Historique** - Suivi complet des opérations
- **Authentification** - Système de connexion sécurisé avec rôles (Admin, Agent)

## 🔧 Prérequis
- PHP 7.4+
- MySQL 5.7+
- WAMP/LAMP/MAMP ou serveur compatible
- Navigateur moderne (Chrome, Firefox, Safari, Edge)

## 📦 Installation

### 1. Cloner le repository
```bash
git clone https://github.com/votreusername/bankpro.git
cd bankpro
```

### 2. Créer la base de données
```bash
# Via MySQL CLI
mysql -u root -p < bankpro_schema.sql

# Ou importer via PhpMyAdmin
```

### 3. Configurer la connexion BD
Modifier `config.php` avec vos identifiants :
```php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'bankpro';
$DB_USER = 'root';
$DB_PASS = 'votre_mot_de_passe';
```

### 4. Accéder à l'application
Ouvrir `http://localhost/BankPro/` dans le navigateur

## 👥 Identifiants par défaut

| Rôle | Login | Mot de passe |
|------|-------|-------------|
| Admin | admin | admin123 |
| Agent | agent | admin123 |

## 📁 Structure du projet

```
BankPro/
├── config.php              # Configuration BD
├── functions.php           # Fonctions utilitaires
├── styles.css              # Feuille de styles
├── login.php              # Page de connexion
├── dashboard.php          # Tableau de bord
├── clients.php            # Gestion des clients
├── client_form.php        # Formulaire client
├── client_delete.php      # Suppression client
├── accounts.php           # Gestion des comptes
├── account_form.php       # Formulaire compte
├── account_delete.php     # Suppression compte
├── deposit.php            # Dépôts
├── withdraw.php           # Retraits
├── transactions.php       # Liste des opérations
├── history.php            # Historique pagina
├── logout.php             # Déconnexion
├── bankpro_schema.sql     # Schéma BD
└── README.md              # Ce fichier
```

## 🗄️ Structure de la base de données

### Table `utilisateur`
- id (PK)
- nom
- login (UNIQUE)
- motdepasse (hachée)
- role (admin, agent)

### Table `client`
- id (PK)
- nom
- prenom
- telephone
- email
- adresse

### Table `compte`
- id (PK)
- numero (UNIQUE)
- type
- solde
- date_creation
- id_client (FK)

### Table `transactions`
- id (PK)
- type (dépôt, retrait)
- montant
- date
- id_compte (FK)

## 🔒 Sécurité

- Mots de passe hachés avec bcrypt
- Protection contre les injections SQL (requêtes préparées)
- Validation et sanitization des données
- Sessions sécurisées

## 📝 Développement

### Ajouter un nouvel utilisateur
```bash
# Via PhpMyAdmin ou script PHP
INSERT INTO utilisateur (nom, login, motdepasse, role) 
VALUES ('Nom', 'login', '$2b$12$...', 'admin');
```

### Générer un hash bcrypt
```php
password_hash('monMotDePasse', PASSWORD_BCRYPT)
```

## 🐛 Troubleshooting

**Erreur: Table not found**
- Vérifier que la BD est importée
- Vérifier les noms de tables (respect de la casse)

**Erreur: Connection refused**
- Vérifier que MySQL est démarré
- Vérifier les identifiants dans config.php

**Erreur: Champ inconnu**
- Vérifier le schéma SQL
- Réimporter la BD

## 📄 Licence
MIT License

## 👨‍💻 Auteur
BankPro - 2026

## 📞 Support
Pour toute question ou signaler un bug, ouvrir une issue sur GitHub.
