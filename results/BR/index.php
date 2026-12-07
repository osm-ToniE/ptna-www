<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="pt-BR">

<?php $inc_lang='../../pt_BR/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="BR"><img src="/img/BR.svg"  class="flagimg" alt="bandeira do brasil" height="32" /> Resultados sobre Brasil</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksBR">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "BR-CE-ETUFOR", "pt_BR", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "BR-CE-Metrofor", "pt_BR", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "BR-MG-BHTrans", "pt_BR", $t->trans("configuration") ); ?>
                <?php CreateNewFullEntry( "BR-RJ-SMTR", "pt_BR", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
