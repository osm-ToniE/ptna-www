<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="IN"><img src="/img/IN.svg"  class="flagimg" alt="Flag of India" height="32" /> Results for India</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksIN">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "IN-DL-Delhi", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-GJ-Ahmedabad", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-HR-Gurgaon", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-KA-Bengaluru", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-KL-Kochi", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-MH-Mumbai", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-MH-Nagpur", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-MH-Pune", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-RJ-Jaipur", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-TN-Chennai", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-TS-Hyderabad", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-UP-Kanpur", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-UP-Lucknow", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-UP-Noida", "en", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "IN-WB-Kolkata", "en", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
