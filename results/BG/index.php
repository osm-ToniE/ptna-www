<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="BG"><img src="/img/BG.svg" class="flagimg" alt="българско знаме" height="32" /> Results for България / Bulgaria</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksBG">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "BG-03-Varna", "bg", $t->trans("configuration", [], null, "bg") ); ?>
                <?php CreateNewFullEntry( "BG-22-Sofia", "bg", $t->trans("configuration", [], null, "bg") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
