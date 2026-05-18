<x-app-layout>

<div class="container mt-4">

    <h2>Edit Task</h2>

    <form method="POST"
          action="{{ route('tasks.update', $task->id) }}">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label>Title</label>

            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ $task->title }}">

        </div>

        <div class="mb-3">

            <label>Description</label>

            <textarea name="description"
                      class="form-control">{{ $task->description }}</textarea>

        </div>

        <div class="mb-3">

            <label>Due Date</label>

            <input type="date"
                   name="due_date"
                   class="form-control"
                   value="{{ $task->due_date }}">

        </div>

        <button class="btn btn-primary">
            Update Task
        </button>

    </form>

</div>

</x-app-layout>