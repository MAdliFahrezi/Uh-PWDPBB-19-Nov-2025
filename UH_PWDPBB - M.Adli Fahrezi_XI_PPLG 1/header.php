<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Sistem Data Dosen</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* Header Section */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
        }

        .header-section h1 {
            font-size: 28px;
            font-weight: 600;
        }

        .header-section h1 i {
            margin-right: 15px;
            color: #3498db;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-warning {
            background: #f39c12;
            color: white;
        }

        .btn-warning:hover {
            background: #e67e22;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-info {
            background: #1abc9c;
            color: white;
        }

        .btn-info:hover {
            background: #16a085;
        }

        /* Search Section */
        .search-section {
            padding: 20px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            flex: 1;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .search-box button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: #3498db;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-box button:hover {
            background: #2980b9;
        }

        .btn-clear {
            color: #e74c3c;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-clear:hover {
            text-decoration: underline;
        }

        /* Info Bar */
        .info-bar {
            padding: 15px 30px;
            background: #e8f4fc;
            border-bottom: 1px solid #bde0fe;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-data {
            font-weight: 600;
            color: #2c3e50;
        }

        .search-info {
            color: #7f8c8d;
            font-style: italic;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }

        .dosen-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dosen-table th {
            background: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .dosen-table td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        .dosen-table tr:hover {
            background: #f8f9fa;
        }

        .foto-dosen {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #bdc3c7;
        }

        .foto-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #bdc3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7f8c8d;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-S2 {
            background: #e74c3c;
            color: white;
        }

        .badge-S3 {
            background: #27ae60;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-buttons .btn {
            padding: 8px 12px;
            font-size: 14px;
        }

        /* No Data State */
        .no-data {
            text-align: center;
            padding: 60px 30px;
            color: #7f8c8d;
        }

        .no-data i {
            font-size: 80px;
            margin-bottom: 20px;
            color: #bdc3c7;
        }

        .no-data h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        /* Form Styles */
        .dosen-form {
            padding: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group label.required::after {
            content: " *";
            color: #e74c3c;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .readonly-field {
            background: #f8f9fa;
            color: #6c757d;
            cursor: not-allowed;
        }

        .form-info {
            font-size: 14px;
            color: #6c757d;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .btn-reset {
            background: #95a5a6;
            color: white;
        }

        .btn-reset:hover {
            background: #7f8c8d;
        }

        .btn-submit {
            background: #27ae60;
            color: white;
        }

        .btn-submit:hover {
            background: #219a52;
        }

        .btn-cancel {
            background: #95a5a6;
            color: white;
        }

        .btn-cancel:hover {
            background: #7f8c8d;
        }

        /* Image Preview */
        .image-preview {
            margin-top: 10px;
        }

        .image-preview-img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }

        .current-photo {
            margin-bottom: 15px;
        }

        .current-photo-img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #3498db;
        }

        .current-photo-label {
            display: block;
            margin-top: 5px;
            font-size: 14px;
            color: #6c757d;
        }

        /* Detail Card */
        .detail-card {
            margin: 30px;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            overflow: hidden;
        }

        .detail-header {
            display: flex;
            align-items: center;
            padding: 30px;
            background: linear-gradient(135deg, #34495e, #2c3e50);
            color: white;
        }

        .detail-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #3498db;
            margin-right: 30px;
        }

        .detail-photo-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #bdc3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7f8c8d;
            font-size: 40px;
            margin-right: 30px;
        }

        .detail-title h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .detail-title .nidn {
            font-size: 18px;
            opacity: 0.8;
            margin-bottom: 15px;
        }

        .detail-body {
            padding: 30px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }

        .detail-label {
            flex: 1;
            font-weight: 600;
            color: #2c3e50;
        }

        .detail-label i {
            margin-right: 10px;
            color: #3498db;
        }

        .detail-value {
            flex: 2;
            color: #34495e;
        }

        .detail-info {
            font-size: 14px;
            color: #7f8c8d;
            margin-left: 10px;
        }

        .detail-photo-small {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #bdc3c7;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            margin: 20px 30px;
            border-radius: 8px;
            font-weight: 600;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-section {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-header {
                flex-direction: column;
                text-align: center;
            }

            .detail-photo,
            .detail-photo-placeholder {
                margin-right: 0;
                margin-bottom: 20px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .form-actions {
                flex-direction: column;
            }

            .search-form {
                flex-direction: column;
                align-items: stretch;
            }

            .info-bar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <?php
    if(isset($_GET['message'])) {
        if($_GET['message'] == 'deleted') {
            echo "<div class='alert alert-success'>Data dosen berhasil dihapus.</div>";
        }
    }
    ?>