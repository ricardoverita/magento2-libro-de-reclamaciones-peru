<?php

namespace Vera\LibroReclamaciones\Block;

use Magento\Framework\View\Element\Template;
use Vera\LibroReclamaciones\Helper\Data as ReclamationHelper;

class FooterLink extends Template
{
    private ReclamationHelper $reclamationHelper;

    public function __construct(Template\Context $context, ReclamationHelper $reclamationHelper, array $data = [])
    {
        parent::__construct($context, $data);
        $this->reclamationHelper = $reclamationHelper;
    }

    public function canShow(): bool
    {
        return $this->reclamationHelper->isFooterLinkEnabled();
    }

    public function getLinkUrl(): string
    {
        return $this->getUrl('libro-de-reclamaciones');
    }
}
