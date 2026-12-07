<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="ru">

<?php $inc_lang='../../ru/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="RU"><img src="/img/RU.svg" class="flagimg" alt="Флаг России" height="32" /> Результаты для России</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksRU">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "RU-SPB-TransportSpb", "ru", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
