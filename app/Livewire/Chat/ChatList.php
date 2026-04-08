<?php

namespace App\Livewire\Chat;

use Livewire\Component;
use Livewire\Attributes\On; 
use App\Models\Conversation;
use App\Models\Group;
use App\Models\GroupMessage;

class ChatList extends Component
{
    public $selectedConversation = null;
    public $activeGroupId = null; // ADD THIS
    public $query = null; 

    protected $listeners = ['refresh' => '$refresh'];

    public function render()
    {
        $user = auth()->user();
        
        // Only load the LAST message per conversation for performance
        $conversations = $user->conversations()
            ->with(['messages' => function ($query) {
                $query->latest()->take(1);
            }, 'sender', 'receiver'])
            ->latest('updated_at') 
            ->get()
            ->map(function ($chat) {
                $chat->chat_type = 'private';
                $chat->last_message_body = $chat->messages->first()->body ?? 'No messages yet';
                return $chat;
            });

        // GROUPS QUERY
        $groups = Group::whereHas('users', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->with(['messages' => function ($query) {
            $query->latest()->take(1);
        }, 'users'])
        ->get()
        ->map(function ($group) {
            $group->chat_type = 'group';
            $group->last_message_body = $group->messages->first()->message ?? 'No messages yet';
            
            // UNREAD COUNT USING SESSIONS
            $lastVisited = session()->get("group_visited_{$group->id}", $group->created_at);
            
            $group->unread_count = GroupMessage::where('group_id', $group->id)
                ->where('sender_id', '!=', auth()->id())
                ->where('created_at', '>', $lastVisited)
                ->count();

            return $group;
        });

        // BULLETPROOF FIX: Strict sorting using the spaceship operator
        $allChats = $conversations->concat($groups)->sort(function ($a, $b) {
            return $b->updated_at <=> $a->updated_at;
        })->values();

        return view('livewire.chat.chat-list', [
            'conversations' => $conversations, 
            'allChats' => $allChats           
        ]);
    }
    
    public function deleteByUser($id) {
        $userId = auth()->id();
        $conversation = Conversation::find(decrypt($id));

        $conversation->messages()->each(function($message) use($userId) {
            if($message->sender_id === $userId) {
                $message->update(['sender_deleted_at' => now()]);
            } elseif($message->receiver_id === $userId) {
                $message->update(['receiver_deleted_at' => now()]);
            }
        });

        $receiverAlsoDeleted = $conversation->messages()
                ->where(function ($query) use($userId) {
                    $query->where('sender_id', $userId)
                          ->orWhere('receiver_id', $userId);
                })->where(function ($query) use($userId) {
                    $query->whereNull('sender_deleted_at')
                            ->orWhereNull('receiver_deleted_at');
                })->doesntExist();

        if ($receiverAlsoDeleted) {
            $conversation->forceDelete();
        }

        return redirect(route('chat.index'));
    }
    
    public function selectConversation($conversationId)
    {
        $this->selectedConversation = Conversation::find($conversationId);
        $this->activeGroupId = null; // Clear group selection
        $this->dispatch('selectConversation', conversationId: $conversationId);
    }

    public function selectGroup($groupId)
    {
        $this->activeGroupId = $groupId; // SET ACTIVE GROUP
        $this->selectedConversation = null; // Clear private selection
        session()->put("group_visited_{$groupId}", now());
        $this->dispatch('openGroup', groupId: $groupId);
    }

    public function deleteGroup($id)
    {
        $userId = auth()->id();
        $group = Group::find(decrypt($id));

        if (!$group) {
            session()->flash('error', 'Group not found.');
            return;
        }

        $group->users()->detach($userId);

        if ($group->users()->count() === 0) {
            $group->messages()->delete();
            $group->delete();
        }

        // Clear active group if it was the deleted one
        if ($this->activeGroupId == decrypt($id)) {
            $this->activeGroupId = null;
        }

        session()->flash('status', 'You left the group successfully.');
        $this->redirect(route('chat.index'));
    }

    #[On('refresh-chat-list')]
    public function refreshList()
    { 
        // listener for refresh the chatlist last message show
    }
}