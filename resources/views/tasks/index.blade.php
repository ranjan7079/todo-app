<x-app-layout>
    

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Task
        </h2>
    </x-slot>

    <div class="container" >        
        <canvas id="taskPieChart" style="margin:auto;"></canvas>
        
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mt-6">    
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New Task</a>
                            </div>
                            <div class="col-md-2"><span>Total Count : {{$totalCount ? $totalCount : "0"}}</span></div>
                            <div class="col-md-6">      
                                                      
                                <form method="GET" action="{{ route('tasks.index') }}">
                                    <select name="filter" onchange="this.form.submit()" class="form-select p-2 border rounded">
                                        <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All Tasks</option>
                                        <option value="completed" {{ $filter === 'completed' ? 'selected' : '' }}>Completed Tasks</option>
                                        <option value="pending" {{ $filter === 'pending' ? 'selected' : '' }}>Pending Tasks</option>
                                        <option value="overdue" {{ $filter === 'overdue' ? 'selected' : '' }}>Overdue Tasks</option>
                                        <option value="next7days" {{ $filter === 'next7days' ? 'selected' : '' }}>Next 7 Days</option>
                                    </select>
                                </form>                      
                            </div>                           
                        </div>
                                                        
                        <table class="table-auto w-full mt-4">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Tasks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tasks as $task)
                                    <tr>
                                        <td>{{ $task->title }}</td>
                                        <td>{{ \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') }}</td>
                                        <td>{{ $task->status }}</td>
                                        <td>
                                            @if (!$task->is_completed)
                                                <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-success">Mark Done</button>
                                                </form>
                                            @else
                                                ✅
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">Edit</a>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>

    <script>        

    var data = [{{ $completed }}, {{ $pending }}, {{ $overdue }}];
    var total = data.reduce((a, b) => a + b, 0);

    if (total === 0) {
        data = [1];
        var labels = ['No Data'];
        var colors = ['#ccc'];
    } else {
        labels = ['Completed', 'Pending', 'Overdue'];
        colors = ['#4caf50', '#ffeb3b', '#f44336'];
    }

    var ctx = document.getElementById('taskPieChart').getContext('2d');
    var myPieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: colors,
            }]
        },
        options: {
            plugins: {
                legend: { position: 'top' },
                title: {
                    display: true,
                    text: 'Task Status Distribution'
                },
                datalabels: {
                    color: '#fff',
                    font: { weight: 'bold' },
                    formatter: function(value) {
                        if(total === 0){
                        return '0 (0%)';
                        }
                        let percentage = total ? ((value / total) * 100).toFixed(1) : 0;
                        return value + ' (' + percentage + '%)';
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });


    </script>
</x-app-layout>
