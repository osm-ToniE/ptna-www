<?php include( '../../script/check-request.php' ); ?>
<!DOCTYPE html>
<html lang="de">

<?php $inc_lang='../../de/'; require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $t = ptna_translator($inc_lang); $title = $t->trans("results"); include $inc_lang.'html-head.inc'; ?>

<?php include('../../script/entries.php'); ?>

    <body>
      <div id="wrapper">

<?php include $inc_lang.'header.inc' ?>

        <main id="main" class="results">

        <h2 id="DE"><img src="/img/DE.svg"  class="flagimg" alt="deutsche Flagge" height="32" /> Auswertungen für Deutschland</h2>

<?php include $inc_lang.'results-head.inc' ?>

            <h2 id="bahnverkehr">Bahnverkehr in Deutschland</h2>
            <table id="networksDEBahn">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "DE-Bahnverkehr", "de", $t->trans("configuration") ); ?>

                </tbody>
            </table>

            <hr />

            <h2 id="verkehrsverbuende">Verkehrsverbünde in Deutschland</h2>
            <table id="networksDEVerbund">
                <thead>
<?php include $inc_lang.'results-trth.inc' ?>
                </thead>
                <tbody>

                    <?php CreateNewFullEntry( "DE-BE-VBB", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-DING", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-DING-SWU", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-HNV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-KV.SHA", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-KVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-RVF", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-RVL", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-TGO", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-VGC", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-VHB", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-VPE", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-VRN", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-VVS", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-WTV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-bodo", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-move", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BW-naldo", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-AVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-CBB", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-DGF", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-LAVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-LVG", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-MVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-NVM", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-OVG", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-RBA", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-RBO", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-RVO", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-RVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-TON", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VAB", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VBP", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VDW", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VGAOE", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VGI", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VGN", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VGRI", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VLC", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VLK", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VLMUE", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VSL", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-VVM", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-BY-mona", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-HB-VBN", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-HE-NVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-HE-RMV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-HH-HVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-MV-KGVP", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-MV-MVVG", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-MV-NAHBUS", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-MV-VLP", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-MV-VVR", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-MV-VVW", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-BVE", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-CeBus", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-GVH", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-NHP", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VEJ", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VGC", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VGE", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VH",  "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VLN", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VLS", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VNN", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VOS", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NI-VRB", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NW-AVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NW-VRR", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NW-VRS", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-NW-WT", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-RP-RNN", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-RP-VRM", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-RP-VRT", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SH-NAH.SH", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SL-saarVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SN-MDV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SN-VMS", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SN-VVO", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SN-VVV", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SN-ZVON", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-SN-ZVVO", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-ST-PVGS", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-ST-VTO", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-ST-marego", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-ST-stendalbus", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-TH-VGLG", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-TH-VMT", "de", $t->trans("configuration") ); ?>

                    <?php CreateNewFullEntry( "DE-TH-WerraBus", "de", $t->trans("configuration") ); ?>

                </tbody>
            </table>

        </main> <!-- main -->

        <hr />

<?php include $inc_lang.'footer.inc' ?>

      </div> <!-- wrapper -->
    </body>
</html>
