@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">✏️ Edit Game</h1>
            <p class="text-gray-600">Update information for: <span class="font-semibold text-purple-600">{{ $game->title }}</span></p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-8">
                <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Left Column - Basic Info -->
                        <div class="space-y-6">
                            <!-- Game Title -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Judul Game *</label>
                                <input type="text" name="title" 
                                       value="{{ old('title', $game->title) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       required placeholder="Masukkan judul game">
                                @error('title')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Developer -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Developer *</label>
                                <input type="text" name="developer" 
                                       value="{{ old('developer', $game->developer) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       required placeholder="Nama developer">
                                @error('developer')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Price -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Harga ($) *</label>
                                <input type="number" step="0.01" name="price" 
                                       value="{{ old('price', $game->price) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       required placeholder="0.00" min="0">
                                @error('price')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Platform -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Platform</label>
                                <select name="platform" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                    <option value="PC" {{ old('platform', $game->platform) == 'PC' ? 'selected' : '' }}>PC</option>
                                    <option value="PlayStation" {{ old('platform', $game->platform) == 'PlayStation' ? 'selected' : '' }}>PlayStation</option>
                                    <option value="Xbox" {{ old('platform', $game->platform) == 'Xbox' ? 'selected' : '' }}>Xbox</option>
                                    <option value="Nintendo Switch" {{ old('platform', $game->platform) == 'Nintendo Switch' ? 'selected' : '' }}>Nintendo Switch</option>
                                    <option value="Mobile" {{ old('platform', $game->platform) == 'Mobile' ? 'selected' : '' }}>Mobile</option>
                                    <option value="Multi-platform" {{ old('platform', $game->platform) == 'Multi-platform' ? 'selected' : '' }}>Multi-platform</option>
                                </select>
                            </div>

                            <!-- Checkboxes -->
                            <div class="space-y-4">
                                <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                                    <input type="checkbox" name="is_active" value="1" 
                                           {{ old('is_active', $game->is_active) ? 'checked' : '' }}
                                           class="h-5 w-5 text-blue-600 rounded focus:ring-blue-500 border-gray-300">
                                    <label class="ml-3 text-sm font-medium text-gray-700">
                                        Tampilkan ke pengguna
                                    </label>
                                </div>
                                
                                <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                                    <input type="checkbox" name="is_featured" value="1" 
                                           {{ old('is_featured', $game->is_featured) ? 'checked' : '' }}
                                           class="h-5 w-5 text-purple-600 rounded focus:ring-purple-500 border-gray-300">
                                    <label class="ml-3 text-sm font-medium text-gray-700">
                                        Jadikan Featured Game
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Media & Description -->
                        <div class="space-y-6">
                            <!-- Current Image -->
                            @if($game->image)
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Gambar Saat Ini</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center">
                                    <img src="{{ asset('storage/' . $game->image) }}" 
                                         alt="{{ $game->title }}" 
                                         class="max-h-48 mx-auto rounded-lg shadow-md">
                                    <p class="text-gray-500 text-sm mt-2">Current image</p>
                                </div>
                            </div>
                            @endif

                            <!-- Image Upload -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    {{ $game->image ? 'Ganti Gambar' : 'Upload Gambar' }}
                                </label>
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition duration-200">
                                    <input type="file" name="image" id="imageInput" 
                                           class="hidden" accept="image/*">
                                    <div id="imagePreview" class="mb-4">
                                        <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-3"></i>
                                        <p class="text-gray-500 text-sm">Klik untuk {{ $game->image ? 'ganti' : 'upload' }} gambar</p>
                                    </div>
                                    <button type="button" onclick="document.getElementById('imageInput').click()" 
                                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                                        <i class="fas fa-image mr-2"></i>Pilih Gambar
                                    </button>
                                </div>
                                @error('image')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                                <p class="text-gray-500 text-xs mt-2">Rekomendasi: 400x300 pixels, maksimal 2MB</p>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Deskripsi *</label>
                                <textarea name="description" rows="6"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-none"
                                          required placeholder="Tulis deskripsi game yang menarik...">{{ old('description', $game->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Additional Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-gray-200">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Publisher</label>
                            <input type="text" name="publisher" 
                                   value="{{ old('publisher', $game->publisher) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="Enter publisher">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Release Date</label>
                            <input type="date" name="release_date" 
                                   value="{{ old('release_date', $game->release_date ? $game->release_date->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Genres</label>
                            <select name="genres[]" multiple 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                @php
                                    $currentGenres = $game->genres ? json_decode($game->genres) : [];
                                @endphp
                                <option value="Action" {{ in_array('Action', $currentGenres) ? 'selected' : '' }}>Action</option>
                                <option value="Adventure" {{ in_array('Adventure', $currentGenres) ? 'selected' : '' }}>Adventure</option>
                                <option value="RPG" {{ in_array('RPG', $currentGenres) ? 'selected' : '' }}>RPG</option>
                                <option value="Strategy" {{ in_array('Strategy', $currentGenres) ? 'selected' : '' }}>Strategy</option>
                                <option value="Sports" {{ in_array('Sports', $currentGenres) ? 'selected' : '' }}>Sports</option>
                                <option value="Racing" {{ in_array('Racing', $currentGenres) ? 'selected' : '' }}>Racing</option>
                            </select>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.games.index') }}" 
                           class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200 font-medium">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-200 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-save mr-2"></i>Update Game
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Image Preview -->
<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <div class="relative">
                    <img src="${e.target.result}" class="max-h-48 mx-auto rounded-lg shadow-md">
                    <button type="button" onclick="removeImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
        }
        reader.readAsDataURL(file);
    }
});

function removeImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreview').innerHTML = `
        <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-3"></i>
        <p class="text-gray-500 text-sm">Klik untuk upload gambar game</p>
    `;
}
</script>

<style>
select[multiple] {
    height: 120px;
}
</style>
@endsection