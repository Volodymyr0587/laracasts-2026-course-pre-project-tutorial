<x-layout>
    @if (count($tasks))
        <p>Yes, we have some tasks. How many? {{ count($tasks) }} tasks, in fact!</p>
    @endif

    <ul>
        @foreach ($tasks as $task)
            <li>{{ $task }}</li>
        @endforeach
    </ul>

    @unless (count($emptyTasks))
        <p>There are no active tasks.</p>
    @endunless

    <ul>
        @forelse ($emptyTasks as $task)
            <li>{{ $task }}</li>
        @empty
            No tasks
        @endforelse ()
    </ul>
</x-layout>
