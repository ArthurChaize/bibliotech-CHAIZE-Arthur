# 🎓 Fiche de réalisation — BiblioTech

> Cette fiche prépare la ligne « BiblioTech » de votre **tableau de synthèse** (épreuve E5,
> rubrique *Réalisation en cours de formation*) et les pages correspondantes de votre portfolio.
> Ne cochez une compétence que si vous pouvez **montrer** ce que vous avez fait.

| | |
|---|---|
| **Intitulé** | BiblioTech — évolution d'une application web de médiathèque (Laravel) |
| **Contexte** | Situation professionnelle en formation, BTS SIO 2ᵉ année, option SLAM |
| **Période** | du __/__/__ au __/__/__ |
| **Dépôt** | https://github.com/ArthurChaize/bibliotech-CHAIZE-Arthur |
| **Application en ligne** | À renseigner après déploiement |
| **Technologies** | PHP 8.4, Laravel 13, MySQL 8.4, Blade/Bootstrap, Sanctum, PHPUnit, GitHub Actions, Codespaces |

## Ce que j'ai réalisé

- J'ai développé BiblioTech, une application Laravel de médiathèque permettant de consulter et gérer un catalogue de livres, d'auteurs et de catégories.
- J'ai construit les pages du catalogue et les fonctions de gestion, avec validation des formulaires, authentification et rôles adhérent/bibliothécaire.
- J'ai ajouté les emprunts, les règles de disponibilité et de quota, ainsi que l'enregistrement des retours et le suivi des retards.
- J'ai exposé le catalogue par une API REST paginée et protégé la création de livres par des jetons Sanctum et un contrôle de rôle.
- Pendant l'audit, j'ai trouvé qu'un résumé de livre était rendu comme du HTML brut ; je l'ai corrigé avec l'échappement Blade et un test anti-XSS.
- J'ai vérifié les fonctionnalités avec PHPUnit et appliqué le style du projet avec Pint ; l'intégration continue exécute ces contrôles.

## Compétences du tableau de synthèse

| Compétence | Ce que je peux montrer | Séances | ☑ |
|---|---|---|---|
| **Gérer le patrimoine informatique** — *mettre en place et vérifier les niveaux d'habilitation associés à un service* | rôles adhérent / bibliothécaire / admin, middleware, 403 | 5, 7 | ☑ |
| **Gérer le patrimoine informatique** — *gérer des sauvegardes* | migrations réversibles, reprise des données auteurs, export de la base | 2 | ☐ |
| **Répondre aux incidents et aux demandes d'assistance et d'évolution** — *traiter des demandes concernant les applications* | chaque séance part d'une demande de la médiathèque ; la faille XSS corrigée | 1 à 8 | ☑ |
| **Développer la présence en ligne de l'organisation** — *participer à l'évolution d'un site Web exploitant les données de l'organisation* | catalogue, catégories, auteurs, API pour l'application mobile | 1, 2, 7 | ☑ |
| **Travailler en mode projet** — *planifier les activités ; évaluer les indicateurs de suivi* | `PROGRESSION.md`, journal de séance, historique Git, tests verts par séance | 1 à 8 | ☐ |
| **Mettre à disposition des utilisateurs un service informatique** — *réaliser les tests d'intégration et d'acceptation ; déployer un service* | tests automatisés, CI, recette, mise en ligne | 8 | ☐ |
| **Organiser son développement professionnel** — *mettre en œuvre des outils et stratégies de veille* | documentation Laravel 13, OWASP, `composer audit` | 8 | ☐ |

## Preuves à joindre au portfolio

- [ ] Capture : la liste de gestion et le formulaire avec erreurs de validation
- [ ] Capture : l'onglet **Actions** avec les séances au vert
- [ ] Extrait de code commenté : la migration de reprise des auteurs **ou** le service d'emprunt
- [ ] Capture : la faille XSS avant / après, et le test qui la verrouille
- [ ] Une requête et sa réponse JSON de l'API (avec le code HTTP)
