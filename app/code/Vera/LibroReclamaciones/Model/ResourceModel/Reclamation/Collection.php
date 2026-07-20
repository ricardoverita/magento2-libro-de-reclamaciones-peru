<?php

namespace Vera\LibroReclamaciones\Model\ResourceModel\Reclamation;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'entity_id';

    protected function _construct(): void
    {
        $this->_init(\Vera\LibroReclamaciones\Model\Reclamation::class, \Vera\LibroReclamaciones\Model\ResourceModel\Reclamation::class);
    }
}
