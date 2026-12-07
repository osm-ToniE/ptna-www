<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="et">

<?php $inc_lang='../../et/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

        <h2 id="EE"><img src="/img/EE.svg"  class="flagimg" alt="Eesti lipp" height="32" /> Tulemused Eesti kohta</h2>

            <?php include $inc_lang.'results-head.inc' ?>

            <table id="networksEE">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "EE-Koik", "et", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "EE-Elron", "et", $t->trans("configuration") ); ?>

                <?php CreateNewFullEntry( "EE-Tallinna_Transport", "et", $t->trans("configuration") ); ?>

</tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
