<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="it">

<?php $inc_lang='../../it/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="IT"><img src="/img/IT.svg"  class="flagimg" alt="Italia" height="16" /> Risultati per l'Italia</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksIT">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "IT-PI-Servizio-Urbano-Pisa", "it", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "IT-RM-ATAC", "it", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
