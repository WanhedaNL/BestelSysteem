<nav class="navbar bg-base-100">
        <div class="navbar-start">
            <a href="{{ route('home') }}" class="btn btn-ghost text-2xl text-heading/">BestelSysteem</a>
        </div>
         <div class="navbar-end gap-2">
            <a href="{{ route('login') }}" class="btn btn-ghost btn-l">Inlog</a>
            <a href="{{ route('register') }}" class="btn btn-ghost btn-l">Registeren</a>
            <a href="{{ route('product') }}" class="btn btn-ghost btn-l">Menu</a>
            <a href="#" class="btn btn-ghost btn-l">Winkelwagen</a>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit">Uitloggen</button>
            </form>
            
        </div>


</nav>
