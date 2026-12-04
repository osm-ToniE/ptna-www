<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<?php   include( '../../script/globals.php'     );
        include( '../../script/parse-query.php' );
        include( '../../script/gtfs.php'        );
?>
<html lang="<?php echo $html_lang ?>">

<?php $title="GTFS Analysis"; $lang_dir="../../$ptna_lang/"; include $lang_dir.'html-head.inc'; ?>

    <body>
      <div id="wrapper">
<?php include $lang_dir.'header.inc' ?>
<?php $duration = 0; ?>
        <main id="main" class="results">

            <h2 id="CA"><a href="index.php"><img src="/img/CA.svg"  class="flagimg" alt="Flag of Canada" height="32" /></a> GTFS Analysis for Canada</h2>
            <div class="indent">
<?php include $lang_dir.'gtfs-head.inc' ?>
                <table id="gtfsCA">
                    <thead>
<?php include $lang_dir.'gtfs-trth.inc' ?>
                    </thead>
                    <tbody>
<?php
    $duration += CreateGtfsEntry( "CA-AB-CT" );
    $duration += CreateGtfsEntry( "CA-AB-ETS" );
    $duration += CreateGtfsEntry( "CA-MB-WT" );
    $duration += CreateGtfsEntry( "CA-NB-CT" );
    $duration += CreateGtfsEntry( "CA-ON-GRT" );
    $duration += CreateGtfsEntry( "CA-ON-GT" );
    $duration += CreateGtfsEntry( "CA-ON-LTC" );
    $duration += CreateGtfsEntry( "CA-ON-TTC" );
    $duration += CreateGtfsEntry( "CA-ON-YRT" );
    $duration += CreateGtfsEntry( "CA-QC-RTC" );
    $duration += CreateGtfsEntry( "CA-QC-STLevis" );
?>
                    </tbody>
                </table>

                <?php printf( "<p>SQL-Queries took %f seconds to complete</p>\n", $duration ); ?>
            </div>
        </main> <!-- main -->

        <hr />

<?php include $lang_dir.'gtfs-footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
