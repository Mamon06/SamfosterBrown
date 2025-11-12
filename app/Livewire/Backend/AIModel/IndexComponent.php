<?php

namespace App\Livewire\Backend\AIModel;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Livewire\Component;

class IndexComponent extends Component
{
    public $titleProvider = 'openai';

    public $storyProvider = 'claude';

    public $chatProvider = 'openai';

    public $titleApiKey = '';

    public $storyApiKey = '';

    public $chatApiKey = '';

    public $titleModel = '';

    public $storyModel = '';

    public $chatModel = '';

    public $providerOptions = [
        'openai' => 'OpenAI GPT',
        'claude' => 'Claude AI',
    ];

    public $gptModels = ['gpt-3.5-turbo', 'gpt-4', 'gpt-4-turbo', 'gpt-5'];

    public $claudeModels = ['claude-2', 'claude-3-sonnet', 'claude-3-opus'];

    public function mount()
    {
        $this->loadFromEnvFile();
    }

    private function loadFromEnvFile()
    {
        $path = base_path('.env');
        if (! File::exists($path)) {
            return;
        }

        $content = File::get($path);
        $lines = array_filter(explode("\n", $content));

        $env = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (str_starts_with($line, '#') || ! str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $env[trim($key)] = trim($value, " \t\n\r\0\x0B\"'");
        }

        // === TITLE ===
        $this->titleProvider = $env['TITLE_AI_PROVIDER'] ?? 'openai';
        $this->titleApiKey = $env[$this->titleProvider === 'openai' ? 'TITLE_OPENAI_API_KEY' : 'TITLE_CLAUDE_API_KEY'] ?? '';
        $this->titleModel = $env[$this->titleProvider === 'openai' ? 'TITLE_OPENAI_MODEL' : 'TITLE_CLAUDE_MODEL'] ?? ($this->titleProvider === 'openai' ? 'gpt-4-turbo' : 'claude-3-opus');

        // === STORY ===
        $this->storyProvider = $env['STORY_AI_PROVIDER'] ?? 'claude';
        $this->storyApiKey = $env[$this->storyProvider === 'openai' ? 'STORY_OPENAI_API_KEY' : 'STORY_CLAUDE_API_KEY'] ?? '';
        $this->storyModel = $env[$this->storyProvider === 'openai' ? 'STORY_OPENAI_MODEL' : 'STORY_CLAUDE_MODEL'] ?? ($this->storyProvider === 'openai' ? 'gpt-4' : 'claude-3-opus');

        // === CHAT ===
        $this->chatProvider = $env['CHAT_AI_PROVIDER'] ?? 'openai';
        $this->chatApiKey = $env[$this->chatProvider === 'openai' ? 'CHAT_OPENAI_API_KEY' : 'CHAT_CLAUDE_API_KEY'] ?? '';
        $this->chatModel = $env[$this->chatProvider === 'openai' ? 'CHAT_OPENAI_MODEL' : 'CHAT_CLAUDE_MODEL'] ?? ($this->chatProvider === 'openai' ? 'gpt-4' : 'claude-3-opus');
    }

    public function saveTitle()
    {
        $this->validate(['titleApiKey' => 'required|string']);

        $data = $this->titleProvider === 'openai'
            ? [
                'TITLE_AI_PROVIDER' => 'openai',
                'TITLE_OPENAI_API_KEY' => $this->titleApiKey,
                'TITLE_OPENAI_MODEL' => $this->titleModel,
            ]
            : [
                'TITLE_AI_PROVIDER' => 'claude',
                'TITLE_CLAUDE_API_KEY' => $this->titleApiKey,
                'TITLE_CLAUDE_MODEL' => $this->titleModel,
            ];

        $this->updateEnvFile($data);
        $this->loadFromEnvFile();
        $this->dispatch('show-toast', ['message' => 'Title AI Config Saved!']);
    }

    public function saveStory()
    {
        $this->validate(['storyApiKey' => 'required|string']);

        $data = $this->storyProvider === 'openai'
            ? [
                'STORY_AI_PROVIDER' => 'openai',
                'STORY_OPENAI_API_KEY' => $this->storyApiKey,
                'STORY_OPENAI_MODEL' => $this->storyModel,
            ]
            : [
                'STORY_AI_PROVIDER' => 'claude',
                'STORY_CLAUDE_API_KEY' => $this->storyApiKey,
                'STORY_CLAUDE_MODEL' => $this->storyModel,
            ];

        $this->updateEnvFile($data);
        $this->loadFromEnvFile();
        $this->dispatch('show-toast', ['message' => 'Story AI Config Saved!']);
    }

    public function saveChat()
    {
        $this->validate(['chatApiKey' => 'required|string']);

        $data = $this->chatProvider === 'openai'
            ? [
                'CHAT_AI_PROVIDER' => 'openai',
                'CHAT_OPENAI_API_KEY' => $this->chatApiKey,
                'CHAT_OPENAI_MODEL' => $this->chatModel,
            ]
            : [
                'CHAT_AI_PROVIDER' => 'claude',
                'CHATS_CLAUDE_API_KEY' => $this->chatApiKey,
                'CHAT_CLAUDE_MODEL' => $this->chatModel,
            ];

        $this->updateEnvFile($data);
        $this->loadFromEnvFile();
        $this->dispatch('show-toast', ['message' => 'Chat AI Config Saved!']);
    }

    private function updateEnvFile($updates)
    {
        $path = base_path('.env');
        $content = File::exists($path) ? File::get($path) : '';

        foreach ($updates as $key => $value) {
            $value = trim($value);
            $pattern = "/^$key\s*=.*/m";
            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, "$key=$value", $content);
            } else {
                $content .= "\n$key=$value";
            }
        }

        File::put($path, $content);
        Artisan::call('config:clear');
    }

    public function render()
    {
        return view('livewire.backend.a-i-model.index-component')->layout('layouts.app');
    }
}
