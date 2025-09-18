<x-app-layout>
    <x-slot name="header">
        <x-nav-buttons />
    </x-slot>

    <div class="py-12">

        <div id="home-tab" class="tabs">

            <div class="w-full lg:w-1/2 mx-auto">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- Header with Welcome Message -->
                    <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-700">
                            Welcome {{ auth()->user()->name }}!
                        </h2>
                    </div>

                    <!-- Card Content -->
                    <div class="p-6">
                        <!-- Email Section -->
                        <div class="mb-4 border-b border-gray-200">
                            <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                            <p class="text-gray-800 font-medium">{{ auth()->user()->email }}</p>
                        </div>

                        <!-- Balance Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Account Balance</label>
                            <p class="text-2xl font-bold text-green-600">INR:
                                <span class="user-balance">
                                    {{ number_format(auth()->user()->balance, 2) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="deposit-tab" class="tabs hidden">

            <div class="w-full lg:w-1/2 mx-auto">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- Header with Welcome Message -->
                    <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-600">
                            Deposit Money
                        </h2>
                    </div>

                    <!-- Card Content -->

                    <form action="" method="post">

                        <div class="p-6">
                            <!-- Email Section -->
                            <div>
                                <x-input-label for="deposit-amount" :value="__('Amount')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="number" name="amount"
                                    min="1" />
                            </div>

                            <div class="mt-4">
                                <x-primary-button
                                    class="w-full text-center flex items-center justify-center !bg-blue-700 !px-10"
                                    type="submit">
                                    {{ __('Deposit') }}

                                </x-primary-button>
                            </div>

                            <!-- Balance Section -->
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="withdraw-tab" class="tabs hidden">

            <div class="w-full lg:w-1/2 mx-auto">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- Header with Welcome Message -->
                    <div class="bg-blue-50 px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-600">
                            Withdraw Money
                        </h2>
                    </div>

                    <!-- Card Content -->
                    <div class="p-6">
                        <!-- Email Section -->
                        <div class="mb-4 border-b border-gray-200">
                            <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                            <p class="text-gray-800 font-medium">{{ auth()->user()->email }}</p>
                        </div>

                        <!-- Balance Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Account Balance</label>
                            <p class="text-2xl font-bold text-green-600">INR:
                                <span class="user-balance">
                                    {{ number_format(auth()->user()->balance, 2) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
