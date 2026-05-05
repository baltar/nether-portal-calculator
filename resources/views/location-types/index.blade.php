<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Localização</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen p-6">

    <div class="max-w-lg mx-auto">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">Tipos de Localização</h1>

        {{-- Formulário para criar novo tipo --}}
        <form action="{{ route('location-types.store') }}" method="POST" class="bg-white rounded-xl shadow p-4 mb-6">
            @csrf
            <label class="block text-sm font-medium text-gray-700 mb-1">Novo tipo</label>
            <div class="flex gap-2">
                <input
                    type="text"
                    name="name"
                    placeholder="Ex: Farm, Base, Portal..."
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-400"
                    required
                >
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700">
                    Salvar
                </button>
            </div>
        </form>

        {{-- Lista de tipos --}}
        <div class="bg-white rounded-xl shadow divide-y divide-gray-100">
            @forelse($types as $type)
                <div class="flex items-center justify-between px-4 py-3">
                    <span class="text-gray-800 text-sm">{{ $type->name }}</span>
                    <form action="{{ route('location-types.destroy', $type) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 text-sm hover:underline">
                            Remover
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-gray-500 text-sm px-4 py-3">Nenhum tipo cadastrado ainda.</p>
            @endforelse
        </div>

    </div>

</body>
</html>
