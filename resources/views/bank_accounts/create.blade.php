<x-app-layout>
    <x-navbar />
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                Create New Bank Account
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
                <form action="{{ route('bank-accounts.store') }}" method="POST">
                    @csrf
                    
                    <!-- Account Details -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Account Details</h3>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Holder Name</label>
                            <input type="text" name="account_holder" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Account Number</label>
                            <input type="text" name="account_number" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Initial Balance</label>
                            <input type="number" step="0.01" name="balance" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Nominee Details -->
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Nominee Details</h3>
                            <button type="button" id="addNomineeBtn" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg transition text-sm font-medium" onclick="addNominee()">+ Add Nominee</button>
                        </div>

                        <div id="nominees-container" class="space-y-4">
                            <div class="nominee-form border-2 border-blue-500 rounded-lg p-4 bg-blue-50 dark:bg-blue-900/20">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="nominee-title text-base font-semibold text-blue-600 dark:text-blue-400">Nominee 1</h4>
                                    <button type="button" class="remove-btn hidden bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm" onclick="removeNominee(this)">Remove</button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nominee Name</label>
                                        <input type="text" name="nominee_name[]" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Relation</label>
                                        <input type="text" name="relation[]" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Age</label>
                                        <input type="number" name="nominee_age[]" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone</label>
                                        <input type="text" name="phone[]" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition font-medium">
                            Create Account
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
    function addNominee() {
        const container = document.getElementById('nominees-container');
        const firstNominee = document.querySelector('.nominee-form');

        const newNominee = firstNominee.cloneNode(true);

        // Clear previous values
        newNominee.querySelectorAll('input').forEach(input => input.value = '');

        // Count existing nominees to set the title
        const nomineeCount = container.children.length + 1;
        newNominee.querySelector('.nominee-title').innerText = "Nominee " + nomineeCount;

        // Show remove button for new nominee
        const removeBtn = newNominee.querySelector('.remove-btn');
        removeBtn.classList.remove('hidden');

        container.appendChild(newNominee);
    }

    function removeNominee(button) {
        const nomineeForm = button.closest('.nominee-form');
        const container = document.getElementById('nominees-container');

        // Don't allow removing if only one nominee left
        if (container.children.length <= 1) {
            alert('You must have at least one nominee!');
            return;
        }

        nomineeForm.remove();

        // Update nominee titles
        const nominees = container.querySelectorAll('.nominee-form');
        nominees.forEach((nominee, index) => {
            nominee.querySelector('.nominee-title').innerText = "Nominee " + (index + 1);
        });
    }
    </script>
</x-app-layout>
