<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - QuickDine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-[#fcfcfd] text-slate-800 flex h-screen overflow-hidden antialiased">

    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col shrink-0 hidden md:flex">
        <div class="h-20 flex items-center px-8 border-b border-slate-100">
            <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center font-bold text-white text-xl shadow-lg shadow-orange-500/30 mr-3">
                Q
            </div>
            <span class="font-bold text-xl tracking-tight text-slate-900">QuickDine</span>
        </div>

        <nav class="flex-1 px-6 py-8 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                <i class="fas fa-th-large w-5"></i> Dashboard
            </a>
            <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.menu.*') ? 'bg-orange-50 text-orange-600 font-bold' : 'text-slate-800 font-semibold hover:bg-slate-50' }}">
                <i class="fas fa-utensils w-5"></i> Menu
            </a>
            <a href="{{ route('admin.tables.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                <i class="fas fa-table w-5"></i> Meja
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                <i class="fas fa-user-group w-5"></i> Staff
            </a>
            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('kitchen.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-800 font-semibold hover:bg-slate-50 transition-all">
                    <i class="fas fa-desktop w-5"></i> Crew Station
                </a>
            </div>
        </nav>

        <div class="p-6 border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full text-slate-800 font-semibold hover:text-red-600 hover:bg-red-50 rounded-xl transition-all">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">

        <header class="h-20 bg-white flex items-center justify-between px-10 shrink-0 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-widest">Admin Panel</h2>

            <div class="flex items-center gap-4">
                <div class="text-right pr-4 border-r border-slate-200">
                    <p class="text-sm font-bold text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-600 font-bold mt-1 uppercase">{{ auth()->user()->role }}</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=f8fafc&color=1e293b&bold=true" class="w-10 h-10 rounded-full border border-slate-200 shadow-sm">
            </div>
        </header>

        <main class="flex-1 p-10 overflow-y-auto">

            @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl font-semibold shadow-sm flex items-center gap-3">
                <i class="fas fa-check-circle text-lg"></i> {{ session('success') }}
            </div>
            @endif

            <header class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Manajemen Menu</h1>
                    <p class="text-slate-800 font-medium mt-1">Kelola daftar hidangan, harga, dan ketersediaan stok.</p>
                </div>
                <button onclick="openAddModal()" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl font-bold transition-all shadow-lg shadow-orange-500/20 flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Menu
                </button>
            </header>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold text-slate-800 uppercase tracking-wider bg-slate-50 border-b border-slate-200">
                                <th class="px-8 py-4">Info Menu</th>
                                <th class="px-8 py-4">Kategori</th>
                                <th class="px-8 py-4">Harga</th>
                                <th class="px-8 py-4">Status Stok</th>
                                <th class="px-8 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($menus as $menu)
                            <tr class="hover:bg-slate-50 transition-colors {{ $menu->stock <= 0 ? 'bg-red-50/20' : '' }}">
                                <td class="px-8 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="relative shrink-0">
                                            <img src="{{ $menu->image_url ?? 'https://via.placeholder.com/100' }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200 {{ $menu->stock <= 0 ? 'grayscale opacity-60' : '' }}">
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm {{ $menu->stock <= 0 ? 'text-slate-500 line-through' : 'text-slate-900' }}">{{ $menu->name }}</p>
                                            <p class="text-xs font-semibold text-slate-500 mt-1 truncate max-w-[200px]">{{ $menu->description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-4">
                                    <span class="bg-slate-100 text-slate-800 px-3 py-1 rounded border border-slate-200 text-xs font-bold uppercase tracking-wider">
                                        {{ $menu->category->name }}
                                    </span>
                                </td>
                                <td class="px-8 py-4 text-sm font-bold text-slate-900">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>

                                <td class="px-8 py-4">
                                    @if($menu->stock <= 0)
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded border border-red-200 text-[10px] font-bold uppercase tracking-wider">
                                        Sold Out
                                        </span>
                                        @else
                                        <span class="text-sm font-bold {{ $menu->stock <= 5 ? 'text-orange-600' : 'text-slate-900' }}">
                                            {{ $menu->stock }} porsi
                                        </span>
                                        @endif
                                </td>

                                <td class="px-8 py-4">
                                    <div class="flex justify-center items-center gap-3">
                                        <form action="{{ route('admin.menu.toggle', $menu->id) }}" method="POST" onsubmit="return confirm('Ubah ketersediaan menu ini?');">
                                            @csrf
                                            @method('PATCH')
                                            @if($menu->stock > 0)
                                            <button type="submit" class="p-2 text-orange-500 hover:bg-orange-50 rounded-lg transition-colors border border-transparent hover:border-orange-200" title="Tandai Habis (Sold Out)">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                            @else
                                            <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors border border-transparent hover:border-green-200" title="Tandai Tersedia">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                            @endif
                                        </form>

                                        <button onclick="openEditModal({{ json_encode($menu) }})" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Menu">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini secara permanen?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Menu">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="addModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-slate-900">Tambah Menu Baru</h2>
                <button onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form action="{{ route('admin.menu.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Menu</label>
                        <input type="text" name="name" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                        <select name="category_id" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900">
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Stok Awal</label>
                        <input type="number" name="stock" value="50" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">URL Gambar</label>
                        <input type="url" name="image_url" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat</label>
                        <textarea name="description" rows="3" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900"></textarea>
                    </div>
                </div>
                <div class="mt-8 flex gap-4">
                    <button type="button" onclick="closeAddModal()" class="flex-1 py-3 border border-slate-200 text-slate-700 font-bold rounded-xl hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-orange-500 text-white font-bold rounded-xl hover:bg-orange-600 shadow-lg shadow-orange-500/30">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-3xl w-full max-w-lg p-8 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-slate-900">Edit Menu</h2>
                <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times text-xl"></i></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Menu</label>
                        <input type="text" name="name" id="edit_name" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                        <select name="category_id" id="edit_category_id" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900">
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" id="edit_price" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Stok</label>
                        <input type="number" name="stock" id="edit_stock" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">URL Gambar</label>
                        <input type="url" name="image_url" id="edit_image_url" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat</label>
                        <textarea name="description" id="edit_description" rows="3" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:outline-none font-semibold text-slate-900"></textarea>
                    </div>
                </div>
                <div class="mt-8 flex gap-4">
                    <button type="button" onclick="closeEditModal()" class="flex-1 py-3 border border-slate-200 text-slate-700 font-bold rounded-xl hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-600/30">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function openEditModal(menu) {
            document.getElementById('edit_name').value = menu.name;
            document.getElementById('edit_category_id').value = menu.category_id;
            document.getElementById('edit_price').value = menu.price;
            document.getElementById('edit_stock').value = menu.stock;
            document.getElementById('edit_image_url').value = menu.image_url || '';
            document.getElementById('edit_description').value = menu.description || '';
            document.getElementById('editForm').action = `/admin/menu/${menu.id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) closeAddModal();
            if (event.target == document.getElementById('editModal')) closeEditModal();
        }
    </script>
</body>

</html>