<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="pl-PL">

<?php $inc_lang='../../pl_PL/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="PL"><img src="/img/PL.svg"  class="flagimg" alt="Flaga Polski" height="32" /> Wyniki dla Polski</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksPL">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "PL-02-MPK-Wroclaw", "pl_PL", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "PL-14-ZTM-Warszawa", "pl_PL", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "PL-24-Koleje-Slaskie", "pl_PL", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "PL-24-Transport-GZM", "pl_PL", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
