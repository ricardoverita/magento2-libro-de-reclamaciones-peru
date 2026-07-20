<?php

namespace Vera\LibroReclamaciones\Ui\Component\Listing\Column;

class StatusOptions
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'new', 'label' => __('Nuevo')],
            ['value' => 'in_review', 'label' => __('En revisión')],
            ['value' => 'responded', 'label' => __('Respondido')],
            ['value' => 'closed', 'label' => __('Cerrado')],
        ];
    }
}
