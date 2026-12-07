<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="es">

<?php $inc_lang='../../es/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="BO"><img src="/img/BO.svg"  class="flagimg" alt="bandera Bolivia" height="32" /> Resultados para Bolivia</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksBO">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "BO-C-Cochabamba", "es", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
