<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Group;
use App\Models\GroupMessage;
use App\Models\User; 
use App\Notifications\MessageSent;
use App\Notifications\MessageRead;
use App\Notifications\GroupMessageSent;
use Illuminate\Support\Facades\Validator; 
use Livewire\Component; 

class ChatBox extends Component
{
    public $selectedConversation; 
    public $conversationId; 
    public $body;
    public $loadedMessages; 
    public $paginate_var = 10;
    public $oldestMessageId; 
    public $users;

    // Group Chat Properties
    public $activeChatType = 'private';
    public $activeGroup = null;
    public $activeGroupId = null;
    public $groupBody = '';
    public $loadedGroupMessages;
    public $oldestGroupMessageId = null;

    public function mount($conversationId = null)
    {
        $this->conversationId = $conversationId;
        $this->users = User::where('id', '!=', auth()->id())->get();
        $this->loadMessages();
    }

    public function getListeners()
    {
        $auth_id = auth()->id();
        return [
            'loadMore',
            'openGroup',
            'selectConversation' => 'handleSelectConversation', // ADD THIS
            "echo-private:users.{$auth_id},.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated" => 'broadcastNotifications'
        ];
    }

    // ==========================================
    // ADD THIS NEW METHOD
    // ==========================================
    public function handleSelectConversation($conversationId)
    {
        $this->conversationId = $conversationId;
        $this->paginate_var = 10;
        $this->oldestMessageId = null;
        $this->activeGroup = null;
        $this->activeGroupId = null;
        $this->loadMessages();
    }

    // ==========================================
    // PRIVATE CHAT LOGIC
    // ==========================================

    public function loadMore(): void
    {
        if($this->activeChatType === 'private') {
            $this->paginate_var += 10;
            $this->loadMessagesMore();
            $this->dispatch('update-chat-height');
        }
    }

