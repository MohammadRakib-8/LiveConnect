<?php

namespace App\Livewire\Chat;

use Livewire\Component;
use App\Models\Conversation;
use App\Models\Message;

class Chat extends Component
{
    public $query;
    public $selectedConversation;

    // Added listener for the event from ChatList and potential Back button
    protected $listeners = ['selectConversation', 'resetSelection'];

    public function selectConversation($conversationId)
    {
        $this->selectedConversation = Conversation::with('sender', 'receiver')
            ->findOrFail($conversationId);

        Message::where('conversation_id', $this->selectedConversation->id)
            ->where('receiver_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    // Method to go back to the list on mobile
    public function resetSelection()
    {
        $this->selectedConversation = null;
    }

    public function mount($query = null)
    {
        if ($query) {
            $this->selectedConversation = Conversation::with('sender', 'receiver')
                ->findOrFail($query);

            Message::where('conversation_id', $this->selectedConversation->id)
                ->where('receiver_id', auth()->id())
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }
    }

    public function render()
    {
        return view('livewire.chat.chat');
    }
}