<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="ro">

<?php $inc_lang='../../ro/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="RO"><img src="/img/RO.svg"  class="flagimg" alt="Steagul României" height="32" /> Rezultate pentru România</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksRO">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "RO-SB-Tursib", "ro", $t->trans("configuration") ); ?>


                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
