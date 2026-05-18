<x-app-layout>

<div class="max-w-6xl mx-auto py-8">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-gray-800">
            My Tasks
        </h1>

        <a href="{{ route('tasks.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">

            + Add Task

        </a>

    </div>

    @if(session('success'))

        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">

            {{ session('success') }}

        </div>

    @endif

    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-4 text-left">Title</th>

                    <th class="p-4 text-left">Description</th>

                    <th class="p-4 text-left">Due Date</th>

                    <th class="p-4 text-left">Status</th>

                    <th class="p-4 text-left">Actions</th>

                </tr>

            </thead>

            <tbody>

                @foreach($tasks as $task)

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-4 font-semibold">
                        {{ $task->title }}
                    </td>

                    <td class="p-4">
                        {{ $task->description }}
                    </td>

                    <td class="p-4">
                        {{ $task->due_date }}
                    </td>

                    <td class="p-4">

                        @if($task->is_completed)

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                Completed

                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                                Pending

                            </span>

                        @endif

                    </td>

                    <td class="p-4 space-x-2">

                        <a href="{{ route('tasks.edit', $task->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">

                           Edit

                        </a>

                        <form action="{{ route('tasks.destroy', $task->id) }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">

                                Delete

                            </button>

                        </form>

                        @if(!$task->is_completed)

                        <form action="{{ route('tasks.complete', $task->id) }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('PATCH')

                            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">

                                Complete

                            </button>

                        </form>

                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>