<?php

namespace Vera\LibroReclamaciones\Ui\Component\Listing\Column;

class ComplaintTypeOptions
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'complaint', 'label' => __('Reclamo')],
            ['value' => 'query', 'label' => __('Queja')],
        ];
    }
}
