<!DOCTYPE html>
<html>
    <head>
        <title>Character Dictionary</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>

    <div class="container mt-5">

        <h1 style="margin-bottom: 40px;">Character Dictionary</h1>

        <h2 style="margin-bottom: 20px; font-size: 32px; font-weight: 600;">Characters</h2>

        <a href="{{ route('characters.create') }}" class="btn btn-outline-primary mb-4" style="border-radius: 6px;">
        + Create character
        </a>

        @foreach($characters as $character)

        <div style="display: flex; justify-content: space-between; align-items: flex-start; padding: 24px 0; border-bottom: 1px solid #e0e0e0;">
            
            <div>
                <h3 style="margin: 0 0 8px 0; font-size: 20px; font-weight: 600;">{{ $character->name }}</h3>
                <p style="margin: 4px 0; color: #666; font-size: 14px;">{{ $character->power }}</p>
                <p style="margin: 4px 0; color: #999; font-size: 13px;">{{ $character->universe }}</p>
            </div>

            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm" type="button" id="dropdownMenuButton{{ $character->id }}" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 4px;">
                    Actions <span style="margin-left: 4px;">▼</span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $character->id }}">
                    <li><a class="dropdown-item" href="{{ route('characters.edit',$character->id) }}">Edit</a></li>
                    <li><form action="{{ route('characters.destroy',$character->id) }}" method="POST" style="display:inline; padding: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item" style="border: none; background: none; cursor: pointer; color: #dc3545;">Delete</button>
                    </form></li>
                </ul>
            </div>

        </div>

        @endforeach

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>