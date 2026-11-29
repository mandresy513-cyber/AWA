Installation avec XAMPP :
1. Copier le dossier aua-awa-app dans C:\xampp\htdocs\
2. Démarrer Apache ET MySQL dans le panneau XAMPP
3. Ouvrir http://localhost/aua-awa-app/  (la base MySQL 'aua_awa' et les tables sont créées automatiquement, visibles dans phpMyAdmin)
Identifiants MySQL : modifier config.php si besoin (par défaut root, sans mot de passe).

4 comptes créés au 1er lancement (changez les mots de passe) :
- Admin AUA : admin@aua.mg  — mot de passe Admin@2026
- Admin AWA : admin@awa.mg  — mot de passe Admin@2026
- Agent AUA : agent@aua.mg  — mot de passe Agent@2026 (matricule AUA-AG-0001)
- Agent AWA : agent@awa.mg  — mot de passe Agent@2026 (matricule AWA-AG-0001)

Fonctionnement des agents :
- L'inscription publique permet de créer un compte « Agent » : le compte est créé avec le statut
  « en attente » et un numéro matricule automatique (ex. AUA-AG-0002) affiché sur le compte.
- L'agent ne peut rien faire tant qu'un administrateur de son espace (AUA ou AWA) n'a pas
  accepté son compte depuis la section « Agents en attente d'acceptation ».
- L'admin peut aussi créer directement un agent (actif ou en attente) et voit la liste des
  agents avec leur matricule et leur statut.
- Un agent actif peut créer de nouveaux comptes (nouveaux dossiers + comptes étudiants/candidats).

Contrat de prestation : modifier contrat.txt.
