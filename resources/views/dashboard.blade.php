<x-layouts.app :title="__('Dashboard')">
    <div class="max-w-4xl mx-auto py-12">
        <div class="mb-4">
            <livewire:manage-users />
        </div>
        <div class="grid grid-cols-2">
            <livewire:forms.user-profile />
        </div>
        <div class="mt-4">
            <livewire:manage-authentication-tokens />
        </div>
        <div class="mt-4">
            <livewire:app-container />
        </div>
    </div>
</x-layouts.app>