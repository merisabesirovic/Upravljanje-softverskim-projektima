<h1>Heloo</h1>
<form method="POST" action="{{ route('logout')}}">
    @csrf
    <button type="submit">Log out</button>
</form>