<x-app-layout>
    <x-slot name="header">Pending User Approvals</x-slot>
    <x-slot name="slot">
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-amber-50/50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <i class="bi bi-person-check text-amber-600 text-xl"></i>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 font-poppins">Pending Approvals</h3>
                                    <p class="text-sm text-gray-500">{{ $pendingCount }} user(s) waiting for approval</p>
                                </div>
                            </div>
                            @if($users->count() > 0)
                            <form method="POST" action="{{ route('admin.users.approve-bulk') }}" onsubmit="return confirm('Approve all selected users?')">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-amber-500 to-orange-400 rounded-xl shadow hover:shadow-lg transition-all">
                                    <i class="bi bi-check-all mr-1.5"></i> Approve Selected
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase w-12">
                                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600">
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($users as $user)
                                    <tr class="hover:bg-amber-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" form="bulkApproveForm" class="user-checkbox rounded border-gray-300 text-blue-600">
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-9 h-9 bg-gradient-to-br from-amber-400 to-orange-400 rounded-full flex items-center justify-center text-white text-sm font-bold">{{ substr($user->name, 0, 1) }}</div>
                                                <span class="text-sm font-semibold text-gray-900">{{ $user->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium
                                                @if($user->isDoctor()) bg-blue-100 text-blue-800
                                                @elseif($user->isReceptionist()) bg-amber-100 text-amber-800
                                                @else bg-green-100 text-green-800 @endif">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-white bg-green-500 rounded-lg hover:bg-green-600">
                                                        <i class="bi bi-check-lg mr-1"></i>Approve
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                                                        <i class="bi bi-trash mr-1"></i>Decline
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <i class="bi bi-check-all text-4xl text-green-400"></i>
                                            <p class="mt-2 font-medium text-gray-700">All caught up!</p>
                                            <p class="text-sm mt-1">No pending approvals</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </form>
                    @if($users->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $users->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </x-slot>

    @push('scripts')
    <script>
        document.getElementById('selectAll')?.addEventListener('change', function() {
            document.querySelectorAll('.user-checkbox').forEach(cb => cb.checked = this.checked);
        });
    </script>
    @endpush
</x-app-layout>
