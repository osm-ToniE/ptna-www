<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="es">

<?php $title="Resultados"; $inc_lang='../../es/'; include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="PA"><img src="/img/PA.svg"  class="flagimg" alt="bandera Panama" height="32" /> Resultados para Panama</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <table id="networksPA">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                <?php CreateNewFullEntry( "PA-2-Cocle", "es", "Configuración" ); ?>
                <?php CreateNewFullEntry( "PA-4-Chiriqui", "es", "Configuración" ); ?>
                <?php CreateNewFullEntry( "PA-8-Panama", "es", "Configuración" ); ?>
                <?php CreateNewFullEntry( "PA-9-Veraguas", "es", "Configuración" ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
