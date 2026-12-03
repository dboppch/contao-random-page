<?php

declare(strict_types=1);

use Dboppch\ContaoRandomPageBundle\RandomPageType;

$GLOBALS['TL_DCA']['tl_page']['palettes']['__selector__'][] = 'dboppchRandomPageMode';

$GLOBALS['TL_DCA']['tl_page']['palettes'][RandomPageType::NAME] = '{title_legend},title,type;{routing_legend},alias,routePath,routePriority,routeConflicts;{meta_legend},pageTitle,robots;{dboppch_random_page_legend},dboppchRandomPageMode;{protected_legend:hide},protected;{layout_legend:hide},includeLayout;{cache_legend:hide},includeCache;{chmod_legend:hide},includeChmod;{expert_legend:hide},cssClass,sitemap,hide,guests;{tabnav_legend:hide},accesskey;{publish_legend},published,start,stop';

$GLOBALS['TL_DCA']['tl_page']['subpalettes']['dboppchRandomPageMode_pages'] = 'dboppchRandomPages';
$GLOBALS['TL_DCA']['tl_page']['subpalettes']['dboppchRandomPageMode_children'] = 'dboppchRandomPageParent';

$GLOBALS['TL_DCA']['tl_page']['fields']['dboppchRandomPageMode'] = [
    'inputType' => 'radio',
    'options' => [RandomPageType::MODE_PAGES, RandomPageType::MODE_CHILDREN],
    'reference' => &$GLOBALS['TL_LANG']['tl_page']['dboppchRandomPageModeOptions'],
    'eval' => ['submitOnChange' => true, 'tl_class' => 'clr'],
    'sql' => "varchar(16) NOT NULL default 'pages'",
];

$GLOBALS['TL_DCA']['tl_page']['fields']['dboppchRandomPages'] = [
    'inputType' => 'pageTree',
    'foreignKey' => 'tl_page.title',
    'eval' => [
        'fieldType' => 'checkbox',
        'isSortable' => true,
        'mandatory' => true,
        'multiple' => true,
        'tl_class' => 'clr',
    ],
    'sql' => 'blob NULL',
    'relation' => ['type' => 'hasMany', 'load' => 'lazy'],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['dboppchRandomPageParent'] = [
    'inputType' => 'pageTree',
    'foreignKey' => 'tl_page.title',
    'eval' => [
        'fieldType' => 'radio',
        'mandatory' => true,
        'tl_class' => 'clr',
    ],
    'sql' => 'int(10) unsigned NOT NULL default 0',
    'relation' => ['type' => 'hasOne', 'load' => 'lazy'],
];
