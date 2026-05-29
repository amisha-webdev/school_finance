<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>

    <style>

        body{
            font-family: DejaVu Sans;
            margin:40px;
        }

        .header{
            text-align:center;
            margin-bottom:20px;
        }

        .title{
            font-size:15px;
            font-weight:bold;
        }

        .sub{
            font-size:14px;
        }

        .receipt-info{
            margin-top:20px;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:10px;
        }

        .footer{
            margin-top:40px;
        }

    </style>

</head>

<body>

    <div class="header">

        <div class="title">
            <h3>MINISTRY OF EDUCATION</h3>
            <P>RISMA HIGH SCHOOL</P>
        </div>

        <div class="sub">
            OFFICIAL RECEIPT
        </div>

    </div>


    <div class="receipt-info">

        <p>
    <strong>Date:</strong>
    {{ date('d-m-Y') }}
</p>

        <p>
            <strong>Receipt No:</strong>
            {{ $income->id }}
        </p>

        <p>
            <strong>Student Name:</strong>
            {{ $income->student_name }}
        </p>

        

    </div>


    <table>

        <thead>

            <tr>
                <th>#</th>
                <th>Particular</th>
                <th>Amount</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td>1</td>
                <td>{{ $income->fee_type }}</td>
                <td>₹ {{ $income->amount }}</td>
            </tr>

            <tr>
                <td colspan="2">
                    <strong>Total Paid</strong>
                </td>

                <td>
                    <strong>
                        ₹ {{ $income->amount }}
                    </strong>
                </td>
            </tr>

        </tbody>

    </table>


    <div class="footer">

        <p>
            Payment Date:
            {{ $income->payment_date }}
        </p>

        <br><br>

        <p>
            Signature: ____________________
        </p>

    </div>

</body>
</html>