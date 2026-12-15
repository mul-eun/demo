<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 *
 * @return array<string, array{    // Import name as key, description of the imported file as value
 *     path: string,               // Logical, relative or absolute path to the file
 *     type?: 'js'|'css'|'json',   // Type of the file, defaults to 'js'
 *     entrypoint?: bool,          // Whether the file is an entrypoint, for 'js' only
 * }|array{
 *     version: string,            // Version of the remote package
 *     package_specifier?: string, // Remote "package-name/path" specifier, defaults to the import name
 *     type?: 'js'|'css'|'json',
 *     entrypoint?: bool,
 *     esm?: bool,                 // Whether jsDelivr's ESM build is used, defaults to true
 * }>
 */
return [
    '@hotwired/stimulus' => ['version' => '3.2.2'],
    '@popperjs/core' => ['version' => '2.11.8'],
    '@symfony/stimulus-bundle' => ['path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js'],
    '@symfony/ux-live-component' => ['path' => './vendor/symfony/ux-live-component/assets/dist/live_controller.js'],
    'admin' => ['path' => './assets/admin.js', 'entrypoint' => true],
    'app' => ['path' => './assets/app.js', 'entrypoint' => true],
    'bloodhound-js' => ['version' => '1.2.3'],
    'bootstrap' => ['version' => '5.3.9'],
    'bootstrap-tagsinput' => ['version' => '0.7.1'],
    'bootstrap/dist/css/bootstrap.min.css' => ['version' => '5.3.9', 'type' => 'css'],
    'call-bind' => ['version' => '1.0.8'],
    'call-bind-apply-helpers' => ['version' => '1.0.0'],
    'call-bind-apply-helpers/applyBind' => ['version' => '1.0.0'],
    'call-bind-apply-helpers/functionApply' => ['version' => '1.0.0'],
    'call-bind-apply-helpers/functionCall' => ['version' => '1.0.0'],
    'call-bound' => ['version' => '1.0.2'],
    'component-emitter' => ['version' => '2.0.0'],
    'define-data-property' => ['version' => '1.1.4'],
    'dunder-proto/get' => ['version' => '1.0.0'],
    'es-define-property' => ['version' => '1.0.1'],
    'es-errors' => ['version' => '1.3.0'],
    'es-errors/eval' => ['version' => '1.3.0'],
    'es-errors/range' => ['version' => '1.3.0'],
    'es-errors/ref' => ['version' => '1.3.0'],
    'es-errors/syntax' => ['version' => '1.3.0'],
    'es-errors/type' => ['version' => '1.3.0'],
    'es-errors/uri' => ['version' => '1.3.0'],
    'es6-promise' => ['version' => '4.2.8'],
    'fast-safe-stringify' => ['version' => '2.1.1'],
    'flatpickr' => ['version' => '4.6.13'],
    'flatpickr/dist/flatpickr.min.css' => ['version' => '4.6.13', 'type' => 'css'],
    'flatpickr/dist/l10n' => ['version' => '4.6.13'],
    'function-bind' => ['version' => '1.1.2'],
    'get-intrinsic' => ['version' => '1.2.5'],
    'gopd' => ['version' => '1.2.0'],
    'has-property-descriptors' => ['version' => '1.0.2'],
    'has-symbols' => ['version' => '1.1.0'],
    'hasown' => ['version' => '2.0.2'],
    'highlight.js/lib/core' => ['version' => '11.12.0'],
    'highlight.js/lib/languages/php' => ['version' => '11.12.0'],
    'highlight.js/lib/languages/twig' => ['version' => '11.12.0'],
    'highlight.js/styles/github-dark-dimmed.css' => ['version' => '11.12.0', 'type' => 'css'],
    'jquery' => ['version' => '4.1.0'],
    'lato-font/css/lato-font.css' => ['version' => '3.0.0', 'type' => 'css'],
    'object-assign' => ['version' => '4.1.1'],
    'object-inspect' => ['version' => '1.13.4'],
    'qs' => ['version' => '6.17.1'],
    'set-function-length' => ['version' => '1.2.2'],
    'side-channel' => ['version' => '1.1.1'],
    'side-channel-list' => ['version' => '1.0.1'],
    'side-channel-map' => ['version' => '1.0.1'],
    'side-channel-weakmap' => ['version' => '1.0.2'],
    'storage2' => ['version' => '0.1.2'],
    'superagent' => ['version' => '10.4.2'],
    'typeahead.js' => ['version' => '0.11.1'],
];
