@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dil Yönetimi</h1>
        <button onclick="document.getElementById('addLanguageModal').classList.remove('hidden')" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Yeni Dil Ekle
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sıra</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bayrak</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kod</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dil Adı</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Varsayılan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">İşlemler</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="languageList">
                @foreach($languages as $language)
                <tr data-id="{{ $language->id }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <i class="fas fa-grip-vertical text-gray-400 cursor-move"></i>
                        {{ $language->sort_order }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-2xl">
                        {{ $language->flag_icon }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 bg-gray-100 rounded text-sm font-mono">{{ $language->code }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-medium">
                        {{ $language->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form action="{{ route('admin.languages.toggle', $language) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1 rounded text-sm {{ $language->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $language->is_active ? 'Aktif' : 'Pasif' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($language->is_default)
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded text-sm">Varsayılan</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button onclick="editLanguage({{ $language->id }}, '{{ $language->name }}', '{{ $language->flag_icon }}', {{ $language->is_active ? 'true' : 'false' }}, {{ $language->is_default ? 'true' : 'false' }}, {{ $language->sort_order }})" 
                                class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        @if(!$language->is_default)
                        <form action="{{ route('admin.languages.destroy', $language) }}" method="POST" class="inline" onsubmit="return confirm('Bu dili silmek istediğinizden emin misiniz?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Language Modal -->
<div id="addLanguageModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium">Yeni Dil Ekle</h3>
            <button onclick="document.getElementById('addLanguageModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('admin.languages.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Dil Kodu</label>
                <input type="text" name="code" required maxlength="5" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="tr, en, de...">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Dil Adı</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="Türkçe, English...">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Bayrak Emoji</label>
                <input type="text" name="flag_icon" maxlength="10" class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="🇹🇷">
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                    <span class="text-sm text-gray-700">Aktif</span>
                </label>
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_default" value="1" class="mr-2">
                    <span class="text-sm text-gray-700">Varsayılan Dil</span>
                </label>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addLanguageModal').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                    İptal
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Kaydet
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Language Modal -->
<div id="editLanguageModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium">Dil Düzenle</h3>
            <button onclick="document.getElementById('editLanguageModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="editLanguageForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Dil Adı</label>
                <input type="text" name="name" id="edit_name" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Bayrak Emoji</label>
                <input type="text" name="flag_icon" id="edit_flag_icon" maxlength="10" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="mr-2">
                    <span class="text-sm text-gray-700">Aktif</span>
                </label>
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_default" id="edit_is_default" value="1" class="mr-2">
                    <span class="text-sm text-gray-700">Varsayılan Dil</span>
                </label>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('editLanguageModal').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                    İptal
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Güncelle
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function editLanguage(id, name, flag, isActive, isDefault, sortOrder) {
    document.getElementById('editLanguageForm').action = `/admin/languages/${id}`;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_flag_icon').value = flag;
    document.getElementById('edit_is_active').checked = isActive;
    document.getElementById('edit_is_default').checked = isDefault;
    document.getElementById('editLanguageModal').classList.remove('hidden');
}
</script>
@endsection
