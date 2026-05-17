<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            User Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="mb-4">
                    <label class="text-sm font-medium text-gray-500">Name</label>
                    <p class="text-gray-800">{{ $user->name }}</p>
                </div>

                <div class="mb-4">
                    <label class="text-sm font-medium text-gray-500">Email</label>
                    <p class="text-gray-800">{{ $user->email }}</p>
                </div>

                <div class="mb-4">
                    <label class="text-sm font-medium text-gray-500">Role</label>
                    <p class="text-gray-800">{{ $user->role_id == 1 ? 'Admin' : 'User' }}</p>
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('admin.users.index') }}" 
                       class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                        Back
                    </a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" 
                       class="bg-yellow-400 text-white px-4 py-2 rounded hover:bg-yellow-500">
                        Edit
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>