<?php

$GLOBALS['TCA']['pages']['ctrl']['typeicon_classes']['contains-formlogs'] = 'formhandler-foldericon';

$GLOBALS['TCA']['pages']['columns']['module']['config']['items'][] = [
    'label' => 'LLL:EXT:formhandler/Resources/Private/Language/locallang.xlf:title',
    'value' => 'formlogs',
    'icon' => 'EXT:formhandler/Resources/Public/Icons/Extension.gif',
];
