
    <x-layout>
        <x-slot:title>
            Login
        </x-slot:title>
       
    
        <div class="min-h-screen flex items-center justify-center p-4" >
                

            <div class="max-w-md w-full flex flex-col gap-4 bg-white p-6 rounded shadow ">
                <div class="card-body">
                    <div>
                        <h2 class="card-title justify-center text-2xl">Login</h2>
                        
                        <form action="{{route('login')}}" method="post">
                            @csrf
                                 @if ($errors->any())
                                <ul class="alert alert-error mb-4" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <div class="mb-4">
                                <label for="email" class="label ">Email</label>
                                <input type="email" name="email" class="input input-bordered w-full mt-3" required>
                                
                                

                            </div>
                            <div class="mb-4">
                                <label for="password" class="label mb-3">Password</label>
                                <input type="password" name="password" class="input input-bordered w-full " required>
                            </div>
                            <button type="submit" class="btn btn-primary w-full">
                                         Sign In
                            </button>


                        </form>
                    </div>
                </div>
                
            </div>
        </div>
        
    </x-layout>


