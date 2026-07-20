<?php

namespace Vera\LibroReclamaciones\Model;

use Magento\Framework\Model\AbstractModel;

class Reclamation extends AbstractModel
{
    public const STATUS_NEW = 'new';
    public const STATUS_IN_REVIEW = 'in_review';
    public const STATUS_RESPONDED = 'responded';
    public const STATUS_CLOSED = 'closed';

    public const COMPLAINT = 'complaint';
    public const QUERY = 'query';

    protected function _construct(): void
    {
        $this->_init(ResourceModel\Reclamation::class);
    }

}
