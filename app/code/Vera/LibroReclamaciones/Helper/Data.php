<?php

namespace Vera\LibroReclamaciones\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    public const XML_PATH_ENABLED = 'vera_libro_reclamaciones/general/enabled';
    public const XML_PATH_FOOTER = 'vera_libro_reclamaciones/general/show_footer_link';
    public const XML_PATH_CUSTOMER_EMAIL = 'vera_libro_reclamaciones/general/send_customer_email';
    public const XML_PATH_ADMIN_EMAIL = 'vera_libro_reclamaciones/general/send_admin_email';
    public const XML_PATH_ADMIN_RECIPIENT = 'vera_libro_reclamaciones/email/admin_email';
    public const XML_PATH_SENDER = 'vera_libro_reclamaciones/email/sender_identity';
    public const XML_PATH_PROVIDER_NAME = 'vera_libro_reclamaciones/provider/name';
    public const XML_PATH_PROVIDER_RUC = 'vera_libro_reclamaciones/provider/ruc';
    public const XML_PATH_PROVIDER_ADDRESS = 'vera_libro_reclamaciones/provider/address';
    public const XML_PATH_RESPONSE_DAYS = 'vera_libro_reclamaciones/general/response_days';

    public function __construct(Context $context)
    {
        parent::__construct($context);
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function isFooterLinkEnabled(?int $storeId = null): bool
    {
        return $this->isEnabled($storeId)
            && $this->scopeConfig->isSetFlag(self::XML_PATH_FOOTER, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getProviderData(?int $storeId = null): array
    {
        return [
            'name' => (string)$this->scopeConfig->getValue(self::XML_PATH_PROVIDER_NAME, ScopeInterface::SCOPE_STORE, $storeId),
            'ruc' => (string)$this->scopeConfig->getValue(self::XML_PATH_PROVIDER_RUC, ScopeInterface::SCOPE_STORE, $storeId),
            'address' => (string)$this->scopeConfig->getValue(self::XML_PATH_PROVIDER_ADDRESS, ScopeInterface::SCOPE_STORE, $storeId),
        ];
    }

    public function getResponseDays(?int $storeId = null): int
    {
        return (int)($this->scopeConfig->getValue(self::XML_PATH_RESPONSE_DAYS, ScopeInterface::SCOPE_STORE, $storeId) ?: 15);
    }
}
