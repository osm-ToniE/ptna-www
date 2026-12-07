<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="fr">

<?php $inc_lang='../../fr/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="MA"><img src="/img/MA.svg"  class="flagimg" alt="Drapeau marocain" height="32" /> Résultats pour Maroc</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksMA">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry("MA-01-Tetouan", "fr", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
