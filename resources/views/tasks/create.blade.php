<x-app-layout>

<div class="max-w-3xl mx-auto py-10">

    <div class="bg-white shadow-xl rounded-2xl p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">

            Create New Task

        </h1>

        <form method="POST"
              action="{{ route('tasks.store') }}">

            @csrf

            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">

                    Task Title

                </label>

                <input type="text"
                       name="title"
                       class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

                @error('title')

                    <p class="text-red-500 mt-2">

                        {{ $message }}

                    </p>

                @enderror

            </div>

            <div class="mb-5">

                <label class="block text-gray-700 font-semibold mb-2">

                    Description

                </label>

                <textarea name="description"
                          rows="5"
                          class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>

            </div>

            <div class="mb-6">

                <label class="block text-gray-700 font-semibold mb-2">

                    Due Date

                </label>

                <input type="date"
                       name="due_date"
                       class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

            </div>

            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                Save Task

            </button>

        </form>

    </div>

</div>

</x-app-layout>