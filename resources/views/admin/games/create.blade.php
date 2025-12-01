@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 to-rose-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Add New Game</h1>
            <p class="text-gray-600">Fill in the game information below</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-8">
                <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Game Title *</label>
                                <input type="text" name="title" 
                                       value="{{ old('title') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition duration-200"
                                       required placeholder="Enter game title">
                                @error('title')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Developer *</label>
                                <input type="text" name="developer" 
                                       value="{{ old('developer') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition duration-200"
                                       required placeholder="Enter developer name">
                                @error('developer')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">Price ($) *</label>
                                    <input type="number" step="0.01" name="price" 
                                           value="{{ old('price') }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition duration-200"
                                           required placeholder="0.00" min="0">
                                    @error('price')
                                        <p class="text-red-500 text-sm mt-2 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-3">Version</label>
                                    <input type="text" name="version" 
                                           value="{{ old('version', '1.0.0') }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition duration-200"
                                           required placeholder="1.0.0">
                                    @error('version')
                                        <p class="text-red-500 text-sm mt-2 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                                <input type="checkbox" name="is_active" value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}
                                       class="h-5 w-5 text-pink-600 rounded focus:ring-pink-500 border-gray-300">
                                <label class="ml-3 text-sm font-medium text-gray-700">
                                    Active (show to users)
                                </label>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-6">
                            <!-- Image Upload with Drag & Drop -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Game Image *</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center transition duration-200"
                                     id="dropZone"
                                     ondragover="handleDragOver(event)"
                                     ondragleave="handleDragLeave(event)" 
                                     ondrop="handleDrop(event)">
                                    <input type="file" name="image" id="imageInput" 
                                           class="hidden" accept="image/*" required>
                                    <div id="imagePreview" class="mb-4">
                                        <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-3"></i>
                                        <p class="text-gray-500 text-sm">Drag & drop image here or click to upload</p>
                                        <p class="text-gray-400 text-xs mt-1">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                    <button type="button" onclick="document.getElementById('imageInput').click()" 
                                            class="bg-pink-600 text-white px-6 py-2 rounded-lg hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-500 transition duration-200">
                                        <i class="fas fa-image mr-2"></i>Choose Image
                                    </button>
                                </div>
                                @error('image')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                                <p class="text-gray-500 text-xs mt-2">Recommended: 400x300 pixels, max 2MB</p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Description *</label>
                                <textarea name="description" rows="6"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition duration-200 resize-none"
                                          required placeholder="Enter game description...">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.games.index') }}" 
                           class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 transition duration-200 font-medium">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-3 bg-gradient-to-r from-pink-600 to-rose-600 text-white rounded-lg hover:from-pink-700 hover:to-rose-800 focus:outline-none focus:ring-2 focus:ring-pink-500 transition duration-200 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-plus-circle mr-2"></i>Create Game
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Drag & Drop -->
<script>
// Drag & Drop Functions
function handleDragOver(e) {
    e.preventDefault();
    e.stopPropagation();
    document.getElementById('dropZone').classList.add('border-pink-500', 'bg-pink-50');
    document.getElementById('dropZone').classList.remove('border-gray-300');
}

function handleDragLeave(e) {
    e.preventDefault();
    e.stopPropagation();
    document.getElementById('dropZone').classList.remove('border-pink-500', 'bg-pink-50');
    document.getElementById('dropZone').classList.add('border-gray-300');
}

function handleDrop(e) {
    e.preventDefault();
    e.stopPropagation();
    
    document.getElementById('dropZone').classList.remove('border-pink-500', 'bg-pink-50');
    document.getElementById('dropZone').classList.add('border-gray-300');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        handleImageFile(file);
    }
}

// Handle file from input
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        handleImageFile(file);
    }
});

// Process image file
function handleImageFile(file) {
    // Validate file type
    if (!file.type.startsWith('image/')) {
        alert('Please upload an image file (PNG, JPG, GIF)');
        return;
    }
    
    // Validate file size (2MB)
    if (file.size > 2 * 1024 * 1024) {
        alert('File size must be less than 2MB');
        return;
    }
    
    // Create a new FileList and set it to the input
    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    document.getElementById('imageInput').files = dataTransfer.files;
    
    // Show preview
    showImagePreview(file);
}

// Show image preview
function showImagePreview(file) {
    const preview = document.getElementById('imagePreview');
    const reader = new FileReader();
    
    reader.onload = function(e) {
        preview.innerHTML = `
            <div class="relative inline-block">
                <img src="${e.target.result}" class="max-h-48 rounded-lg shadow-md border-2 border-pink-200">
                <button type="button" onclick="removeImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition duration-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-green-600 text-sm mt-2">
                <i class="fas fa-check-circle mr-1"></i>
                ${file.name} (${formatFileSize(file.size)})
            </p>
        `;
    }
    
    reader.readAsDataURL(file);
}

// Remove image
function removeImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreview').innerHTML = `
        <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-3"></i>
        <p class="text-gray-500 text-sm">Drag & drop image here or click to upload</p>
        <p class="text-gray-400 text-xs mt-1">PNG, JPG, GIF up to 2MB</p>
    `;
}

// Format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Form loading state
document.querySelector('form').addEventListener('submit', function() {
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating Game...';
    submitBtn.disabled = true;
});
</script>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* Custom scrollbar for textarea */
textarea::-webkit-scrollbar {
    width: 6px;
}

textarea::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

textarea::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

textarea::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Smooth transitions for drag & drop */
#dropZone {
    transition: all 0.3s ease;
}

#dropZone:hover {
    border-color: #ec4899;
    background-color: #fdf2f8;
}
</style>
@endsection