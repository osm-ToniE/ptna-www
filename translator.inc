<?php
    require_once __DIR__ . '/vendor/autoload.php';

    use Symfony\Component\Translation\Translator;
    use Symfony\Component\Translation\Loader\YamlFileLoader;

    function ptna_language_names() {
        return [
            'bg' => 'Български',   'ca' => 'Català',     'cs' => 'Čeština',  'da' => 'Dansk',
            'de' => 'Deutsch',     'en' => 'English',    'es' => 'Español',  'et' => 'Eesti',
            'fi' => 'Suomi',       'fr' => 'Français',   'it' => 'Italiano', 'nl' => 'Nederlands',
            'pt' => 'Português',   'ro' => 'Română',     'ru' => 'Русский',  'sl' => 'Slovenščina',
            'sr' => 'Српски',      'zh' => '中文',
        ];
    }

    // Languages that have a translation file; 'en' is always available
    function ptna_available_languages() {
        $names = ptna_language_names();
        $langs = [];
        foreach ( glob( __DIR__ . '/translations/messages.*.yaml' ) as $file ) {
            $langs[] = explode( '.', basename( $file ) )[1];
        }
        $langs[] = 'en';
        $result = [];
        foreach ( array_unique( $langs ) as $lang ) {
            $result[$lang] = $names[$lang] ?? $lang;
        }
        asort( $result );
        return $result;
    }

    // "pt-BR" -> "pt" if only the base language is available
    function ptna_match_language( $tag, $available ) {
        $tag = str_replace( '-', '_', $tag );
        if ( isset( $available[$tag] ) ) { return $tag; }
        $base = strtolower( explode( '_', $tag )[0] );
        return isset( $available[$base] ) ? $base : null;
    }

    // Order: the browser's Accept-Language, then $default
    function ptna_locale( $default = 'en' ) {
        static $locale = null;
        if ( $locale !== null ) { return $locale; }
        $available = ptna_available_languages();
        if ( !empty( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) {
            $candidates = [];
            foreach ( explode( ',', $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) as $i => $part ) {
                $fields = explode( ';', trim( $part ) );
                $q = 1.0;
                if ( isset( $fields[1] ) && preg_match( '/q=([0-9.]+)/', $fields[1], $m ) ) { $q = (float) $m[1]; }
                if ( $q > 0 && preg_match( '/^[A-Za-z]{1,8}([-_][A-Za-z0-9]{1,8})*$/', $fields[0] ) ) {
                    $candidates[] = [$q, $i, $fields[0]];
                }
            }
            usort( $candidates, function ( $a, $b ) { return $b[0] <=> $a[0] ?: $a[1] <=> $b[1]; } );
            foreach ( $candidates as $candidate ) {
                $match = ptna_match_language( $candidate[2], $available );
                if ( $match ) { return $locale = $match; }
            }
        }
        return $locale = $default;
    }

    // $dir is the language directory of the calling page (e.g. "de", "pt_BR"), used as the default locale
    function ptna_translator( $dir ) {
        $translator = new Translator( ptna_locale( basename( $dir ) ) );
        $translator->setFallbackLocales( ['en'] );
        $translator->addLoader( 'yaml', new YamlFileLoader() );
        foreach ( glob( __DIR__ . '/translations/messages.*.yaml' ) as $file ) {
            $translator->addResource( 'yaml', $file, explode( '.', basename( $file ) )[1] );
        }
        return $translator;
    }
