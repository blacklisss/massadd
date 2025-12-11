<?php

/**
 * Created by PhpStorm
 * User: rmjv
 * Date: 19.10.2022
 * Time: 11:35
 */
class shopMassaddPluginBackendSetproductController extends waJsonController
{
    public function execute()
    {
        $err = [];
        $data['type'] = waRequest::post('type', 0, waRequest::TYPE_INT);
        $data['feature'] = waRequest::post('feature', 0, waRequest::TYPE_INT);
        $data['feature_value'] = waRequest::post('feature_value', 0, waRequest::TYPE_INT);
        $data['product_id'] = waRequest::post('product_id', 0, waRequest::TYPE_INT);
        $data['prod_type_id'] = waRequest::post('prod_type_id', 0, waRequest::TYPE_INT);
        $data['brand_ids'] = waRequest::post('brand_ids', [], waRequest::TYPE_ARRAY_INT);

        foreach ($data as $key => $val) {
            if ($key === 'brand_id') {
                continue;
            }

            if ($val === 0) {
                $err[$key] = 'Заполните поле';
            }
        }

        if (!empty($err)) {
            $this->response = json_encode(['status' => 'err', 'err' => $err]);
            return;
        }

        $data['feature_dop'] = waRequest::post('feature_dop', 0, waRequest::TYPE_INT);
        $data['feature_value_dop'] = waRequest::post('feature_value_dop', 0, waRequest::TYPE_INT);

        $product_model = new shopProductModel();
        $product_features_model = new shopProductFeaturesModel();

        $query = "SELECT DISTINCT p.id, p.name, p.sku_id FROM {$product_model->getTableName()} p 
                LEFT JOIN {$product_features_model->getTableName()} pf ON p.id = pf.product_id
                ";

        if (!empty($data['brand_ids'])) {
            $query .= " LEFT JOIN `{$product_features_model->getTableName()}` pf2 ON p.id = pf2.product_id";
        }

        if($data['feature_dop'] > 0 &&  $data['feature_value_dop'] > 0) {
            $query .= " LEFT JOIN `{$product_features_model->getTableName()}` pf3 ON p.id = pf3.product_id";
        }

        $query .= " WHERE p.type_id={$data['type']} AND pf.feature_id = {$data['feature']} AND pf.feature_value_id={$data['feature_value']}";

        if (!empty($data['brand_ids'])) {
            $app_settings_model = new waAppSettingsModel();
            $brand_feature_id = $app_settings_model->get(array('shop', 'massadd'), 'feature_id');
            $query .= " AND pf2.feature_id ={$brand_feature_id} AND pf2.feature_value_id NOT IN (" . join(
                ",",
                $data["brand_ids"]
              ) . ")";
        }

        if($data['feature_dop'] > 0 &&  $data['feature_value_dop'] > 0) {
            $query .= " AND pf3.feature_id = {$data['feature_dop']} AND pf3.feature_value_id={$data['feature_value_dop']}";
        }

        $products = $product_model->query($query)->fetchAll();

        if (!empty($products)) {
            $product = $product_model->getById($data['product_id']);
            $sku_model = new shopProductSkusModel();
            if ($product) {
                foreach ($products as $p) {
                    if ($p['sku_id'] == '') {
                        $sku = $sku_model->getByField("product_id", $p['id']);
                        if (!$sku) {
                            $err[] = $p;
                            continue;
                        }
                        $p['sku_id'] = $sku['id'];
                    }


                    $query = "INSERT INTO `shop_itemsets`
                            (`product_id`, `product_sku_id`, `item_id`, `item_sku_id`, `prod_type_id`) 
                            VALUES(
                                   {$p['id']}, 
                                   {$p['sku_id']},
                                   {$product['id']}, 
                                   {$product['sku_id']}, 
                                   " . ($data['prod_type_id'] == -1 ? 0 : $data['prod_type_id']) . ")";
                    try {
                        $product_model->query($query);
                    } catch (Exception $e) {
                        //$err[] = $e;
                    }
                }
            }
        }

        $this->response = json_encode(['err' => $err]);
    }
}