<?php

namespace Vera\LibroReclamaciones\Controller\Adminhtml\Reclamation;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'Vera_LibroReclamaciones::manage';

    private PageFactory $resultPageFactory;

    public function __construct(Context $context, PageFactory $resultPageFactory)
    {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute()
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('Vera_LibroReclamaciones::listing');
        $page->getConfig()->getTitle()->prepend(__('Libro de Reclamaciones'));
        return $page;
    }
}
