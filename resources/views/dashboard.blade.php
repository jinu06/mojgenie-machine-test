<x-app-layout>
    <x-slot name="header">
        <x-nav-buttons />
    </x-slot>

    <div class="py-12">

        @include('tabs.home')

        <x-money-form type="deposit" route="{{ route('deposit') }}" />

        <x-money-form type="withdraw" route="{{ route('withdraw') }}" />

        <x-money-form type="transfer" route="{{ route('transfer') }}" />

        @include('tabs.statement')

    </div>
</x-app-layout>
