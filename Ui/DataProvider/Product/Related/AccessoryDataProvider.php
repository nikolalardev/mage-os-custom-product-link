<?php

declare(strict_types=1);

namespace MageOS\CustomProductLink\Ui\DataProvider\Product\Related;

use Magento\Catalog\Ui\DataProvider\Product\Related\AbstractDataProvider;
use MageOS\CustomProductLink\Ui\DataProvider\Product\Form\Modifier\Accessory;

class AccessoryDataProvider extends AbstractDataProvider
{
    protected function getLinkType()
    {
        return Accessory::DATA_SCOPE_ACCESSORY;
    }
}
