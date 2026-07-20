<?php

namespace Vera\LibroReclamaciones\Ui\Component\Listing;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Vera\LibroReclamaciones\Model\ResourceModel\Reclamation\CollectionFactory;

class DataProvider extends AbstractDataProvider
{
    protected $collection;

    public function __construct(string $name, string $primaryFieldName, string $requestFieldName, CollectionFactory $collectionFactory, array $meta = [], array $data = [])
    {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }
}
