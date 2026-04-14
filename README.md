# ValidEtu - Academic Performance & Community SaaS

ValidEtu est une plateforme SaaS multi-tenant Premium conçue pour les établissements académiques. Elle permet la gestion, la visualisation prédictive des résultats et la collaboration en temps réel entre étudiants.

## 🚀 Fonctionnalités Clés

### 🏫 Gestion Multi-Tenant (SuperAdmin)
- Onboarding de nouvelles institutions.
- Isolation complète des données par établissement.
- Tableau de bord de supervision globale.

### 📊 Console Administrative (Admin)
- **Importation Smart Excel** : Importation automatisée des notes, moyennes, classes et matières.
- **Customisation Dynamique** : Personnalisation instantanée du logo et de la palette de couleurs (Design No-Line).
- **Statistiques Globales** : Vue d'ensemble des performances de l'établissement.

### 🎓 Excellence Académique (Étudiant)
- **Dashboard "Scholar Pro"** : Visualisation premium des notes et moyennes.
- **IA Prédictive** : Algorithme de projection de trajectoire académique et indice de maîtrise.
- **Alertes de Risque** : Notification automatique en cas de baisse de régime ou de performance critique.

### 💬 Communauté & Chat (Temps Réel)
- **Real-Time Engine** : Propulsé par Laravel Reverb & Echo.
- **Canaux Automatiques** : Espaces de discussion dédiés par Classe et par Groupe créés lors de l'import.
- **Hub Ami** : Système de présence et messagerie directe.

## 🔐 Système d'Authentification
- **Flux OTP** : Première connexion sécurisée via code à usage unique reçu par l'établissement.
- **Activation Active** : Passage au mot de passe personnel après activation.
- **Bilingue Natif (FR/EN)** : Basculement instantané de la langue sur toute l'interface.

## 🛠 Stack Technique
- **Framework** : Laravel 12
- **Front-end** : Blade, Tailwind CSS (Custom Config)
- **Base de données** : SQLite (Flexible)
- **Temps réel** : Laravel Reverb
- **Import/Export** : Maatwebsite Excel 3.1
- **UI Design** : Modern No-Line Aesthetic

## 📦 Installation

1. **Cloner le dépôt**
   ```bash
   git clone [url-du-depot]
   cd ValidEtu
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   npm install
   ```

3. **Environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Initialisation de la base de données**
   ```bash
   touch database/database.sqlite
   php artisan migrate:fresh --seed
   ```

5. **Lancer les serveurs**
   ```bash
   # Terminal 1 : Web Server
   php artisan serve

   # Terminal 2 : Reverb Server (Real-time)
   php artisan reverb:start

   # Terminal 3 : Frontend Build
   npm run dev
   ```

## 👥 Rôles de test (Mot de passe standard : `password`)
- **SuperAdmin** : `SA-001`
- **Admin** : `ADM-001`
- **Étudiant** : `STU-001` (nécessite activation OTP en mode démo)

---
*ValidEtu - Vers l'excellence académique connectée.*
