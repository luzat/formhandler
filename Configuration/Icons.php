<?php

use TYPO3\CMS\Core\Imaging\IconProvider\BitmapIconProvider;

return [
    'formhandler-foldericon' => [
        'provider' => BitmapIconProvider::class,
        'source' => 'EXT:formhandler/Resources/Public/Images/pagetreeicon.png',
    ],
    'formhandlerElement' => [
        'provider' => BitmapIconProvider::class,
        'source' => 'EXT:formhandler/Resources/Public/Icons/Extension.gif',
    ],
];
