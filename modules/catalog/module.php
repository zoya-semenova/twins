<?php

use PCG\updater\UpdaterUri;

$this->testEngine();

$mod_path = $engine_path.'/modules/catalog/';

$catalogModel = new dataModel($db, [

    /**
     * Комплекс
     */
    'cat_complex' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'num' => ['type' => 'varchar'],

        'date_end' => ['type'=>'datetime'],
        'text' => ['type' => 'text'],
        'link' => ['type' => 'varchar'],

        'image' => ['type' => 'image'],
        'image_tablet' => ['type' => 'image'],
        'image_mobile' => ['type' => 'image'],

        'visual_view_box' => ['type' => 'varchar'],
        'visual_image' => ['type' => 'image'],

        'sub_view_box' => ['type' => 'varchar'],
        'sub_visual_image' => ['type' => 'image'],

        'plan_view_box' => ['type' => 'varchar'],
        'plan_visual_image' => ['type' => 'image'],

        'longitude' => ['type'=>'varchar'],
        'latitude' => ['type'=>'varchar'],
        'zoom' => ['type'=>'varchar'],

        'presentation'=>['type'=>'file'],

        'order' => ['type' => 'int'],
    ],


    /**
     * Очереди (Секции)
     */
    'cat_turn' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'num' => ['type' => 'varchar'],
        'title' => ['type' => 'varchar'],
        'ready' => ['type' => 'date'],
        'plan_path' => ['type' => 'textarea'],
        'image_top_left_x' => ['type' => 'varchar'],
        'image_top_left_y' => ['type' => 'varchar'],
        'image_bottom_right_x' => ['type' => 'varchar'],
        'image_bottom_right_y' => ['type' => 'varchar'],
        'cat_complex_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_complex',
                'field' => 'id',
                'title' => 'num',
            ]
        ],
        'plan_desc' => ['type' => 'text'],
    ],


