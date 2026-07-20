<?php

namespace Vera\LibroReclamaciones\Controller\Adminhtml\Reclamation;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Response\Http\FileFactory;
use Vera\LibroReclamaciones\Model\ResourceModel\Reclamation\CollectionFactory;

class ExportCsv extends Action
{
    public const ADMIN_RESOURCE = 'Vera_LibroReclamaciones::export';

    private FileFactory $fileFactory;
    private CollectionFactory $collectionFactory;

    public function __construct(Context $context, FileFactory $fileFactory, CollectionFactory $collectionFactory)
    {
        parent::__construct($context);
        $this->fileFactory = $fileFactory;
        $this->collectionFactory = $collectionFactory;
    }

    public function execute()
    {
        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['Número', 'Fecha', 'Consumidor', 'Documento', 'Email', 'Tipo', 'Bien', 'Monto', 'Estado', 'Detalle', 'Pedido', 'Acciones del proveedor']);
        foreach ($this->collectionFactory->create() as $item) {
            fputcsv($handle, [
                $item->getData('record_number'), $item->getData('created_at'),
                $item->getData('consumer_firstname') . ' ' . $item->getData('consumer_lastname'),
                $item->getData('document_type') . ' ' . $item->getData('document_number'), $item->getData('email'),
                $item->getData('complaint_type'), $item->getData('item_description'), $item->getData('claimed_amount'),
                $item->getData('status'), $item->getData('complaint_detail'), $item->getData('consumer_request'), $item->getData('provider_actions')
            ]);
        }
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        return $this->fileFactory->create('libro-reclamaciones.csv', "\xEF\xBB\xBF" . $content, DirectoryList::VAR_DIR, 'text/csv');
    }
}
