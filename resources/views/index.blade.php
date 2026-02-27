<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6fb;
            padding: 40px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        }

        h2 {
            margin-bottom: 25px;
        }

        .search-box {
            display: flex;
            margin-bottom: 25px;
        }

        .search-box input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px 0 0 8px;
            outline: none;
        }

        .search-box button {
            padding: 12px 20px;
            border: none;
            background: #6c63ff;
            color: white;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
        }

        .add-box {
            display: flex;
            margin-bottom: 30px;
            gap: 10px;
        }

        .add-box input {
            flex: 1;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .btn-save {
            background: #6c63ff;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-reset {
            background: #eee;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            color: #333;
        }

        .task-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 18px;
            border: 1px solid #eee;
            border-radius: 10px;
            margin-bottom: 12px;
            background: #fafafa;
            transition: 0.2s ease;
        }

        .task-item:hover {
            background: #f1f3ff;
        }

        .task-title {
            font-size: 15px;
        }

        .completed {
            text-decoration: line-through;
            color: #888;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-complete {
            background: #6c63ff;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-delete {
            background: #ff4d4d;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* CUSTOM PAGINATION */
        .my-pagination ul {
            display: flex;
            justify-content: center;
            gap: 8px;
            list-style: none;
            padding: 0;
            margin-top: 25px;
        }

        .my-pagination li a {
            padding: 8px 14px;
            background: #6c63ff;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .my-pagination li a:hover {
            background: #574fd6;
        }

        .my-pagination .active {
            padding: 8px 14px;
            background: #222;
            color: white;
            border-radius: 8px;
            font-size: 14px;
        }

        .my-pagination .disabled {
            padding: 8px 14px;
            background: #eee;
            color: #aaa;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .add-box, .search-box {
                flex-direction: column;
            }

            .search-box button {
                border-radius: 8px;
                margin-top: 8px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>ToDo List</h2>

    <!-- SEARCH -->
    <form method="GET" action="{{ route('home') }}" class="search-box">
        <input type="text" name="search"
               placeholder="Please input the keyword ..."
               value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>

    <!-- ADD TASK -->
    <form action="/tasks" method="POST">
        @csrf
        <div class="add-box">
            <input type="text" name="title" placeholder="Tambahkan tugas baru..." required>
            <button type="submit" class="btn-save">Save</button>

            <a href="{{ route('tasks.reset') }}"
               onclick="event.preventDefault(); document.getElementById('reset-form').submit();"
               class="btn-reset">
                Reset
            </a>
        </div>
    </form>

    <form id="reset-form" action="{{ route('tasks.reset') }}" method="POST" style="display:none;">
        @csrf
    </form>

    <!-- TASK LIST -->
    @forelse($tasks as $task)
        <div class="task-item">
            <div class="task-title {{ $task->is_completed ? 'completed' : '' }}">
                {{ $task->title }}
            </div>

            <div class="actions">
                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn-complete">✓</button>
                </form>

                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete">🗑</button>
                </form>
            </div>
        </div>
    @empty
        <p style="text-align:center; color:#888;">Belum ada data.</p>
    @endforelse

    <!-- PAGINATION -->
    {{ $tasks->links() }}

</div>

</body>
</html>