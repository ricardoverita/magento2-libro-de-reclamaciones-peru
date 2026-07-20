<?php

namespace Vera\LibroReclamaciones\Controller\Index;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Area\Area;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Vera\LibroReclamaciones\Helper\Data as ReclamationHelper;
use Vera\LibroReclamaciones\Model\ReclamationFactory;

class Post extends Action implements HttpPostActionInterface
{
    private ReclamationFactory $reclamationFactory;
    private CustomerSession $customerSession;
    private ReclamationHelper $reclamationHelper;
    private TransportBuilder $transportBuilder;
    private ScopeConfigInterface $scopeConfig;
    private StoreManagerInterface $storeManager;

    public function __construct(
        Context $context,
        ReclamationFactory $reclamationFactory,
        CustomerSession $customerSession,
        ReclamationHelper $reclamationHelper,
        TransportBuilder $transportBuilder,
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager
    ) {
        parent::__construct($context);
        $this->reclamationFactory = $reclamationFactory;
        $this->customerSession = $customerSession;
        $this->reclamationHelper = $reclamationHelper;
        $this->transportBuilder = $transportBuilder;
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
    }

    public function execute(): Redirect
    {
        $result = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();
        unset($data['form_key']);

        try {
            if (!$this->reclamationHelper->isEnabled()) {
                throw new LocalizedException(__('El Libro de Reclamaciones no está habilitado.'));
            }

            $required = [
                'consumer_firstname', 'consumer_lastname', 'document_type', 'document_number',
                'consumer_address', 'phone', 'email', 'item_type', 'item_description',
                'complaint_type', 'complaint_detail', 'consumer_request'
            ];
            foreach ($required as $field) {
                if (trim((string)($data[$field] ?? '')) === '') {
                    throw new LocalizedException(__('Completa todos los campos obligatorios.'));
                }
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                throw new LocalizedException(__('Ingresa un correo electrónico válido.'));
            }
            if (empty($data['privacy_accept'])) {
                throw new LocalizedException(__('Debes aceptar la declaración y la política de privacidad.'));
            }
            if (!in_array($data['document_type'], ['DNI', 'CE', 'PASSPORT', 'OTHER'], true)) {
                throw new LocalizedException(__('El tipo de documento no es válido.'));
            }
            if (!in_array($data['item_type'], ['product', 'service'], true)) {
                throw new LocalizedException(__('El tipo de bien contratado no es válido.'));
            }
            if (!in_array($data['complaint_type'], ['complaint', 'query'], true)) {
                throw new LocalizedException(__('El tipo de reclamación no es válido.'));
            }

            $model = $this->reclamationFactory->create();
            $model->addData([
                'customer_id' => $this->customerSession->isLoggedIn() ? (int)$this->customerSession->getCustomerId() : null,
                'order_increment_id' => trim((string)($data['order_increment_id'] ?? '')) ?: null,
                'consumer_firstname' => trim((string)$data['consumer_firstname']),
                'consumer_lastname' => trim((string)$data['consumer_lastname']),
                'document_type' => $data['document_type'],
                'document_number' => trim((string)$data['document_number']),
                'consumer_address' => trim((string)$data['consumer_address']),
                'phone' => trim((string)$data['phone']),
                'email' => trim((string)$data['email']),
                'is_minor' => !empty($data['is_minor']) ? 1 : 0,
                'parent_name' => trim((string)($data['parent_name'] ?? '')) ?: null,
                'item_type' => $data['item_type'],
                'item_description' => trim((string)$data['item_description']),
                'claimed_amount' => ($data['claimed_amount'] ?? '') !== '' ? (float)$data['claimed_amount'] : null,
                'complaint_type' => $data['complaint_type'],
                'complaint_detail' => trim((string)$data['complaint_detail']),
                'consumer_request' => trim((string)$data['consumer_request']),
                'status' => 'new',
            ]);
            $model->save();
            $model->setData('record_number', sprintf('%09d-%s', $model->getId(), date('Y')));
            $model->save();

            $this->sendEmails($model);
            $this->customerSession->setReclamationFormData(null);
            $this->customerSession->setReclamationSuccessNumber($model->getData('record_number'));
            return $result->setPath('libro-de-reclamaciones/index/success');
        } catch (LocalizedException $exception) {
            $this->customerSession->setReclamationFormData($data);
            $this->messageManager->addErrorMessage($exception->getMessage());
        } catch (\Throwable $exception) {
            $this->customerSession->setReclamationFormData($data);
            $this->messageManager->addErrorMessage(__('No fue posible registrar tu reclamación. Intenta nuevamente.'));
        }

        return $result->setPath('libro-de-reclamaciones/index/index');
    }

    private function sendEmails($model): void
    {
        $storeId = (int)$this->storeManager->getStore()->getId();
        $sender = (string)$this->scopeConfig->getValue(ReclamationHelper::XML_PATH_SENDER, ScopeInterface::SCOPE_STORE, $storeId);
        $sender = $sender ?: 'general';
        $vars = ['reclamation' => $model, 'provider' => $this->reclamationHelper->getProviderData($storeId)];

        if ($this->scopeConfig->isSetFlag(ReclamationHelper::XML_PATH_CUSTOMER_EMAIL, ScopeInterface::SCOPE_STORE, $storeId)) {
            $this->transportBuilder->setTemplateIdentifier('vera_reclamation_customer')
                ->setTemplateOptions(['area' => Area::AREA_FRONTEND, 'store' => $storeId])
                ->setTemplateVars($vars)
                ->setFromByScope($sender, $storeId)
                ->addTo($model->getData('email'), $model->getData('consumer_firstname'))
                ->getTransport()->sendMessage();
        }

        $adminEmail = (string)$this->scopeConfig->getValue(ReclamationHelper::XML_PATH_ADMIN_RECIPIENT, ScopeInterface::SCOPE_STORE, $storeId);
        if ($adminEmail && $this->scopeConfig->isSetFlag(ReclamationHelper::XML_PATH_ADMIN_EMAIL, ScopeInterface::SCOPE_STORE, $storeId)) {
            $this->transportBuilder->setTemplateIdentifier('vera_reclamation_admin')
                ->setTemplateOptions(['area' => Area::AREA_ADMINHTML, 'store' => $storeId])
                ->setTemplateVars($vars)
                ->setFromByScope($sender, $storeId)
                ->addTo($adminEmail)
                ->getTransport()->sendMessage();
        }
    }
}
