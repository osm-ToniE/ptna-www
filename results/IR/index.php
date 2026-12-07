<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="fa">

<?php $inc_lang='../../fa/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="IR"><img src="/img/IR.svg"  class="flagimg" alt="flag of Iran" height="32" /> Results for Iran</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksIR">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "IR-07-Shiraz", "fa", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "IR-23-Tehran", "fa", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
