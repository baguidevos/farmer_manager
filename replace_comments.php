<?php
$map = [
    'cache' => 'Table de cache par défaut de Laravel (stocke le cache au niveau fichier/base selon le driver).',
    'jobs' => 'Table de gestion des files d\'attente, utilisée pour exécuter les tâches asynchrones.',
    'sessions' => 'Table pour stocker les sessions des utilisateurs actifs.',
    'plans' => 'Définit les formules d\'abonnement au SaaS (limite le nombre d\'animaux, utilisateurs, prix).',
    'exploitations' => 'Représente une ferme pu une entreprise agricole physique (tenant principal du SaaS). Les données y sont rattachées.',
    'users' => 'Comptes utilisateurs globaux permettant de s\'authentifier au système.',
    'permission_groups' => 'Groupes de rôles et permissions personnalisés par exploitation.',
    'exploitation_members' => 'Table pivot gérant les membres appartenant à une exploitation et leurs rôles (tenancy).',
    'invitations' => 'Invitations envoyées aux utilisateurs pour rejoindre une exploitation.',
    'jwt_sessions' => 'Gestion fine des sessions JWT pour API mobile ou accès déportés, y compris suivi de révocation.',
    'password_reset_tokens' => 'Jetons de sécurité pour la réinitialisation des mots de passe.',
    'especes_config' => 'Configuration personnalisée des espèces animales gérées par une exploitation (bovin, caprin, etc.) affectant les limites de poids.',
    'lots' => 'Regroupement physique ou logique des animaux pour un suivi collectif (parc, enclos, engraissement).',
    'animaux' => 'Enregistre les détails individuels de chaque animal (numéros officiels, race, état de santé actuel, etc.).',
    'naissances' => 'Événements de mise bas, reliant potentiellement les mères, pères et nouveaux nés.',
    'deces' => 'Registre des décès contenant la cause, de détail et les numéros du labo éventuel. L\'animal est retiré des actifs.',
    'pesees' => 'Historique des relevés de poids individuels pour le suivi de la croissance en GMQ.',
    'transferts_lots' => 'Mouvements des animaux entre les différents lots, trace l\'historique de leur localisation.',
    'evenements_sante' => 'Registre général d\'événements sanitaires (maladie, contrôle) rattaché à un animal.',
    'traitements' => 'Ordonnances et actions médicales (médicaments) appliquées suite à un événement de santé.',
    'suivis_traitement' => 'Suivi journalier de l\'administration des traitements médicaux (cases à cocher de suivi).',
    'vaccinations' => 'Registres spécifiques des campagnes et actes de vaccination ainsi que des dates de rappel.',
    'matieres_premieres' => 'Inventaire des ingrédients de base (céréales, minéraux) servant à l\'alimentation du cheptel.',
    'formules' => 'Recettes alimentaires élaborées à partir de matières premières avec leurs valeurs nutritionnelles.',
    'formules_ingredients' => 'Composition détaillée des formules (ratio de pourcentage par ingrédient et ordre d\'incorporation).',
    'lots_aliment' => 'Fabrication par lot de l\'aliment basé sur une formule. Gère la traçabilité des lots et la quantité produite.',
    'mouvements_stock' => 'Traçabilité des entrées/sorties (livraisons, ajustements, utilisation externe) de matières ou aliments.',
    'distributions' => 'Distribution d\'aliment physique aux lots d\'animaux (consomme du stock et nourrit l\'animal).',
    'alertes' => 'Alertes paramétrées ou automatiques du système (sanitaire, seuil alerte stock, etc.) par exploitation.',
    'farm_notifications' => 'Notifications internes routées vers les utilisateurs de l\'exploitation (via email ou système).',
    'rapports_generes' => 'Rapports PDF ou Excel générés à la demande (export tracabilité, registres, bilans santé).',
    'audit_logs' => 'Piste d\'audit documentant qui a modifié quoi (tracking d\'actions critiques, RGPD/Responsabilité).',
    'sync_journal' => 'Gestion de la synchronisation offline/online (utile pour application mobile en mode hors-ligne).'
];

$file = __DIR__ . '/database_schema.md';
$content = file_get_contents($file);

foreach ($map as $table => $comment) {
    $search = "> Please add comments here for the `{$table}` schema.";
    $replace = "> **Description :** {$comment}";
    $content = str_replace($search, $replace, $content);
}

file_put_contents($file, $content);
echo "Comments replaced successfully.\n";

