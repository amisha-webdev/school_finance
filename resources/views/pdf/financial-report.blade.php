```html
<!DOCTYPE html>
<html>
<head>
    <title>Financial Report</title>

    <style>

        body{
            font-family: DejaVu Sans;
            margin:40px;
            color:#333;
        }

        .header{
            text-align:center;
            margin-bottom:40px;
        }

        .header h1{
            margin:0;
            font-size:30px;
        }

        .header p{
            margin-top:5px;
            font-size:14px;
        }

        .report-date{
            text-align:right;
            margin-bottom:20px;
            font-size:14px;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:14px;
            text-align:left;
        }

        table th{
            background:#f2f2f2;
        }

        .total{
            font-weight:bold;
            background:#f9f9f9;
        }

        .footer{
            margin-top:60px;
            text-align:right;
        }

    </style>

</head>

<body>

    <div class="header">

        <h1>LEADNEXA CONSULTING</h1>

        <p>
            Financial Summary Report
        </p>

    </div>


    <div class="report-date">

        <strong>Date:</strong>
        {{ date('d-m-Y') }}

    </div>


    <table>

        <thead>

            <tr>
                <th>#</th>
                <th>Summary Type</th>
                <th>Amount</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td>1</td>
                <td>Income Summary</td>
                <td>₹ {{ $totalIncome }}</td>
            </tr>

            <tr>
                <td>2</td>
                <td>Expense Summary</td>
                <td>₹ {{ $totalExpense }}</td>
            </tr>

            <tr>
                <td>3</td>
                <td>Payroll Summary</td>
                <td>₹ {{ $totalPayroll }}</td>
            </tr>

            <tr class="total">
                <td>4</td>
                <td>Net Profit</td>
                <td>₹ {{ $netProfit }}</td>
            </tr>

        </tbody>

    </table>


    <div class="footer">

        <p>
            Authorized Signature
        </p>

        <br><br>

        ______________________

    </div>

</body>
</html>
```
