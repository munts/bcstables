<?php

namespace Flynt\Components\BlockTestimonialSlider;

add_filter('Flynt/addComponentData?name=BlockTestimonialSlider', function (array $data): array {
    $data['jsonData'] = [
        'options' => [
            'autoplay'      => !empty($data['options']['autoplay']),
            'autoplaySpeed' => $data['options']['autoplaySpeed'] ?? 5000,
        ],
    ];
    return $data;
});

function getACFLayout(): array
{
    return [
        'name'       => 'blockTestimonialSlider',
        'label'      => __('Block: Testimonial Slider', 'flynt'),
        'sub_fields' => [
            [
                'label'    => __('Content', 'flynt'),
                'name'     => 'contentTab',
                'type'     => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'label'        => __('Heading', 'flynt'),
                'instructions' => __('Optional section heading shown above the slider.', 'flynt'),
                'name'         => 'heading',
                'type'         => 'text',
            ],
            [
                'label'        => __('Testimonials', 'flynt'),
                'name'         => 'testimonials',
                'type'         => 'repeater',
                'layout'       => 'block',
                'min'          => 1,
                'button_label' => __('Add Testimonial', 'flynt'),
                'sub_fields'   => [
                    [
                        'label'         => __('Customer Photo', 'flynt'),
                        'instructions'  => __('Optional. Square or portrait crop works best.', 'flynt'),
                        'name'          => 'image',
                        'type'          => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'thumbnail',
                        'mime_types'    => 'jpg,jpeg,png,webp',
                        'wrapper'       => ['width' => '25'],
                    ],
                    [
                        'label'    => __('Testimonial', 'flynt'),
                        'name'     => 'testimonial',
                        'type'     => 'textarea',
                        'rows'     => 4,
                        'required' => 1,
                        'wrapper'  => ['width' => '50'],
                    ],
                    [
                        'label'        => __('Customer Name', 'flynt'),
                        'instructions' => __('e.g. — Jane D.', 'flynt'),
                        'name'         => 'customerName',
                        'type'         => 'text',
                        'required'     => 1,
                        'wrapper'      => ['width' => '25'],
                    ],
                ],
            ],
            [
                'label'    => __('Options', 'flynt'),
                'name'     => 'optionsTab',
                'type'     => 'tab',
                'placement' => 'top',
                'endpoint' => 0,
            ],
            [
                'label'      => '',
                'name'       => 'options',
                'type'       => 'group',
                'layout'     => 'row',
                'sub_fields' => [
                    [
                        'label'         => __('Enable Autoplay', 'flynt'),
                        'name'          => 'autoplay',
                        'type'          => 'true_false',
                        'default_value' => 0,
                        'ui'            => 1,
                        'wrapper'       => ['width' => '25'],
                    ],
                    [
                        'label'             => __('Autoplay Speed (ms)', 'flynt'),
                        'name'              => 'autoplaySpeed',
                        'type'              => 'number',
                        'min'               => 2000,
                        'step'              => 500,
                        'default_value'     => 5000,
                        'required'          => 1,
                        'wrapper'           => ['width' => '25'],
                        'conditional_logic' => [
                            [
                                [
                                    'fieldPath' => 'autoplay',
                                    'operator'  => '==',
                                    'value'     => 1,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ];
}
