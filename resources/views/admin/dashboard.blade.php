<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🛡️ Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-sm">Total Users</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-1">120</h2>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-sm">Active Sessions</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-1">45</h2>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-500 text-sm">Total Reports</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-1">8</h2>
                </div>
            </div>

            <!-- Welcome Box -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-700 mb-2">Welcome, {{ Auth::user()->name }}! 👋</h2>
                <p class="text-gray-500">তুমি Admin হিসেবে logged in আছো। এখান থেকে সব কিছু manage করতে পারবে।</p>
            </div>

        </div>
    </div>
</x-app-layout>