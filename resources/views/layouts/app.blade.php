<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Attendance System') - MyChurch</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Enhanced White Mode Styles */
        .stat-card {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border-radius: 1rem;
            padding: 1.75rem;
            color: white;
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.25), 0 10px 10px -5px rgba(79, 70, 229, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 35px -5px rgba(79, 70, 229, 0.35), 0 15px 15px -5px rgba(79, 70, 229, 0.08);
        }
        
        .sidebar-item.active {
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            border-left: 4px solid #4f46e5;
            color: #4338ca;
            font-weight: 600;
        }
        
        /* Enhanced Card Styles */
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
        }
        
        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: translateY(-1px);
        }
        
        /* Enhanced Form Controls */
        .form-control, .form-select {
            background-color: #ffffff;
            border: 2px solid #e5e7eb;
            color: #1f2937;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: #4f46e5;
            color: #1f2937;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }
        
        /* Enhanced Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca, #4f46e5);
            transform: translateY(-1px);
            box-shadow: 0 8px 12px -1px rgba(79, 70, 229, 0.4);
        }
        
        .btn-secondary {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            color: #374151;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .btn-secondary:hover {
            background: #e5e7eb;
            border-color: #9ca3af;
            color: #1f2937;
        }
        
        /* Enhanced Text Colors for White Mode */
        .text-muted {
            color: #4b5563 !important;
            font-weight: 500;
        }
        
        .text-primary {
            color: #4f46e5 !important;
        }
        
        .text-secondary {
            color: #374151 !important;
        }
        
        .text-dark {
            color: #1f2937 !important;
            font-weight: 600;
        }
        
        .text-white {
            color: #ffffff !important;
            font-weight: 500;
        }
        
        /* Ensure all text is visible on white backgrounds */
        h1, h2, h3, h4, h5, h6 {
            color: #1f2937 !important;
            font-weight: 600;
        }
        
        p, span, div, td, th, li, a:not(.btn):not(.text-white) {
            color: #374151 !important;
        }
        
        .card-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%) !important;
            border-bottom: 1px solid #e5e7eb !important;
        }
        
        .card-header h5, .card-header h3, .card-header h4 {
            color: #1f2937 !important;
            font-weight: 600;
        }
        
        /* Bootstrap overrides for better text visibility */
        .fw-bold {
            color: #1f2937 !important;
            font-weight: 700 !important;
        }
        
        .text-muted-custom {
            color: #6b7280 !important;
        }
        
        /* Enhanced badge text visibility */
        .badge {
            color: #ffffff !important;
            font-weight: 600;
        }
        
        /* Enhanced link visibility */
        a:not(.btn) {
            color: #4f46e5 !important;
            font-weight: 500;
        }
        
        a:not(.btn):hover {
            color: #4338ca !important;
            text-decoration: underline;
        }
        
        /* Form labels */
        .form-label {
            color: #374151 !important;
            font-weight: 600 !important;
        }
        
        /* Placeholder text */
        input::placeholder, textarea::placeholder {
            color: #9ca3af !important;
            font-weight: 400;
        }
        
        /* Select options */
        select option {
            color: #1f2937 !important;
            background-color: #ffffff !important;
        }
        
        /* Code blocks */
        pre, code {
            color: #1f2937 !important;
            background-color: #f3f4f6 !important;
        }
        
        /* Alert text */
        .alert {
            color: #1f2937 !important;
        }
        
        .alert-success {
            color: #065f46 !important;
        }
        
        .alert-warning {
            color: #92400e !important;
        }
        
        .alert-danger {
            color: #991b1b !important;
        }
        
        .alert-info {
            color: #1e40af !important;
        }
        
        /* Enhanced Table Styles */
        .table {
            background: #ffffff;
        }
        
        .table thead th {
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
            color: #374151;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }
        
        .table tbody tr:hover {
            background: #f9fafb;
        }
        
        /* Enhanced Badge Styles */
        .badge {
            font-weight: 600;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
        }
        
        .bg-success {
            background: linear-gradient(135deg, #10b981, #059669) !important;
        }
        
        .bg-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706) !important;
        }
        
        .bg-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626) !important;
        }
        
        .bg-info {
            background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
        }
        
        /* Enhanced Input Field Visibility */
        input[type="text"], input[type="email"], input[type="password"], 
        input[type="number"], input[type="date"], select, textarea {
            background-color: #ffffff !important;
            border: 2px solid #e5e7eb !important;
            color: #1f2937 !important;
            font-weight: 500 !important;
            padding: 0.75rem 1rem !important;
            border-radius: 0.5rem !important;
            transition: all 0.2s ease !important;
        }
        
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus, 
        input[type="number"]:focus, input[type="date"]:focus, select:focus, textarea:focus {
            background-color: #ffffff !important;
            border-color: #4f46e5 !important;
            color: #1f2937 !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
            outline: none !important;
        }
        
        /* Enhanced Label Styles */
        label {
            color: #374151 !important;
            font-weight: 600 !important;
            margin-bottom: 0.5rem !important;
        }
        
        /* Eye-friendly Background */
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #1f2937;
        }
        
        /* Enhanced Link Styles */
        a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        
        a:hover {
            color: #4338ca;
            text-decoration: underline;
        }
        
        /* Enhanced Code Blocks */
        code {
            background: #f3f4f6;
            color: #1f2937;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 600;
            border: 1px solid #e5e7eb;
        }
        
        /* Enhanced Alert Styles */
        .alert {
            border: none;
            border-radius: 0.5rem;
            font-weight: 500;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fed7aa, #fdba74);
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }
    </style>
</head>
<body class="bg-gray-50">
    @yield('content')
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
