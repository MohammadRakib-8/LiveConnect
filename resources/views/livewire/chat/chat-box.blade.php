<div   
    id="conversation"
    x-data="
        {
            height: 0,
            conversationElement: document.getElementById('conversation'),
            markAsRead: false,
            showGroupModal: false,
            groupName: '',
            groupMembers: [],
            searchQuery: '',
            isCreatingGroup: false,
            
            filterUser(name, email) {
                if (!this.searchQuery) return true;
                const query = this.searchQuery.toLowerCase();
                return name.toLowerCase().includes(query) || email.toLowerCase().includes(query);
            },

            // NEW: Submit Group Creation
            submitGroup() {
                if(!this.groupName.trim() || this.groupMembers.length === 0) return;
                
                this.isCreatingGroup = true;
                const ids = this.groupMembers.map(m => m.id);
                
                // Call Livewire backend method directly
                $wire.createGroup(this.groupName, ids)
                    .then(() => {
                        this.showGroupModal = false;
                        this.groupName = '';
                        this.groupMembers = [];
                        this.searchQuery = '';
                        this.isCreatingGroup = false;
                    })
                    .catch(error => {
                        this.isCreatingGroup = false;
                        console.error(error);
                    });
            }
        }
    " 
    x-init="
        height = conversationElement.scrollHeight;
        $nextTick(() => {
            conversationElement.scrollTop = conversationElement.scrollHeight;
        });

         Echo.private('users.{{Auth()->User()->id}}')
        .notification((notification)=>{
            if(notification['type']== 'App\\Notifications\\userOnline')
            {
                $wire.dispatch('refresh');
            }
        });

        // Listen for the Livewire event dispatched after group creation
        window.addEventListener('openGroup', (event) => {
            // The Livewire component handles the actual state change, 
            // but we ensure scroll happens after DOM updates
            setTimeout(() => {
                conversationElement.scrollTop = conversationElement.scrollHeight;
            }, 200);
        });

        @if($selectedConversation && $activeChatType === 'private')    
            Echo.private('users.{{Auth()->User()->id}}')
                .notification((notification) => {
                    if(notification['type'] == 'App\\Notifications\\MessageRead' && notification['conversation_id'] == {{$this->selectedConversation->id ?? 'null'}}) {
                        markAsRead = true;
                    }
                });
        @endif

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.showGroupModal = false;
            }
        });
    "
    class="flex flex-col h-full relative overflow-y-auto">

    {{-- CHAT BODY (Shows if Private Chat OR Group Chat is active) --}}
    @if($conversationId || $activeGroupId)
        <header class="border-b border-gray-150 rounded-b-xl p-3 flex items-center gap-3 bg-white">
            <button wire:click="$dispatch('resetSelection')" class="lg:hidden p-1 rounded-full hover:bg-gray-100 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            @if($activeChatType === 'group' && $activeGroup)
                {{-- GROUP HEADER --}}
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h6 class="font-semibold">{{ $activeGroup->name }}</h6>
                    
                    {{-- <span class="text-xs text-gray-400">{{ $activeGroup->users->count() }} members</span> --}}
                    <div class="flex items-center">
<span class="text-xs text-gray-400">
    {{ $activeGroup->users->map(fn($user) => "{$user->name}")->implode(', ') }}
