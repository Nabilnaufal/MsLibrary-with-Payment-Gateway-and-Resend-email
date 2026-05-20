<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Membership Card</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .card {
            width: 500px;
            height: 300px;
            border-radius: 24px;
            padding: 32px;
            color: white;
            background: linear-gradient(135deg, #2563eb, #4338ca);
            position: relative;
            overflow: hidden;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.2);
            font-size: 12px;
            font-weight: bold;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .label {
            font-size: 12px;
            opacity: 0.75;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .name {
            font-size: 26px;
            font-weight: bold;
            margin-top: 6px;
            margin-bottom: 35px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: end;
        }

        .value {
            font-size: 18px;
            font-weight: bold;
            margin-top: 6px;
        }

        .circle-1 {
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            right: -50px;
            top: -50px;
        }

        .circle-2 {
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            left: -40px;
            bottom: -40px;
        }

        .content {
            position: relative;
            z-index: 2;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="circle-1"></div>
        <div class="circle-2"></div>

        <div class="content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div class="title">LibraryMS</div>
                <div class="badge">MEMBER</div>
            </div>

            <div>
                <div class="label">Member Name</div>
                <div class="name">{{ $user->name }}</div>
            </div>

            <div class="row">
                <div>
                    <div class="label">Member ID</div>
                    <div class="value">{{ $user->memid ?? '-' }}</div>
                </div>

                <div style="text-align: right;">
                    <div class="label">Limit Pinjaman</div>
                    <div class="value">{{ $maxBooks }} Buku</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
