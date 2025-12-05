<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Employees Report - {{ $company->nama }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .company-info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Employees Report</h1>
    </div>
    
    <div class="company-info">
        <h2>Company: {{ $company->nama }}</h2>
        <p><strong>Email:</strong> {{ $company->email }}</p>
        <p><strong>Website:</strong> {{ $company->website }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $index => $employee)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $employee->nama }}</td>
                    <td>{{ $employee->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center;">No employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Generated on {{ date('d M Y H:i:s') }}</p>
        <p>Total Employees: {{ $employees->count() }}</p>
    </div>
</body>
</html>

