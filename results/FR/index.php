<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="fr">

<?php $inc_lang='../../fr/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="FR"><img src="/img/FR.svg"  class="flagimg" alt="Drapeau français" height="32" /> Résultats pour la France</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <h2 id="trains">Transports ferroviaires en France</h2>
            <table id="networksFRtrain">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>
                    <?php CreateNewFullEntry( "FR-SNCF",    "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-ARA-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-BFC-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-BRE-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-CVL-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-GES-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-HDF-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-NAQ-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-NOR-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-OCC-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-PAC-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-PDL-TER", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "FR-20R-CFC", "fr", $t->trans("configuration") ); ?>
                </tbody>
            </table>

            <hr />

            <h2 id="others">Autres transports publics par région</h2>
            <table id="networksFR">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>
                    <?php CreateNewFullEntry("FR-974-Alterneo", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-974-Car_Jaune", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-974-CarSud", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-974-Citalis", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-974-Estival", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-974-KarOuest", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-ARA-Drome", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-ARA-SMTCAC", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-ARBUS", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-AXEOBUS", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-Bibus", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-BREIZHGO_CAR_22", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-BREIZHGO_CAR_29", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-BREIZHGO_CAR_35", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-BREIZHGO_CAR_56", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-BREIZHGO_CAR_NS", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-BREIZHGO_CAR_RLP", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-Coralie", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-Dinamo", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-Distribus", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-Glazgo", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-IZILO", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-KICEO", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-Lineotim", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-MAT", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-MOVA", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-OBC", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-PONDIBUS", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-QUB", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-Star", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-SURF", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-TBK", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-TILT", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-TUB", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-BRE-TUDBUS", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-CVL-FB", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-CVL-Remi", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-CVL-TAO", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-GES-Colibri", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-GES-CTS", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-GES-STAN", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-argenteuil-boucles-de-seine", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-bievre", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-bord-de-marne", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-boucles-nord-de-seine", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-brie-et-2-morin", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-centre-et-sud-yvelines", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-cergy-pontoise-confluence", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-coeur-d-essonne", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-croix-du-sud", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-essonne-sud-est", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-essonne-sud-ouest", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-evry-centre-essonne", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-express-roissy", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-fontainebleau-moret", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-grand-melun", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-grand-versailles", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-haut-val-d-oise", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-la-defense-saint-cloud", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-lignes-ile-de-france-ouest", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-mantois", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-marne-et-brie", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-marne-et-seine", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-marne-la-vallee", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-massy-juvisy", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-meaux-et-ourcq", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-ourcq", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-paris-saclay", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-pays-briard", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-pays-de-montereau", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-plaine-saint-denis", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-poissy-les-mureaux", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-pompadour", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-provinois-brie-et-seine", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-roissy-est", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-roissy-ouest", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-saint-germain-boucles-de-seine", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-saint-quentin-en-yvelines", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-seine-orly", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-senart", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-terres-d-envol", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-val-d-yerres-val-de-seine", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-val-parisis", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-vallee-de-montmorency", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-vallee-du-loing-nemours", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-vallee-sud-grand-paris", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-velizy-vallees", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-IDF-vexin", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NAQ-CarsRegionaux_17", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NAQ-RespiRe", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NAQ-TBM", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NAQ-Yelo", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Altobus", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Astuce", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Atoumod", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Cap_Cotentin", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Cosibus", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Hobus", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-LiA", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-NavetteMSM", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Neva", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Nomad_Car", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-NOR-Twisto", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-OCC-liO", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-OCC-Tisseo", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Alpes-de-Haute-Provence", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Alpes-Maritimes", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Bouches-du-Rhone", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Hautes-Alpes", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Lignes-d-Azur", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Mistral", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Orizo", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-RTM", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Var", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Vaucluse", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PAC-Zou", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PDL-Aleop_44", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PDL-Irigo", "fr", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry("FR-PDL-SETRAM", "fr", $t->trans("configuration") ); ?>
                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
