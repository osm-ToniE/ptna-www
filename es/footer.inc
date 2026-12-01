<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $tf = ptna_translator(__DIR__); ?>
        <footer id="footer-es" class="clearing">
            <p>
                <?= $tf->trans('footer_osm_data') ?>
            </p>
            <p>
                <?= $tf->trans('footer_license') ?>
            </p>
            <p>
                <?= $tf->trans('footer_overpass') ?>
            </p>
            <?php $note = $tf->trans('footer_translation_note'); if ( $note !== 'footer_translation_note' ) { echo "<p>$note</p>"; } ?>
        </footer>
