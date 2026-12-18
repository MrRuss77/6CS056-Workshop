
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Training Institute</title>
</head>
<body>
    <nav>
        @guest
            <a href="{{ route('register') }}">Register</a> |
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="/students">Students</a> |
            <a href="/courses">Courses</a> |

            <form action="{{ route('logout') }}" method="POST"
                  style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>

    <hr>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div style="color:red">
            <h3>Please fix the following errors:</h3>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>