    public function loadMessages()
    {
        if ($this->conversationId) {
            $this->activeChatType = 'private';
            $this->selectedConversation = Conversation::with('sender', 'receiver')->find($this->conversationId);

            // ============================================
            // FIX: Mark all unread messages as read when opening the conversation
            // ============================================
            $unreadCount = Message::where('conversation_id', $this->conversationId)
                ->where('receiver_id', auth()->id())
                ->whereNull('read_at')
                ->count();

            if ($unreadCount > 0) {
                Message::where('conversation_id', $this->conversationId)
                    ->where('receiver_id', auth()->id())
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);

                // Notify the sender that their messages have been read
                if ($this->selectedConversation) {
                    $sender = $this->selectedConversation->getSender();
                    if ($sender && $sender->id !== auth()->id()) {
                        $sender->notify(new MessageRead(
                            $this->selectedConversation->id,
                            auth()->id()
                        ));
                    }
                }
            }
            // ============================================

            $messages = Message::where('conversation_id', $this->conversationId)
                ->with('sender') 
                ->latest('id')
                ->take($this->paginate_var) 
                ->get();

            $this->loadedMessages = $messages->reverse();

            if ($messages->isNotEmpty()) {
                $this->oldestMessageId = $messages->first()->id;
            }

            // Refresh chat list to update unread count
            $this->dispatch('refresh-chat-list');
        } else {
            $this->selectedConversation = null;
            $this->loadedMessages = collect();
        }
    }

    public function loadMessagesMore()
    {
        if (!$this->oldestMessageId) return;
        
        $olderMessages = Message::where('conversation_id', $this->conversationId)
            ->where('id', '<', $this->oldestMessageId)
            ->with('sender')
            ->latest('id')
            ->take($this->paginate_var)
            ->get()
            ->reverse();

        if ($olderMessages->isNotEmpty()) {
            $this->loadedMessages = $olderMessages->concat($this->loadedMessages);
            $this->oldestMessageId = $olderMessages->first()->id;
        }
    }

    public function updatedConversationId()
    {
        $this->paginate_var = 10; 
        $this->oldestMessageId = null;
        $this->loadMessages();
    }

    public function sendMessage()
    {
        Validator::make(['body' => $this->body], ['body' => 'required|string|max:1700'])->validate();
        if (!$this->selectedConversation) return;

        $createdMessage = Message::create([
            'conversation_id' => $this->selectedConversation->id,
            'sender_id' => auth()->id(),
            'receiver_id' => $this->selectedConversation->getReceiver()->id,
            'body' => $this->body
        ]);
    
        $this->reset('body');
        $this->selectedConversation->updated_at = now();
        $this->selectedConversation->save();
        $this->loadedMessages->push($createdMessage);
        
        $this->dispatch('scroll-to-bottom');
        $this->dispatch('refresh-chat-list');

        $this->selectedConversation->getReceiver()->notify(new MessageSent(
            auth()->user(), $createdMessage, $this->selectedConversation, $this->selectedConversation->getReceiver()->id
        ));
    }

    public function broadcastNotifications($event)
    {
        // 1. HANDLE PRIVATE CHAT NOTIFICATIONS
        if ($event['type'] == MessageSent::class) {
            if ($this->activeChatType !== 'private' || !$this->selectedConversation) return;

            if ($event['conversation_id'] == $this->selectedConversation->id) {
                $this->dispatch('scroll-to-bottom'); 
                $newMessage = Message::find($event['message_id']);

                if ($newMessage && !$this->loadedMessages->contains('id', $newMessage->id)) {
                    $this->loadedMessages->push($newMessage);
                }
                
                // Mark as read immediately since conversation is open
                if ($newMessage && $newMessage->receiver_id == auth()->id()) {
                    $newMessage->read_at = now();
                    $newMessage->save();

                    // Notify sender that message was read
                    $sender = $this->selectedConversation->getSender();
                    if ($sender) {
                        $sender->notify(new MessageRead(
                            $this->selectedConversation->id,
                            auth()->id()
                        ));
                    }
                }
                
                // Refresh chat list to clear unread count
                $this->dispatch('refresh-chat-list');
            }   
        }

        if ($event['type'] == GroupMessageSent::class) {
            if ($this->activeChatType !== 'group' || !$this->activeGroup) return;

            if ($event['group_id'] == $this->activeGroup->id) {
                $this->dispatch('scroll-to-bottom'); 

                $newMessage = GroupMessage::find($event['message_id']);

                if ($newMessage && !$this->loadedGroupMessages->contains('id', $newMessage->id)) {
                    $this->loadedGroupMessages->push($newMessage);
                }
                
                // Update group visited time to clear unread count
                session()->put("group_visited_{$this->activeGroup->id}", now());
                $this->dispatch('refresh-chat-list');
            }
        }
    }

    public function createGroup($groupName, array $memberIds)
    {
        Validator::make([
            'groupName' => $groupName,
            'memberIds' => $memberIds,
        ], [
            'groupName' => 'required|string|max:255',
            'memberIds' => 'required|array|min:1',
            'memberIds.*' => 'required|exists:users,id',
        ])->validate();

        $group = Group::create(['name' => $groupName]);
        $group->users()->sync(array_merge($memberIds, [auth()->id()]));

        $this->dispatch('openGroup', groupId: $group->id);
        $this->dispatch('refresh-chat-list'); 
        $this->dispatch('notify', title: 'Success', message: 'Group created successfully!');
    }

    public function openGroup($groupId)
    {
        $this->activeChatType = 'group';
        $this->activeGroupId = $groupId;
        $this->activeGroup = Group::with('users')->find($groupId);
        
        // Clear private chat state
        $this->conversationId = null;
        $this->selectedConversation = null;

        $this->loadGroupMessages();
    }

    public function loadGroupMessages()
    {
        if (!$this->activeGroupId) return;

        // ============================================
        // FIX: Update group visited time to clear unread count
        // ============================================
        session()->put("group_visited_{$this->activeGroupId}", now());
        // ============================================

        $messages = GroupMessage::where('group_id', $this->activeGroupId)
            ->with('sender')
            ->latest('id')
            ->take(20) 
            ->get();

        $this->loadedGroupMessages = $messages->reverse();

        if ($messages->isNotEmpty()) {
            $this->oldestGroupMessageId = $messages->first()->id;
        }

        $this->dispatch('scroll-to-bottom');
        $this->dispatch('refresh-chat-list');
    }

    public function sendGroupMessage()
    {
        Validator::make(['groupBody' => $this->groupBody], ['groupBody' => 'required|string|max:1700'])->validate();
        if (!$this->activeGroup) return;

        $createdMessage = GroupMessage::create([
            'group_id' => $this->activeGroup->id,
            'sender_id' => auth()->id(),
            'message' => $this->groupBody 
        ]);

        Group::where('id', $this->activeGroup->id)->update(['updated_at' => now()]);

        $this->reset('groupBody');
        $this->loadedGroupMessages->push($createdMessage);
        
        $this->dispatch('scroll-to-bottom');
        $this->dispatch('refresh-chat-list');

        foreach ($this->activeGroup->users as $user) {
            if ($user->id !== auth()->id()) {
                $user->notify(new GroupMessageSent(
                    $createdMessage, 
                    $this->activeGroup, 
                    auth()->id()
                ));
            }
        }
    }

    public function render()
    {
        return view('livewire.chat.chat-box');
    }
}