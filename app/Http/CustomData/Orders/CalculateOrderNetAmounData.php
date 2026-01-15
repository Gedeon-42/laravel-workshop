<?php

namespace App\Http\CustomData\Orders;

use Kakaprodo\CustomData\CustomData;

class CalculateOrderNetAmounData extends CustomData
{
    protected function expectedProperties(): array
    {
        return [
            'property_name' => $this->property()
        ];
    }

    public function boot()
    {
        // make validation before data is injected to action
    }
}
