<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Overdue Reminder</title>
</head>

<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,sans-serif;">

    <div style="max-width:650px;margin:40px auto;padding:0 16px;">

        <!-- Card -->
        <div
            style="
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        ">

            <!-- Header -->
            <div
                style="
                background:linear-gradient(135deg,#dc2626,#ef4444);
                padding:32px;
                text-align:center;
                color:white;
            ">

                <h1
                    style="
                    margin:0;
                    font-size:28px;
                    font-weight:700;
                ">
                    📚 Overdue Reminder
                </h1>

                <p
                    style="
                    margin-top:10px;
                    font-size:15px;
                    opacity:.9;
                ">
                    Pengingat Pengembalian Buku Perpustakaan
                </p>
            </div>

            <!-- Content -->
            <div style="padding:32px;">

                <p
                    style="
                    font-size:16px;
                    color:#0f172a;
                    margin-top:0;
                ">
                    Hallo <strong>{{ $borrowing->user->name }}</strong>,
                </p>

                <p
                    style="
                    font-size:15px;
                    line-height:1.8;
                    color:#475569;
                ">
                    Ini merupakan pengingat bahwa masa peminjaman buku kamu telah melewati batas waktu pengembalian.
                    Mohon segera mengembalikan buku agar tidak terkena tambahan denda.
                </p>

                <!-- Due Date Box -->
                <div
                    style="
                    margin:24px 0;
                    background:#fef2f2;
                    border:1px solid #fecaca;
                    border-radius:14px;
                    padding:20px;
                ">

                    <p
                        style="
                        margin:0;
                        font-size:14px;
                        color:#991b1b;
                        font-weight:600;
                    ">
                        📅 Batas Pengembalian
                    </p>

                    <h2
                        style="
                        margin:8px 0 0 0;
                        color:#dc2626;
                        font-size:24px;
                    ">
                        {{ $borrowing->due_date->format('d M Y') }}
                    </h2>
                </div>

                <!-- Books -->
                <h3
                    style="
                    font-size:17px;
                    color:#0f172a;
                    margin-bottom:14px;
                ">
                    📖 Buku Yang Dipinjam
                </h3>

                <div
                    style="
                    border:1px solid #e2e8f0;
                    border-radius:14px;
                    overflow:hidden;
                ">

                    @foreach ($borrowing->items as $item)
                        <div
                            style="
                            padding:14px 18px;
                            border-bottom:1px solid #e2e8f0;
                            background:#fff;
                        ">
                            <span
                                style="
                                font-size:15px;
                                color:#334155;
                            ">
                                {{ $item->book->title }}
                            </span>

                            <span
                                style="
                                float:right;
                                font-weight:600;
                                color:#dc2626;
                            ">
                                {{ $item->qty }}x
                            </span>
                        </div>
                    @endforeach

                </div>

                <!-- Warning -->
                <div
                    style="
                    margin-top:28px;
                    padding:18px;
                    background:#fff7ed;
                    border:1px solid #fed7aa;
                    border-radius:14px;
                ">

                    <p
                        style="
                        margin:0;
                        color:#9a3412;
                        font-size:14px;
                        line-height:1.7;
                    ">
                        ⚠️ Tolong segera kembalikan buku sesegera mungkin untuk menghindari penambahan denda harian.
                    </p>
                </div>

                <!-- Footer -->
                <div
                    style="
                    margin-top:32px;
                    padding-top:24px;
                    border-top:1px solid #e2e8f0;
                    text-align:center;
                ">

                    <p
                        style="
                        margin:0;
                        font-size:13px;
                        color:#94a3b8;
                    ">
                        Email ini dikirim otomatis oleh sistem perpustakaan.
                    </p>

                    <p
                        style="
                        margin-top:8px;
                        font-size:13px;
                        color:#94a3b8;
                    ">
                        © {{ date('Y') }} Library Management System
                    </p>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
```
