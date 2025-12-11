<?php

/**
 * Created by PhpStorm
 * User: rmjv
 * Date: 18.10.2022
 * Time: 15:21
 */
class shopMassaddPluginBackendIndexAction extends waViewAction
{
    public function preExecute()
    {
        $this->setLayout(new shopBackendLayout());
        $this->layout->assign('page', 'products');

        $this->getResponse()->addJs('wa-apps/shop/plugins/massadd/js/massadd.backend.js');
        $this->getResponse()->addCss('wa-apps/shop/plugins/massadd/css/backend.css');
        /*$this->plugin = wa('shop')->getPlugin('massadd');
        $this->settings = $this->plugin->getSettings();*/
    }

    public function execute()
    {
        $this->getResponse()->setTitle(_wp('MassAdd'));
        $app_settings_model = new waAppSettingsModel();
        $feature_id = $app_settings_model->get(array('shop', 'massadd'), 'feature_id');

        $type_model = new shopTypeModel();
        $types = $type_model->getAll();

        $feature_model = new shopFeatureModel();
        $features = $feature_model->select('*')->order('name, id DESC')->fetchAll();

        $feature_values_model = new shopFeatureValuesVarcharModel();
        $brands = $feature_values_model->where('feature_id=' . $feature_id)->order('value')->fetchAll();

        $this->view->assign(compact('types'));
        $this->view->assign(compact('features'));
        $this->view->assign(compact('brands'));
        $this->view->assign('csrf', waRequest::cookie('_csrf'));
    }
}