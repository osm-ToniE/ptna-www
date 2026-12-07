<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="FI"><img src="/img/FI.svg" class="flagimg" alt="flag of Finland" height="32" /> Tulokset Suomi / Finland</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksFI">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "FI-11-Nysse", "en", $t->trans("configuration", [], null, "fi") ); ?>
                    <?php CreateNewFullEntry( "FI-18-HSL", "en", $t->trans("configuration", [], null, "fi") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
