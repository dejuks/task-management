<x-layout>
    <div class="row">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4>Update Task</h4>
            </div>
            <div class="card-body">
                <form action="{{ url('/update',$task->id) }}" method="POST">
                    @csrf
                    @method('put')
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" value="{{ $task->title }}" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required>
                            {{ $task->description }}
                        </textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="0">Pending</option>
                            <option value="1">In Progress</option>
                            <option value="2">Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" value="{{ $task->due_date }}" class="form-control" id="due_date" name="due_date" required>
                    </div>
                    <button type="submit" class="btn btn-warning">Update Task</button>
                </form>
        </div>
    </div>
</x-layout>