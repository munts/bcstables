<?php

namespace Flynt\Components\NavigationFooter;

use Flynt\ComponentManager;
use Flynt\Utils\Asset;
use Flynt\Utils\Options;
use Timber\Timber;

add_action('init', function (): void {
    register_nav_menus([
        'navigation_footer' => __('Navigation Footer', 'flynt')
    ]);
});

add_filter('Flynt/addComponentData?name=NavigationFooter', function (array $data): array {
    $data['menu'] = Timber::get_menu('navigation_footer') ?? Timber::get_pages_menu();

    if (!empty($data['socialLinks'])) {
        $componentManager = ComponentManager::getInstance();
        $listSocialPathFull = $componentManager->getComponentDirPath('ListSocial');
        $listSocialPath = str_replace(trailingslashit(get_template_directory()), '', $listSocialPathFull);
        $data['socialLinks'] = array_map(function (array $item) use ($listSocialPath) {
            $item['icon'] = Asset::getContents("{$listSocialPath}Assets/{$item['platform']['value']}.svg");
            return $item;
        }, $data['socialLinks']);
    }

    return $data;
});

Options::addTranslatable('NavigationFooter', [
    [
        'label' => __('Content', 'flynt'),
        'name' => 'contentTab',
        'type' => 'tab',
        'placement' => 'top',
        'endpoint' => 0
    ],
    [
        'label' => __('Text', 'flynt'),
        'name' => 'contentHtml',
        'type' => 'wysiwyg',
        'delay' => 0,
        'media_upload' => 0,
        'required' => 1,
        'toolbar' => 'basic',
        'default_value' => '©&nbsp;' . date_i18n('Y') . ' ' . get_bloginfo('name'),
    ],
    [
        'label' => __('Social Links', 'flynt'),
        'name' => 'socialTab',
        'type' => 'tab',
        'placement' => 'top',
        'endpoint' => 0
    ],
    [
        'label' => __('Social Links', 'flynt'),
        'type' => 'repeater',
        'name' => 'socialLinks',
        'layout' => 'table',
        'button_label' => __('Add Social Link', 'flynt'),
        'sub_fields' => [
            [
                'label' => __('Platform', 'flynt'),
                'name' => 'platform',
                'type' => 'select',
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 1,
                'ajax' => 0,
                'return_format' => 'array',
                'choices' => [
                    'facebook' => 'Facebook',
                    'instagram' => 'Instagram',
                    'tripadvisor' => 'TripAdvisor',
                    'yelp' => 'Yelp',
                    'twitter' => 'Twitter',
                    'youtube' => 'YouTube',
                    'mail' => 'E-Mail',
                    'linkedin' => 'LinkedIn',
                ]
            ],
            [
                'label' => __('URL', 'flynt'),
                'name' => 'url',
                'type' => 'url',
                'required' => 1
            ]
        ]
    ],
    [
        'label' => __('Labels', 'flynt'),
        'name' => 'labelsTab',
        'type' => 'tab',
        'placement' => 'top',
        'endpoint' => 0
    ],
    [
        'label' => '',
        'name' => 'labels',
        'type' => 'group',
        'sub_fields' => [
            [
                'label' => __('Aria Label', 'flynt'),
                'name' => 'ariaLabel',
                'type' => 'text',
                'default_value' => __('Footer Navigation', 'flynt'),
                'required' => 1,
                'wrapper' => [
                    'width' => '50',
                ],
            ],
        ],
    ],
]);
