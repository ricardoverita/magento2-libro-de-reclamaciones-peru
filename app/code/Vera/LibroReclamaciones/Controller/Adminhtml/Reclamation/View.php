<?php

namespace Vera\LibroReclamaciones\Controller\Adminhtml\Reclamation;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\PageFactory;
use Vera\LibroReclamaciones\Model\ReclamationFactory;

class View extends Action
{
    public const ADMIN_RESOURCE = 'Vera_LibroReclamaciones::manage';

    private PageFactory $resultPageFactory;
    private ReclamationFactory $reclamationFactory;

    public function __construct(Context $context, PageFactory $resultPageFactory, ReclamationFactory $reclamationFactory)
    {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->reclamationFactory = $reclamationFactory;
    }

    public function execute()
    {
        $model = $this->reclamationFactory->create()->load((int)$this->getRequest()->getParam('id'));
        if (!$model->getId()) {
            $this->messageManager->addErrorMessage(__('El registro no existe.'));
            return $this->_redirect('*/*/index');
        }

        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('Vera_LibroReclamaciones::listing');
        $page->getConfig()->getTitle()->prepend(__('Detalle %1', $model->getData('record_number')));
        return $page;
    }
}
