<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <nav id="navigation">
            <h2 id="CH"><img src="/img/CH.svg"  class="flagimg" alt="Schweizerfahne" height="32" /> Schweiz / Suisse / Svizzera</h2>
            <ul>
                <li><a href="#CH-de">Ergebnisse für die deutsch-sprachige Schweiz</a></li>
                <li><a href="#CH-fr">Résultats pour la Suisse romande</a></li>
                <li><a href="#CH-it">Risultati per la Svizzera italiana</a></li>
             </ul>
        </nav>

        <hr />

        <main id="main" class="results">

            <h2 id="CH-de"><img src="/img/DE.svg"  class="flagimg" alt="deutsche Flagge" height="16" /> Ergebnisse für die deutsch-sprachige Schweiz</h2>

<?php $inc_lang='../../de/'; include $inc_lang.'results-head.inc' ?>

            <table id="networksCH-de">
                <thead>
<?php $inc_lang='../../de/'; include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "CH-KtGR", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-KtUR", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-OTV", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-TNW", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-TVAG", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-TVBESO", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-TVLU", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-TVOEng", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-TVSZ", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-TVZG", "de", $t->trans("configuration", [], null, "de") ); ?>

                    <?php CreateNewFullEntry( "CH-ZVV", "de", $t->trans("configuration", [], null, "de") ); ?>

                </tbody>
            </table>

            <hr />

            <h2 id="CH-fr"><img src="/img/FR.svg"  class="flagimg" alt="La France" height="16" /> Résultats pour la Suisse romande</h2>

<?php $inc_lang='../../fr/'; include $inc_lang.'results-head.inc' ?>

            <table id="networksCH-fr">
                <thead>
<?php $inc_lang='../../fr/'; include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "CH-CTGE", "fr", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "CH-CTIFR", "fr", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "CH-CTNE", "fr", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "CH-CTV", "fr", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "CH-CtVS", "fr", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "CH-Vagabond", "fr", $t->trans("configuration") ); ?>

                </tbody>
            </table>

            <hr />

            <h2 id="CH-it"><img src="/img/IT.svg"  class="flagimg" alt="Italia" height="16" /> Risultati per la Svizzera italiana</h2>

<?php $inc_lang='../../it/'; include $inc_lang.'results-head.inc' ?>

            <table id="networksCH-it">
                <thead>
<?php $inc_lang='../../it/'; include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "CH-CTM", "it", $t->trans("configuration", [], null, "it") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php $inc_lang='../../de/'; include $inc_lang.'footer.inc' ?>

        <hr />

<?php $inc_lang='../../fr/'; include $inc_lang.'footer.inc' ?>

        <hr />

<?php $inc_lang='../../it/'; include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
