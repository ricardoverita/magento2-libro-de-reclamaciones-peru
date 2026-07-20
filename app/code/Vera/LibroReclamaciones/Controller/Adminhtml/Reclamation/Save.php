<?php

namespace Vera\LibroReclamaciones\Controller\Adminhtml\Reclamation;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Vera\LibroReclamaciones\Model\ReclamationFactory;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'Vera_LibroReclamaciones::manage';

    private ReclamationFactory $reclamationFactory;
    public function __construct(Context $context, ReclamationFactory $reclamationFactory)
    {
        parent::__construct($context);
        $this->reclamationFactory = $reclamationFactory;
    }

    public function execute()
    {
        $id = (int)$this->getRequest()->getParam('id');
        $model = $this->reclamationFactory->create()->load($id);
        if (!$model->getId()) {
            $this->messageManager->addErrorMessage(__('El registro no existe.'));
            return $this->_redirect('*/*/index');
        }

        $status = (string)$this->getRequest()->getParam('status');
        $validStatuses = ['new', 'in_review', 'responded', 'closed'];
        if (!in_array($status, $validStatuses, true)) {
            $this->messageManager->addErrorMessage(__('El estado no es válido.'));
            return $this->_redirect('*/*/view', ['id' => $id]);
        }

        $model->setData('status', $status);
        $model->setData('provider_actions', trim((string)$this->getRequest()->getParam('provider_actions')) ?: null);
        $responseDate = trim((string)$this->getRequest()->getParam('response_date'));
        $model->setData('response_date', $responseDate ? $responseDate . ' 00:00:00' : null);
        try {
            $model->save();
            $this->messageManager->addSuccessMessage(__('El registro fue actualizado.'));
        } catch (\Throwable $exception) {
            $this->messageManager->addErrorMessage(__('No fue posible actualizar el registro.'));
        }

        return $this->_redirect('*/*/view', ['id' => $id]);
    }
}
