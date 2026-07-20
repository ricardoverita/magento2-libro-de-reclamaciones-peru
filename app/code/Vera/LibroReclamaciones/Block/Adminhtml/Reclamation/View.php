<?php

namespace Vera\LibroReclamaciones\Block\Adminhtml\Reclamation;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Vera\LibroReclamaciones\Helper\Data as ReclamationHelper;
use Vera\LibroReclamaciones\Model\ReclamationFactory;

class View extends Template
{
    private ReclamationFactory $reclamationFactory;
    private ReclamationHelper $helper;
    private ?\Vera\LibroReclamaciones\Model\Reclamation $model = null;

    public function __construct(Context $context, ReclamationFactory $reclamationFactory, ReclamationHelper $helper, array $data = [])
    {
        parent::__construct($context, $data);
        $this->reclamationFactory = $reclamationFactory;
        $this->helper = $helper;
    }

    public function getModel(): \Vera\LibroReclamaciones\Model\Reclamation
    {
        if ($this->model === null) {
            $this->model = $this->reclamationFactory->create()->load((int)$this->getRequest()->getParam('id'));
        }
        return $this->model;
    }

    public function getProviderData(): array
    {
        return $this->helper->getProviderData();
    }

    public function getStatusLabel(string $status): string
    {
        return [
            'new' => (string)__('Nuevo'),
            'in_review' => (string)__('En revisión'),
            'responded' => (string)__('Respondido'),
            'closed' => (string)__('Cerrado'),
        ][$status] ?? $status;
    }

    public function getFormUrl(): string
    {
        return $this->getUrl('verareclamaciones/reclamation/save', ['id' => $this->getModel()->getId()]);
    }

    public function getPrintUrl(): string
    {
        return $this->getUrl('verareclamaciones/reclamation/print', ['id' => $this->getModel()->getId()]);
    }

    public function getPdfUrl(): string
    {
        return $this->getUrl('verareclamaciones/reclamation/exportPdf', ['id' => $this->getModel()->getId()]);
    }

    public function getResponseDateValue(): string
    {
        $value = (string)$this->getModel()->getData('response_date');
        return $value ? substr($value, 0, 10) : '';
    }
}
