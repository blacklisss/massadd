<?php

/**
 * Created by PhpStorm
 * User: rmjv
 * Date: 18.10.2022
 * Time: 17:28
 */
class shopMassaddPluginBackendGetfeaturevalueController extends waJsonController
{
    public function execute()
    {
        $feature_id = waRequest::post('feature_id', '0', waRequest::TYPE_INT);

        $feature_model = new shopFeatureModel();
        $feature = $feature_model->getById($feature_model->escape($feature_id));

        switch ($feature['type']) {
            case 'dimension.length':
                $model = new shopFeatureValuesDimensionModel();
                break;
            case 'double':
                $model = new shopFeatureValuesDoubleModel();
                break;
            default:
                $model = new shopFeatureValuesVarcharModel();
        }

        $values = $model->where("feature_id=".$feature_id)->order('value')->fetchAll();
        $tmp = [];
        foreach ($values as $v) {
            $tmp[] = $v;
        }
        $this->response = json_encode($tmp);
    }
}