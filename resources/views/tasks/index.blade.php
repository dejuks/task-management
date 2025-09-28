<x-layout>
    <div class="row">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4>Tasks List
<a href="{{ url('tasks/create') }}" class="btn btn-sm btn-info float-end">Add New Task</a>

                </h4>

        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>@php
                            $is_completed=$task->is_completed;
                            
                        @endphp
                        @if ($is_completed == 1)
                        <span class="text-success">Completed</span>
                            @elseif ($is_completed == 0)
                                                    <span>Pending</span>

                        @endif
                        </td>
                        <td>{{ $task->due_date }}</td>
                        <td>
                            <a href="{{ url('edit',$task->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ url('/destroy',$task->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('are you user want to delete ?')" >Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
</x-layout>