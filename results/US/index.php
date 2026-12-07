<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="USA"><img src="/img/US.svg"  class="flagimg" alt="flag of the USA" height="32" /> Results for the USA</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksUSA">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "US-Amtrak", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-Flixbus", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-AK-Anchorage-PTD", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-CA-LACMTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-CA-OCTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-CA-SantaCruz", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-DC-WMATA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-IL-Metra", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-IL-Pace", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-IN-ECT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-BAT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-BRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-CATA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-CCRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-FRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-GATRA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-LRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-MART", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-MBTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-MeVa", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-MWRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-NRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-PVTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-SRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-VTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MA-WRTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MI-DDOT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MD-Baltimore", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-MI-SMART", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-NV-RTC", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-NY-MTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-OK-MTTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-PA-SEPTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-RI-RIPTA", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-TN-KAT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-UT-All", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-VA-BT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-WA-KCM", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "US-WI-MCTS", "en", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
