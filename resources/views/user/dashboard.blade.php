<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            👤 User Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Profile & Status Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-sm">My Profile</p>
                    <h2 class="text-2xl font-bold text-blue-600 mt-1">{{ Auth::user()->name }}</h2>
                    <p class="text-gray-400 text-sm mt-1">{{ Auth::user()->email }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-sm">Account Status</p>
                    <h2 class="text-2xl font-bold text-green-500 mt-1">Active ✅</h2>
                </div>
            </div>

            <!-- Welcome Box -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Welcome, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-gray-500">তুমি User হিসেবে logged in আছো। তোমার profile এবং account দেখতে পাচ্ছো।</p>
            </div>

        </div>
    </div>
</x-app-layout>