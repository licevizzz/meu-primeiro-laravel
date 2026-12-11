{{-- @dd($name, $hobbes) --}}

<h1>Hello, World!</h1>
<p> Oii, meu nome é {{ $name }}</p>
<p>Meu hobbes são:</p>

<ul> 
  @foreach ($hobbes as $hobbe)
    <li>
      {{ $hobbe }}
    </li>
  @endforeach
</ul>