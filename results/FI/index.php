<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="en">

<?php $title="Results"; $inc_lang='../../en/'; include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="FI"><img src="/img/FI.svg" class="flagimg" alt="flag of Finland" height="32" /> Tulokset Suomi / Finland</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksFI">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "FI-11-Nysse", "en", "Konfiguraatio" ); ?>
                    <?php CreateNewFullEntry( "FI-18-HSL", "en", "Konfiguraatio" ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
