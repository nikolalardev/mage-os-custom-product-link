<?php

declare(strict_types=1);

namespace MageOS\CustomProductLink\Model\ProductLink\CollectionProvider;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ProductLink\CollectionProviderInterface;

class Accessory implements CollectionProviderInterface
{
    protected $accessoryModel;

    public function __construct(
        \MageOS\CustomProductLink\Model\Accessory $accessoryModel
    ) {
        $this->accessoryModel = $accessoryModel;
    }

    /**
     * {@inheritdoc}
     */
    public function getLinkedProducts(Product $product)
    {
        return $this->accessoryModel->getAccessoryProducts($product);
    }
}
