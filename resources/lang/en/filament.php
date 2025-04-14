<?php

declare(strict_types=1);

/**
 * Translations for MartinPetricko/FilamentDatabaseMail
 */
return [
    'resources' => [
        'mail_templates' => [
            'model_label' => 'Mail',
            'plural_model_label' => 'Mails',

            'form' => [
                'sections' => [
                    'mail' => 'Mail',
                ],

                'fields' => [
                    'name' => 'Name',
                    'name:helper_text' => 'This is internal name not visible to the user',
                    'event' => 'Event',
                    'delay' => 'Delay',
                    'delay:placeholder' => 'e.g. 5 days 12 hours',
                    'delay:helper_text' => 'Sends after :interval',
                    'delay:helper_text:empty' => 'Define delay that the mail should be sent after',
                    'recipients' => 'Recipients',
                    'recipients:helper_text' => 'Select recipients that should receive the mail',
                    'recipients:helper_text:empty' => 'Selected event does not have any recipients',
                    'attachments' => 'Attachments',
                    'attachments:helper_text' => 'Select attachments that should be attached to the mail',
                    'attachments:helper_text:empty' => 'Selected event does not have any attachments',
                    'subject' => 'Subject',
                    'body' => 'Body',
                    'body:helper_text' => 'It is recommended to save your design regularly while editing in order to not loose your changes.',
                ],
            ],

            'table' => [
                'empty_state_heading' => 'No email templates',
                'empty_state_description' => '',

                'groups' => [
                    'event' => 'Event',
                ],

                'columns' => [
                    'name' => 'Name',
                    'event' => 'Event',
                    'delay' => 'Delay',
                    'is_active' => 'Is Active',
                    'created_at' => 'Created At',
                    'updated_at' => 'Updated At',
                ],

                'filters' => [
                    'event' => 'Event',
                    'is_active' => 'Active',
                ],
            ],

            'actions' => [
                'forms' => [
                    'load_template' => [
                        'label' => 'Load Template',
                        'success_notification_title' => 'Template Loaded',

                        'form' => [
                            'fields' => [
                                'source' => 'Source',
                                'source:local:label' => 'Local',
                                'source:unlayer:label' => 'Unlayer',
                                'source:local:description' => 'Load design from mail templates',
                                'source:unlayer:description' => 'Load design from unlayer',
                                'mail_layout_id' => 'Mail Layout',
                                'unlayer_template_id' => 'Unlayer Template',
                            ],
                        ],
                    ],
                ],

                'tables' => [
                    'activate_bulk' => [
                        'label' => 'Activate',
                        'success_notification_title' => 'Activated',
                    ],

                    'deactivate_bulk' => [
                        'label' => 'Deactivate',
                        'success_notification_title' => 'Deactivated',
                    ],

                    'exceptions' => [
                        'label' => 'Exceptions',
                    ],
                ],

                'activate' => [
                    'label' => 'Activate',
                    'success_notification_title' => 'Activated',
                ],

                'deactivate' => [
                    'label' => 'Deactivate',
                    'success_notification_title' => 'Deactivated',
                ],
            ],

            'relation_managers' => [
                'exceptions' => [
                    'title' => 'Exceptions',

                    'infolist' => [
                        'sections' => [
                            'message' => 'Message',
                            'preview' => 'Preview',
                        ],
                    ],

                    'table' => [
                        'columns' => [
                            'message' => 'Message',
                            'created_at' => 'Occured At',
                        ],
                    ],
                ],
            ],
        ],
    ],

    'rules' => [
        'date_interval' => 'The :attribute must be a valid date interval.',
    ],

    'merge_tags' => [
        'rules' => [
            'empty' => 'If Empty',
            'not_empty' => 'If Not Empty',
            'true' => 'If True',
            'false' => 'If False',
            'each' => 'Each',
        ],
    ],
];
