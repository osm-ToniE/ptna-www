<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="de">

<?php $inc_lang='../../de/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

        <h2 id="AT"><img src="/img/AT.svg"  class="flagimg" alt="Flagge Österreich" height="32" /> Auswertungen für Österreich</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <h2 id="bahnverkehr">Bahnverkehr in Österreich</h2>
            <table id="networksATBahn">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "AT-Eisenbahn", "de", $t->trans("configuration") ); ?>

                </tbody>
            </table>

            <hr />
            <h2 id="verkehrsverbuende">Verkehrsverbünde in Österreich</h2>
            <table id="networksATVerbund">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "AT-OOeVV", "de", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "AT-SVV", "de", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "AT-VKG", "de", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "AT-VOR", "de", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "AT-VVSt", "de", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "AT-VVT", "de", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "AT-VVV", "de", $t->trans("configuration") ); ?>

            </tbody>
        </table>

</main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
