<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="nl">

<?php $inc_lang='../../nl/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

            <h2 id="NL"><img src="/img/NL.svg"  class="flagimg" alt="Vlag van Nederland" height="32" /> Resultaten voor Nederland</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <!-- see also https://wiki.openstreetmap.org/wiki/NL-OV/PTNA -->

            <h2 id="spoorwegvervoer">Spoorwegvervoer in Nederland</h2>
            <table id="networksNLtrain">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>
                    <?php CreateNewFullEntry( "NL-HRN", "nl", $t->trans("configuration") ); ?>
                </tbody>
            </table>

            <hr />

            <h2 id="verdervervoer">Verder lokaal openbaar vervoer</h2>
            <table id="networksNLverder">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>
                    <!-- NL-FL_GE_OV-IJV    IJssel-Vecht 	                                        Provincies Flevoland, Gelderland en Overijssel  -->
                    <?php CreateNewFullEntry( "NL-FL_GE_OV-IJV", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-FL-ALM 	        Busvervoer Almere 	                                    Gemeente Almere -->
                    <?php CreateNewFullEntry( "NL-FL-ALM", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-FL-ASL 	        Airport Shuttle Lelystad 	                            Provincie Flevoland -->
                    <?php CreateNewFullEntry( "NL-FL-ASL", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-FR-FR 	        Fryslân 	                                            Provincie Fryslân -->
                    <?php CreateNewFullEntry( "NL-FR-FR", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-GE-AN 	        Arnhem Nijmegen 	                                    Provincie Gelderland -->
                    <?php CreateNewFullEntry( "NL-GE-AN", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-GE-ARL 	        Achterhoek-Rivierenland                                 Provincie Gelderland -->
                    <?php CreateNewFullEntry( "NL-GE-ARL", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-GE-VL 	        Treindienst Amersfoort - Ede-Wageningen (Valleilijn) 	Provincie Gelderland -->
                    <?php CreateNewFullEntry( "NL-GE-VL", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-GE-VZ 	        Veluwe-Zuid 	                                        Provincie Gelderland -->
                    <?php CreateNewFullEntry( "NL-GE-VZ", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-GR_DR-GD  	    Publiek Vervoer Groningen-Drenthe 	                    OV-bureau Groningen-Drenthe (OVBGD) -->
                    <?php CreateNewFullEntry( "NL-GR_DR-GD", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-GR_DR-GGD 	    Groningen-Drenthe 	                                    OV-bureau Groningen-Drenthe (OVBGD) -->
                    <?php CreateNewFullEntry( "NL-GR_DR-GGD", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-GR_FR-RSFG  	Regionaal spoorvervoer Fryslân en Groningen 	        Provincies Groningen, Fryslân en LNVG Niedersachsen -->
                    <?php CreateNewFullEntry( "NL-GR_FR-RSFG", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-LI-LI  	        Limburg 	                                            Provincie Limburg -->
                    <?php CreateNewFullEntry( "NL-LI-LI", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-NB-OB 	        Oost-Brabant 	                                        Provincie Noord-Brabant -->
                    <?php CreateNewFullEntry( "NL-NB-OB", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-NB-WB 	 	    West-Brabant 	                                        Provincie Noord-Brabant -->
                    <?php CreateNewFullEntry( "NL-NB-WB", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-NB-ZOB 	        Zuidoost-Brabant 	                                    Provincie Noord-Brabant -->
                    <?php CreateNewFullEntry( "NL-NB-ZOB", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-NH-AML 	        Amstelland-Meerlanden 	                                Vervoerregio Amsterdam -->
                    <?php CreateNewFullEntry( "NL-NH-AML", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-NH-ASD 	        Stadsvervoer Amsterdam 	                                Vervoerregio Amsterdam -->
                    <?php CreateNewFullEntry( "NL-NH-ASD", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-NH-GV 	        Gooi- en Vechtstreek 	                                Provincie Noord-Holland -->
                    <?php CreateNewFullEntry( "NL-NH-GV", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-NH-HIJ 	        Haarlem-IJmond 	                                        Provincie Noord-Holland -->
                    <?php CreateNewFullEntry( "NL-NH-HIJ", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-NH-NHN 	 	    Noord-Holland Noord 	                                Provincie Noord-Holland -->
                    <?php CreateNewFullEntry( "NL-NH-NHN", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-NH-NZKV 	    IJ- en Noordzeekanaalveren 	                            Gemeente Amsterdam  -->
                    <?php CreateNewFullEntry( "NL-NH-NZKV", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-NH-SHL          Schiphol Landside/Airside 	                            Schiphol -->
                    <?php CreateNewFullEntry( "NL-NH-SHL", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-NH-ZAWA         Zaanstreek-Waterland 	                                Vervoerregio Amsterdam -->
                    <?php CreateNewFullEntry( "NL-NH-ZAWA", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-OV_DR-VDL       Vechtdallijnen 	                                        Provincies Overijssel en Drenthe -->
                    <?php CreateNewFullEntry( "NL-OV_DR-VDL", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-OV-TW 	        Twente 	                                                Provincie Overijssel -->
                    <?php CreateNewFullEntry( "NL-OV-TW", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-OV-ZKZE 	    Zwolle - Kampen en Zwolle - Enschede 	                Provincie Overijssel -->
                    <?php CreateNewFullEntry( "NL-OV-ZKZE", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-UT-BI 	        Provincie Utrecht 	                                    Provincie Utrecht -->
                    <?php CreateNewFullEntry( "NL-UT-BI", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-UT-BU 	        Regio Utrecht 	                                        Provincie Utrecht -->
                    <?php CreateNewFullEntry( "NL-UT-BU", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-ZE-FFVB 	    Fast Ferry Vlissingen-Breskens 	                        Provincie Zeeland -->
                    <?php CreateNewFullEntry( "NL-ZE-FFVB", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZE-ZE  	        Zeeland 	                                            Provincie Zeeland -->
                    <?php CreateNewFullEntry( "NL-ZE-ZE", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-DMG 	        Drechtsteden, Molenlanden en Gorinchem 	                Provincie Zuid-Holland -->
                    <?php CreateNewFullEntry( "NL-ZH-DMG", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-ZH-GA 	        Treindienst Gouda-Alphen aan den Rijn 	                Provincie Zuid-Holland  -->
                    <?php CreateNewFullEntry( "NL-ZH-GA", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-ZH-HLSTD 	    Gaaglanden Stad 	                                    MRDH -->
                    <?php CreateNewFullEntry( "NL-ZH-HLSTD", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-HLSTR 	    Haaglanden Streek 	                                    MRDH -->
                    <?php CreateNewFullEntry( "NL-ZH-HLSTR", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-HWGO         Hoeksche Waard - Goeree-Overflakkee 	                Provincie Zuid-Holland -->
                    <?php CreateNewFullEntry( "NL-ZH-HWGO", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-ZH-PS 	        Parkshuttle Rivium 	                                    MRDH -->
                    <?php CreateNewFullEntry( "NL-ZH-PS", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-RDH 	 	    Rail Haaglanden 	                                    MRDH -->
                    <?php CreateNewFullEntry( "NL-ZH-RDH", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-RRTD 	 	Rail Rotterdam 	                                        MRDH -->
                    <?php CreateNewFullEntry( "NL-ZH-RRTD", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-RTD_BUS 	    Bus Rotterdam 	                                        MRDH -->
                    <?php CreateNewFullEntry( "NL-ZH-RTD_BUS", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-VKL          Veer Kop van 't Land 	                                Gemeente Dordrecht -->
                    <?php CreateNewFullEntry( "NL-ZH-VKL", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-VR  	        Voorne-Putten en Rozenburg 	                            MRDH -->
                    <?php CreateNewFullEntry( "NL-ZH-VR", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-WRD  	    Personenvervoer over water Rotterdam - Drechtsteden 	Provincie Zuid-Holland -->
                    <?php CreateNewFullEntry( "NL-ZH-WRD", "nl", $t->trans("configuration") ); ?>

                    <!-- NL-ZH-WRS  	    Personenvervoer over water in Rotterdam en Schiedam 	MRDH, Gemeente Rotterdam, Havenbedrijf Rotterdam  -->
                    <?php CreateNewFullEntry( "NL-ZH-WRS", "nl", $t->trans("configuration_in_progress", [], null, "nl") ); ?>

                    <!-- NL-ZH-ZHN  	    Zuid-Holland Noord 	                                    Provincie Zuid-Holland -->
                    <?php CreateNewFullEntry( "NL-ZH-ZHN", "nl", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
