<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="id">

<?php $inc_lang='../../id/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="ID"><img src="/img/ID.svg"  class="flagimg" alt="Flag of Indonesia" height="32" /> Hasil untuk Indonesia</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <h2 id="other-networks">Jaringan transportasi di Indonesia</h2>
            <table id="networksID">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "ID-JK-Transjakarta", "id", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
