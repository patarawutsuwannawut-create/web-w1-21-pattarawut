<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตารางสูตรคูณแม่ 1-12</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 30px 15px;
            color: #333;
        }

        .header-title {
            text-align: center;
            color: #4169e1;
            margin-bottom: 30px;
        }

        /* เปิดระบบ Grid สำหรับจัดเรียงการ์ด 12 ใบ */
        .grid-container {
            display: grid;
            /* จัดการ์ดให้ขยายตามขนาดหน้าจออัตโนมัติ ขั้นต่ำกล่องละ 220px */
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* สไตล์ของการ์ดแต่ละแม่ */
        .table-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
            border-top: 5px solid #4169e1; /* แถบสีน้ำเงินด้านบนการ์ด */
        }

        /* เอฟเฟกต์ยกตัวเวลาเมาส์ชี้ */
        .table-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .table-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #1e3a8a;
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px dashed #e2e8f0;
        }

        .table-content {
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.95rem;
            line-height: 1.5;
            color: #4a5568;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header-title">
        <h1>📊 แดชบอร์ดตารางสูตรคูณ แม่ 1 - 12</h1>
        <p>งานที่ 1 (เพิ่มเติม) ภัทรวุฒิ สุวรรนาวุธ BIT.2/4 เลขที่ 21</p>
    </div>

    <div class="grid-container">
        <?php
            // ลูปชั้นนอก (Outer Loop): วนลูปสร้างแม่สูตรคูณตั้งแต่แม่ 1 ถึง แม่ 12 (สร้างการ์ด 12 ใบ)
            for ($bg = 1; $bg <= 12; $bg++) {
                echo "<div class='table-card'>";
                echo "<div class='table-title'>แม่ $bg</div>";
                echo "<div class='table-content'>";
                
                // ลูปชั้นใน (Inner Loop): วนลูปตัวคูณตั้งแต่ 1 ถึง 12 ในแต่ละการ์ด
                for ($sm = 1; $sm <= 12; $sm++) {
                    $total = $bg * $sm;
                    echo "$bg x $sm = $total<br>";
                }
                
                echo "</div>"; // ปิด table-content
                echo "</div>"; // ปิด table-card
            }
        ?>
    </div>

</body>
</html>