<x-layout>
    <div class="bg-[#f3f2ee] py-8">
        <div class="container mx-auto px-4 lg:px-12">
            <h2 class="text-2xl font-bold uppercase tracking-widest">Profile Settings</h2>
        </div>
    </div>

    <x-user-sidebar>
        <div class="space-y-12 pb-20">
            <div class="bg-white border border-gray-100 p-8 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="bg-white border border-gray-100 p-8 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="bg-white border border-red-100 p-8 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </x-user-sidebar>
</x-layout>