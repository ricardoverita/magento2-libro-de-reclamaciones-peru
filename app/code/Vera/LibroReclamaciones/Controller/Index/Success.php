<?php

namespace Vera\LibroReclamaciones\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Vera\LibroReclamaciones\Helper\Data as ReclamationHelper;

class Success extends Action
{
    private ReclamationHelper $reclamationHelper;

    public function __construct(Context $context, ReclamationHelper $reclamationHelper)
    {
        parent::__construct($context);
        $this->reclamationHelper = $reclamationHelper;
    }

    public function execute()
    {
        if (!$this->reclamationHelper->isEnabled()) {
            return $this->resultFactory->create(ResultFactory::TYPE_REDIRECT)->setPath('noroute');
        }

        return $this->resultFactory->create(ResultFactory::TYPE_PAGE);
    }
}
