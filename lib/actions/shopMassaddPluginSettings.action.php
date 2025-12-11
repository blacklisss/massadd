<?php

/**
 * Created by PhpStorm
 * User: rmjv
 * Date: 18.10.2022
 * Time: 15:13
 */
class shopMassaddPluginSettingsAction extends waViewAction
{
    public function execute()
    {
        $feature_model = new shopFeatureModel();
        $features = $feature_model->select('*')->order('id DESC')->fetchAll();
        $this->view->assign('features', $features);

        $app_settings_model = new waAppSettingsModel();
        $feature_id = $app_settings_model->get(array('shop', 'textile'), 'feature_id');
        if (!$feature_id) {
            $ids = array('brand', 'manufacturer', 'make');
            foreach ($features as $f) {
                if (in_array($f['code'], $ids)) {
                    $feature_id = $f['id'];
                    break;
                }
            }
        }
        $this->view->assign('feature_id', $feature_id);
    }
}