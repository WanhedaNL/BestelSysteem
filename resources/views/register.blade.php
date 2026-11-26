<x-layout>
    <x-slot:title>Register</x-slot:title>

    <x-slot>
        <div class="min-h-screen flex items-center justify-center p-4" >

            <div class="max-w-md w-full flex flex-col gap-4 bg-white p-6 rounded shadow ">
                <div class="card-body">
                    <div>
                        <h2 class="card-title justify-center text-2xl">Register</h2>
                        
                        <form action="{{ route('register.store') }}" method="post">
                            @csrf
                            @if ($errors->any())
                                <ul class="alert alert-error mb-4" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                             <div class="mb-4">
                                <label for="name" class="label mb-3">Name</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" class="input input-bordered w-full " required>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="label ">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full mt-3" required>
                                
                                

                            </div>
                            <div class="mb-4">
                                <label for="password" class="label mb-3">Password</label>
                                <input id="password" type="password" name="password" autocomplete="new-password" class="input input-bordered w-full " required>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="label mb-3">Confirm password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="input input-bordered w-full" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-full">
                                         Register
                            </button>


                        </form>
                        @if (session()->has('succes'))
                            <div class="alert alert-succes" role="status">
                                {{ session('success') }}
                            </div>
                        
                        @endif
                    </div>
                </div>
                
            </div>
        </div>
    </x-slot>

</x-layout>
