<?php

namespace App;

use App\Livewire\Addons\Toast;

trait ShowToast
{
    protected function notify($title, $type, $message): void
    {
        $this->dispatch(
            'notify',
            title: $title,
            type: $type,
            message: $message,
        )->to(Toast::class);
    }
}
