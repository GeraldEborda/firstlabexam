<!DOCTYPE html>
<html>
<head>
    <title>Character Dictionary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 style="margin-bottom: 40px;">Character Dictionary</h1>
        
        <h2 style="margin-bottom: 30px; font-size: 28px; font-weight: 600;">Create Character</h2>
        
        <form action="{{ route('characters.store') }}" method="POST" style="max-width: 500px;">
        @csrf
        
            <div class="mb-3">
                <label for="name" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Name" style="height: 38px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div class="mb-3">
                <label for="power" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Power</label>
                <input type="text" name="power" id="power" class="form-control" placeholder="Power" style="height: 38px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div class="mb-4">
                <label for="universe" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Universe</label>
                <input type="text" name="universe" id="universe" class="form-control" placeholder="Universe" style="height: 38px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn" style="background-color: #000; color: white; border-radius: 4px; padding: 8px 24px; border: none; cursor: pointer;">Add Character</button>
                <a href="{{ route('characters.index') }}" class="btn" style="background-color: white; color: #dc3545; border: 1px solid #dc3545; border-radius: 4px; padding: 8px 24px; text-decoration: none;">Cancel</a>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>