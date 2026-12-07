<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/translator.inc"); $th = ptna_translator(__DIR__); ?>
        <header id="headerblock">
            <div id="headerimg" class="logo">
                <a href="/"><img src="/img/logo.png" alt="logo" /></a>
            </div>
            <div id="headertext">
                <h1><a href="/">PTNA - Public Transport Network Analysis</a></h1>
                <h2><?= $th->trans('header_tagline') ?></h2>
            </div>
            <div id="headernav">
                <a href="/"><?= $th->trans('header_home') ?></a> |
                <a href="/contact.html"><?= $th->trans('header_contact') ?></a> |
                <a target="_blank" href="https://www.openstreetmap.de/impressum.html"><?= $th->trans('header_imprint') ?></a> |
                <a target="_blank" href="https://www.fossgis.de/datenschutzerklärung"><?= $th->trans('header_privacy') ?></a> |
                <a href="/en/index.html" title="english"><img src="/img/GB.svg"  class="flagimg" alt="Union Jack" height="16" /></a>
                <a href="/de/index.html" title="deutsch"><img src="/img/DE.svg"  class="flagimg" alt="deutsche Flagge" height="16" /></a>
                <!-- <a href="/fr/index.html" title="français"><img src="/img/FR.svg"  class="flagimg" alt="Tricolore Française" height="16" /></a> -->
            </div>
        </header>
