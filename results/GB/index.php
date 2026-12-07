<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="GB"><img src="/img/GB.svg"  class="flagimg" alt="Flag of the United Kingdom" height="32" /> Results for the United Kingdom</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <h2 id="rail-based-networks">Rail transport in the United Kongdom</h2>
            <table id="networksGBrail">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "GB-SCT-CB-National-Rail", "en", $t->trans("configuration") ); ?>

                </tbody>
            </table>

            <hr />


            <h2 id="other-networks">Transport Associations in the United Kongdom</h2>
            <table id="networksGB">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "GB-GLG-SPT", "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "GB-IOW-SV", "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "GB-NIR-Translink", "en", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
