<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Workshop#HTML-FORM</title>
    <!-- เรียกใช้ฟอนต์ภาษาไทยสวยๆ จาก Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/mycss.css" />
    <style>
        /* 1. แก้ Font และ 2. จัดฟอร์มให้อยู่ตรงกลางจอ */
        body {
            font-family: 'Sarabun', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f4f9;
        }

        /* ตกแต่งกรอบของฟอร์มให้ดูสะอาดตา */
        .form-container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: green;
            text-align: center;
            margin-top: 0;
        }

        /* จัดระยะห่างภายในตาราง */
        table {
            border-spacing: 10px;
        }

        td {
            vertical-align: top;
        }

        /* ให้ input/textarea/select ใช้ฟอนต์เดียวกับหน้าเว็บ */
        input,
        textarea,
        select {
            font-family: 'Sarabun', sans-serif;
            font-size: 14px;
        }

        /* จัดปุ่ม Reset และ Submit */
        .button-row {
            padding-top: 15px;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h1>Workshop #HTML - FORM</h1>
        <form action="#" method="get">
            <table>
                <tr>
                    <td>ชื่อ</td>
                    <td><input type="text" name="firstname"></td>
                </tr>
                <tr>
                    <td>สกุล</td>
                    <td><input type="text" name="lastname"></td>
                </tr>
                <tr>
                    <td>วัน/เดือน/ปีเกิด</td>
                    <td><input type="date" name="birthdate"></td>
                </tr>
                <tr>
                    <td>อายุ</td>
                    <td><input type="number" name="age" min="1" max="120"></td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" name="gender" value="male" id="male"> <label
                            for="male">ชาย</label>
                        <input type="radio" name="gender" value="female" id="female"> <label
                            for="female">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td>รูป</td>
                    <td><input type="file" name="photo" accept="image/*"></td>
                </tr>
                <tr>
                    <td>ที่อยู่</td>
                    <td>
                        <textarea name="address" rows="4" cols="25"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select name="color">
                            <option value="red">สีแดง</option>
                            <option value="blue">สีน้ำเงิน</option>
                            <option value="green">สีเขียว</option>
                            <option value="yellow">สีเหลือง</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" name="music" value="life" id="life"> <label
                            for="life">เพื่อชีวิต</label>
                        <input type="radio" name="music" value="lukthung" id="lukthung"> <label
                            for="lukthung">ลูกทุ่ง</label>
                        <input type="radio" name="music" value="other" id="other"> <label
                            for="other">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" name="consent" id="consent"> <label
                            for="consent">ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>
                <tr>
                    <td class="button-row"><input type="reset" value="Reset"></td>
                    <td class="button-row" style="text-align: right;"><input type="submit" value="Submit"></td>
                </tr>
            </table>
        </form>
    </div>
</body>

</html>
