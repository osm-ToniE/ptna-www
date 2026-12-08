<?php include( '../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="it">

<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator(__DIR__); $title = $t->trans("configuration"); include('html-head.inc'); ?>

<?php include('../script/config.php'); ?>

    <body>

<?php if ( isset($network) ) { $found = ReadDetails( $network ); } else { $found = ''; } ?>

      <div id="wrapper">

<?php include "header.inc" ?>

        <nav id="navigation">
            <h2 id="it"><?php if ( $found ) { echo $t->trans('configuration_details_for', ['%network%' => $network]); } else { echo $t->trans('configuration_details'); } ?></h2>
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
                    La <a href="https://wiki.openstreetmap.org/wiki/Overpass_API">API Overpass</a> viene utilizzata per scaricare i dati OSM.
                    <a href="/en/documentation.php#overpass">La query utilizzata</a> restituisce tutti i modi e nodi dei percorsi (i loro membri con i loro dettagli) da un <a href="/en/documentation.php#searcharea">area di ricerca</a>.
                    I dati così ottenuti consentono un'analisi delle linee di trasporto pubblico secondo cui ad es. il percorso può anche essere verificato per completezza.
                    Nodi, modi e relazioni (fermate e piattaforme) e i loro tag possono essere verificati rispetto al loro "ruolo" nella relazione.
                </p>

                <?php if ( $found ) {
                          $query = htmlentities( GetOverpassQuery() );
                          $fsize = GetOsmXmlFileSizeByte();
                          $rlink = GetRegionLink();
                          $rname = htmlentities( GetRegionName() );
                          if ( $query ) { printf( "<p><code>%s</code></p>\n", $query ); }
                          if ( $fsize ) { printf( "<p>Questa query attualmente recapita approssimativamente %.3f MB.\n</p>", $fsize / 1024 / 1024 ); }
                          if ( $rlink ) {
                              printf( "<p>Mostra <a href=\"/en/documentation.php#searcharea\">l'area di ricerca</a> " );
                              if ( $rname ) { printf( "\"<strong>%s</strong>\" ", $rname ); }
                              printf( "sulla <a href=\"%s\">mappa OSM</a>.</p>\n", $rlink );
                          }
                      }
                ?>
            </div>

            <hr />

            <h2 id="options"><?= $t->trans('analysis_options') ?></h2>
            <div class="indent">

                <p>
                    Gli <a href="/en/documentation.php#messages">errori e commenti</a> riportati da PTNA possono essere controllati da una varietà di <a href="/en/documentation.php#options">opzioni di analisi</a>.<br />
                    Ecco un elenco di opzioni di analisi e i loro valori.<br />
                </p>

                <table id="message-table">
                    <thead>
                        <tr class="message-tableheaderrow">
                            <th class="message-text"><?= $t->trans('option') ?></th>
                            <th class="message-option"><?= $t->trans('value') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ( $found ) { PrintOptionDetails( "en" ); } ?>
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
                                  printf( "<a href=\"%s\">Discussione generale per PTNA</a> in the OSM Wiki.", $link );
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
                                  printf( "<a href=\"%s\">Discussione per questa analisi</a>, questa 'network' nel Wiki di OSM.", $link );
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
