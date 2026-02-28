<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Maintenance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


<style>






        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #1e293b;
            color: white;
            padding-top: 20px;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            color: #cbd5e1;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
            color: white;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
            height: 100vh;
            overflow-y: auto;
        }

        .card {
            border-radius: 12px;

        }

        .card{
            transition: all 0.3s ease;
        }

        .card:hover{
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .btn {
            border-radius: 8px;
        }

        .kpi-card{
transition:0.3s;
border-radius:12px;
}

.kpi-card:hover{
transform:translateY(-5px);
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.card{
border-radius:12px;
}

    </style>
</head>
<body>

<div class="sidebar">
    <h4>⚙ Maintenance</h4>

    <a href="<?= site_url('reporting') ?>" class="<?= activeMenu('reporting') ?>">
        <i class="bi bi-graph-up"></i> Reporting
    </a>

    <a href="<?= site_url('interventions') ?>" class="<?= activeMenu('interventions') ?>">
        <i class="bi bi-tools"></i> Interventions
    </a>

    <a href="<?= site_url('demandes') ?>" class="<?= activeMenu('demandes') ?>">
        <i class="bi bi-clipboard-check"></i> Demandes
    </a>

    <a href="<?= site_url('pieces') ?>" class="<?= activeMenu('pieces') ?>">
        <i class="bi bi-box-seam"></i> Pièces
    </a>

    <a href="<?= site_url('equipements') ?>" class="<?= activeMenu('equipements') ?>">
        <i class="bi bi-hdd-network"></i> Équipements
    </a>
</div>

<div class="content">
    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>