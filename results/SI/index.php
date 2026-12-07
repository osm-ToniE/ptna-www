<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="sl">

<?php $inc_lang='../../sl/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="SI"><img src="/img/SI.svg"  class="flagimg" alt="zastava slovenije" height="32" /> Rezultati za Slovenijo</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksSI">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "SI-Ljubljana-LPP", "sl", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
