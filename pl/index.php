<?php include( '../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="pl">

<?php $title="Documentation"; include('html-head.inc'); ?>

    <body>
      <div id="wrapper">

<?php include "header.inc" ?>

        <nav id="navigation">
            <h2>Documentation</h2>
            <ul>
                <li><a href="#motivation">Motivation</a></li>
                <li><a href="#overview">Overview</a></li>
                <li><a href="#web">The Web-site</a>
                    <ul>
                        <li><a href="#analysislist">Results</a></li>
                        <li><a href="#statistics">Statistics</a></li>
                    </ul>
                </li>
                <li><a href="#networkroutes">Lines belonging to the 'network'</a></li>
                <li><a href="#analysis">The Analysis</a>
                    <ul>
                        <li><a href="#routesdescription">Description of the expected lines</a></li>
                        <li><a href="#overpass">Download of the data from OSM</a></li>
                        <li><a href="#analysissettings">Definition of analysis options</a></li>
                        <li><a href="#dataanalysis">Analysis of the data</a>
                            <ul>
                                <li><a href="#analysisdate">Date of Data</a></li>
                                <li><a href="#analysisroutes">Overview over the PT lines</a></li>
                                <li><a href="#analysisnotassigned">Unassigned lines</a></li>
                                <li><a href="#analysisother">Other PT lines</a></li>
                                <li><a href="#analysisnoref">PT lines w/o 'ref'</a></li>
                                <li><a href="#analysisrelations">More Relationen</a></li>
                                <li><a href="#analysisnetwork">Details for 'network'-Values</a>
                                    <ul>
                                       <li><a href="#analysisnetworkconsidered">Considered 'network' values</a></li>
                                       <li><a href="#analysisnetworknotconsidered">Not considered 'network' values</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li><a href="#checks">Checks</a>
                            <ul>
                                <li><a href="#scheme">Used Schema</a>
                                   <ul>
                                      <li><a href="#deviations">Deviations</a></li>
                                      <li><a href="#specials">Specials</a></li>
                                    </ul>
                                </li>
                                <li><a href="#approach">Approach</a></li>
                                <li><a href="#options">Analysis Options</a></li>
                                <li><a href="#messages">Messages</a></li>
                                <li><a href="#taginfo">PTNA on 'taginfo'</a></li>
                           </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#code">The Code</a>
                    <ul>
                        <li><a href="#ptna">ptna</a></li>
                        <li><a href="#ptnanetworks">ptna-networks</a></li>
                        <li><a href="#ptnawww">ptna-www</a></li>
                        <li><a href="#gtfs">gtfs</a></li>
                        <li><a href="#gtfsfeeds">gtfs-feeds</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <hr />

        <main id="main">

            <h2 id="motivation">Motivation</h2>
            <div class="indent">
                <p>
                    First <a href="https://wiki.openstreetmap.org/wiki/Talk:M%C3%BCnchen/Transportation#Qualit.C3.A4tssicherung_-_M.C3.BCnchen.2FTransportation">discussions</a> (german) started at a Munich OSM pub meeting in February 2017.
                </p>
                <p>
                    The whole discussion was triggered by unintentional deletion of bus relations in the Munich area (but new relations were created).
                    As a result, many links on the <a href="https://wiki.openstreetmap.org/wiki/München/Transportation#Verkehrsmittel">München/Transportation</a> (german) page were out of date.
                    However, one must also say that the site was not well maintained in the past, in part, was not known at all.
                    The quality and timeliness of the site seems to be a general problem.
                </p>
                <p>
                    <strong>Problem:</strong> the quality of the page <a class="a" href="https://wiki.openstreetmap.org/wiki/München/Transportation#Verkehrsmittel">München/Transportation</a> (german) leaves room for improvement:
                </p>
                <ul>
                    <li><strong>Completeness:</strong>
                        <ul>
                            <li>we do not know if we have listed all existing bus lines of the MVV on the page</li>
                            <li>we do not know if we have mapped artifacts, e.g. bus lines that have already been reset or renumbered</li>
                            <li>suburban trains, subways and trams are manageable in number, there is a chance that we are complete</li>
                        </ul>
                    </li>
                    <li><strong>PTv2:</strong>
                        <ul>
                            <li>we do not know which of the lines have already been changed to "Public-Transport Version 2".</li>
                            <li><a href="https://wiki.openstreetmap.org/wiki/Public_Transport">Public_transport</a>. The original text of the proposal can be found under
                                <a href="https://wiki.openstreetmap.org/w/index.php?title=Proposed_features/Public_Transport&amp;oldid=625726">Approved Feature Public Transport (approved Version 625726)</a>
                            </li>
                        </ul>
                    </li>
                    <li><strong>Correctness:</strong>
                        <ul>
                            <li>we do not know if the lines switched to PTv2 are consistent and sorted</li>
                            <li>i.e. whether the ways are captured correctly, in the correct order, without gaps, without extensions and at roundabouts</li>
                            <li>whether the "stop" and "platform" members are captured completely and in the correct order</li>
                        </ul>
                    </li>
                    <li><strong>Uniformity:</strong>
                        <ul>
                            <li>we do not know if all relations with their tags are complete and correct</li>
                            <li>i.e. with existing, correct and possibly uniform "network", "operator",
                                public_transport: version, name, ref, from, to (and via), ...
                            </li>
                        </ul>
                    </li>
                    <li><strong>Clarity:</strong>
                        <ul>
                            <li>we do not have a page that shows us all that, <strong>but most of all the problems with it </strong>
                            </li>
                        </ul>
                    </li>
                    <li><strong>Automation:</strong>
                        <ul>
                            <li>we have no possibility to automatically create such a summary page (weekly, ...)
                            </li>
                        </ul>
                    </li>
                </ul>
                <p>
                    <strong>Causes </strong> there are many:
                </p>
                <ul>
                    <li><strong>Completeness:</strong>
                        <ul>
                            <li>where should we get the information from? We may receive a list from the MVV (CSV, ...)</li>
                        </ul>
                    </li>
                    <li><strong>PTv2:</strong>
                        <ul>
                            <li>some lines have neither "version" 1 nor 2 as tag: forgotten, ignorance of existence ...</li>
                         </ul>
                    </li>
                    <li><strong>Correctness:</strong>
                        <ul>
                            <li>This is a tedious work that has to be started again and again, because relations are quickly (unintentionally) "filled" with gaps, ...</li>
                        </ul>
                    </li>
                    <li><strong>Uniformity:</strong>
                        <ul>
                            <li>what is the standard? network = MVV or network = "Münchner Verkehrs- und Tarif-Verbund" and so on? <a href="https://wiki.openstreetmap.org/wiki/München/Transportation#Vorschlag_für_vereinheitliches_Tagging">München/Transportation Proposal for unified tagging</a> (german)</li>
                        </ul>
                    </li>
                    <li><strong>Clarity:</strong>
                        <ul>
                            <li>Parts of the page are already clearer, how could a clearer page look like (layout?)</li>
                        </ul>
                    </li>
                    <li><strong>Automation:</strong>
                        <ul>
                            <li>there is nothing</li>
                        </ul>
                    </li>
                </ul>
                <p>
                    A non-representative view of Berlin, Hamburg and Aachen shows that other cities have the same problem.
                </p>
            </div> <!-- "motivation" -->

            <hr />

            <h2 id="overview">Overview</h2>
            <div class="indent">
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisici elit, …
                </p>
            </div> <!-- "overview" -->

            <hr />

            <h2 id="web">The Web-site</h2>
            <div class="indent">
                <h3 id="analysislist">The Analysis</h3>
                <div class="indent">
                    <ul>
                        <li>Name</li>
                        <li>City/Region</li>
                        <li>Network</li>
                        <li>Results</li>
                        <li>Last Changes</li>
                        <li>Discussion</li>
                        <li>Lines</li>
                    </ul>
                </div> <!-- "analysislist" -->
                <h3 id="statistics">Statistics</h3>
                <div class="indent">
                    <p>
                        <a href="/en/statistics.php">Statistics</a>
                    </p>
                </div> <!-- "statistics" -->
            </div> <!-- "web" -->

            <hr />

            <h2 id="networkroutes">Lines belonging to the 'network'</h2>
            <div class="indent">
                <p>
                    <strong>Important: Consider the Copyright &copy; and origin of the data!</strong><br />
                </p>
                <p>
                    <strong>Note: The list will be published under the <a href="https://www.gnu.org/licenses/gpl.html">GPL 3</a> license.</strong>
                </p>
            </div> <!-- "networkroutes" -->

            <hr />

            <h2 id="analysis">The Analysis</h2>
            <div class="indent">

                <h3 id="routesdescription">Description of the expected line</h3>
                <div class="indent">
                    <p>
                        <strong>Important: Consider the Copyright &copy; and origin of the data!</strong><br />
                    </p>
                    <p>
                        <strong>Note: The list will be published under the <a href="https://www.gnu.org/licenses/gpl.html">GPL 3</a> license.</strong>
                    </p>
                    <p>
                        Example: Lines of the <a href="https://wiki.openstreetmap.org/wiki/M%C3%BCnchen/Transportation/MVV-Linien-gesamt">Münchner VerkehrsVerbund</a> in OSM Wiki
                    </p>
                </div> <!-- "routesdescription" -->

                <h3 id="overpass">Downloading Data from OSM</h3>
                <div class="indent">
                    <p>
                        The Overpass API is used to download the data.
                        The query is executed outside of the actual analysis tool by a <code>wget</code> call under Linux.
                    </p>
                    <p>
                        The query itself consists of 3 major parts:
                    </p>
	                <h4 id="searcharea">Definition of the search area</h4>
                    <div class="indent">
                        <p>
                            The following options exist:
                        </p>
                        <ul>
                            <li>Names of districts and/or counties<br />
                                Example: boundary=administrative and admin_level=6 and name~'(Dachau|München|Ebersberg|Erding|Starnberg|Freising|Tölz|Wolfratshausen|Fürstenfeldbruck)'
                            </li>
                            <li>Name of the administrative region<br />
                                Example: boundary=administrative and admin_level=5 and name='Oberbayern'
                            </li>
                            <li>Name of the transport association, if there is a relation for it<br />
                                Example: boundary=public_transport and name='Verkehrsverbund Rhein-Sieg'
                            </li>
                            <li>Or the list of geo-coordinates of an enclosing polygon<br />
                                Example, simple rectangle: poly:'48.0770 11.6378 48.0436 11.6378 48.0436 11.7024 48.0770 11.7024'<br />
                            </li>
                        </ul>
                        <p>
                            Note: The definition by poly:'...' is the most complex but also the safest way:
                        </p>
                        <ul>
                            <li>it is unambiguous, because e.g. a district: admin_level=6 with name="Coburg" may exist several times worldwide.</li>
                            <li>a relation with type=boundary may contain gaps, in which case no data will be downloaded.</li>
                        </ul>
		            </div> <!-- searcharea -->

		            <h4 id="searchdata">Seletion of relevant routes, ways and nodes</h4>
                    <div class="indent">
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipisici elit, …
                        </p>
		            </div> <!-- searchdata -->

		            <h4 id="searchoutput">Output of data</h4>
                    <div class="indent">
                        <p>
                            See: <a href="https://wiki.openstreetmap.org/wiki/User:ToniE/analyze-routes#Download_der_Daten_via_Overpass-API_Abfrage">OSM Wiki</a>
                        </p>
		            </div> <!-- searchoutput -->
                    <p>
                        Example: Overpass API query for <a href="https://wiki.openstreetmap.org/wiki/Talk:M%C3%BCnchen/Transportation/Analyse#Overpass-API_Abfrage">Münchner VerkehrsVerbund</a>
                    </p>
                </div> <!-- "overpass" -->

                <h3 id="analysissettings">Definition of Analysis Options</h3>
                <div class="indent">
                    <p>
                        Example: Options for <a href="https://wiki.openstreetmap.org/wiki/Talk:M%C3%BCnchen/Transportation/Analyse#Auswertungsoptionen">Münchner VerkehrsVerbund</a>
                    </p>
                </div> <!-- "#analysissettings" -->

                <h3 id="dataanalysis">Analysis of Date</h3>
                <div class="indent">

                    <h4 id="analysisdate">Date of Data</h4>
                    <div class="indent">
                        <p>
                            Example: <a href="/results/DE/BY/DE-BY-MVV-Analysis.html#A1">Münchner VerkehrsVerbund</a>
                        </p>
                    </div> <!-- "analysisdate" -->

                    <h4 id="analysisroutes">Overview overPT Lines ... </h4>
                    <div class="indent">
                        <p>
                            Example: <a href="/results/DE/BY/DE-BY-MVV-Analysis.html#A2">Münchner VerkehrsVerbund</a>
                        </p>
                    </div> <!-- "analysisroutes" -->

                    <h4 id="analysisnotassigned">Not assigned lines</h4>
                    <div class="indent">
                        <p>
                            Example: <a href="/results/DE/SN/DE-SN-VMS-Analysis.html#A3">Verkehrsverbund Mittelsachsen</a>
                        </p>
                    </div> <!-- "analysisnotassigned" -->

                    <h4 id="analysisother">Other PT Lines</h4>
                    <div class="indent">
                        <p>
                            The remaining lines are those that
                        </p>
                        <ul>
                            <li>match the criteria for the 'network' tag and</li>
                            <li>are not in the list (CSV file) "Description of the expected lines".</li>
                        </ul>

                        <p>
                            If a line, e.g. line 724, appears in this list ("Other PT Lines"), and
                        </p>
                        <ul>
                            <li>the 'network' tag is set and matches the analysed transport association?
                                <ul>
                                    <li>The line may have been discontinued - otherwise it would appear in the list "Overview over the PT lines".</li>
                                    <li>The line actually exists and is missing from the list (CSV file) "Description of the expected lines".</li>
                                </ul>
                            </li>
                            <li>the 'network' tag is not set but should actually match the analysed transport association?
                                <ul>
                                    <li>The line may have been discontinued - otherwise it would appear in the list "Overview over the PT lines".</li>
                                    <li>The line actually exists and is missing from the list (CSV file) "Description of the expected lines".</li>
                                </ul>
                            </li>
                            <li>the 'network' tag is not set but should actually match another transport association?
                                <ul>
                                    <li>Setting the 'network' tag to the correct value of the other transport association makes the line disappear from the analysis.</li>
                                </ul>
                            </li>
                        </ul>
                        <p>
                            Example: <a href="/results/DE/BY/DE-BY-RVO-Analysis.html#A3">Regionalverkehr Oberbayern</a>
                        </p>
                    </div> <!-- "analysisother" -->

                    <h4 id="analysisnoref">PT Lines w/o 'ref'</h4>
                    <div class="indent">
                        <p>
                            This includes all lines that
                        </p>
                        <ul>
                            <li>have no ref tag
                                <ul>
                                    <li>regardless of whether they match the criteria for the 'network' tag or not</li>
                                </ul>
                            </li>
                        </ul>
                        <p>
                            Example: <a href="/results/DE/NI/DE-NI-VEJ-Analysis.html#A4">Verkehrsverbund Ems-Jade</a>
                        </p>
                    </div> <!-- "analysisnoref" -->

                    <h4 id="analysisrelations">More Relations</h4>
                    <div class="indent">
                        <p>
                            This section contains further relations from the environment of the lines:
                        </p>
                        <ul>
                            <li>possibly wrong 'route' or 'route_master' values?
                                <ul>
                                    <li>e.g. 'route' = "suspended_bus" instead of 'route' = "bus"</li>
                                </ul>
                            </li>
                            <li>but also 'type' = 'network' or 'route' = "network", i.e. a collection of all routes and route masters belonging to the 'network'.
                                <ul>
                                    <li>such <strong>collections are strictly speaking errors</strong>, as relations should not represent collections: relations are not categories</li>
                                </ul>
                            </li>
                        </ul>
                        <p>
                            The relations are only shown with their relation ID and prominent tags.
                        </p>
                        <p>
                            Example: <a href="/results/DE/NW/DE-NW-VRS-Analysis.html#A5">Verkehrsverbund Rhein-Sieg (VRS)</a>
                        </p>
                    </div> <!-- "analysisrelations" -->

                    <h4 id="analysisnetwork">Details for 'network'-Values</h4>
                    <div class="indent">
                        <p>
                            The 'network' tag is searched for the following values:
                        </p>
                        <ul>
                            <li>"long" name of the transport association</li>
                            <li>"short" name of the transport association</li>
                            <li>'network' is not set</li>
                        </ul>

                        <h5 id="analysisnetworkconsidered">Considered 'network' values</h5>
                        <div class="indent">
                            <p>
                                This section lists the 'network' values that were considered, i.e. that contain one of the values mentioned above.
                            </p>
                            <p>
                                Example: <a href="/results/DE/SN/DE-SN-VMS-Analysis.html#A7.1">Verkehrsverbund Mittelsachsen (VMS)</a>
                            </p>
                        </div> <!-- "analysisnetworkconsidered" -->

                        <h5 id="analysisnetworknotconsidered">Not considered 'network' values</h5>
                        <div class="indent">
                            <p>
                                This section lists the 'network' values that were not considered. These may include typos in otherwise considered values.
                            </p>
                            <p>
                                Example: <a href="/results/DE/SN/DE-SN-VMS-Analysis.html#A7.2">Verkehrsverbund Mittelsachsen (VMS)</a>
                            </p>
                        </div> <!-- "analysisnetworknotconsidered" -->
                    </div> <!-- "analysisnetwork" -->
                </div> <!-- "dataanalysis" -->

                <h3 id="checks">Checks</h3>
                <div class="indent">

                    <h4 id="scheme">Used Schema</h4>
                    <div class="indent">
                        <p>
                            See: <a href="https://wiki.openstreetmap.org/wiki/User:ToniE/analyze-routes#Verwendetes_Schema">OSM Wiki</a>
                        </p>

                        <h5 id="deviations">Deviations</h5>
                        <div class="indent">
                            <p>
                                See: <a href="https://wiki.openstreetmap.org/wiki/User:ToniE/analyze-routes#Abweichungen">OSM Wiki</a>
                            </p>
                        </div> <!-- "deviations" -->

                        <h5 id="specials">Specials</h5>
                        <div class="indent">
                            <p>
                                See: <a href="https://wiki.openstreetmap.org/wiki/User:ToniE/analyze-routes#Besonderheiten">OSM Wiki</a>
                            </p>
                        </div> <!-- "specials" -->
                    </div> <!-- "scheme" -->

                    <h4 id="approach">Approach</h4>
                    <div class="indent">
                        <p>
                            See: <a href="https://wiki.openstreetmap.org/wiki/User:ToniE/analyze-routes#Vorgehensweise">OSM Wiki</a>
                        </p>
                    </div> <!-- "approach" -->

                    <h4 id="options">Analysis options</h4>
                    <div class="indent">

                        <?php include "option-table.inc" ?>

                    </div> <!-- "options" -->

                    <h4 id="messages">Messages</h4>
                    <div class="indent">

                        <?php include "message-table.inc" ?>

                    </div> <!-- "messages" -->

                    <h4 id="taginfo">PTNA on 'taginfo'</h4>
                    <div class="indent">
                        <p>
                            PTNA and the
                            '<a href="https://wiki.openstreetmap.org/wiki/Pl:Tagi"          title="What are'tags', OSM Wiki"    >tags</a>' analysed by PTNA are listed at
                            '<a href="https://wiki.openstreetmap.org/wiki/Taginfo/Projects" title="Taginfo Projects im OSM Wiki">taginfo-projects</a>' as a
                             <a href="https://taginfo.openstreetmap.org/projects/ptna"      title="PTNA als Projekt bei taginfo-projects">project</a>.
                            <ul>
                                <li><a href="https://taginfo.openstreetmap.org/projects/ptna#tags" title="'tags' analysed by PTNA">Analysis</a></li>
                                <li><a href="https://github.com/taginfo/taginfo-projects"          title="Taginfo Projects on GitHub">taginfo-projects on GitHub</a></li>
                            </ul>
                        </p>
                    </div> <!-- "taginfo" -->

                </div> <!-- "checks" -->
            </div> <!-- "analysis" -->

            <hr />

            <h2 id="code">The Code</h2>
            <div class="indent">

                <h3 id="ptna">ptna</h3>
                <div class="indent">
                    <p>
                        See: <a href="https://github.com/osm-ToniE/ptna">ptna on GitHub</a>
                    </p>
                </div> <!-- "ptna" -->

                <h3 id="ptnanetworks">ptna-networks</h3>
                <div class="indent">
                    <p>
                        See: <a href="https://github.com/osm-ToniE/ptna-networks">ptna-networks on GitHub</a>
                    </p>
                </div> <!-- "ptnanetworks" -->

                <h3 id="ptnawww">ptna-www</h3>
                <div class="indent">
                    <p>
                        See: <a href="https://github.com/osm-ToniE/ptna-www">ptna-www on GitHub</a>
                    </p>
                </div> <!-- "ptnawww" -->

                <h3 id="gtfs">gtfs</h3>
                <div class="indent">
                    <p>
                        Siehe: <a href="https://github.com/osm-ToniE/gtfs">gtfs on GitHub</a>
                    </p>
                </div> <!-- "gtfs" -->

                <h3 id="gtfsfeeds">gtfs-feeds</h3>
                <div class="indent">
                    <p>
                        Siehe: <a href="https://github.com/osm-ToniE/gtfs-feeds">gtfs-feeds on GitHub</a>
                    </p>
                </div> <!-- "gtfsfeeds" -->
            </div> <!-- "code" -->
        </main>

        <hr />

<?php include "footer.inc" ?>

      </div> <!-- wrapper -->
    </body>
</html>
