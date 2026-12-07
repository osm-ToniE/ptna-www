<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="AU"><img src="/img/AU.svg"  class="flagimg" alt="Flag of Australia" height="32" /> Results for Australia</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksAU">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "AU-NSW-All", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "AU-QLD-All", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "AU-SA-Adelaide-Metro", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "AU-TAS-All", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "AU-VIC-All", "en", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
