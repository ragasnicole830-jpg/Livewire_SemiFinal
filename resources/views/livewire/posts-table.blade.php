<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Posts</h2>

    {{-- Create / Edit Form --}}
    <div class="mb-4">
        <input type="text" wire:model="title" placeholder="Title" class="border rounded p-2 w-full mb-2">
        <textarea wire:model="content" placeholder="Content" class="border rounded p-2 w-full mb-2"></textarea>

        <button wire:click="save" class="bg-blue-500 text-white px-4 py-2 rounded">
            {{ $isEditing ? 'Update Post' : 'Add Post' }}
        </button>

        @if($isEditing)
            <button wire:click="resetFields" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">Cancel</button>
        @endif
    </div>

    {{-- Posts Table --}}
    <table class="table-auto w-full border-collapse border border-gray-400">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-3 py-1">ID</th>
                <th class="border px-3 py-1">Title</th>
                <th class="border px-3 py-1">Content</th>
                <th class="border px-3 py-1">Archived</th>
                <th class="border px-3 py-1">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td class="border px-3 py-1">{{ $post->id }}</td>
                    <td class="border px-3 py-1">{{ $post->title }}</td>
                    <td class="border px-3 py-1">{{ $post->content }}</td>
                    <td class="border px-3 py-1">{{ $post->archived ? 'Yes' : 'No' }}</td>
                    <td class="border px-3 py-1 text-center">
                        <button wire:click="edit({{ $post->id }})" class="bg-yellow-400 text-white px-2 py-1 rounded">Edit</button>
                        <button wire:click="delete({{ $post->id }})" class="bg-red-500 text-white px-2 py-1 rounded ml-2">Delete</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center p-3">No posts yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>