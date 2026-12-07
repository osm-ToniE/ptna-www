<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="es">

<?php $inc_lang='../../es/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php $inc_lang='../../es/'; include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="ES"><img src="/img/ES.svg"  class="flagimg" alt="bandera España" height="32" /> Resultados para España</h2>

<?php $inc_lang='../../es/'; include $inc_lang.'results-head.inc' ?>

            <table id="networksES">
                <thead>
<?php $inc_lang='../../es/'; include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "ES-AR-Z-AUZ", "es", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "ES-AR-Z-Cercanias", "es", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "ES-AR-Z-CTAZ", "es", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "ES-AR-Z-Tranvia", "es", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "ES-CL-VA-AUVASA", "es", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "ES-CN-TILP", "es", $t->trans("configuration") ); ?>

                </tbody>
            </table>

            <hr />

<?php $inc_lang='../../ca/'; include $inc_lang.'results-head.inc' ?>

            <table id="networksES-ca">
                <thead>
<?php $inc_lang='../../ca/'; include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>
                    <!-- see also: https://community.openstreetmap.org/t/ptna-i-arees-de-transport-network-guid/107647 -->

                    <?php CreateNewFullEntry( "ES-CT-AB", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Airport Barcelona -->

                    <?php CreateNewFullEntry( "ES-CT-AG", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Airport Girona -->

                    <?php CreateNewFullEntry( "ES-CT-AR", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Airport Reus -->

                    <?php CreateNewFullEntry( "ES-CT-ATMB", "ca", $t->trans("configuration", [], null, "ca") ); ?> <!-- Barcelona -->

                    <?php CreateNewFullEntry( "ES-CT-ATMG", "ca", $t->trans("configuration", [], null, "ca") ); ?> <!-- Girona -->

                    <?php CreateNewFullEntry( "ES-CT-ATML", "ca", $t->trans("configuration", [], null, "ca") ); ?> <!-- Lleida -->

                    <?php CreateNewFullEntry( "ES-CT-ATMT", "ca", $t->trans("configuration", [], null, "ca") ); ?> <!-- Camp de Tarragona -->

                    <?php CreateNewFullEntry( "ES-CT-TB", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Tourism Barcelona -->

                    <?php CreateNewFullEntry( "ES-CT-TG", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Tourism Girona -->

                    <?php CreateNewFullEntry( "ES-CT-TT", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Tourism Tarragona -->

                    <?php CreateNewFullEntry( "ES-CT-VE", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Terres de l’Ebre -->

                    <?php CreateNewFullEntry( "ES-CT-VG", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Girona -->

                    <?php CreateNewFullEntry( "ES-CT-VP", "ca", $t->trans("configuration_in_progress", [], null, "ca") ); ?> <!-- Alt Pirineu i Aran -->

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

        <?php $inc_lang='../../es/'; include $inc_lang.'footer.inc' ?>

        <hr />

        <?php $inc_lang='../../ca/'; include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
