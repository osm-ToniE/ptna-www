<?php include( '../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="de">

<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator(__DIR__); $title = $t->trans("configuration"); include('html-head.inc'); ?>

<?php include('../script/config.php'); ?>

    <body>

<?php if ( isset($network) ) { $found = ReadDetails( $network ); } else { $found = ''; } ?>

      <div id="wrapper">

<?php include "header.inc" ?>

        <nav id="navigation">
            <h2 id="de"><?php if ( $found ) { echo $t->trans('configuration_details_for', ['%network%' => $network]); } else { echo $t->trans('configuration_details'); } ?></h2>
            <ul>
                <li><a href="#overpass-api"><?= $t->trans('overpass_query') ?></a></li>
                <li><a href="#options"><?= $t->trans('analysis_options') ?></a></li>
                <li><a href="#discussion"><?= $t->trans('discussion') ?></a>
                    <ul>
                        <li><a href="#discussion-ptna"><?= $t->trans('discussion_ptna') ?></a></li>
                        <li><a href="#discussion-network"><?= $t->trans('discussion_network') ?></a></li>
                    </ul>
                </li>
             </ul>
        </nav>

        <hr />

        <main id="main" class="results">

            <h2 id="overpass-api"><?= $t->trans('overpass_query') ?></h2>
            <div class="indent">
                <p>
                    Für den Download der OSM-Daten wird das <a href="https://wiki.openstreetmap.org/wiki/DE:Overpass_API">Overpass-API</a> verwendet.
                    <a href="/de/documentation.php#overpass">Die verwendete Abfrage</a> liefert alle Ways und Nodes der Routen (deren Member mit ihren Details) aus einem definierten <a href="/de/documentation.php#searcharea">Suchgebiet</a>.
                    Die so erhaltenen Daten erlauben eine Analyse der ÖPNV-Linien dahingehend, dass z.B. auch die Wegstrecke auf Vollständigkeit geprüft werden kann.
                    Nodes, Ways und Relationen (Stops und Platforms) und deren Tags können gegen deren Rolle 'role' in der Relation geprüft werden.
                </p>

                <?php if ( $found ) {
                          $query = htmlentities( GetOverpassQuery() );
                          $fsize = GetOsmXmlFileSizeByte();
                          $rlink = GetRegionLink();
                          $rname = htmlentities( GetRegionName() );
                          if ( $query ) { printf( "<p><code>%s</code></p>\n", $query ); }
                          if ( $fsize ) { printf( "<p>Diese Abfrage liefert derzeit etwa %.3f MB.</p>\n", $fsize / 1024 / 1024 ); }
                          if ( $rlink ) {
                              printf( "<p>Das <a href=\"/de/documentation.php#searcharea\">Suchgebiet</a> " );
                              if ( $rname ) { printf( "\"<strong>%s</strong>\" ", $rname ); }
                              printf( "auf der <a href=\"%s\">OSM-Karte</a> anzeigen.</p>\n", $rlink );
                          }
                      }
                ?>
            </div>

            <hr />

            <h2 id="options"><?= $t->trans('analysis_options') ?></h2>
            <div class="indent">

                <p>
                    Die Ausgabe von <a href="/de/documentation.php#messages">Fehlern und Anmerkungen</a> kann durch eine Vielzahl von <a href="/de/documentation.php#options">Auswertungsoptionen</a> beeinflusst werden.<br />
                    Hier ist eine Auflistung der Auswertungsoptionen und deren Werte.<br />
                </p>

                <table id="message-table">
                    <thead>
                        <tr class="message-tableheaderrow">
                            <th class="message-text"><?= $t->trans('option') ?></th>
                            <th class="message-option"><?= $t->trans('value') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ( $found ) { PrintOptionDetails( "de" ); } ?>
                    </tbody>
                </table>
            </div>

            <hr />

            <h2 id="discussion"><?= $t->trans('discussion') ?></h2>
            <div class="indent">

                <p>
                </p>

                <h3 id="discussion-ptna"><?= $t->trans('discussion_ptna') ?></h3>
                <div class="indent">

                    <p>
                        <?php $link = GetDiscussionPagePtna();
                              if ( $link ) {
                                  printf( "<a href=\"%s\">Generelle Diskussion zu PTNA</a> im OSM Wiki.", $link );
                              } else {
                                  echo "???";
                              }
                        ?>
                    </p>
                </div>

                <h3 id="discussion-network"><?= $t->trans('discussion_network') ?></h3>
                <div class="indent">

                    <p>
                        <?php $link = GetDiscussionPageNetwork();
                              if ( $link ) {
                                  printf( "<a href=\"%s\">Diskussion zu dieser Auswertung</a>, diesem 'network' im OSM Wiki.", $link );
                              } else {
                                  echo "???";
                              }
                        ?>
                    </p>
                </div>
            </div>

        </main> <!-- main -->

        <hr />

<?php include "footer.inc" ?>

      </div> <!-- wrapper -->
    </body>
</html>
