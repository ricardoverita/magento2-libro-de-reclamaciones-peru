<?php

namespace Vera\LibroReclamaciones\Block;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\View\Element\Template;

class Success extends Template
{
    private CustomerSession $customerSession;

    public function __construct(Template\Context $context, CustomerSession $customerSession, array $data = [])
    {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
    }

    public function getSuccessNumber(): string
    {
        return (string)$this->customerSession->getReclamationSuccessNumber();
    }
}
