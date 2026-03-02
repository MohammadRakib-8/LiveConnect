<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                     <button x-bind:disabled="!(body && body.trim())" 
                                class="col-span-2 bg-green-200 text-black rounded-lg disabled:opacity-50 disabled:cursor-not-allowed transition" 
                                type='submit'>
                            Send
                        </button>
                </div>
            </div>

            <div class="mt-6">
                <livewire:chat.chat />
            </div>
        </div>
    </div>
</x-app-layout>
