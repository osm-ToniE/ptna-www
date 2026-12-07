<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="LU"><img src="/img/LU.svg"  class="flagimg" alt="Flagge Lëtzebuerg" height="32" /> Results for Lëtzebuerg / Luxemburg / Luxembourg</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksLU">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "LU-AVL", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "LU-CFL", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "LU-Luxtram", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "LU-RGTR", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "LU-TICE", "en", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
