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

            <h2 id="PL"><a href="index.php"><img src="/img/PL.svg"  class="flagimg" alt="Flaga Polski" height="32" /></a> GTFS wyniki dla Polski</h2>
            <div class="indent">
<?php include $lang_dir.'gtfs-head.inc' ?>
                <table id="gtfsPL">
                    <thead>
<?php include $lang_dir.'gtfs-trth.inc' ?>
                    </thead>
                    <tbody>
<?php
    $duration += CreateGtfsEntry( "PL-04-MZK-Torun" );
    $duration += CreateGtfsEntry( "PL-04-ZDMiKP-Bydgoszcz" );
    $duration += CreateGtfsEntry( "PL-06-ZDiTM-Lublin" );
    $duration += CreateGtfsEntry( "PL-08-MZK-Gorzow-Wielkopolski" );
    $duration += CreateGtfsEntry( "PL-14-MZDiK-Radom" );
    $duration += CreateGtfsEntry( "PL-14-ZTM-Warszawa" );
    $duration += CreateGtfsEntry( "PL-14-WKD" );
    $duration += CreateGtfsEntry( "PL-18-ZTM-Rzeszow" );
    $duration += CreateGtfsEntry( "PL-22-MZK-Wejherowo" );
    $duration += CreateGtfsEntry( "PL-24-Koleje-Slaskie" );
    $duration += CreateGtfsEntry( "PL-24-ZTM-Katowice" );
    $duration += CreateGtfsEntry( "PL-26-ZTM-Kielce" );
    $duration += CreateGtfsEntry( "PL-28-MZK-Elk" );
    $duration += CreateGtfsEntry( "PL-28-ZKM-Elblag" );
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
