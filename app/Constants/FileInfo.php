<?php

namespace App\Constants;

class FileInfo
{
    public function fileInfo()
    {
        $data['verify'] = [
            'path' => 'verify'
        ];
        $data['default'] = [
            'path' => 'assets/images/default.png',
        ];
        $data['ticket'] = [
            'path' => 'support',
        ];
        $data['logoIcon'] = [
            'path' => 'assets/images/logoIcon',
        ];
        $data['favicon'] = [
            'size' => '128x128',
        ];
        $data['extensions'] = [
            'path' => 'assets/images/extensions',
            'size' => '36x36',
        ];
        $data['seo'] = [
            'path' => 'assets/images/seo',
            'size' => '1180x600',
        ];
        $data['userProfile'] = [
            'path' => 'assets/images/user/profile',
            'size' => '300x300',
        ];
        $data['adminProfile'] = [
            'path' => 'assets/admin/images/profile',
            'size' => '300x300',
        ];

        $data['city'] = [
            'path' => 'assets/admin/images/city',
            'size' => '285x210',
        ];
         $data['all_category'] = [
            'path' => 'assets/admin/images/all_category',
            'size' => '285x210',
        ];


        $data['blog'] = [
            'path' => 'uploads/blogs',
            'size' => '800x600',
        ];

        $data['professionalSkill'] = [
            'path' => 'uploads/professionalSkill',
            'size' => '324x147',
        ];

        $data['service'] = [
            'path' => 'uploads/service',
            'size' => '1320x400',
        ];

        $data['sariCommunityServices'] = [
            'path' => 'uploads/sariCommunityServices',
            'size' => '416x253',
        ];

        $data['clientreview'] = [
            'path' => 'uploads/clientreview',
            'size' => '100x100',
        ];


        $data['development'] = [
            'path' => 'uploads/development',
            'size' => '487x338',
        ];

        $data['workshop'] = [
            'path' => 'uploads/workshop',
            'size' => '487x338',
        ];

        $data['education'] = [
            'path' => 'uploads/education',
            'size' => '487x338',
        ];

        $data['doctor'] = [
            'path' => 'uploads/doctor',
            'size' => '487x338',
        ];
        $data['training'] = [
            'path' => 'uploads/training',
            'size' => '487x338',
        ];
        $data['event'] = [
            'path' => 'uploads/event',
            'size' => '487x338',
        ];

        return $data;
    }

}
