<?php

namespace Vera\LibroReclamaciones\Controller\Adminhtml\Reclamation;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\RawFactory;
use Vera\LibroReclamaciones\Helper\Data as ReclamationHelper;
use Vera\LibroReclamaciones\Model\ReclamationFactory;

class PrintAction extends Action
{
    public const ADMIN_RESOURCE = 'Vera_LibroReclamaciones::manage';

    private RawFactory $rawFactory;
    private ReclamationFactory $reclamationFactory;
    private ReclamationHelper $helper;

    public function __construct(Context $context, RawFactory $rawFactory, ReclamationFactory $reclamationFactory, ReclamationHelper $helper)
    {
        parent::__construct($context);
        $this->rawFactory = $rawFactory;
        $this->reclamationFactory = $reclamationFactory;
        $this->helper = $helper;
    }

    public function execute()
    {
        $model = $this->reclamationFactory->create()->load((int)$this->getRequest()->getParam('id'));
        if (!$model->getId()) {
            return $this->rawFactory->create()->setContents('Registro no encontrado.')->setHttpResponseCode(404);
        }

        $provider = $this->helper->getProviderData();
        $esc = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
        $html = '<!doctype html><html><head><meta charset="utf-8"><title>Hoja ' . $esc($model->getData('record_number')) . '</title><style>body{font-family:Arial,sans-serif;font-size:13px;margin:30px}h1{text-align:center;font-size:20px}h2{font-size:14px;background:#eee;padding:7px}.row{margin:7px 0}.label{font-weight:bold}.legal{font-size:11px;margin-top:25px}</style></head><body onload="window.print()">';
        $html .= '<h1>LIBRO DE RECLAMACIONES<br>HOJA DE RECLAMACIÓN</h1><div class="row"><span class="label">N°:</span> ' . $esc($model->getData('record_number')) . ' &nbsp; <span class="label">Fecha:</span> ' . $esc($model->getData('created_at')) . '</div>';
        $html .= '<div class="row"><span class="label">Proveedor:</span> ' . $esc($provider['name']) . ' | <span class="label">RUC:</span> ' . $esc($provider['ruc']) . '<br>' . $esc($provider['address']) . '</div>';
        $html .= '<h2>1. IDENTIFICACIÓN DEL CONSUMIDOR RECLAMANTE</h2><div class="row"><span class="label">Nombre:</span> ' . $esc($model->getData('consumer_firstname') . ' ' . $model->getData('consumer_lastname')) . '</div><div class="row"><span class="label">Documento:</span> ' . $esc($model->getData('document_type') . ' ' . $model->getData('document_number')) . ' | <span class="label">Teléfono:</span> ' . $esc($model->getData('phone')) . ' | <span class="label">Email:</span> ' . $esc($model->getData('email')) . '</div><div class="row"><span class="label">Domicilio:</span> ' . nl2br($esc($model->getData('consumer_address'))) . '</div>';
        $html .= '<h2>2. IDENTIFICACIÓN DEL BIEN CONTRATADO</h2><div class="row"><span class="label">Tipo:</span> ' . $esc($model->getData('item_type')) . ' | <span class="label">Monto:</span> ' . $esc($model->getData('claimed_amount')) . '</div><div class="row"><span class="label">Descripción:</span><br>' . nl2br($esc($model->getData('item_description'))) . '</div>';
        $html .= '<h2>3. DETALLE DE LA RECLAMACIÓN Y PEDIDO DEL CONSUMIDOR</h2><div class="row"><span class="label">Tipo:</span> ' . $esc($model->getData('complaint_type')) . '</div><div class="row"><span class="label">Detalle:</span><br>' . nl2br($esc($model->getData('complaint_detail'))) . '</div><div class="row"><span class="label">Pedido:</span><br>' . nl2br($esc($model->getData('consumer_request'))) . '</div>';
        $html .= '<h2>4. OBSERVACIONES Y ACCIONES ADOPTADAS POR EL PROVEEDOR</h2><div class="row">' . nl2br($esc($model->getData('provider_actions'))) . '</div><p class="legal">La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para presentar una denuncia ante el INDECOPI.<br>El proveedor debe responder en un plazo no mayor a quince (15) días hábiles, el cual es improrrogable.</p></body></html>';
        return $this->rawFactory->create()->setContents($html);
    }
}
