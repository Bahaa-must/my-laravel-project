<x-app-layout>

<div class="max-w-5xl mx-auto py-10">

    <div class="bg-white shadow-xl rounded-2xl p-8">

        <h1 class="text-4xl font-bold text-gray-800 mb-4">

            Dashboard

        </h1>

        <p class="text-gray-600 text-lg mb-6">

            Welcome back 👋

        </p>

        <div class="bg-blue-100 text-blue-800 p-6 rounded-xl mb-6">

            <h2 class="text-2xl font-bold">

                Total Tasks:
                {{ $tasksCount }}

            </h2>

        </div>

        <a href="{{ route('tasks.index') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

            View Tasks

        </a>

        <a href="{{ route('tasks.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl ml-3">

            Create Task

        </a>

    </div>

</div>

</x-app-layout>