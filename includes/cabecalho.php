<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgendaPro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .bg-gradient-primary { background: linear-gradient(135deg, #0d6efd, #0dcaf0); }
        .card { border: none; border-radius: 16px; transition: transform 0.2s; }
        .table-wrapper { background: #fff; border-radius: 16px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .btn { border-radius: 8px; font-weight: 500; }
        .form-control, .input-group-text { border-radius: 8px; border-color: #dee2e6; }
        .input-group-text { background-color: #f8f9fa; color: #6c757d; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-primary mb-5 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="index.php">
                <i class="bi bi-journal-bookmark-fill me-2"></i>AgendaPro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-person-lines-fill me-1"></i> Contatos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php"><i class="bi bi-briefcase-fill me-1"></i> Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="produtos.php"><i class="bi bi-box-seam-fill me-1"></i> Produtos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">