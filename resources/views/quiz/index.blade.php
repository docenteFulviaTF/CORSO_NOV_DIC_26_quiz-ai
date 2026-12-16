<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Genera quiz</title>
</head>
<body>
    <h1>Genera quiz</h1>

    <form method="POST" action="{{ route('quiz.genera') }}">
        @csrf
        <label for="argomento">Argomento</label>
        <input type="text" id="argomento" name="argomento"
               value="{{ old('argomento', $argomento ?? '') }}"
               required maxlength="200">
        <button type="submit">Genera</button>

        @error('argomento')
            <p style="color: red">{{ $message }}</p>
        @enderror
    </form>

    @isset($domande)
        <h2>Quiz su: {{ $argomento }}</h2>

        @foreach ($domande as $d)
            <h3>{{ $loop->iteration }}. {{ $d['domanda'] }}</h3>
            <ol type="A">
                @foreach ($d['opzioni'] as $j => $opzione)
                    <li>
                        {{ $opzione }}
                        @if ($j === $d['corretta']) ✔ @endif
                    </li>
                @endforeach
            </ol>
        @endforeach
    @endisset
</body>
</html>
