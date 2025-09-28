<?php

namespace App\Modules\Contacts\Repository;

use Illuminate\Support\Facades\DB;

class ContactRepository{

    public function getContactList(){
        $select = DB::table('contacts AS c')
                    ->select('c.id',
                            'c.title',
                            'c.address',
                            'c.link_map',
                            'w.id AS days_id',
                            'w.days AS days',
                            'w.time AS time',
                            'p.id AS phone_id',
                            'p.title AS phone',
                            'e.id AS email_id',
                            'e.title AS email',
                            'e.office AS email_title')
                    ->leftJoin('contacts_work_days AS w', 'w.contact_id', '=', 'c.id')
                    ->leftJoin('contacts_phones AS p', 'p.contact_id', '=', 'c.id')
                    ->leftJoin('contacts_email AS e', 'e.contact_id', '=', 'c.id');
        return $select;
    }

    public function getSocialList(){
        $select = DB::table('social_networks AS s')
                    ->select('s.id',
                            's.title',
                            's.link',
                            'fl.id AS icon_id',
                            'fl.name AS icon_name',
                            'fll.id AS icon_light_id',
                            'fll.name AS icon_light_name')
                    ->leftJoin('files AS fl', 'fl.id', '=', 's.icon_dark')
                    ->leftJoin('files AS fll', 'fll.id', '=', 's.icon_light')
                    ->orderBy('s.order')
                    ->get();
        return $select;
    }
}
