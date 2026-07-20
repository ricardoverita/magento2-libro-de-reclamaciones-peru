<?php

namespace Vera\LibroReclamaciones\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Reclamation extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('vera_libro_reclamaciones', 'entity_id');
    }
}
