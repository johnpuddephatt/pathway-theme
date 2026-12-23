<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;


Container::make('post_meta', 'Case study details')
    ->where('post_type', '=', 'case_study')
    ->set_context('side')
    ->add_fields([
        // Labels are used as the stored values so they display as-is in the admin list.
        Field::make('select', 'type', 'Type')
            ->set_options([
                '' => 'Select a type',
                'Needs assessment' => 'Needs assessment',
                'Consultancy' => 'Consultancy',
                'Patient story' => 'Patient story',
            ]),
    ]);
