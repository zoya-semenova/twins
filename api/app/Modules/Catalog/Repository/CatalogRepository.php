<?php

namespace App\Modules\Catalog\Repository;

use Illuminate\Support\Facades\DB;

class CatalogRepository{

    public function getView(){
        $select = DB::table('cat_view AS v')
                    ->select('v.id',
                            'v.title',
                            'v.name')
                    ->get();

        return $select;
    }

    public function getStatus(){
        $select = DB::table('cat_status AS s')
                    ->select('s.id',
                            's.title',
                            's.name')
                    ->get();

        return $select;
    }

    public function getTags(){
        $select = DB::table('flat_tags AS ft')
                    ->select('ft.id',
                            'ft.title')
                    ->where('ft.use', '=', 'y')
                    ->get();

        return $select;
    }

    public function getEmptyFromFlat(){
        $select = DB::table('cat_chess_empty_flat AS cef')
                    ->select('cef.cat_floor_id',
                            'ef.flat_num',
                            'ef.empty_flat AS empty_flat_left',
                            'ef.empty_flat_right')
                    ->join('cat_empty_flat AS ef', 'ef.cat_chess_empty_flat_id','=', 'cef.id')
                    ->get();
        return $select;
    }


    protected function getCatalogSelect(){
        $select = DB::table('cat_complex AS cc')
                        ->select(
                            'cfa.id',
                            'cc.id AS complex_id',
                            'cc.num AS complex_title',


                            'ct.id AS turn_id',
                            'ct.num AS turn_num',
                            'ct.title AS turn_title',
                            'ct.ready AS turn_ready',

                            'cs.id AS section_id',

                            'cf.id AS floor_id',


                            'cfa.order AS flat_order',
                            'cfa.id AS flat_id',
                            'cfa.num AS flat_num',
                            'cfa.room AS flat_room',
                            'cfa.price AS flat_price',
                            'cfa.price_action AS flat_price_action',
                            'cfa.area AS flat_area',
                            'cv.id AS flat_view_id',
                            'cv.name AS flat_view',
                            'cv.title AS flat_view_title',
                            'cty.id AS flat_type_id',
                            'cty.title AS flat_type',
                            'cst.id AS flat_status_id',
                            'cst.name AS flat_status')
                        ->leftJoin('cat_turn AS ct', 'ct.cat_complex_id','=', 'cc.id')
                        ->leftJoin('cat_section AS cs', 'cs.cat_turn_id','=', 'ct.id')
                        ->leftJoin('cat_floor AS cf', 'cf.cat_section_id','=', 'cs.id')
                        ->join('cat_flat AS cfa', 'cfa.cat_floor_id','=', 'cf.id')
                        ->leftJoin('cat_view AS cv', 'cv.id','=', 'cfa.cat_view_id')
                        ->leftJoin('cat_type AS cty', 'cty.id','=', 'cfa.cat_type_id')
                        ->leftJoin('cat_status AS cst', 'cst.id','=', 'cfa.cat_status_id');

        return $select;
    }

    public function getComplex(){
        $catalogSelect = $this->getCatalogSelect();
        $catalogSelect->addSelect('cc.visual_view_box AS complex_visual_view_box',
                                'fccvi.id AS complex_visual_image_id',
                                'fccvi.name AS complex_visual_image_name',

                                'cc.sub_view_box AS complex_sub_visual_view_box',
                                'fccvs.id AS complex_sub_visual_image_id',
                                'fccvs.name AS complex_sub_visual_image_name',

                                'cc.plan_view_box AS complex_plan_view_box',
                                'fccp.id AS complex_plan_image_id',
                                'fccp.name AS complex_plan_image_name',

                                'cv.block_title AS complex_view_title',
                                'cv.block_link AS complex_view_link',
                                'cv.block_text AS complex_view_text',
                                'cv.block_empty_flat_text AS complex_view_empty_flat_text',
                                'cv.order AS complex_view_order',
                                'fcv.id AS complex_view_image_id',
                                'fcv.name AS complex_view_image_name')

                        ->leftJoin('files AS fccvs', 'fccvs.id','=', 'cc.sub_visual_image')
                        ->leftJoin('files AS fccvi', 'fccvi.id','=', 'cc.visual_image')
                        ->leftJoin('files AS fccp', 'fccp.id','=', 'cc.plan_visual_image')
                        ->leftJoin('files AS fcv', 'fcv.id','=', 'cv.block_image');

        return $catalogSelect;
    }


    public function getTurn(){
        $catalogSelect = $this->getCatalogSelect();
        $catalogSelect->addSelect('ct.plan_path AS turn_plan_path',
                                'ct.image_top_left_x AS turn_image_top_left_x',
                                'ct.image_top_left_y AS turn_image_top_left_y',
                                'ct.image_bottom_right_x AS turn_image_bottom_right_x',
                                'ct.image_bottom_right_y AS turn_image_bottom_right_y',
                                'ct.plan_desc AS turn_plan_desc'
                                );

        return $catalogSelect;
    }


