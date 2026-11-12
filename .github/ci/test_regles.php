<?php
/**
 * Règles du plugin Tickets multiples vérifiées sur un vrai GLPI (base jetable de la CI, plugin installé et activé).
 *
 *  - entités : le formulaire refuse une entité hors du périmètre de l'utilisateur, avant toute création ;
 *  - demandeur : un utilisateur habilité sur l'entité, sinon l'utilisateur de repli ;
 *  - statut gardé tel quel (drapeau natif _do_not_compute_status sur le ticket et la tâche) ;
 *  - textes accentués, libellés de GLPI pour la liste des tickets créés, lien vers la documentation.
 *
 * Usage : php test_regles.php <dossier GLPI>
 */

$glpi = rtrim($argv[1], '/');
chdir($glpi);
require "$glpi/vendor/autoload.php";
$kernel = new \Glpi\Kernel\Kernel();
$kernel->boot();

/** @var DBmysql $DB */
global $DB;

$failures = 0;
$check = static function (string $label, bool $ok, string $detail = '') use (&$failures): void {
    echo ($ok ? 'OK   ' : 'FAIL ') . $label . ($ok || $detail === '' ? '' : " — $detail") . "\n";
    if (!$ok) {
        $failures++;
    }
};
$plugin = "$glpi/plugins/ticketmultiple";
defined('GLPI_ROOT') || define('GLPI_ROOT', $glpi);
require_once "$plugin/inc/config.class.php";
require_once "$plugin/inc/ticketmultiple.class.php";

// --- Entités du formulaire ------------------------------------------------------------------------------------------
$front = (string) file_get_contents("$plugin/front/ticketmultiple.php");
$posCheck = strpos($front, 'Session::haveAccessToEntity($id)');
$posCreate = strpos($front, 'PluginTicketmultipleTicketmultiple::createTickets(');
$check('entités : contrôle du périmètre présent', $posCheck !== false);
$check('entités : contrôle avant la création', $posCheck !== false && $posCreate !== false && $posCheck < $posCreate);

// --- Demandeur ------------------------------------------------------------------------------------------------------
$rootUsers = array_map(static fn($r) => (int) $r['users_id'], iterator_to_array($DB->request([
    'SELECT' => 'glpi_profiles_users.users_id', 'DISTINCT' => true, 'FROM' => 'glpi_profiles_users',
    'INNER JOIN' => ['glpi_users' => ['ON' => ['glpi_profiles_users' => 'users_id', 'glpi_users' => 'id']]],
    'WHERE' => ['glpi_profiles_users.entities_id' => 0, 'glpi_users.is_active' => 1, 'glpi_users.is_deleted' => 0],
]), false));
$requester = PluginTicketmultipleTicketmultiple::getEntityRequester(0, 999999);
$check('demandeur : un utilisateur habilité sur l\'entité', in_array($requester, $rootUsers, true), "$requester");
$check('demandeur : repli quand personne n\'est habilité', PluginTicketmultipleTicketmultiple::getEntityRequester(987654, 999999) === 999999);

// --- Statut gardé ---------------------------------------------------------------------------------------------------
$class = (string) file_get_contents("$plugin/inc/ticketmultiple.class.php");
$check('statut : drapeau natif sur le ticket et la tâche', substr_count($class, "'_do_not_compute_status' => true") === 2);

// --- Textes ---------------------------------------------------------------------------------------------------------
$texts = '';
foreach (array_merge(glob("$plugin/*.php"), glob("$plugin/inc/*.php"), glob("$plugin/front/*.php")) as $file) {
    $texts .= file_get_contents($file);
}
foreach (["'La categorie", "duree de la tache", "'Selectionnez", "ticket cree'", "'Creer", "Configuration enregistree", "__(\"Mode d'acces", "autorises'", "(recursif)"] as $typo) {
    $check("textes : plus de « " . trim($typo, "'") . " »", !str_contains($texts, $typo));
}
$check('textes : libellés de GLPI pour la liste des tickets créés', str_contains($front, "__('Entity')") && str_contains($front, "__('Title')"));
$check('setup : lien vers la documentation',
    str_contains((string) file_get_contents("$plugin/setup.php"), "'homepage'     => 'https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/ticketmultiple/src/branch/GLPI_12/docs/index.md'"));

echo $failures === 0 ? "\nToutes les règles sont respectées.\n" : "\n$failures règle(s) en échec.\n";
exit($failures === 0 ? 0 : 1);
