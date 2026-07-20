<?php

namespace Vera\LibroReclamaciones\Controller\Adminhtml\Reclamation;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Response\Http\FileFactory;
use Vera\LibroReclamaciones\Helper\Data as ReclamationHelper;
use Vera\LibroReclamaciones\Model\ReclamationFactory;

class ExportPdf extends Action
{
    public const ADMIN_RESOURCE = 'Vera_LibroReclamaciones::export';

    private FileFactory $fileFactory;
    private ReclamationFactory $reclamationFactory;
    private ReclamationHelper $helper;

    public function __construct(Context $context, FileFactory $fileFactory, ReclamationFactory $reclamationFactory, ReclamationHelper $helper)
    {
        parent::__construct($context);
        $this->fileFactory = $fileFactory;
        $this->reclamationFactory = $reclamationFactory;
        $this->helper = $helper;
    }

    public function execute()
    {
        $model = $this->reclamationFactory->create()->load((int)$this->getRequest()->getParam('id'));
        if (!$model->getId()) {
            $this->messageManager->addErrorMessage(__('El registro no existe.'));
            return $this->_redirect('*/*/index');
        }

        $provider = $this->helper->getProviderData();
        $pdf = new \Zend_Pdf();
        $page = $pdf->newPage(\Zend_Pdf_Page::SIZE_A4);
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_HELVETICA);
        $page->setFont($font, 10);
        $y = 800;
        $write = static function ($page, string $label, string $value, &$y) use ($font): void {
            $page->drawText($label . ': ' . self::pdfText($value), 45, $y, 'UTF-8');
            $y -= 16;
            if ($y < 60) { $page = null; }
        };
        $page->setFont($font, 15);
        $page->drawText('LIBRO DE RECLAMACIONES - HOJA DE RECLAMACIÓN', 45, $y, 'UTF-8');
        $y -= 30;
        $page->setFont($font, 10);
        $write($page, 'Número', (string)$model->getData('record_number'), $y);
        $write($page, 'Fecha', (string)$model->getData('created_at'), $y);
        $write($page, 'Proveedor', (string)$provider['name'] . ' | RUC ' . $provider['ruc'], $y);
        $write($page, 'Domicilio proveedor', (string)$provider['address'], $y);
        $y -= 8;
        foreach ([
            'Consumidor' => $model->getData('consumer_firstname') . ' ' . $model->getData('consumer_lastname'),
            'Documento' => $model->getData('document_type') . ' ' . $model->getData('document_number'),
            'Domicilio' => $model->getData('consumer_address'),
            'Teléfono / Email' => $model->getData('phone') . ' / ' . $model->getData('email'),
            'Bien contratado' => $model->getData('item_type') . ' - ' . $model->getData('item_description'),
            'Monto reclamado' => (string)$model->getData('claimed_amount'),
            'Tipo' => $model->getData('complaint_type'),
            'Detalle' => $model->getData('complaint_detail'),
            'Pedido' => $model->getData('consumer_request'),
            'Acciones del proveedor' => $model->getData('provider_actions'),
            'Estado' => $model->getData('status'),
        ] as $label => $value) {
            $write($page, $label, (string)$value, $y);
        }
        $page->drawText('El proveedor debe responder en un plazo no mayor a quince (15) días hábiles.', 45, max(40, $y - 10), 'UTF-8');
        return $this->fileFactory->create('hoja-' . $model->getData('record_number') . '.pdf', $pdf->render(), DirectoryList::VAR_DIR, 'application/pdf');
    }

    private static function pdfText(string $value): string
    {
        return substr(preg_replace('/\s+/', ' ', $value), 0, 115);
    }
}
