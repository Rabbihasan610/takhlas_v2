<?php

namespace App\Constants;

class Menu
{
    public static function all()
    {
        $menus = [
            'admin' => [
                [
                    "name" => "Education and Resource",
                    "url" => "admin.educations.index",
                    "icon" => "fas fa-cab",
                    "subs" => [
                        [
                            "name" => "Ctagories",
                            "url" => "admin.education-categories.index",
                        ],
                        [
                            "name" => "educations",
                            "url" => "admin.educations.index",
                        ]
                    ]
                ],
                [
                    "name" => "Research and Development",
                    "url" => "admin.developments.index",
                    "icon" => "fas fa-cab",
                    "subs" => [
                        [
                            "name" => "Ctagories",
                            "url" => "admin.development-categories.index",
                        ],
                        [
                            "name" => "Developments",
                            "url" => "admin.developments.index",
                        ]
                    ]
                ],
                [
                    "name" => "Workshops",
                    "url" => "admin.workshops.index",
                    "icon" => "fas fa-cab",
                    "subs" => [
                        [
                            "name" => "Workshops",
                            "url" => "admin.workshops.index",
                        ],
                        [
                            "name" => "Workshop Create",
                            "url" => "admin.workshops.create",
                        ]
                    ]
                ],
                [
                    "name" => "Services",
                    "url" => "admin.services.index",
                    "icon" => "fas fa-cab",
                    "subs" => [
                        [
                            "name" => "Services",
                            "url" => "admin.services.index",
                        ],
                        [
                            "name" => "Service Categories",
                            "url" => "admin.service_categories.index",
                        ]
                    ]
                ],
                [
                    "name" => "Requests",
                    "url" => "admin.membership.index",
                    "icon" => "fa fa-shopping-bag",
                    "subs" => [
                        [
                            "name" => "All Requests",
                            "url" => "admin.submitrequest.index",
                        ],
                    ]
                ],
                [
                    "name" => "Doctors",
                    "url" => "admin.doctor.index",
                    "icon" => "fas fa-cab",
                    "subs" => [
                        [
                            "name" => "Doctors",
                            "url" => "admin.doctor.index",
                        ],
                        [
                            "name" => "Doctor Category",
                            "url" => "admin.doctor_category.index",
                        ]
                    ]
                ],
                [
                    "name" => "Training",
                    "url" => "admin.training.index",
                    "icon" => "fas fa-cab",
                    "subs" => [
                        [
                            "name" => "Training",
                            "url" => "admin.training.index",
                        ],
                        [
                            "name" => "Training Category",
                            "url" => "admin.training_category.index",
                        ]
                    ]
                ],
                [
                    "name" => "Event",
                    "url" => "admin.event.index",
                    "icon" => "fas fa-cab",
                    "subs" => [
                        [
                            "name" => "Event",
                            "url" => "admin.event.index",
                        ],
                        [
                            "name" => "Event Category",
                            "url" => "admin.event_category.index",
                        ]
                    ]
                ],
            ]
        ];

        return $menus;
    }

    public static function getMenu($menu)
    {
        return self::all()[$menu];
    }
}
