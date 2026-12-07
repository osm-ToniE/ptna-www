<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="fr">

<?php $inc_lang='../../fr/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="MR"><img src="/img/MR.svg"  class="flagimg" alt="Drapeau mauritanien" height="32" /> Résultats pour Mauritanie</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksMR">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry("MR-NKC-Nouakchott", "fr", $t->trans("configuration") ); ?>

                </tbody>
            </table>

</main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
