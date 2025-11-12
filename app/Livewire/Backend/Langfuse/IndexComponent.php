<?php

namespace App\Livewire\Backend\Langfuse;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Livewire\Component;

class IndexComponent extends Component
{
    public $langfuse_public_key;

    public $langfuse_secret_key;

    public $langfuse_host;

    public $successMessage = null;

    public function mount()
    {
        $this->langfuse_public_key = env('LANGFUSE_PUBLIC_KEY');
        $this->langfuse_secret_key = env('LANGFUSE_SECRET_KEY');
        $this->langfuse_host = env('LANGFUSE_HOST', 'https://cloud.langfuse.com');
    }

    public function save()
    {
        $this->validate([
            'langfuse_public_key' => 'required|string',
            'langfuse_secret_key' => 'required|string',
            'langfuse_host' => 'required|url',
        ]);

        $this->updateEnv([
            'LANGFUSE_PUBLIC_KEY' => $this->langfuse_public_key,
            'LANGFUSE_SECRET_KEY' => $this->langfuse_secret_key,
            'LANGFUSE_HOST' => $this->langfuse_host,
        ]);

        Artisan::call('config:clear');

        // ✅ Livewire 3 style
        $this->dispatch('show-toast', [
            'type' => 'success',
            'message' => 'Langfuse credentials updated successfully!',
        ]);
    }

    protected function updateEnv(array $data)
    {
        $path = base_path('.env');
        if (! File::exists($path)) {
            return;
        }
        $env = File::get($path);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $env)) {
                $env = preg_replace($pattern, $replacement, $env);
            } else {
                $env .= "\n{$replacement}";
            }
        }
        File::put($path, $env);
    }

    public function render()
    {
        return view('livewire.backend.langfuse.index-component')->layout('layouts.app');
    }
}
