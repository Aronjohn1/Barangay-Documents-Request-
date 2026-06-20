
<?php require_once '../database/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>

    <style>
 .stat-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }
    .tracking-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        overflow: hidden;
    }
    .tracking-card .card-header {
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        padding: 1rem 1.25rem;
    }
    .tracking-badge {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        color: #dc3545;
        background: #fff0f1;
        border: 1px solid #ffd6d9;
        border-radius: 8px;
        padding: 5px 12px;
        letter-spacing: 0.5px;
        transition: background 0.15s;
    }
    .tracking-badge:hover {
        background: #ffe3e5;
    }
    .tracking-row {
        padding: 10px 1.25rem;
        border-bottom: 1px solid #f8f8f8;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tracking-row:last-child {
        border-bottom: none;
    }
    .tracking-index {
        font-size: 0.7rem;
        color: #aaa;
        font-weight: 600;
        width: 18px;
        text-align: center;
    }
    .empty-state {
        padding: 2rem 1rem;
        text-align: center;
        color: #aaa;
    }
    .empty-state i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        display: block;
    }
    .dashboard-header {
        background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #fde8e8;
    }

    
    .welcome-badge {
        background: linear-gradient(135deg, #1036ce, #1036ce);
        color: white;
        border-radius: 50px;
        padding: 6px 16px;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
       
    }
    </style>
</head>
<body>
