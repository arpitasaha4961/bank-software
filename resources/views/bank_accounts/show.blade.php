<x-app-layout>
    <x-navbar />
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                Bank Account Details
            </h2>
            <a href="{{ route('bank-accounts.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 font-medium">
                ← Back to Accounts
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <!-- Account Details Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Account Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Account ID</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $bankAccount->id }}</p>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Account Holder</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $bankAccount->account_holder }}</p>
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Account Number</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $bankAccount->account_number }}</p>
                    </div>
                    
                    <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Balance</p>
                        <p class="text-lg font-semibold text-green-600 dark:text-green-400">{{ number_format($bankAccount->balance, 2, '.', ',') }}</p>
                    </div>
                </div>
            </div>

            <!-- Nominees Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Nominees</h3>
                
                @if($bankAccount->nominees->count())
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">#</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Relation</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Age</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Phone</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($bankAccount->nominees as $index => $nominee)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $nominee->nominee_name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $nominee->relation }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $nominee->nominee_age }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $nominee->phone_number }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-600 dark:text-gray-400">No nominees added for this account.</p>
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 mt-6">
                <a href="{{ route('bank-accounts.edit', $bankAccount->id) }}" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition font-medium text-center">
                    Edit Account
                </a>
                <a href="{{ route('bank-accounts.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg transition font-medium text-center">
                    Back to List
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
