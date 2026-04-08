<div
   x-data="{type:'all', query: @entangle('query')}"
   x-init="
        setTimeout(()=>{
            conversationElement = document.getElementById('conversation-'+query);
            if(conversationElement)
            {
                conversationElement.scrollIntoView({'behavior':'smooth'});
            }
        },200);

        Echo.private('users.{{Auth()->User()->id}}')
        .notification((notification)=>{
            if(notification['type']== 'App\\Notifications\\MessageRead' || notification['type']== 'App\\Notifications\\MessageSent'|| notification['type']== 'App\\Notifications\\GroupMessageSent' || notification['type']== 'App\\Notifications\\GroupMessageRead')
            {
                $wire.dispatch('refresh');
            }
        });
   "
   class="flex flex-col transition-all h-full overflow-hidden">

    <!-- Header -->
    <header class="px-3 z-10 bg-white sticky top-0 w-full py-2">
        <div class="border-b justify-between flex items-center pb-2">
            <div class="flex items-center gap-2">
                 <h5 class="font-extrabold text-2xl">Chats</h5>
            </div>
             <button>
                <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"/>
                </svg>
             </button>
        </div>

        <!-- Filters -->
        <div class="flex gap-3 items-center overflow-x-scroll p-2 bg-white">
            <button @click="type='all'" :class="{'bg-green-200 border-0 text-black':type=='all'}" class="inline-flex justify-center items-center rounded-full gap-x-1 text-xs font-medium px-3 lg:px-5 py-1 lg:py-2.5 border">
                All
            </button>
            <button @click="type='deleted'" :class="{'bg-green-200 border-0 text-black':type=='deleted'}" class="inline-flex justify-center items-center rounded-full gap-x-1 text-xs font-medium px-3 lg:px-5 py-1 lg:py-2.5 border">
                Deleted
            </button>
        </div>
    </header>

    <!-- Main List -->
    <main class="overflow-y-scroll overflow-hidden grow h-full relative" style="contain:content">
        <ul class="p-2 grid w-full spacey-y-2">
            @if ($allChats)
                @foreach ($allChats as $key => $chat)
                    
                    {{-- PRIVATE CHAT HTML --}}
                    @if($chat->chat_type === 'private')
                        <li
                            id="conversation-{{$chat->id}}"
                            wire:key="private-{{$chat->id}}"
                            wire:click="selectConversation({{$chat->id}})"
                            class="py-3 hover:bg-gray-50 rounded-2xl dark:hover:bg-green-200 transition-colors duration-150 flex gap-4 relative w-full cursor-pointer px-2 {{$chat->id == $selectedConversation?->id ? 'bg-gray-100/70':''}}">
                            
                            <a href="#" class="shrink-0">
                                <div class="w-14 h-14 rounded-full overflow-hidden ring-2 ring-white shadow-md">
                                    <img src="https://picsum.photos/200/200?random={{$key}}" class="w-full h-full object-cover" alt="Avatar">
                                </div>
                                @if($chat->getReceiver()->is_online ?? false)
                                    <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full"></span>
                                @endif
                            </a>

                            <aside class="grid grid-cols-12 w-full">
                                <a href="{{route('chat',$chat->id)}}" class="col-span-11 border-b pb-2 border-gray-200 relative overflow-hidden truncate leading-5 w-full flex-nowrap p-1">
                                    <div class="flex justify-between w-full items-center">
                                        <h6 class="truncate font-medium tracking-wider text-gray-900">
                                            {{ $chat->getReceiver()->name }}
                                        </h6>
                                        <small class="text-gray-700">
                                            {{ $chat->messages->first()?->created_at?->shortAbsoluteDiffForHumans() }}
                                        </small>
                                    </div>

                                    <div class="flex gap-x-2 items-center">
                                        @if($lastMessage = $chat->messages->first())
                                            @if($lastMessage->sender_id == auth()->id())
                                                <div class="text-gray-400 shrink-0 flex items-center">
                                                    @if($lastMessage->isRead())
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#3B82F6" viewBox="0 0 16 16"><path d="M12.354 4.354a.5.5 0 0 0-.708-.708L5 10.293 1.854 7.146a.5.5 0 1 0-.708.708l3.5 3.5a.5.5 0 0 0 .708 0l7-7zm-4.208 7-.896-.897.707-.707.543.543 6.646-6.647a.5.5 0 0 1 .708.708l-7 7a.5.5 0 0 1-.708 0z"/><path d="m5.354 7.146.896.897-.707.707-.897-.896a.5.5 0 1 1 .708-.708z"/></svg>
                                                    @else
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg>
                                                    @endif
                                                </div>
                                            @endif
                                        @endif

                                        <p class="grow truncate text-sm font-[100]">
                                            {{ $chat->last_message_body }}
                                        </p>

                                        @if($chat->unreadMessagesCount() > 0)
                                            <span class="font-bold p-px px-2 text-xs shrink-0 rounded-full bg-blue-500 text-white">
                                                {{ $chat->unreadMessagesCount() }}
                                            </span>
                                        @endif
                                    </div>
                                </a>

                                <div class="col-span-1 flex flex-col text-center my-auto">
                                    <x-dropdown align="right" width="48">
                                        <x-slot name="trigger">
                                            <button>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical w-7 h-7 text-gray-700" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg>
                                            </button>
                                        </x-slot>
                                        <x-slot name="content">
                                            <div class="w-full p-1">
                                                <button class="items-center gap-3 flex w-full px-4 py-2 text-left text-sm leading-5 text-gray-500 hover:bg-gray-100 transition-all duration-150 ease-in-out focus:outline-none focus:bg-gray-100">
                                                    <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/></svg></span>
                                                    View Profile
                                                </button>
                                                <button onclick="confirm('Are you sure?')||event.stopImmediatePropagation()" wire:click="deleteByUser('{{encrypt($chat->id)}}')" class="items-center gap-3 flex w-full px-4 py-2 text-left text-sm leading-5 text-gray-500 hover:bg-gray-100 transition-all duration-150 ease-in-out focus:outline-none focus:bg-gray-100">
                                                    <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16"><path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/></svg></span>
                                                    Delete
                                                </button>
                                            </div>
                                        </x-slot>
                                    </x-dropdown>
                                </div>
                            </aside>
                        </li>

                    {{-- GROUP CHAT HTML --}}
                    @else
                        <li
                            id="conversation-{{$chat->id}}"
                            wire:key="group-{{$chat->id}}"
                            wire:click="selectGroup({{$chat->id}})"
                            {{-- FIXED: Added selected state class for group --}}
                            class="py-3 hover:bg-gray-50 rounded-2xl dark:hover:bg-green-200 transition-colors duration-150 flex gap-4 relative w-full cursor-pointer px-2 {{$chat->id == $activeGroupId ? 'bg-gray-100/70':''}}">
                            
                            <a href="#" class="shrink-0" onclick="event.preventDefault()">
                                <div class="w-14 h-14 rounded-full overflow-hidden ring-2 ring-white shadow-md bg-blue-100 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </div>
                            </a>

                            <aside class="grid grid-cols-12 w-full">
                                <a href="#" class="col-span-11 border-b pb-2 border-gray-200 relative overflow-hidden truncate leading-5 w-full flex-nowrap p-1" onclick="event.preventDefault()">
                                    
                                    <div class="flex justify-between w-full items-center">
                                        <h6 class="truncate font-medium tracking-wider text-gray-900">
                                            {{ $chat->name }}
                                        </h6>
                                        <small class="text-gray-700">
                                            {{ $chat->messages->first()?->created_at?->shortAbsoluteDiffForHumans() }}
                                        </small>
                                    </div>

                                    <div class="flex gap-x-2 items-center">
                                        <p class="grow truncate text-sm font-[100]">
                                            {{ $chat->last_message_body }}
                                        </p>
                                        
                                        @if($chat->unread_count > 0)
                                            <span class="font-bold p-px px-2 text-xs shrink-0 rounded-full bg-blue-500 text-white">
                                                {{ $chat->unread_count }}
                                            </span>
                                        @endif

                                        <span class="text-xs text-gray-400 shrink-0 font-medium">
                                            {{ $chat->users->count() }} members
                                        </span>
                                    </div>
                                </a>

                                <div class="col-span-1 flex flex-col text-center my-auto" @click.stop>
                                    <x-dropdown align="right" width="48">
                                        <x-slot name="trigger">
                                            <button>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical w-7 h-7 text-gray-700" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg>
                                            </button>
                                        </x-slot>
                                        <x-slot name="content">
                                            <div class="w-full p-1">
                                                <button onclick="confirm('Are you sure you want to leave this group?')||event.stopImmediatePropagation()" wire:click="deleteGroup('{{encrypt($chat->id)}}')" class="items-center gap-3 flex w-full px-4 py-2 text-left text-sm leading-5 text-gray-500 hover:bg-gray-100 transition-all duration-150 ease-in-out focus:outline-none focus:bg-gray-100">
                                                    <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/></svg></span>
                                                    Leave Group
                                                </button>
                                            </div>
                                        </x-slot>
                                    </x-dropdown>
                                </div>
                            </aside>
                        </li>
                    @endif

                @endforeach
            @else
                <div class="text-center mt-10 text-gray-400 p-4">
                    <p>No conversations found.</p>
                </div>
            @endif
        </ul>
    </main>
</div>