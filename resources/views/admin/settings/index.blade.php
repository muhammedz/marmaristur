@extends('admin.layouts.app')

@section('title', 'Site Ayarları')
@section('page-title', 'Site Ayarları')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        
        <div class="mb-8">
            <h3 class="text-xl font-bold mb-4 pb-2 border-b">Genel Ayarlar</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block font-semibold mb-2">Site Adı</label>
                    <input type="text" name="settings[site_name]" 
                           value="{{ $settings->get('general')->where('key', 'site_name')->first()->value ?? '' }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Site Açıklaması</label>
                    <textarea name="settings[site_description]" rows="3"
                              class="w-full px-4 py-2 border rounded-lg">{{ $settings->get('general')->where('key', 'site_description')->first()->value ?? '' }}</textarea>
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Varsayılan Para Birimi</label>
                    <select name="settings[default_currency]" class="w-full px-4 py-2 border rounded-lg">
                        <option value="TRY">TRY - Türk Lirası</option>
                        <option value="USD">USD - Amerikan Doları</option>
                        <option value="EUR">EUR - Euro</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="mb-8">
            <h3 class="text-xl font-bold mb-4 pb-2 border-b">İletişim Bilgileri</h3>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-2">E-posta</label>
                    <input type="email" name="settings[contact_email]" 
                           value="{{ $settings->get('contact')->where('key', 'contact_email')->first()->value ?? '' }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Telefon</label>
                    <input type="text" name="settings[contact_phone]" 
                           value="{{ $settings->get('contact')->where('key', 'contact_phone')->first()->value ?? '' }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">WhatsApp Numarası</label>
                    <input type="text" name="settings[whatsapp_number]" 
                           value="{{ $settings->get('contact')->where('key', 'whatsapp_number')->first()->value ?? '' }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Adres</label>
                    <input type="text" name="settings[contact_address]" 
                           value="{{ $settings->get('contact')->where('key', 'contact_address')->first()->value ?? '' }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
            </div>
        </div>
        
        <div class="mb-8">
            <h3 class="text-xl font-bold mb-4 pb-2 border-b">Sosyal Medya</h3>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-2">Facebook URL</label>
                    <input type="url" name="settings[facebook_url]" 
                           value="{{ $settings->get('social')->where('key', 'facebook_url')->first()->value ?? '' }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Instagram URL</label>
                    <input type="url" name="settings[instagram_url]" 
                           value="{{ $settings->get('social')->where('key', 'instagram_url')->first()->value ?? '' }}"
                           class="w-full px-4 py-2 border rounded-lg">
                </div>
            </div>
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">
                Kaydet
            </button>
        </div>
    </form>
</div>
@endsection
