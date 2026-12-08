<?php include( '../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="es">

<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator(__DIR__); $title = $t->trans("configuration"); include('html-head.inc'); ?>

<?php include('../script/config.php'); ?>

    <body>

<?php if ( isset($network) ) { $found = ReadDetails( $network ); } else { $found = ''; } ?>

      <div id="wrapper">

<?php include "header.inc" ?>

        <nav id="navigation">
            <h2 id="es"><?php if ( $found ) { echo $t->trans('configuration_details_for', ['%network%' => $network]); } else { echo $t->trans('configuration_details'); } ?></h2>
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
                    La <a href="https://wiki.openstreetmap.org/wiki/ES:API_de_Overpass">API de Overpass</a> se usa para descargar los datos de OSM.
                    <a href="/en/documentation.php#overpass">La consulta utilizada</a> devuelve todas las formas y nodos de las rutas (sus miembros con sus detalles) desde un <a href="/en/documentation.php#searcharea"> área de búsqueda</a>.
                    Los datos así obtenidos permiten un análisis de las líneas de transporte público en el sentido de que, p. la ruta también se puede verificar para completar.
                    Los nodos, formas y relaciones (paradas y plataformas) y sus etiquetas pueden verificarse con respecto a su 'rol' en la relación.
                </p>

                <?php if ( $found ) {
                          $query = htmlentities( GetOverpassQuery() );
                          $fsize = GetOsmXmlFileSizeByte();
                          $rlink = GetRegionLink();
                          $rname = htmlentities( GetRegionName() );
                          if ( $query ) { printf( "<p><code>%s</code></p>\n", $query ); }
                          if ( $fsize ) { printf( "<p>Esta consulta actualmente ofrece aproximadamente %.3f MB.\n</p>", $fsize / 1024 / 1024 ); }
                          if ( $rlink ) {
                              printf( "<p>Mostrar el <a href=\"/en/documentation.php#searcharea\">área de búsqueda</a> " );
                              if ( $rname ) { printf( "\"<strong>%s</strong>\" ", $rname ); }
                              printf( "en el <a href=\"%s\">OSM map</a>.</p>\n", $rlink );
                          }
                      }
                ?>
            </div>

            <hr />

            <h2 id="options"><?= $t->trans('analysis_options') ?></h2>
            <div class="indent">

                <p>
                    Los <a href="/en/documentation.php#messages">errores y comentarios</a> informados por PTNA puede controlarse mediante una variedad de <a href="/en/documentation.php#options">opciones de análisis</a>. <br />
                    Aquí hay una lista de opciones de análisis y sus valores.<br />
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
                                  printf( "<a href=\"%s\">Discusión general sobre la PTNA</a> en el OSM Wiki.", $link );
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
                                  printf( "<a href=\"%s\">Discusión para este análisis</a>, esta 'network' en el OSM Wiki.", $link );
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
