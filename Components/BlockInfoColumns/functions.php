<?php

namespace Flynt\Components\BlockInfoColumns;

function getACFLayout(): array
{
    return [
        'name'       => 'blockInfoColumns',
        'label'      => __('Block: Info Columns', 'flynt'),
        'sub_fields' => [
            [
                'label'     => __('Content', 'flynt'),
                'name'      => 'contentTab',
                'type'      => 'tab',
                'placement' => 'top',
                'endpoint'  => 0,
            ],

            // Column 1 — Info & CTA
            [
                'label'      => __('Column 1 — Info & CTA', 'flynt'),
                'name'       => 'info',
                'type'       => 'group',
                'layout'     => 'block',
                'sub_fields' => [
                    [
                        'label'    => __('Heading', 'flynt'),
                        'name'     => 'heading',
                        'type'     => 'text',
                        'required' => 1,
                    ],
                    [
                        'label' => __('Body Text', 'flynt'),
                        'name'  => 'body',
                        'type'  => 'textarea',
                        'rows'  => 5,
                    ],
                    [
                        'label'         => __('CTA Link', 'flynt'),
                        'name'          => 'link',
                        'type'          => 'link',
                        'return_format' => 'array',
                    ],
                ],
            ],

            // Column 2 — Photo Gallery
            [
                'label'      => __('Column 2 — Photo Gallery', 'flynt'),
                'name'       => 'gallery',
                'type'       => 'group',
                'layout'     => 'block',
                'sub_fields' => [
                    [
                        'label'    => __('Heading', 'flynt'),
                        'name'     => 'heading',
                        'type'     => 'text',
                        'required' => 1,
                    ],
                    [
                        'label'        => __('Images', 'flynt'),
                        'instructions' => __('First image is the thumbnail. All images open in the lightbox.', 'flynt'),
                        'name'         => 'images',
                        'type'         => 'gallery',
                        'min'          => 1,
                        'preview_size' => 'medium',
                        'mime_types'   => 'jpg,jpeg,png,webp',
                        'required'     => 1,
                    ],
                    [
                        'label'         => __('Link Label', 'flynt'),
                        'name'          => 'linkLabel',
                        'type'          => 'text',
                        'default_value' => 'See All Photos',
                    ],
                ],
            ],

            // Column 3 — Schedule
            [
                'label'      => __('Column 3 — Schedule', 'flynt'),
                'name'       => 'schedule',
                'type'       => 'group',
                'layout'     => 'block',
                'sub_fields' => [
                    [
                        'label'    => __('Heading', 'flynt'),
                        'name'     => 'heading',
                        'type'     => 'text',
                        'required' => 1,
                    ],
                    [
                        'label'        => __('Schedule Items', 'flynt'),
                        'name'         => 'items',
                        'type'         => 'repeater',
                        'layout'       => 'table',
                        'min'          => 1,
                        'button_label' => __('Add Item', 'flynt'),
                        'sub_fields'   => [
                            [
                                'label'    => __('Label', 'flynt'),
                                'name'     => 'label',
                                'type'     => 'text',
                                'required' => 1,
                                'wrapper'  => ['width' => '40'],
                            ],
                            [
                                'label'    => __('Times / Details', 'flynt'),
                                'name'     => 'time',
                                'type'     => 'text',
                                'required' => 1,
                                'wrapper'  => ['width' => '60'],
                            ],
                        ],
                    ],
                    [
                        'label'         => __('CTA Link', 'flynt'),
                        'name'          => 'link',
                        'type'          => 'link',
                        'return_format' => 'array',
                    ],
                ],
            ],

            // Column 4 — Contact
            [
                'label'      => __('Column 4 — Contact', 'flynt'),
                'name'       => 'contact',
                'type'       => 'group',
                'layout'     => 'block',
                'sub_fields' => [
                    [
                        'label'    => __('Heading', 'flynt'),
                        'name'     => 'heading',
                        'type'     => 'text',
                        'required' => 1,
                    ],
                    [
                        'label' => __('Phone Number', 'flynt'),
                        'name'  => 'phone',
                        'type'  => 'text',
                    ],
                    [
                        'label'        => __('Description', 'flynt'),
                        'instructions' => __('Short text shown before the CTA link.', 'flynt'),
                        'name'         => 'description',
                        'type'         => 'textarea',
                        'rows'         => 3,
                    ],
                    [
                        'label'         => __('CTA Link', 'flynt'),
                        'name'          => 'link',
                        'type'          => 'link',
                        'return_format' => 'array',
                    ],
                    [
                        'label'        => __('Photo Credits', 'flynt'),
                        'instructions' => __('Optional. e.g. "Photo credits: Jane Doe and John Smith"', 'flynt'),
                        'name'         => 'credits',
                        'type'         => 'text',
                    ],
                ],
            ],

            [
                'label'     => __('Options', 'flynt'),
                'name'      => 'optionsTab',
                'type'      => 'tab',
                'placement' => 'top',
                'endpoint'  => 0,
            ],
            [
                'label'         => __('Reduce Spacing', 'flynt'),
                'name'          => 'halfSpacing',
                'type'          => 'true_false',
                'default_value' => 0,
                'ui'            => 1,
            ],
        ],
    ];
}
