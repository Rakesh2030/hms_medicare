<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Discharge Summary - {{ $admission->admission_no }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 14px;
        }

        h1 {
            margin: 0;
            font-size: 22px;
        }

        h2 {
            font-size: 16px;
            border-bottom: 1px solid #999;
            padding-bottom: 4px;
            margin-top: 24px;
        }

        .head {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            padding: 5px 6px;
            text-align: left;
            vertical-align: top;
        }

        .grid td:nth-child(odd) {
            width: 18%;
            font-weight: bold;
        }

        .stays th,
        .stays td {
            border: 1px solid #bbb;
        }

        .sign {
            margin-top: 70px;
            display: flex;
            justify-content: space-between;
        }

        .sign div {
            border-top: 1px solid #222;
            width: 200px;
            text-align: center;
            padding-top: 4px;
        }

        .no-print {
            text-align: right;
            margin-bottom: 10px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="no-print">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="head">
        <h1>{{ config('app.name') }}</h1>
        <div>DISCHARGE SUMMARY</div>
    </div>

    <table class="grid">
        <tr>
            <td>Patient</td>
            <td>{{ $admission->patient->full_name }}</td>
            <td>MRN</td>
            <td>{{ $admission->patient->mrn }}</td>
        </tr>
        <tr>
            <td>Gender / Age</td>
            <td>{{ $admission->patient->gender }} / {{ $admission->patient->age }} yrs</td>
            <td>Admission No.</td>
            <td>{{ $admission->admission_no }}</td>
        </tr>
        <tr>
            <td>Admitted</td>
            <td>{{ $admission->admitted_at->format('d-m-Y h:i A') }}</td>
            <td>Discharged</td>
            <td>{{ $admission->discharged_at->format('d-m-Y h:i A') }}</td>
        </tr>
        <tr>
            <td>Attending Doctor</td>
            <td>{{ $admission->doctor->display_name }}</td>
            <td>Department</td>
            <td>{{ $admission->doctor->department?->name }}</td>
        </tr>
        <tr>
            <td>Allergies</td>
            <td>{{ $admission->patient->allergies ?: 'None recorded' }}</td>
            <td>Condition at Discharge</td>
            <td>{{ $admission->discharge_type }}</td>
        </tr>
    </table>

    <h2>Reason for Admission</h2>
    <p>{{ $admission->admission_reason }}</p>

    <h2>Final Diagnosis</h2>
    <p>{{ $admission->discharge_diagnosis }}</p>

    <h2>Hospital Course / Treatment Summary</h2>
    <p>{!! nl2br(e($admission->discharge_summary)) !!}</p>

    <h2>Follow-up Advice</h2>
    <p>{!! nl2br(e($admission->follow_up_advice ?: 'None')) !!}</p>

    <h2>Bed History</h2>
    <table class="stays">
        <thead>
            <tr>
                <th>Bed</th>
                <th>Room Type</th>
                <th>From</th>
                <th>To</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($admission->stays as $stay)
                <tr>
                    <td>{{ $stay->bed->room->room_number }}-{{ $stay->bed->bed_number }}</td>
                    <td>{{ $stay->bed->room->type?->name }}</td>
                    <td>{{ $stay->from_at->format('d-m-Y h:i A') }}</td>
                    <td>{{ $stay->to_at?->format('d-m-Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sign">
        <div>Patient / Attendant</div>
        <div>{{ $admission->doctor->display_name }}</div>
    </div>

</body>

</html>
