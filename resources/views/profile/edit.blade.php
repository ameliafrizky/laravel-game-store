@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">👤 User Profile</h1>
            <p class="text-gray-600 mt-2">Manage your account settings and preferences</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Sidebar Menu -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-blue-500 rounded-full mx-auto flex items-center justify-center text-white text-2xl font-bold mb-3">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <h3 class="font-bold text-gray-800">{{ Auth::user()->name }}</h3>
                        <p class="text-gray-500 text-sm">{{ Auth::user()->email }}</p>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="#profile" class="flex items-center px-4 py-3 bg-purple-100 text-purple-700 rounded-lg font-medium">
                            <i class="fas fa-user mr-3"></i>Profile Information
                        </a>
                        <a href="#password" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition duration-200">
                            <i class="fas fa-lock mr-3"></i>Change Password
                        </a>
                        <a href="#history" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition duration-200">
                            <i class="fas fa-history mr-3"></i>Activity History
                        </a>
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.games.index') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg transition duration-200">
                            <i class="fas fa-crown mr-3"></i>Admin Panel
                        </a>
                        @endif
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Profile Information -->
                <div id="profile" class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">📝 Profile Information</h3>
                    
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ Auth::user()->name }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                                <input type="email" value="{{ Auth::user()->email }}" disabled
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-100 text-gray-500">
                                <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bio</label>
                            <textarea name="bio" rows="3" placeholder="Tell us about yourself..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-none"></textarea>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" 
                                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200 font-medium">
                                <i class="fas fa-save mr-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password -->
                <div id="password" class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">🔒 Change Password</h3>
                    
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Current Password</label>
                                <input type="password" name="current_password"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="Enter current password">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                                <input type="password" name="password"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="Enter new password">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
                                <input type="password" name="password_confirmation"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="Confirm new password">
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" 
                                    class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-200 font-medium">
                                <i class="fas fa-key mr-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Activity History -->
                <div id="history" class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">📊 Recent Activity</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-4">
                                <i class="fas fa-gamepad"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Viewed Games</p>
                                <p class="text-sm text-gray-600">You recently browsed our game collection</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-4">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Account Created</p>
                                <p class="text-sm text-gray-600">Joined on {{ Auth::user()->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        
                        @if(Auth::user()->isAdmin())
                        <div class="flex items-center p-4 bg-purple-50 rounded-lg border border-purple-200">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mr-4">
                                <i class="fas fa-crown"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Administrator</p>
                                <p class="text-sm text-gray-600">You have admin privileges</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Smooth Scroll Script -->
<script>
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});
</script>
@endsection