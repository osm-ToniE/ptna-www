<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $tf = ptna_translator(__DIR__); ?>
        <footer id="footer-tBR" class="clearing">
            <p>
                <?= $tf->trans('footer_osm_data') ?>
            </p>
            <p>
                <?= $tf->trans('footer_license') ?>
            </p>
            <p>
                <?= $tf->trans('footer_overpass') ?>
            </p>
        </footer>
