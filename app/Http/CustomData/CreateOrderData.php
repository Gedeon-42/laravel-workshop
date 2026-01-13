<?php

namespace App\Http\CustomData;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Kakaprodo\CustomData\CustomData;

class CreateOrderData extends CustomData
{
    protected function expectedProperties(): array
    {
        return [
            'number' => $this->property(),
            'user_id'=>$this->property(User::class)
        ];
    }
   

    public function boot()
    {
        // make validation before data is injected to action
    }
}
