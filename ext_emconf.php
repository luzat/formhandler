<?php

$EM_CONF['formhandler'] = [
  'title' => 'Formhandler',
  'description' => 'The swiss army knife for all kinds of mailforms, completely new written using the MVC concept. Result: Flexibility, Flexibility, Flexibility  :-).',
  'category' => 'plugin',
  'version' => '',
  'state' => 'stable',
  'clearCacheOnLoad' => true,
  'author' => 'Dev-Team Typoheads',
  'author_email' => 'dev@typoheads.at',
  'author_company' => 'Typoheads GmbH',
  'constraints' => [
    'depends' => [
      'typo3' => '11.5.0-11.99.99',
    ],
  ],
  'autoload' => [
    'psr-4' => [
      'Typoheads\\Formhandler\\' => 'Classes',
      'ParseCsv\\' => 'Resources/Private/vendor/parsecsv/php-parsecsv/src',
    ],
    'classmap' => [
      'pi1/class.tx_formhandler_pi1.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/barcodes/datamatrix.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/barcodes/pdf417.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/barcodes/qrcode.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/tcpdf.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/tcpdf_barcodes_2d.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/tcpdf_barcodes_1d.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/tcpdf_colors.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/tcpdf_filters.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/tcpdf_fonts.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/tcpdf_font_data.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/tcpdf_images.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/tcpdf_import.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/tcpdf_parser.php',
      'Resources/Private/vendor/tecnickcom/tcpdf/include/tcpdf_static.php',
    ],
  ],
];
