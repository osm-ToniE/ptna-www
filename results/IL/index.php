<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="IL"><img src="/img/IL.svg"  class="flagimg" alt="Flag of Israel" height="32" /> Results for Israel</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <h2 id="trains">Trains in Israel</h2>
                <table id="networksTrain">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "IL-Train", "en", $t->trans("configuration") ); ?>

                </tbody>
            </table>

            <hr />

            <h2 id="subdistricts">Sub-Districts in Israel</h2>
            <table id="networksIL">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>
                    <?php CreateNewFullEntry( "IL-D-Ashkelon",    "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-D-Beersheba",   "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-HA-Haifa",      "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-HA-Hadera",     "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-JM-Jerusalem",  "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-M-HaSharon",    "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-M-Petah_Tikva", "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-M-Ramla",       "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-M-Rehovot",     "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-TA-Tel-Aviv",   "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-Z-Acre",        "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-Z-Golan",       "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-Z-Jezreel",     "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-Z-Kinneret",    "en", $t->trans("configuration") ); ?>
                    <?php CreateNewFullEntry( "IL-Z-Safed",       "en", $t->trans("configuration") ); ?>
                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
