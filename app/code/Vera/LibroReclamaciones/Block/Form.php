<?php

namespace Vera\LibroReclamaciones\Block;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\View\Element\Template;
use Vera\LibroReclamaciones\Helper\Data as ReclamationHelper;

class Form extends Template
{
    private CustomerSession $customerSession;
    private ReclamationHelper $reclamationHelper;

    public function __construct(
        Template\Context $context,
        CustomerSession $customerSession,
        ReclamationHelper $reclamationHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
        $this->reclamationHelper = $reclamationHelper;
    }

    public function getFormAction(): string
    {
        return $this->getUrl('libro-de-reclamaciones/index/post');
    }

    public function getFormValue(string $field): string
    {
        $posted = $this->customerSession->getReclamationFormData();
        if (is_array($posted) && array_key_exists($field, $posted)) {
            return (string)$posted[$field];
        }

        if (!$this->customerSession->isLoggedIn()) {
            return '';
        }

        $customer = $this->customerSession->getCustomer();
        $values = [
            'consumer_firstname' => (string)$customer->getFirstname(),
            'consumer_lastname' => (string)$customer->getLastname(),
            'email' => (string)$customer->getEmail(),
            'document_number' => (string)$customer->getTaxvat(),
        ];

        $address = $customer->getDefaultBillingAddress();
        if ($address) {
            $values['phone'] = (string)$address->getTelephone();
            $values['consumer_address'] = (string)$address->getStreetFull();
        }

        return $values[$field] ?? '';
    }

    public function getProviderData(): array
    {
        return $this->reclamationHelper->getProviderData();
    }

    public function getResponseDays(): int
    {
        return $this->reclamationHelper->getResponseDays();
    }
}