    public function getSection(){
        $catalogSelect = $this->getCatalogSelect();
        $catalogSelect->addSelect(
                                'cs.num AS section_num',
                                'cs.angle AS section_angle',
                                'street_top.title AS section_top_street',
                                'street_right.title AS section_right_street',
                                'street_bottom.title AS section_bottom_street',
                                'street_left.title AS section_left_street',
                                'cf.num AS floor_num',
                                'cf.view_box AS floor_view_box',
                                'cf.visual_path AS floor_visual_path',
                                'cf.plan_path AS floor_sub_visual_path',
                                'ffo.id AS floor_img_id',
                                'ffo.name AS floor_img_name')
                        ->leftJoin('cat_street AS street_top', 'street_top.id','=', 'cs.cat_street_top_id')
                        ->leftJoin('cat_street AS street_right', 'street_right.id','=', 'cs.cat_street_right_id')
                        ->leftJoin('cat_street AS street_bottom', 'street_bottom.id','=', 'cs.cat_street_bottom_id')
                        ->leftJoin('cat_street AS street_left', 'street_left.id','=', 'cs.cat_street_left_id')
                        ->leftJoin('files AS ffo', 'ffo.id','=', 'cf.image');

        return $catalogSelect;
    }

    public function getFlat(){
        $catalogSelect = $this->getCatalogSelect();
        $catalogSelect->addSelect('cs.num AS section_num',
                                'cs.angle AS section_angle',
                                'street_top.title AS section_top_street',
                                'street_right.title AS section_right_street',
                                'street_bottom.title AS section_bottom_street',
                                'street_left.title AS section_left_street',

                                'cf.num AS floor_num',
                                'cf.view_box AS floor_image_viewBox',
                                'fcf.id AS floor_image_id',
                                'fcf.name AS floor_image_name',

                                'cfa.path AS flat_path',


                                'cst.title AS flat_status_title',

                                'f_furniture.id AS flat_furniture_img_id',
                                'f_furniture.name AS flat_furniture_img_name',
                                'f_image_no_furniture.id AS flat_no_furniture_img_id',
                                'f_image_no_furniture.name AS flat_no_furniture_img_name',
                                'ff.id AS flat_feature_id',
                                'ff.title AS flat_feature_title')
                        ->leftJoin('cat_street AS street_top', 'street_top.id','=', 'cs.cat_street_top_id')
                        ->leftJoin('cat_street AS street_right', 'street_right.id','=', 'cs.cat_street_right_id')
                        ->leftJoin('cat_street AS street_bottom', 'street_bottom.id','=', 'cs.cat_street_bottom_id')
                        ->leftJoin('cat_street AS street_left', 'street_left.id','=', 'cs.cat_street_left_id')
                        ->leftJoin('files AS fcf', 'fcf.id','=', 'cf.image')
                        ->leftJoin('files AS f_furniture', 'f_furniture.id','=', 'cfa.image_furniture')
                        ->leftJoin('flat_features_view AS ffv', 'ffv.cat_flat_id','=', 'cfa.id')
                        ->leftJoin('flat_features AS ff', 'ff.id','=', 'ffv.flat_features_id')
                        ->leftJoin('files AS f_image_no_furniture', 'f_image_no_furniture.id','=', 'cfa.image_no_furniture');

        return $catalogSelect;
    }

    public function getFlatCharacteristics(){
        $select = DB::table('section_characteristics AS sc')
                        ->select(
                                'sc.cat_section_id AS section_id',
                                'sc.id AS flat_characteristics_id',
                                'sc.title AS flat_characteristics_title',
                                'sc.value AS flat_characteristics_value',
                                'fsc.id AS flat_characteristics_image_id',
                                'fsc.name AS flat_characteristics_image_name'
                        )
                        ->leftJoin('files AS fsc', 'fsc.id','=', 'sc.image')
                        ->get();
        return $select;
    }

    public function getFlatGroup($request){
        $page = $request->input('page');
        $catalogSelect = $this->getFlat();
        $catalogSelect->addSelect(DB::raw('MIN(cfa.price) AS min_price'));
        return $catalogSelect;
    }

    public function getFloorGroup(){
        $catalogSelect = $this->getFlat();
        $catalogSelect->groupBy('cf.id');

        return $catalogSelect;
    }

    public function getFilterAlias(){
        $select = DB::table('filterAllies')
                    ->get();
        
        return $select;
    }

    public function seoData(){
        $select = DB::table('index_seo')
                    ->select('title')
                    ->orderBy('order')
                    ->first();
        return $select;
    }
}
