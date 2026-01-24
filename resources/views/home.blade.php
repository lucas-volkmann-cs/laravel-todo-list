<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Todo List - Gerenciador de Tarefas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-purple-50 to-blue-50 min-h-screen">
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            <i class="fas fa-tasks text-purple-600 mr-2"></i>
            Minhas Tarefas
        </h1>
        <p class="text-gray-600">Organize seu dia de forma simples e eficiente</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $todos->count() }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-list text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Concluídas</p>
                    <p class="text-2xl font-bold text-green-600">{{ $todos->where('completed', true)->count() }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pendentes</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $todos->where('completed', false)->count() }}</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <i class="fas fa-clock text-orange-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <form action="{{ route('todos.store') }}" method="POST" class="flex flex-col md:flex-row gap-4">
            @csrf
            <div class="flex-1">
                <input
                    type="text"
                    name="title"
                    placeholder="Adicionar nova tarefa..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                    required
                >
            </div>
            <div class="flex gap-2">
                <select
                    name="priority"
                    class="px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200"
                >
                    <option value="low">Baixa</option>
                    <option value="medium" selected>Média</option>
                    <option value="high">Alta</option>
                </select>
                <button
                    type="submit"
                    class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                >
                    <i class="fas fa-plus mr-2"></i>Adicionar
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-md p-2 mb-6">
        <div class="flex flex-wrap gap-2">
            <button
                onclick="filterTodos('all')"
                class="filter-btn px-4 py-2 rounded-lg font-medium transition duration-200 bg-purple-600 text-white"
                data-filter="all"
            >
                <i class="fas fa-list-ul mr-2"></i>Todas
            </button>
            <button
                onclick="filterTodos('active')"
                class="filter-btn px-4 py-2 rounded-lg font-medium transition duration-200 text-gray-600 hover:bg-gray-100"
                data-filter="active"
            >
                <i class="fas fa-tasks mr-2"></i>Ativas
            </button>
            <button
                onclick="filterTodos('completed')"
                class="filter-btn px-4 py-2 rounded-lg font-medium transition duration-200 text-gray-600 hover:bg-gray-100"
                data-filter="completed"
            >
                <i class="fas fa-check mr-2"></i>Concluídas
            </button>
        </div>
    </div>

    <div class="space-y-3">
        @forelse($todos as $todo)
            <div class="todo-item bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition duration-200 {{ $todo->completed ? 'opacity-75' : '' }}"
                 data-status="{{ $todo->completed ? 'completed' : 'active' }}">
                <div class="flex items-center gap-4">
                    <!-- Checkbox -->
                    <form action="{{ route('todos.toggle', $todo->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="focus:outline-none">
                            <div class="w-6 h-6 rounded-full border-2 {{ $todo->completed ? 'bg-green-500 border-green-500' : 'border-gray-300 hover:border-purple-500' }} transition duration-200 flex items-center justify-center">
                                @if($todo->completed)
                                    <i class="fas fa-check text-white text-xs"></i>
                                @endif
                            </div>
                        </button>
                    </form>

                    <div class="flex-1">
                        <h3 class="text-lg font-medium {{ $todo->completed ? 'line-through text-gray-500' : 'text-gray-800' }}">
                            {{ $todo->title }}
                        </h3>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($todo->priority == 'high') bg-red-100 text-red-800
                                    @elseif($todo->priority == 'medium') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800
                                    @endif">
                                    <i class="fas fa-flag mr-1"></i>
                                    {{ ucfirst($todo->priority) }}
                                </span>

                            <span class="text-sm text-gray-500">
                                    <i class="far fa-calendar mr-1"></i>
                                    {{ $todo->created_at->format('d/m/Y H:i') }}
                                </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            onclick="editTodo({{ $todo->id }}, '{{ $todo->title }}')"
                            class="text-blue-600 hover:text-blue-800 transition duration-200 p-2"
                        >
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')"
                                class="text-red-600 hover:text-red-800 transition duration-200 p-2"
                            >
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">Nenhuma tarefa encontrada</p>
                <p class="text-gray-400 mt-2">Adicione sua primeira tarefa acima!</p>
            </div>
        @endforelse
    </div>

    @if($todos->hasPages())
        <div class="mt-6">
            {{ $todos->links() }}
        </div>
    @endif
</div>

<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <h3 class="text-xl font-bold mb-4">Editar Tarefa</h3>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <input
                type="text"
                id="editTitle"
                name="title"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 mb-4"
                required
            >
            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    onclick="closeEditModal()"
                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition duration-200"
                >
                    Cancelar
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition duration-200"
                >
                    Salvar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterTodos(filter) {
        const todos = document.querySelectorAll('.todo-item');
        const buttons = document.querySelectorAll('.filter-btn');

        buttons.forEach(btn => {
            if (btn.dataset.filter === filter) {
                btn.classList.add('bg-purple-600', 'text-white');
                btn.classList.remove('text-gray-600', 'hover:bg-gray-100');
            } else {
                btn.classList.remove('bg-purple-600', 'text-white');
                btn.classList.add('text-gray-600', 'hover:bg-gray-100');
            }
        });

        todos.forEach(todo => {
            if (filter === 'all') {
                todo.style.display = 'block';
            } else if (filter === 'active' && todo.dataset.status === 'active') {
                todo.style.display = 'block';
            } else if (filter === 'completed' && todo.dataset.status === 'completed') {
                todo.style.display = 'block';
            } else {
                todo.style.display = 'none';
            }
        });
    }

    function editTodo(id, title) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        const titleInput = document.getElementById('editTitle');

        form.action = `/todos/${id}`;
        titleInput.value = title;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
</body>
</html>
