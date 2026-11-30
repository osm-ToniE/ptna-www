<?php
    require_once __DIR__ . '/vendor/autoload.php';

    use Symfony\Component\Translation\Translator;
    use Symfony\Component\Translation\Loader\YamlFileLoader;

    // Locale is taken from the language directory of the calling page (e.g. "de", "pt_BR")
    function ptna_translator( $dir ) {
        $locale     = basename( $dir );
        $translator = new Translator( $locale );
        $translator->setFallbackLocales( ['en'] );
        $translator->addLoader( 'yaml', new YamlFileLoader() );
        foreach ( glob( __DIR__ . '/translations/messages.*.yaml' ) as $file ) {
            $translator->addResource( 'yaml', $file, explode( '.', basename( $file ) )[1] );
        }
        return $translator;
    }
