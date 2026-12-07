<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="sr">

<?php $inc_lang='../../sr/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="RS"><img src="/img/RS.svg"  class="flagimg" alt="застава Србије" height="32" /> Резултати за Србију</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksRS">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "RS-00-Beograd", "sr", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "RS-01-SUTRANS", "sr", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "RS-12-KGBUS", "sr", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "RS-16-GP-UZICE", "sr", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "RS-20-JGP-NIS", "sr", $t->trans("configuration") ); ?>

</tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
