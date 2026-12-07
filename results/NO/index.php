<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="no">

<?php $inc_lang='../../no/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="NO"><img src="/img/NO.svg"  class="flagimg" alt="norks flagg" height="32" /> Resultater for Norge</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksNO">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "NO-03-Ruter", "no", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
