<x-app-layout>
    <x-slot name="header">
        <x-nav-buttons />
    </x-slot>

    <div class="py-12">

        @include('tabs.home')

        <x-money-form type="deposit" route="{{ route('deposit') }}" />

        <x-money-form type="withdraw" route="{{ route('withdraw') }}" />

        <x-money-form type="transfer" route="{{ route('transfer') }}" />

        {{-- <div id="withdraw-tab" class="tabs hidden">

            <div class="w-full lg:w-1/2 mx-auto">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- Header with Welcome Message -->
                    <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-600">
                            Withdraw Money
                        </h2>
                    </div>

                    <!-- Card Content -->
                    <form action="{{ route('withdraw') }}" method="post" onsubmit="submitForm(this)">

                        <div class="p-6">
                            <!-- Email Section -->
                            <div>
                                <x-input-label for="withdraw-amount" :value="__('Amount')" />
                                <x-text-input id="withdraw-amount" class="block mt-1 w-full" type="number"
                                    name="amount" min="1" />
                            </div>

                            <span class="text-red-400 text-sm error-msg"></span>

                            <div class="mt-4">
                                <x-primary-button
                                    class="w-full text-center flex items-center justify-center !bg-blue-700 !px-10"
                                    type="submit">
                                    {{ __('Withdraw') }}

                                </x-primary-button>
                            </div>

                            <!-- Balance Section -->
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}
    </div>
</x-app-layout>
