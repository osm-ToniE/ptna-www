<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $inc_lang='../../en/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="CA"><img src="/img/CA.svg"  class="flagimg" alt="flag of Canada" height="32" /> Results for Canada</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksCA">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "CA-AB-CT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-AB-ETS", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-MB-WT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-NB-CT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-BT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-GOT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-GRT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-GT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-HSR", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-LTC", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-MiWay", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-TTC", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-ON-YRT", "en", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-QC-EXO", "fr", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-QC-RTC", "fr", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CA-QC-STLevis", "fr", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
