@section('title', 'Create a new account')

<style>
    @keyframes aurora {
        0% {
            background-position: 0% 50%;
            transform: rotate(0deg);
        }
        0% {
            background-position: 100% 50%;
            transform: rotate(5deg);
        }
        0% {
            background-position: 0% 50%;
            transform: rotate(0deg);
        }
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-20px) rotate(2deg);
        }
    }
    
    .aurora-bg {
        background: linear-gradient(125deg, #000000, #000814, #001d3d, #003566, #001d3d, #000814, #000000);
        background-size: 400% 400%;
        animation: aurora 25s ease infinite;
    }
    
    .aurora-glow {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 25% 25%, rgba(0, 77, 64, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 75% 75%, rgba(0, 137, 123, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 50% 50%, rgba(0, 200, 83, 0.08) 0%, transparent 70%);
        animation: aurora 30s ease infinite, float 20s ease-in-out infinite;
        pointer-events: none;
    }
    
    .aurora-particles {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(2px 2px at 20% 30%, rgba(0, 255, 170, 0.3), transparent),
            radial-gradient(2px 2px at 60% 70%, rgba(0, 200, 255, 0.2), transparent),
            radial-gradient(1px 1px at 50% 50%, rgba(77, 255, 0, 0.4), transparent);
        background-size: 200px 200px;
        background-position: 0 0, 40px 60px, 130px 270px;
        animation: aurora 40s linear infinite;
        pointer-events: none;
    }
</style>

<div class="relative min-h-screen overflow-hidden">
    <div class="aurora-bg absolute inset-0"></div>
    <div class="aurora-glow"></div>
    <div class="aurora-particles"></div>
    
    <div class="relative z-10 flex flex-col justify-center py-12 sm:px-6 lg:px-8 min-h-screen">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <a href="{{ route('home') }}">
                <x-logo class="w-auto h-16 mx-auto text-green-400 filter drop-shadow-lg" />
            </a>

            <h2 class="mt-6 text-3xl font-extrabold text-center text-white leading-9 drop-shadow-md">
                Create a new account
            </h2>
            
            <p class="mt-2 text-sm text-center text-gray-300 leading-5 max-w">
                Or
                <a href="{{ route('login') }}" class="font-medium text-green-400 hover:text-green-300 focus:outline-none focus:underline transition ease-in-out duration-150">
                    sign in to your account
                </a>
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="px-4 py-8 bg-gray-900/90 backdrop-blur-md border border-gray-800/70 rounded-xl shadow-2xl sm:px-10">
                <form wire:submit.prevent="register">
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 leading-5">
                            Name
                        </label>

                        <div class="mt-1 rounded-md shadow-sm">
                            <input wire:model.lazy="name" id="name" type="text" required autofocus class="appearance-none block w-full px-3 py-2 bg-gray-800/80 border border-gray-700 rounded-md placeholder-gray-500 text-white focus:outline-none focus:ring-green-600 focus:border-green-600 transition duration-150 ease-in-out sm:text-sm sm:leading-5 @error('name') border-red-500 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red @enderror" />
                        </div>

                        @error('name')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label for="email" class="block text-sm font-medium text-gray-300 leading-5">
                            Email address
                        </label>

                        <div class="mt-1 rounded-md shadow-sm">
                            <input wire:model.lazy="email" id="email" type="email" required class="appearance-none block w-full px-3 py-2 bg-gray-800/80 border border-gray-700 rounded-md placeholder-gray-500 text-white focus:outline-none focus:ring-green-600 focus:border-green-600 transition duration-150 ease-in-out sm:text-sm sm:leading-5 @error('email') border-red-500 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red @enderror" />
                        </div>

                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label for="password" class="block text-sm font-medium text-gray-300 leading-5">
                            Password
                        </label>

                        <div class="mt-1 rounded-md shadow-sm">
                            <input wire:model.lazy="password" id="password" type="password" required class="appearance-none block w-full px-3 py-2 bg-gray-800/80 border border-gray-700 rounded-md placeholder-gray-500 text-white focus:outline-none focus:ring-green-600 focus:border-green-600 transition duration-150 ease-in-out sm:text-sm sm:leading-5 @error('password') border-red-500 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red @enderror" />
                        </div>

                        @error('password')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 leading-5">
                            Confirm Password
                        </label>

                        <div class="mt-1 rounded-md shadow-sm">
                            <input wire:model.lazy="passwordConfirmation" id="password_confirmation" type="password" required class="appearance-none block w-full px-3 py-2 bg-gray-800/80 border border-gray-700 rounded-md placeholder-gray-500 text-white focus:outline-none focus:ring-green-600 focus:border-green-600 transition duration-150 ease-in-out sm:text-sm sm:leading-5 @error('password_confirmation') border-red-500 text-red-900 placeholder-red-300 focus:border-red-500 focus:ring-red @enderror" />
                        </div>

                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <span class="block w-full rounded-md shadow-sm">
                            <button type="submit" class="flex justify-center w-full px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-green-800 to-emerald-700 border border-transparent rounded-md hover:from-green-700 hover:to-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-700 active:bg-green-800 transition duration-150 ease-in-out shadow-lg">
                                Register
                            </button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>