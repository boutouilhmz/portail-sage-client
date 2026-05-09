<!DOCTYPE html>
<html>
<head>
    <title>Test Connexion Sage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Test Connexion Sage SQL Server</h2>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Résultats des tests</h5>
            </div>
            <div class="card-body">
                @foreach($results as $test => $result)
                    <div class="mb-3">
                        <strong>{{ ucfirst(str_replace('_', ' ', $test)) }}:</strong><br>
                        @if(is_array($result))
                            <ul>
                                @foreach($result as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @else
                            <code>{{ $result }}</code>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Configuration actuelle (.env)</h5>
            </div>
            <div class="card-body">
                <p><strong>SAGE_DB_HOST:</strong> {{ env('SAGE_DB_HOST') }}</p>
                <p><strong>SAGE_DB_PORT:</strong> {{ env('SAGE_DB_PORT') }}</p>
                <p><strong>SAGE_DB_DATABASE:</strong> {{ env('SAGE_DB_DATABASE') }}</p>
                <p><strong>SAGE_DB_USERNAME:</strong> {{ env('SAGE_DB_USERNAME') }}</p>
                <p><strong>SAGE_DB_PASSWORD:</strong> {{ env('SAGE_DB_PASSWORD') ? '***' : '(vide)' }}</p>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="/dashboard" class="btn btn-primary">Retour au Dashboard</a>
        </div>
    </div>
</body>
</html>
