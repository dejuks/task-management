<x-layout>
    <div class="row">
        <div class="col-md-4 mb-3">
          <div class="card text-white bg-primary shadow">
            <div class="card-body">
              <h5>Total Tasks</h5>
              <h2>{{ $totalTasks }}</h2>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card text-white bg-warning shadow">
            <div class="card-body">
              <h5>Pending Tasks</h5>
              <h2>{{ $pendingTasks }}</h2>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card text-white bg-success shadow">
            <div class="card-body">
              <h5>Completed Tasks</h5>
              <h2>{{ $completedTasks }}</h2>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Tasks Table -->
      <div class="card shadow">
        <div class="card-header bg-dark text-white">
          Recent Tasks
        </div>
        <div class="card-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Task</th>
                <th>Status</th>
                <th>Assigned To</th>
                <th>Due Date</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Design login page</td>
                <td><span class="badge bg-warning">Pending</span></td>
                <td>John Doe</td>
                <td>2025-09-25</td>
              </tr>
              <tr>
                <td>2</td>
                <td>Setup database schema</td>
                <td><span class="badge bg-success">Completed</span></td>
                <td>Jane Smith</td>
                <td>2025-09-20</td>
              </tr>
              <tr>
                <td>3</td>
                <td>API integration</td>
                <td><span class="badge bg-primary">In Progress</span></td>
                <td>Mark Lee</td>
                <td>2025-09-28</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
</x-layout>