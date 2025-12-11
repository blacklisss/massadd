<?php

class shopMassaddPlugin extends shopPlugin
{
    public function addItemSidebar()
    {
        return array(
          'sidebar_top_li' => '<li><a href="?plugin=massadd&action=index"><i class="icon16" style="background-image: url(\'' . $this->getPluginStaticUrl() . 'img/massadd.png\'); background-size: 16px 16px;"></i>' . _wp('MassAdd') . '</a></li>',
        );
    }

}