/*     'turn_crm' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'cat_turn_id' => [
          'type' => 'int',
          'assoc' => [
              'table' => 'cat_turn',
              'field' => 'id',
              'title' => 'num',
          ],
      ],
      'cat_view_id' => [
        'type' => 'int',
        'assoc' => [
            'table' => 'cat_view',
            'field' => 'id',
            'title' => 'title',
        ],
      ],
      'crm' => ['type' => 'varchar'],
      'order' => ['type' => 'int'],
    ], */

    'cat_section' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'num' => ['type' => 'varchar'],
        'cat_turn_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_turn',
                'field' => 'id',
                'title' => 'num',
            ]
        ],
        'angle' => ['type' => 'varchar'],

        'cat_street_top_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_street',
                'field' => 'id',
                'title' => 'title',
            ]
        ],
        'cat_street_right_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_street',
                'field' => 'id',
                'title' => 'title',
            ]
        ],
        'cat_street_bottom_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_street',
                'field' => 'id',
                'title' => 'title',
            ]
        ],
        'cat_street_left_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_street',
                'field' => 'id',
                'title' => 'title',
            ]
        ],
    ],

    'section_characteristics' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'title' => ['type' => 'varchar'],
      'value' => ['type' => 'varchar'],
      'image' => ['type' => 'image'],
      'order' => ['type' => 'int'],
      'cat_section_id' => [
          'type' => 'int',
          'assoc' => [
              'table' => 'cat_section',
              'field' => 'id',
              'title' => 'num',
          ],
      ],
    ],

    'cat_floor' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'num' => ['type' => 'varchar'],
        'cat_section_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_section',
                'field' => 'id',
                'title' => 'num',
            ]
        ],
        'visual_path' => ['type' => 'textarea'],
        'plan_path' => ['type' => 'textarea'],

        'view_box' => ['type' => 'varchar'],
        'image' => ['type' => 'image'],

    ],

    'cat_flat' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'num' => ['type' => 'varchar'],

        'cat_floor_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_floor',
                'field' => 'id',
                'title' => 'num',
            ]
        ],
        'cat_view_id' => [
          'type' => 'int',
          'assoc' => [
              'table' => 'cat_view',
              'field' => 'id',
              'title' => 'title',
          ]
        ],
        'cat_type_id' => [
          'type' => 'int',
          'assoc' => [
              'table' => 'cat_type',
              'field' => 'id',
              'title' => 'title',
          ]
        ],
        'cat_status_id' => [
            'type' => 'int',
            'assoc' => [
                'table' => 'cat_status',
                'field' => 'id',
                'title' => 'title',
            ]
        ],

        'area' => ['type' => 'varchar'],
        'room' => ['type' => 'varchar', 'default' => '0'],
        'price' => ['type' => 'int'],
        'price_action'=>['type'=>'int'],

        'path' => ['type' => 'textarea'],

        'image_no_furniture' => ['type' => 'image'],
        'image_furniture' => ['type' => 'image'],
        'crm' => ['type' => 'varchar'],
        'order' => ['type' => 'int'],
    ],

    'cat_view' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'name' => ['type' => 'varchar'],
        'title' => ['type' => 'varchar'],
        'block_title' => ['type' => 'varchar'],
        'block_link' => ['type' => 'varchar'],
        'block_text' => ['type' => 'text'],
        'block_empty_flat_text' => ['type' => 'text'],
        'block_image' => ['type' => 'image'],
        'crm' => ['type' => 'varchar'],
        'order' => ['type' => 'int']
    ],

    'cat_street' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
    ],

    'cat_status' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'name' => ['type' => 'varchar'],
        'title' => ['type' => 'varchar'],
    ],

    'cat_type' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'title' => ['type' => 'varchar'],
      'cat_section_id' => [
        'type' => 'int',
        'assoc' => [
            'table' => 'cat_section',
            'field' => 'id',
            'title' => 'num',
        ]
      ],
  ],

    'flat_features_view' => [
        'id' => ['type' => 'int', 'key' => 'primary'],

        'cat_flat_id' => ['type'=>'int', 'assoc' => [
            'table' => 'cat_flat',
            'field' => 'id',
            'title' => 'num',
        ]],
        'flat_features_id' => ['type'=>'int', 'assoc' => [
            'table' => 'flat_features',
            'field' => 'id',
            'title' => 'title',
        ]],
        'order' => ['type'=>'int'],
    ],

    'flat_features' => [
        'id' => ['type' => 'int', 'key' => 'primary'],
        'title' => ['type' => 'varchar'],
        'order' => ['type'=>'int'],
    ],


    /**
     * Пустоты в шахматке
    */
    'cat_chess_empty_flat' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'cat_floor_id' => [
          'type' => 'int',
          'assoc' => [
              'table' => 'cat_floor',
              'field' => 'id',
              'title' => 'num',
          ],
      ],
      'order' => ['type' => 'int'],
    ],

    'cat_empty_flat' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'cat_chess_empty_flat_id' => [
          'type' => 'int',
          'assoc' => [
              'table' => 'cat_chess_empty_flat',
              'field' => 'id',
              'title' => 'floor_id',
          ],
      ],
      'flat_num' => ['type' => 'varchar'],
      'empty_flat_right' => ['type' => 'varchar'],
      'empty_flat' => ['type' => 'varchar'],
      'order' => ['type' => 'int'],
    ],

    'turn_crm' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'cat_turn_id' => [
          'type' => 'int',
          'assoc' => [
              'table' => 'cat_turn',
              'field' => 'id',
              'title' => 'num',
          ],
      ],
      'cat_view_id' => [
        'type' => 'int',
        'assoc' => [
            'table' => 'cat_view',
            'field' => 'id',
            'title' => 'title',
        ],
      ],
      'crm' => ['type' => 'varchar'],
      'order' => ['type' => 'int'],
    ],

    'cat_complex_shield' => [
      'id' => ['type' => 'int', 'key' => 'primary'],
      'title' => ['type' => 'varchar'],
      'cat_complex_id' => [
        'type' => 'int',
        'assoc' => [
            'table' => 'cat_complex',
            'field' => 'id',
            'title' => 'num',
        ],
      ],
      'order' => ['type'=>'int'],
    ],

]);

$catalogModel->checkStucture();


if (!defined('ADMIN_PANEL')) {
    if (empty($section['appointment'])) {
        $this->getRouter()->addIncludeRule('', 'public/complex');
      } else {
          $this->getRouter()->addIncludeRule('', 'public/'.$section['appointment']);
      }

      $this->getRouter()->addIncludeRule('?i', 'cat_floor:id', 'public/floor');
      $this->getRouter()->addIncludeRule('?i/?i', 'cat_floor:id', 'cat_flat:id', 'public/flat');

      $this->getRouter()->addIncludeRule('?i/?i/pdf', 'cat_floor:id', 'cat_flat:id', 'public/pdf');
      $this->getRouter()->addIncludeRule('?i/?i/pdf-page', 'cat_floor:id', 'cat_flat:id', 'public/pdf-page');
}

$rule = $this->getRouter()->getRule($mod_path);
include $rule['action'];
