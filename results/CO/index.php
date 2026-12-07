<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="es">

<?php $inc_lang='../../es/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="CO"><img src="/img/CO.svg"  class="flagimg" alt="bandera Colombia" height="32" /> Resultados para Colombia</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksCO">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "CO-BOY-Duitama", "es", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "CO-DC-Bogota", "es", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
