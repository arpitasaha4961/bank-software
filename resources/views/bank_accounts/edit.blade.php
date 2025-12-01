<x-app-layout>
    <x-navbar />
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                Edit Bank Account
            </h2>
            <a href="{{ route('bank-accounts.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 font-medium">
                ← Back to Accounts
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <form action="{{ route('bank-accounts.update', $bankAccount->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Account Details -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Account Details</h3>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Holder</label>
                            <input type="text" name="account_holder" value="{{ $bankAccount->account_holder }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Number</label>
                            <input type="text" name="account_number" value="{{ $bankAccount->account_number }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Balance</label>
                            <input type="number" name="balance" value="{{ $bankAccount->balance }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Nominee Details -->
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Nominee Details</h3>
                            <button type="button" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg transition text-sm font-medium" onclick="addNomineeRow()">+ Add Nominee</button>
                        </div>

                        <div class="overflow-x-auto">
                            <table id="nominees-table" class="w-full">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">#</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Nominee Name</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Relation</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Age</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Phone</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 dark:text-gray-300">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($bankAccount->nominees as $index => $nominee)
                                    <tr class="nominee-row hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="nominee-index px-4 py-2 text-sm text-gray-900 dark:text-gray-100">{{ $index + 1 }}</td>
                                        <td class="px-4 py-2"><input type="text" name="nominee_name[]" value="{{ $nominee->nominee_name }}" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
                                        <td class="px-4 py-2"><input type="text" name="relation[]" value="{{ $nominee->relation }}" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
                                        <td class="px-4 py-2"><input type="number" name="nominee_age[]" value="{{ $nominee->nominee_age }}" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
                                        <td class="px-4 py-2"><input type="text" name="phone[]" value="{{ $nominee->phone_number }}" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
                                        <td class="px-4 py-2"><button type="button" onclick="removeRow(this)" class="text-red-600 hover:text-red-700 dark:text-red-400 font-medium">Delete</button></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition font-medium">
                            Update Account
                        </button>
                        <a href="{{ route('bank-accounts.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg transition font-medium text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function addNomineeRow() {
        const table = document.getElementById('nominees-table').getElementsByTagName('tbody')[0];
        const rowCount = table.rows.length + 1;

        const newRow = table.insertRow();
        newRow.classList.add('nominee-row');

        newRow.innerHTML = `
            <td class="nominee-index px-4 py-2 text-sm text-gray-900 dark:text-gray-100">${rowCount}</td>
            <td class="px-4 py-2"><input type="text" name="nominee_name[]" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
            <td class="px-4 py-2"><input type="text" name="relation[]" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
            <td class="px-4 py-2"><input type="number" name="nominee_age[]" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
            <td class="px-4 py-2"><input type="text" name="phone[]" required class="w-full px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></td>
            <td class="px-4 py-2"><button type="button" onclick="removeRow(this)" class="text-red-600 hover:text-red-700 dark:text-red-400 font-medium">Delete</button></td>
        `;
    }

    function removeRow(button) {
        const row = button.closest('tr');
        row.remove();

        // Re-number the index column
        const rows = document.querySelectorAll('#nominees-table tbody tr');
        rows.forEach((r, i) => r.querySelector('.nominee-index').innerText = i + 1);
    }
    </script>
</x-app-layout>