</span>
                    </div>

                </div>
            @else
                {{-- PRIVATE CHAT HEADER --}}
                @if($selectedConversation && $selectedConversation->getReceiver())
                    <img src="{{ $selectedConversation->getReceiver()->profile_photo_url ?? 'https://picsum.photos/200/200?random' }}" class="w-10 h-10 rounded-full object-cover" />
                @else
                    <img src="https://i.pravatar.cc/150?img=5" class="w-10 h-10 rounded-full" />
                @endif
                <div class="flex-1">
                    <h6 class="font-semibold">{{ $selectedConversation?->getReceiver()?->name ?? 'User' }}</h6>
                    @php $isOnline=$selectedConversation?->getReceiver()?->last_seen_at?->gt(now()->subMinutes(2)) ?? false; @endphp
                    <span class="text-xs {{$isOnline ? 'text-green-500':'text-gray-400' }}">{{ $isOnline ? 'Online':'Offline' }}</span>
                </div>
            @endif

            <button @click="showGroupModal = true" class="flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-3 py-1.5 rounded-lg transition duration-150"> 
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <p>Create Group</p> 
            </button>
        </header>

        <main
            @scroll="scrollTop = $el.scrollTop; if(scrollTop <= 0 ){ $wire.loadMore(); }"
            @scroll-to-bottom.window="$nextTick(() => { $el.scrollTop = $el.scrollHeight; });"
            @update-chat-height.window="newHeight = $el.scrollHeight; oldHeight = height; $el.scrollTop = newHeight - oldHeight; height = newHeight;"
            class="flex-1 overflow-y-auto p-4 space-y-4 bg-gradient-to-l from-slate-300 via-slate-50 to-slate-200" 
        >
            
            {{-- GROUP MESSAGES LOOP --}}
            @if($activeChatType === 'group' && $loadedGroupMessages && $loadedGroupMessages->count() > 0)
                @foreach($loadedGroupMessages as $gMessage)
                    @if($gMessage->sender_id == auth()->id())
                        <div class="flex justify-end">
                            <div class="flex flex-col items-end max-w-xs lg:max-w-md">
                                <div class="bg-slate-300 text-black p-4 rounded-2xl rounded-tr-none shadow text-base">{{ $gMessage->message }}</div>
                                <span class="text-[10px] text-gray-400 mt-1">{{ $gMessage->created_at->format('g:i a') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-2">
                            <img src="{{ $gMessage->sender->profile_photo_url ?? 'https://picsum.photos/200/200?random' }}" class="w-8 h-8 rounded-full object-cover" />
                            <div class="flex flex-col items-start max-w-xs lg:max-w-md">
                                <span class="text-xs font-semibold text-blue-600 mb-1">{{ $gMessage->sender->name }}</span>
                                <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow text-md">{{ $gMessage->message }}</div>
                                <span class="text-[10px] text-black mt-1">{{ $gMessage->created_at->format('g:i a') }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach

            {{-- PRIVATE MESSAGES LOOP --}}
            @elseif($activeChatType === 'private' && $loadedMessages && $loadedMessages->count() > 0)
                @foreach($loadedMessages as $message)
                    @if($message->sender_id == auth()->id())
                        <div class="flex justify-end">
                            <div class="flex flex-col items-end max-w-xs lg:max-w-md">
                                <div class="bg-slate-300 text-black p-4 rounded-2xl rounded-tr-none shadow text-base">{{ $message->body }}</div>
                                <div class="flex items-center gap-1 mt-1">
                                    <span class="text-[10px] text-gray-400 mr-1">{{ $message->created_at->format('g:i a') }}</span>
                                    @if($message->isRead())
                                        <div x-data="{ read: true }" x-cloak>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#3B82F6" class="bi bi-check2-all" viewBox="0 0 16 16"><path d="M12.354 4.354a.5.5 0 0 0-.708-.708L5 10.293 1.854 7.146a.5.5 0 1 0-.708.708l3.5 3.5a.5.5 0 0 0 .708 0l7-7zm-4.208 7-.896-.897.707-.707.543.543 6.646-6.647a.5.5 0 0 1 .708.708l-7 7a.5.5 0 0 1-.708 0z"/><path d="m5.354 7.146.896.897-.707.707-.897-.896a.5.5 0 1 1 .708-.708z"/></svg>
                                        </div>
                                    @else
                                        <div x-data="{ read: false }" x-cloak>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#9CA3AF" class="bi bi-check2" viewBox="0 0 16 16"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-2">
                            <img src="{{ $message->sender->profile_photo_url ?? 'https://picsum.photos/200/200?random' }}" class="w-8 h-8 rounded-full object-cover" />
                            <div class="flex flex-col items-start max-w-xs lg:max-w-md">
                                <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow text-md">{{ $message->body }}</div>
                                <span class="text-[10px] text-black mt-1">{{ $message->created_at->format('g:i a') }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="text-center text-gray-400 text-sm mt-10">No messages yet. Say hello!</div>
            @endif
        </main>

               <footer class="shrink-0 z-10 bg-white inset-x-0">
            <div class="p-2 border-t">
                <form 
                    x-data="{ 
                        body: @entangle('body'), 
                        groupBody: @entangle('groupBody') 
                    }" 
                    @submit.prevent="
                        if($wire.activeChatType === 'group') {
                            $wire.sendGroupMessage();
                        } else {
                            $wire.sendMessage();
                        }
                    " 
                    method="POST" 
                    autocapitalize="off"
                >
                    @csrf
                    <input type="hidden" autocomplete="false" style="display:none">
                    <div class="grid grid-cols-12">
                        
                        <!-- PRIVATE CHAT INPUT -->
                        <input 
                            x-show="$wire.activeChatType !== 'group'"
                            x-model="body" 
                            type="text" 
                            autocomplete="off" 
                            autofocus 
                            placeholder="write your message here" 
                            maxlength="1700" 
                            class="col-span-10 bg-gray-100 border-0 outline-0 focus:border-0 focus:ring-0 hover:ring-0 rounded-lg focus:outline-none"
                        >

                        <!-- GROUP CHAT INPUT -->
                        <input 
                            x-show="$wire.activeChatType === 'group'"
                            x-model="groupBody" 
                            type="text" 
                            autocomplete="off" 
                            autofocus 
                            placeholder="write your message here" 
                            maxlength="1700" 
                            class="col-span-10 bg-gray-100 border-0 outline-0 focus:border-0 focus:ring-0 hover:ring-0 rounded-lg focus:outline-none"
                        >

                        <!-- SEND BUTTON -->
                        <button 
                            x-bind:disabled="($wire.activeChatType === 'group' ? !(groupBody && groupBody.trim()) : !(body && body.trim()))" 
                            class="col-span-2 bg-green-200 text-black rounded-lg disabled:opacity-50 disabled:cursor-not-allowed transition" 
                            type='submit'
                        >Send</button>
                    </div>
                </form>
            </div>
        </footer>
    @else
        <div class="flex flex-col items-center justify-center h-full bg-gray-50 text-center p-6">
            <h3 class="text-xl font-bold text-gray-700">Welcome to Chat</h3>
            <p class="text-gray-500 mt-2">Please select a conversation or create a group.</p>
        </div>
    @endif

    <!-- GROUP CREATION MODAL (Unchanged from previous step except button logic) -->
    <div 
        x-show="showGroupModal" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
        @click.away="showGroupModal = false"
    >
        <div 
            class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4 overflow-hidden"
            @click.stop
            x-show="showGroupModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <div class="flex items-center justify-between p-4 border-b bg-slate-50">
                <h3 class="text-lg font-semibold text-gray-800">Create New Group</h3>
                <button @click="showGroupModal = false" class="text-gray-400 hover:text-gray-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-6">
                {{-- <div class="flex justify-center">
                    <div class="w-24 h-24 rounded-full bg-slate-200 border-2 border-dashed border-slate-400 flex flex-col items-center justify-center text-slate-500 cursor-pointer hover:bg-slate-300 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-xs mt-1">Add Photo</span>
                    </div>
                </div> --}}

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Group Name</label>
                    <input x-model="groupName" type="text" placeholder="e.g., Family Group, Work Team" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Add Members</label>
                    
                    <div class="relative mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input x-model="searchQuery" type="text" placeholder="Search by name or email..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>

                    <div class="flex flex-wrap gap-2 mb-4 min-h-[40px]" x-show="groupMembers.length > 0">
                        <template x-for="member in groupMembers" :key="member.id">
                            <div class="flex items-center bg-blue-50 text-blue-700 pl-2 pr-1 py-1 rounded-full text-sm">
                                <span x-text="member.name"></span>
                                <button @click="groupMembers = groupMembers.filter(m => m.id !== member.id)" class="ml-1.5 hover:text-blue-900 focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <div class="border border-gray-200 rounded-lg max-h-48 overflow-y-auto bg-white">
                        @if(!empty($users))
                            @foreach($users as $key => $user)
                                @php
                                    $safeName = str_replace("'", "\'", $user->name);
                                    $safeEmail = str_replace("'", "\'", $user->email);
                                @endphp
                                <div 
                                    x-show="filterUser('{{$safeName}}', '{{$safeEmail}}')"
                                    x-cloak
                                    @click="if(!groupMembers.find(m => m.id === {{$user->id}})) { groupMembers.push({id: {{$user->id}}, name: '{{$safeName}}'}); searchQuery = ''; }"
                                    :class="groupMembers.find(m => m.id === {{$user->id}}) ? 'opacity-50 pointer-events-none' : 'hover:bg-gray-50 cursor-pointer'"
                                    class="flex items-center p-3 border-b border-gray-100"
                                >
                                    <img src="{{ $user->profile_photo_url ?? 'https://pravatar.cc/150?img=' . $key }}" class="w-10 h-10 rounded-full object-cover mr-3" alt="">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-800">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    </div>
                                    <div x-show="groupMembers.find(m => m.id === {{ $user->id }})">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>      
                            @endforeach
                        @else
                            <div class="p-4 text-center text-gray-500 text-sm">No users found.</div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t -mx-6 -mb-6 px-6 pb-6 bg-gray-50">
                    <button @click="showGroupModal = false" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button 
                        @click="submitGroup()"
                        :disabled="!groupName.trim() || groupMembers.length === 0 || isCreatingGroup"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center gap-2"
                    >
                        <svg x-show="isCreatingGroup" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="isCreatingGroup ? 'Creating...' : 'Create Group'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>